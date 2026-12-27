#!/usr/bin/env python3
"""Browser QA for the local HiaDigi build (stdlib + headless Chrome via tools/cdp.py).

For every page and viewport: collects JS exceptions / console errors, checks for
horizontal overflow, and runs interaction checks on the components found.
Usage: python3 tools/qa.py [base_url]  -> prints a report, writes docs/qa-results.json
"""
import json, os, select, sys, time

sys.path.insert(0, os.path.dirname(__file__))
from cdp import launch  # noqa: E402

BASE = sys.argv[1] if len(sys.argv) > 1 else "http://localhost:8088"
PAGES = ["/", "/about-us/", "/contacts/", "/talk-with-us/", "/free-consultation/", "/faq/",
         "/our-portfolio/", "/portfolio/", "/flipbooks/", "/search-engine-optimization/", "/google-ads/",
         "/singapore/", "/tampines/", "/dubai/", "/india/", "/delhi/", "/privacy-policy/",
         "/portfolio/quick-ads/", "/?s=seo", "/nope/"]
VIEWPORTS = [(1920, 1080), (1440, 900), (1280, 800), (1024, 768), (768, 1024), (430, 932), (390, 844), (375, 667), (320, 640)]

INTERACT = r"""
(async () => {
  const sleep = ms => new Promise(r => setTimeout(r, ms));
  const out = {};
  const svc = document.querySelector('[data-svc]');
  if (svc) {
    const cards = svc.querySelectorAll('[data-svc-card]');
    const target = cards[2];
    (target.querySelector('button, [role="button"], .svc__head') || target).click();
    await sleep(400);
    out.services = target.classList.contains('is-active') && document.querySelectorAll('[data-svc-card].is-active').length === 1;
  }
  const tabs = document.querySelector('[data-tabs] [role="tablist"]');
  if (tabs) {
    const t = tabs.querySelectorAll('[role="tab"]');
    t[1].click(); await sleep(300);
    out.workTabs = t[1].getAttribute('aria-selected') === 'true';
  }
  const faq = document.querySelector('.faq__item:not(.is-open) .faq__q button');
  if (faq) { faq.click(); await sleep(400); out.faq = faq.getAttribute('aria-expanded') === 'true'; }
  const flt = document.querySelectorAll('[data-filters] [data-filter]');
  if (flt.length > 1) {
    flt[1].click(); await sleep(400);
    const cat = flt[1].dataset.filter;
    const cards = [...document.querySelectorAll('[data-cats]')];
    const shown = cards.filter(c => !c.hidden && getComputedStyle(c).display !== 'none');
    out.filters = shown.length > 0 && shown.every(c => c.dataset.cats.split(' ').includes(cat));
  }
  const tog = document.querySelector('[data-menu-toggle]');
  if (tog && getComputedStyle(tog).display !== 'none') {
    tog.click(); await sleep(500);
    const m = document.querySelector('[data-mobile-menu]');
    out.mobileMenu = !m.hidden && tog.getAttribute('aria-expanded') === 'true';
    document.dispatchEvent(new KeyboardEvent('keydown', {key: 'Escape', bubbles: true})); await sleep(500);
    out.mobileMenuEsc = m.hidden || !m.classList.contains('is-open');
  } else {
    const dd = document.querySelector('.nav__item--d0 > .nav__toggle, .nav__item--d0 > .nav__link[aria-expanded]');
    if (dd) { dd.click(); await sleep(300); out.dropdown = dd.getAttribute('aria-expanded') === 'true'; dd.click(); }
  }
  const clock = document.querySelector('[data-clock]');
  if (clock) out.clock = /\d{1,2}:\d{2}/.test(clock.textContent);
  return out;
})()
"""

STATIC = r"""
(() => {
  const de = document.documentElement;
  const over = de.scrollWidth - window.innerWidth;
  const offenders = [];
  if (over > 1) {
    document.querySelectorAll('body *').forEach(el => {
      const r = el.getBoundingClientRect();
      if (r.right > window.innerWidth + 1 && r.width > 0 && getComputedStyle(el).position !== 'fixed') {
        let p = el.parentElement, clipped = false;
        while (p && p !== document.body) { const o = getComputedStyle(p).overflowX; if (o === 'hidden' || o === 'clip' || o === 'auto') { clipped = true; break; } p = p.parentElement; }
        if (!clipped) offenders.push((el.className && el.className.baseVal === undefined ? el.className : el.tagName).toString().slice(0, 60));
      }
    });
  }
  const imgsNoAlt = [...document.images].filter(i => !i.hasAttribute('alt')).length;
  const btnNoName = [...document.querySelectorAll('button, a[href]')].filter(b => !b.closest('[aria-hidden="true"]') && !(b.textContent.trim() || b.getAttribute('aria-label') || b.querySelector('img[alt]:not([alt=""])') || b.title)).length;
  return { overflow: over, offenders: [...new Set(offenders)].slice(0, 6), h1: document.querySelectorAll('h1').length,
           imgsNoAlt, unnamedControls: btnNoName, lang: de.lang, skip: !!document.querySelector('.skip-link, a[href="#main"], a[href="#content"]') };
})()
"""


