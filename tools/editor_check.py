#!/usr/bin/env python3
"""LOCAL ONLY: log in, open the homepage in the Elementor editor, check HiaDigi widgets load and are editable."""
import os, sys, time, json, base64
sys.path.insert(0, os.path.dirname(__file__))
from cdp import launch
B = "http://localhost:8088"; PID = sys.argv[1] if len(sys.argv) > 1 else "5002"
p, ws = launch(1440, 900)
try:
    ws.call("Emulation.setDeviceMetricsOverride", width=1440, height=900, deviceScaleFactor=1, mobile=False)
    ws.call("Page.enable")
    ev = lambda js: ws.call("Runtime.evaluate", expression=js, returnByValue=True, awaitPromise=True)["result"].get("value")
    ws.call("Page.navigate", url=B + "/wp-login.php"); time.sleep(5)
    ev("document.querySelector('#user_login').value='admin';document.querySelector('#user_pass').value='admin-local-only';document.querySelector('#loginform').submit()")
    time.sleep(6)
    ws.call("Page.addScriptToEvaluateOnNewDocument", source="window.__e=[];addEventListener('error',e=>__e.push(e.message))")
    ws.call("Page.navigate", url=f"{B}/wp-admin/post.php?post={PID}&action=elementor")
    for _ in range(40):
        time.sleep(2)
        if ev("!!(window.elementor && elementor.documents && elementor.getPreviewView && elementor.getPreviewContainer && elementor.getPreviewContainer().children && elementor.getPreviewContainer().children.length)"): break
    time.sleep(8)
    print(json.dumps(ev("""(async()=>{
      const c=elementor.getPreviewContainer(), w=[];
      (function walk(x){(x.children||[]).forEach(k=>{if(k.model.get('widgetType'))w.push(k);walk(k)})})(c);
      const hero=w[0]; $e.run('panel/editor/open',{model:hero.model,view:hero.view,container:hero}); await new Promise(r=>setTimeout(r,2500));
      const d=elementor.$previewContents[0];
      return {widgets:w.map(x=>x.model.get('widgetType')), rendered:w.filter(x=>x.view.$el.find('section').length).length,
        panelControls:document.querySelectorAll('#elementor-controls .elementor-control').length, h1:d.querySelector('h1')?.innerText, errors:window.__e}
    })()"""), indent=1))
    open("docs/screens/editor.jpg", "wb").write(base64.b64decode(ws.call("Page.captureScreenshot", format="jpeg", quality=70)["data"]))
finally:
    p.terminate()
