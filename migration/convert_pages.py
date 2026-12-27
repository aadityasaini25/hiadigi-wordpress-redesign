#!/usr/bin/env python3
"""Convert the live hiadigi.com pages (WP REST export, Elementor-rendered HTML)
into clean, structured seed content for the new theme's page builder.

Input : migration/source/api_pages.json, migration/source/inventory.json
Output: hiadigi-theme/setup/content/pages.json
        migration/conversion-report.md

Rules
- Only text that exists on the live site is kept. Lorem-ipsum demo text is dropped
  and reported.
- Absolute https://hiadigi.com links become root-relative so they work on any host.
- Cloudflare-obfuscated e-mail links are decoded back to mailto: links.
- Headings inside rich text are demoted below H2; each page gets exactly one H1
  (rendered by the page hero), taken from the live page's single H1 where present.
"""
import html
import json
import os
import re
import sys
from html.parser import HTMLParser

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
SRC = os.path.join(ROOT, "migration", "source")
OUT = os.path.join(ROOT, "hiadigi-theme", "setup", "content", "pages.json")
REPORT = os.path.join(ROOT, "migration", "conversion-report.md")

LOREM = re.compile(r"(lorem ipsum|dicta sunt explicabo|nemo enim ipsam|voluptatem quia)", re.I)
DECOR = re.compile(r"(shape-decoration|line-decoration|decoration-\d|plan-2?-?copyright|partner-\d|wall-clock|/map\.svg|telephone\.svg|-small\.svg)", re.I)
SKIP_WIDGETS = {"spacer", "social-icons", "trx_widget_instagram", "trx_sc_skills", "divider", "trx_sc_layouts_logo"}

SERVICES = ["search-engine-optimization", "google-ads", "content-writing", "graphic-design",
            "website-development", "social-media-marketing", "digital-flipbooks",
            "intelligent-automation-solutions"]
LOCATIONS = {
    "india": "India", "delhi": "India", "singapore": "Singapore", "tampines": "Singapore",
    "bukit-batoks": "Singapore", "jurong-east": "Singapore", "woodlands": "Singapore",
    "ang-mo-kio": "Singapore", "dubai": "UAE", "abu-dhabi": "UAE", "sharjah": "UAE",
    "ajman": "UAE", "al-ain": "UAE", "sydney": "Australia", "brisbane": "Australia",
    "adelaide": "Australia", "perth": "Australia", "melbourne": "Australia",
}
LEGAL = ["privacy-policy", "terms-condition", "refund-cancellation-policy"]


def cf_decode(hexstr):
    """Decode Cloudflare email-protection hex string."""
    try:
        key = int(hexstr[:2], 16)
        return "".join(chr(int(hexstr[i:i + 2], 16) ^ key) for i in range(2, len(hexstr), 2))
    except ValueError:
        return ""


def fix_href(href):
    href = html.unescape(href or "").strip()
    m = re.search(r"/cdn-cgi/l/email-protection#([0-9a-f]+)", href)
    if m:
        return "mailto:" + cf_decode(m.group(1))
    href = re.sub(r"^https?://(www\.)?hiadigi\.com", "", href)
    if href == "":
        href = "/"
    return href


class Cleaner(HTMLParser):
    """Whitelist HTML cleaner."""
    ALLOWED = {"p", "ul", "ol", "li", "strong", "b", "em", "i", "a", "h3", "h4", "h5", "br", "iframe"}
    REMAP = {"h1": "h3", "h2": "h3", "h6": "h5", "b": "strong", "i": "em"}

    def __init__(self):
        super().__init__(convert_charrefs=True)
        self.out = []
        self.skip = 0

    def handle_starttag(self, tag, attrs):
        if tag in ("script", "style", "svg", "noscript"):
            self.skip += 1
            return
        if self.skip:
            return
        tag = self.REMAP.get(tag, tag)
        if tag not in self.ALLOWED:
            return
        a = dict(attrs)
        if tag == "a":
            href = fix_href(a.get("href"))
            if href.startswith("mailto:") and "email-protection" in (a.get("href") or ""):
                pass
            self.out.append('<a href="%s">' % html.escape(href, quote=True))
        elif tag == "iframe":
            src = a.get("src", "")
            if src.startswith("https://"):
                self.out.append('<iframe src="%s" loading="lazy" allowfullscreen title="Embedded content"></iframe>' % html.escape(src, quote=True))
        elif tag == "br":
            self.out.append("<br>")
        else:
            self.out.append("<%s>" % tag)

    def handle_endtag(self, tag):
        if tag in ("script", "style", "svg", "noscript"):
            self.skip = max(0, self.skip - 1)
            return
        if self.skip:
            return
        tag = self.REMAP.get(tag, tag)
        if tag in self.ALLOWED and tag not in ("br", "iframe"):
            self.out.append("</%s>" % tag)

    def handle_data(self, data):
        if self.skip:
            return
        # Cloudflare replaces visible addresses with "[email protected]"
        self.out.append(html.escape(data, quote=False))

    def result(self):
        s = "".join(self.out)
        s = re.sub(r"\s+", " ", s)
        s = re.sub(r"<(p|li|h3|h4|h5|strong|em)>\s*</\1>", "", s)
        s = re.sub(r"<a href=\"[^\"]*\">\s*</a>", "", s)
        s = re.sub(r"\s*(</?(?:p|ul|ol|li|h3|h4|h5)>)\s*", r"\1", s)
        return s.strip()