def run():
    results = []
    only = [int(x) for x in os.environ.get('QA_VW', '').split(',') if x]
    for (w, h) in [v for v in VIEWPORTS if not only or v[0] in only]:
        proc, ws = launch(w, h)
        try:
            ws.call("Emulation.setDeviceMetricsOverride", width=w, height=h, deviceScaleFactor=1, mobile=w < 800)
            ws.call("Page.enable"); ws.call("Runtime.enable"); ws.call("Log.enable")
            if os.environ.get("QA_PAGES"):
                pages = os.environ["QA_PAGES"].split(",")
            else: pages = PAGES if w in (1440, 390) else ["/", "/contacts/", "/singapore/", "/search-engine-optimization/", "/our-portfolio/", "/talk-with-us/"]
            for path in pages:
                errors = []
                ws.call("Page.navigate", url=BASE + path)
                # drain events until 1s after the load event (max 20s), collecting errors
                t0 = time.time(); loaded = None
                while time.time() - t0 < 20 and not (loaded and time.time() - loaded > 1):
                    if not ws.rest and not select.select([ws.s], [], [], 0.2)[0]:
                        continue
                    m = ws.recv()
                    if m.get("method") == "Page.loadEventFired":
                        loaded = time.time()
                    meth = m.get("method")
                    if meth == "Runtime.exceptionThrown":
                        d = m["params"]["exceptionDetails"]
                        errors.append("EXC " + (d.get("exception", {}).get("description") or d.get("text", ""))[:200])
                    elif meth == "Runtime.consoleAPICalled" and m["params"]["type"] in ("error", "assert"):
                        errors.append("CONSOLE " + " ".join(str(a.get("value", a.get("description", ""))) for a in m["params"]["args"])[:200])
                    elif meth == "Log.entryAdded" and m["params"]["entry"]["level"] == "error":
                        e = m["params"]["entry"]
                        errors.append("LOG " + (e.get("text", "") + " " + e.get("url", ""))[:200])
                ev = lambda js, aw=False: ws.call("Runtime.evaluate", expression=js, returnByValue=True, awaitPromise=aw)["result"].get("value")
                for _ in range(60):
                    if ev("document.readyState === 'complete' && location.href !== 'about:blank'"): break
                    time.sleep(0.5)
                # scroll through so lazy/reveal code runs, then back to top
                ev("(async()=>{for(let y=0;y<document.documentElement.scrollHeight;y+=innerHeight){scrollTo(0,y);await new Promise(r=>setTimeout(r,60))}scrollTo(0,0)})()", True)
                st = ev(STATIC)
                ia = ev(INTERACT, True) if path in ("/", "/our-portfolio/", "/faq/", "/contacts/", "/portfolio/") or w in (390, 320) else {}
                results.append({"viewport": f"{w}x{h}", "path": path, "errors": errors, **st, "interactions": ia})
        finally:
            proc.terminate()
    return results


if __name__ == "__main__":
    res = run()
    os.makedirs("docs", exist_ok=True)
    json.dump(res, open(os.environ.get("QA_OUT", "docs/qa-results.json"), "w"), indent=1)
    issues = 0
    for r in res:
        bad = []
        if r["errors"]: bad.append("errors=" + " | ".join(r["errors"][:3]))
        if r["overflow"] > 1: bad.append(f"overflow={r['overflow']}px {r['offenders']}")
        if r["h1"] != 1: bad.append(f"h1={r['h1']}")
        if r["imgsNoAlt"]: bad.append(f"imgsNoAlt={r['imgsNoAlt']}")
        if r["unnamedControls"]: bad.append(f"unnamed={r['unnamedControls']}")
        failed = [k for k, v in (r["interactions"] or {}).items() if v is False]
        if failed: bad.append("failed=" + ",".join(failed))
        if bad:
            issues += 1
            print(r["viewport"], r["path"], "; ".join(bad))
    passed = {}
    for r in res:
        for k, v in (r["interactions"] or {}).items():
            passed.setdefault(k, [0, 0]); passed[k][0 if v else 1] += 1
    print("checks:", len(res), "with issues:", issues)
    print("interactions pass/fail:", passed)
