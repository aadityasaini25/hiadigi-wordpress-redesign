#!/usr/bin/env python3
"""Export the local site as static files for a client preview (e.g. Vercel).
Usage: python3 tools/static_export.py [outdir]   (default dist/preview-site)
Links become root-relative. Feeds, REST and form scripts are removed; forms show a "preview only" note.
"""
import html, json, os, re, shutil, sys, urllib.error, urllib.parse, urllib.request
B = "http://localhost:8088"
OUT = os.path.abspath(sys.argv[1] if len(sys.argv) > 1 else "dist/preview-site")
MARK = ".static-export"
if os.path.isdir(OUT) and os.listdir(OUT):
    if not os.path.exists(os.path.join(OUT, MARK)): sys.exit(OUT + " is not an earlier export; not touching it")
    shutil.rmtree(OUT)
os.makedirs(OUT); open(os.path.join(OUT, MARK), "w").close()

def get(u):
    try:
        with urllib.request.urlopen(u, timeout=60) as r: return r.status, r.geturl(), r.headers.get("Content-Type", ""), r.read()
    except urllib.error.HTTPError as e: return e.code, u, e.headers.get("Content-Type", ""), e.read()

def save(path, data):
    p = os.path.join(OUT, urllib.parse.unquote(path).lstrip("/"))
    assert os.path.abspath(p).startswith(OUT + os.sep), path
    os.makedirs(os.path.dirname(p), exist_ok=True); open(p, "wb").write(data)

PREVIEW = """<style>.hd-preview-note{margin-top:1rem;padding:.85rem 1.1rem;border-radius:14px;background:#FFD5C2;color:#0C1A4D;font-weight:600}</style>
<script>document.addEventListener('submit',function(e){e.preventDefault();e.stopImmediatePropagation();var f=e.target,n=f.querySelector('.hd-preview-note');
if(!n){n=document.createElement('p');n.className='hd-preview-note';n.setAttribute('role','status');f.appendChild(n);}
n.textContent=f.querySelector('[name="s"]')?'This is a design preview. Search works on the final website.':'This is a design preview, so this message was not sent. Please email info@hiadigi.com.';},true);</script>
"""
ASSET = re.compile(r"/wp-(?:content|includes)/[^\s\"'()<>\\,&?#]+\.[A-Za-z0-9]{2,5}")
assets, pages, queue, redirects, bad = set(), {}, ["/"], [], []
for s in re.findall(r"<loc>([^<]+)</loc>", get(B + "/sitemap_index.xml")[3].decode()):
    queue += [urllib.parse.urlparse(u).path for u in re.findall(r"<loc>([^<]+)</loc>", get(s)[3].decode())]
queue += ["/services/", "/portfolio/"]
def clean(t):
    t = re.sub(r"<link[^>]+(?:application/(?:rss|json|rsd)|wp-json|xmlrpc|oembed|rel=['\"]shortlink)[^>]*>\s*", "", t)
    t = re.sub(r"<meta name=['\"]generator['\"][^>]*>\s*", "", t)
    t = re.sub(r"<script[^>]+contact-form-7[^>]*></script>\s*", "", t)
    t = re.sub(r"<script[^>]*id=['\"]contact-form-7[^>]*>.*?</script>\s*", "", t, flags=re.S)
    t = re.sub(r"<script type=['\"]speculationrules.*?</script>\s*", "", t, flags=re.S)
    # canonical, social and schema data point at the real domain; everything else is root-relative
    t = re.sub(r"<(?:link rel=\"canonical\"|meta property=\"og:|meta name=\"twitter:)[^>]*>|<script type=\"application/ld\+json\".*?</script>", lambda m: m[0].replace(B, "https://hiadigi.com").replace("http:\\/\\/localhost:8088", "https:\\/\\/hiadigi.com"), t, flags=re.S)
    t = t.replace(B + "/", "/").replace(B, "/").replace("http:\\/\\/localhost:8088", "")
    if "noindex" not in t: t = t.replace("<head>", '<head>\n<meta name="robots" content="noindex, nofollow">', 1)
    return t.replace("</body>", PREVIEW + "</body>")
while queue:
    p = queue.pop(0)
    if p in pages: continue
    code, final, ct, body = get(B + p); fp = urllib.parse.urlparse(final).path
    pages[p] = code
    if code != 200: bad.append((p, code)); continue
    if fp != p:
        redirects.append({"source": p if p.endswith("/") else p + "/", "destination": fp, "permanent": False})
        assets.add(fp) if "html" not in ct else queue.append(fp)
        continue
    if "html" not in ct: bad.append((p, ct)); continue
    raw = body.decode("utf-8", "replace")
    assets |= set(ASSET.findall(html.unescape(raw).replace("\\/", "/")))
    for h in re.findall(r"<a[^>]+href=[\"']([^\"']+)", raw):
        u = urllib.parse.urlparse(urllib.parse.urljoin(B + p, html.unescape(h)))
        if u.netloc == "localhost:8088" and not u.query and not re.search(r"/(wp-|feed|xmlrpc)|\.[a-z0-9]{2,5}$", u.path): queue.append(u.path)
    save(p.rstrip("/") + "/index.html", clean(raw).encode())
c404 = get(B + "/page-not-found-preview/"); save("404.html", clean(c404[3].decode()).encode()); assets |= set(ASSET.findall(c404[3].decode()))
# Elementor loads these on demand, so they never appear in the HTML
EL = "wp-content/plugins/elementor/assets/js/"; WP = os.path.join(os.path.dirname(os.path.abspath(__file__)), "../wordpress")
for d in ("", "chunks/"):
    dd = os.path.join(WP, EL, d)
    if os.path.isdir(dd): assets |= {"/" + EL + d + f for f in os.listdir(dd) if f.endswith(".bundle.min.js") or (d and f.endswith(".min.js"))}
done = set()
while assets - done:
    a = (assets - done).pop(); done.add(a)
    code, _, ct, body = get(B + urllib.parse.quote(urllib.parse.unquote(a)))
    if code != 200: bad.append((a, code)); continue
    if a.endswith(".css"):
        for u in re.findall(r"url\(\s*['\"]?([^'\")]+)", body.decode("utf-8", "replace")):
            if not u.startswith(("data:", "http", "#")): assets.add(urllib.parse.urlparse(urllib.parse.urljoin(a, u)).path)
        body = body.replace(B.encode(), b"")
    save(a, body)
save("robots.txt", b"User-agent: *\nAllow: /\n")
save("vercel.json", json.dumps({"trailingSlash": True, "redirects": redirects, "headers": [{"source": "/(.*)", "headers": [{"key": "X-Robots-Tag", "value": "noindex, nofollow"}]}]}, indent=1).encode())
n = sum(len(f) for _, _, f in os.walk(OUT)); size = sum(os.path.getsize(os.path.join(d, x)) for d, _, f in os.walk(OUT) for x in f)
print(f"pages {sum(c == 200 for c in pages.values())} assets {len(done)} files {n} size {size/1e6:.1f} MB redirects {redirects}\nproblems {bad}")