def clean(fragment):
    c = Cleaner()
    c.feed(fragment)
    c.close()
    s = c.result()
    # Fix the visible e-mail placeholder Cloudflare injects.
    s = re.sub(r'<a href="mailto:([^"]+)">\s*\[email&#160;protected\]\s*</a>', r'<a href="mailto:\1">\1</a>', s)
    s = re.sub(r'<a href="mailto:([^"]+)">\s*\[email\s*protected\]\s*</a>', r'<a href="mailto:\1">\1</a>', s)
    return s


def text_of(fragment):
    return re.sub(r"\s+", " ", html.unescape(re.sub(r"<[^>]+>", " ", fragment))).strip()


def widget_chunks(content):
    """Split Elementor output into (widget_type, html) in document order."""
    content = re.sub(r"<(script|style|noscript)[\s\S]*?</\1>", "", content)
    parts = re.split(r'data-widget_type="([a-z0-9_\-]+)\.[a-z_]+"', content)
    out = []
    for i in range(1, len(parts), 2):
        # the split leaves the rest of the opening tag ('... >') at the start
        # and ends with the next widget's unfinished opening tag ('<div ... data-id="x"').
        chunk = parts[i + 1].split(">", 1)[-1]
        chunk = re.sub(r"<[^<>]*$", "", chunk)
        out.append((parts[i], chunk))
    if not out:
        out.append(("raw", content))
    return out


def best_img(fragment):
    imgs = []
    for m in re.finditer(r"<img\b([^>]*)>", fragment):
        attrs = m.group(1)
        src = re.search(r'\bsrc="([^"]+)"', attrs)
        if not src:
            continue
        src = src.group(1)
        if DECOR.search(src) or src.endswith(".svg"):
            continue
        src = re.sub(r"-\d+x\d+(\.\w+)$", r"\1", src)
        src = fix_href(src)
        alt = re.search(r'\balt="([^"]*)"', attrs)
        imgs.append({"src": src, "alt": html.unescape(alt.group(1)).strip() if alt else ""})
    return imgs


def page_type(slug):
    if slug in SERVICES:
        return "service"
    if slug in LOCATIONS:
        return "location"
    if slug in LEGAL:
        return "legal"
    return "page"


