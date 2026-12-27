#!/usr/bin/env python3
"""Page weight, LCP/CLS, reduced motion, keyboard focus and contrast checks (headless Chrome)."""
import os, sys, time, json
sys.path.insert(0, os.path.dirname(__file__))
from cdp import launch
B = "http://localhost:8088"
PAGES = os.environ.get("PA_PAGES", "").split(",") if os.environ.get("PA_PAGES") else ["/", "/search-engine-optimization/", "/singapore/", "/contacts/", "/our-portfolio/", "/faq/", "/about-us/"]
OBS = """window.__l=0;window.__lel='';window.__c=0;
new PerformanceObserver(l=>l.getEntries().forEach(e=>{__l=e.startTime;__lel=(e.element?e.element.tagName+'.'+e.element.className:'')+' '+(e.url||'')})).observe({type:'largest-contentful-paint',buffered:true});
new PerformanceObserver(l=>l.getEntries().forEach(e=>{if(!e.hadRecentInput)__c+=e.value})).observe({type:'layout-shift',buffered:true});"""
READ = """(()=>{const r=performance.getEntriesByType('resource'),k={};let t=0;r.forEach(x=>{const s=x.encodedBodySize||0;t+=s;const e=/\\.(woff2?)/.test(x.name)?'font':/\\.(jpe?g|png|webp|svg|gif)/.test(x.name)?'img':/\\.css/.test(x.name)?'css':/\\.js/.test(x.name)?'js':'other';k[e]=(k[e]||0)+Math.round(s/1024)});
const big=r.map(x=>[Math.round((x.encodedBodySize||0)/1024),x.name.split('/').slice(-1)[0]]).sort((a,b)=>b[0]-a[0]).slice(0,4);
return {requests:r.length,kb:Math.round(t/1024),byType:k,biggest:big,lcp:Math.round(__l),lcpEl:__lel.slice(0,120),cls:+__c.toFixed(3)}})()"""
CONTRAST = r"""(()=>{const p=c=>{const m=c.match(/[\d.]+/g).map(Number);return m.length<4?[...m,1]:m},L=c=>{const f=c.slice(0,3).map(v=>{v/=255;return v<=.03928?v/12.92:((v+.055)/1.055)**2.4});return .2126*f[0]+.7152*f[1]+.0722*f[2]};
const over=(a,b)=>[0,1,2].map(i=>a[i]*a[3]+b[i]*(1-a[3])).concat(1);
const out={};const w=document.createTreeWalker(document.body,NodeFilter.SHOW_TEXT);
while(w.nextNode()){const n=w.currentNode;if(!n.textContent.trim())continue;const e=n.parentElement,s=getComputedStyle(e);if(e.closest('[aria-hidden="true"],script,style,noscript,.screen-reader-text')||s.visibility==='hidden'||!e.getClientRects().length)continue;
let bg=[0,0,0,0],img=false,x=e,layers=[];while(x){const q=getComputedStyle(x);if(q.backgroundImage!=='none'&&x!==document.body)img=true;const c=p(q.backgroundColor);if(c[3]>0){layers.push(c);if(c[3]===1)break}x=x.parentElement}
if(img)continue;let b=[238,238,232,1];layers.reverse().forEach(l=>b=over(l,b));const f=over(p(s.color),b),a=L(f),d=L(b),r=(Math.max(a,d)+.05)/(Math.min(a,d)+.05),sz=parseFloat(s.fontSize),big=sz>=24||(sz>=18.66&&+s.fontWeight>=700);
if(r<(big?3:4.5)){const k=(e.className||e.tagName)+' | '+s.color+' on '+b.slice(0,3).map(Math.round);(out[k]=out[k]||[r.toFixed(2),n.textContent.trim().slice(0,30),0])[2]++}}return out})()"""
FOCUS = """(()=>{const e=document.activeElement;if(!e||e===document.body)return null;const s=getComputedStyle(e),r=e.getBoundingClientRect();return [(e.textContent.trim()||e.getAttribute('aria-label')||e.tagName).slice(0,24),s.outlineStyle!=='none'&&parseFloat(s.outlineWidth)>0||s.boxShadow!=='none',r.width>0&&r.height>0]})()"""
ALL = ((1440, 900), (390, 844))
for w, h in [v for v in ALL if len(sys.argv) < 2 or str(v[0]) == sys.argv[1]]:
    p, ws = launch(w, h)
    ev = lambda js: ws.call("Runtime.evaluate", expression=js, returnByValue=True, awaitPromise=True)["result"].get("value")
    def go(u):
        ws.call('Page.navigate', url=u); time.sleep(.4)
        for _ in range(60):
            if ev("document.readyState==='complete'"): break
            time.sleep(.25)
        time.sleep(1)
    try:
        ws.call("Emulation.setDeviceMetricsOverride", width=w, height=h, deviceScaleFactor=1 if w > 800 else 2, mobile=w < 800)
        ws.call("Page.enable"); ws.call("Network.enable"); ws.call("Network.setCacheDisabled", cacheDisabled=True)
        ws.call("Page.addScriptToEvaluateOnNewDocument", source=OBS)
        for path in PAGES:
            go(B + path)
            print(w, path, json.dumps(ev(READ)))
            ev("(async()=>{for(let y=0;y<document.documentElement.scrollHeight;y+=innerHeight/2){scrollTo(0,y);await new Promise(r=>setTimeout(r,50))}await new Promise(r=>setTimeout(r,1200))})()")
            print("   cls after scroll", ev("+__c.toFixed(3)"), "contrast", json.dumps(ev(CONTRAST)))
        if w == 1440:
            go(B + "/")
            seq = []
            for _ in range(16):
                for t in ("keyDown", "keyUp"): ws.call("Input.dispatchKeyEvent", type=t, key="Tab", code="Tab", windowsVirtualKeyCode=9)
                time.sleep(.1); seq.append(ev(FOCUS))
            print("TAB", json.dumps(seq))
        ws.call("Emulation.setEmulatedMedia", features=[{"name": "prefers-reduced-motion", "value": "reduce"}])
        go(B + "/")
        print("REDUCED running animations:", ev("document.getAnimations().filter(a=>a.playState==='running').length"), "hidden reveals:", ev("[...document.querySelectorAll('[data-reveal]')].filter(e=>getComputedStyle(e).opacity<1).length"))
    finally:
        p.terminate()