def convert(page, live_h1):
    slug = page["slug"]
    title = html.unescape(page["title"]["rendered"]).strip()
    sections, faqs, embeds, dropped, images_all = [], [], [], [], []
    has_form = False
    cur = None

    def new_section(heading=""):
        nonlocal cur
        cur = {"heading": heading, "html": "", "images": []}
        sections.append(cur)
        return cur

    for wtype, chunk in widget_chunks(page["content"]["rendered"]):
        if wtype in SKIP_WIDGETS:
            continue
        if wtype in ("heading", "trx_sc_title"):
            m = re.search(r"<(h[1-6])[^>]*>([\s\S]*?)</\1>", chunk)
            if not m:
                continue
            heading = text_of(m.group(2))
            rest = chunk[m.end():]
            if LOREM.search(heading):
                dropped.append(heading)
                continue
            new_section(heading)
            # trx titles carry a description paragraph; headings may carry h3 siblings
            if wtype == "trx_sc_title":
                desc = re.search(r'class="[^"]*sc_item_descr[^"]*"[^>]*>([\s\S]*?)</div>', rest)
                if desc and not LOREM.search(desc.group(1)):
                    cur["html"] += clean(desc.group(1))
            continue
        if wtype in ("text-editor", "raw"):
            body = re.search(r'class="elementor-widget-container">([\s\S]*)', chunk)
            frag = body.group(1) if body else chunk
            frag = re.split(r'<div class="elementor-element ', frag)[0]
            cleaned = clean(frag)
            if not cleaned:
                continue
            if LOREM.search(text_of(cleaned)):
                dropped.append(text_of(cleaned)[:80])
                continue
            if cur is None:
                new_section("")
            cur["html"] += cleaned
            continue
        if wtype == "image":
            for im in best_img(chunk):
                images_all.append(im)
                if cur is None:
                    new_section("")
                cur["images"].append(im)
            continue
        if wtype in ("shortcode", "html", "text-editor") or "iframe" in chunk:
            for src in re.findall(r'<iframe[^>]+src="(https://[^"]+)"', chunk):
                embeds.append(html.unescape(src))
            if "wpcf7" in chunk:
                has_form = True
            continue
        if wtype in ("toggle", "accordion", "trx_sc_accordion"):
            titles = re.findall(r'class="elementor-tab-title[^"]*"[^>]*>([\s\S]*?)</div>', chunk)
            bodies = re.findall(r'class="elementor-tab-content[^"]*"[^>]*>([\s\S]*?)</div>', chunk)
            for q, a in zip(titles, bodies):
                q, a_html = text_of(q), clean(a)
                if LOREM.search(a_html) or LOREM.search(q):
                    dropped.append("FAQ: " + q)
                    continue
                faqs.append({"q": q, "a": a_html})
            continue
        if wtype in ("trx_sc_contact_form_7", "form"):
            has_form = True
            continue
        if wtype in ("trx_sc_icons", "icon-box", "icon-list"):
            items = re.findall(r"<(?:h4|h5|h6|span)[^>]*class=\"[^\"]*(?:title|text)[^\"]*\"[^>]*>([\s\S]*?)</(?:h4|h5|h6|span)>", chunk)
            txt = clean(chunk)
            if txt and not LOREM.search(txt):
                if cur is None:
                    new_section("")
                cur["html"] += txt
            continue

    # Flipbook page: iframes live directly in the post content (classic editor).
    if not embeds:
        embeds = re.findall(r'<iframe[^>]+src="(https://[^"]+)"', page["content"]["rendered"])
    embeds = list(dict.fromkeys(embeds))

    # Merge heading-only sections into the next section's lead.
    merged = []
    for s in sections:
        if merged and not merged[-1]["html"] and not merged[-1]["images"] and merged[-1]["heading"] and s["heading"]:
            merged[-1]["html"] = ""  # empty heading, keep as its own section anchor
        merged.append(s)
    sections = [s for s in merged if s["heading"] or s["html"] or s["images"]]

    h1 = live_h1 if live_h1 and not LOREM.search(live_h1) else title
    return {
        "slug": slug,
        "title": title,
        "h1": h1,
        "type": page_type(slug),
        "country": LOCATIONS.get(slug, ""),
        "sections": sections,
        "faqs": faqs,
        "embeds": embeds,
        "has_form": has_form,
        "dropped_lorem": dropped,
    }


def main():
    pages = json.load(open(os.path.join(SRC, "api_pages.json")))
    # Key by full URL: page slugs collide with /portfolio_group/<slug>/ archives.
    inv = {p["url"].rstrip("/"): p for p in json.load(open(os.path.join(SRC, "inventory.json")))["pages"] if p["url"].startswith("http")}
    out, report = [], ["# Page conversion report", "", "Generated by `migration/convert_pages.py`.", "",
                       "| Page | Type | H1 used | Sections | Images | Embeds | FAQs | Form | Lorem removed |",
                       "|---|---|---|---|---|---|---|---|---|"]
    for p in pages:
        if p["slug"] == "home":
            continue
        meta = inv.get((p.get("link") or ("https://hiadigi.com/%s/" % p["slug"])).rstrip("/"), {})
        h1s = [h for h in (meta.get("h1") or []) if h]
        live_h1 = h1s[0] if len(h1s) == 1 else ""
        c = convert(p, live_h1)
        c["seo"] = {"title": meta.get("title"), "description": meta.get("description"), "canonical": meta.get("canonical")}
        out.append(c)
        report.append("| /%s/ | %s | %s | %d | %d | %d | %d | %s | %d |" % (
            c["slug"], c["type"], c["h1"].replace("|", "/")[:60], len(c["sections"]),
            sum(len(s["images"]) for s in c["sections"]), len(c["embeds"]), len(c["faqs"]),
            "yes" if c["has_form"] else "", len(c["dropped_lorem"])))
    os.makedirs(os.path.dirname(OUT), exist_ok=True)
    json.dump(out, open(OUT, "w"), indent=1, ensure_ascii=False)
    open(REPORT, "w").write("\n".join(report) + "\n")
    print("pages:", len(out), "->", OUT)


if __name__ == "__main__":
    sys.exit(main())
