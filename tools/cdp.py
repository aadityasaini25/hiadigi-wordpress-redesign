#!/usr/bin/env python3
"""Minimal Chrome DevTools Protocol client (stdlib only).
Usage: cdp.py URL OUTPREFIX WIDTH HEIGHT [scrollstep_px] [maxshots] [wait_s]
Takes viewport screenshots while scrolling through the page (so scroll-triggered
animations fire), plus writes a metrics JSON (page height, sections).
"""
import base64, json, os, socket, struct, subprocess, sys, time, urllib.request, random, tempfile

CHROME = "/Applications/Google Chrome.app/Contents/MacOS/Google Chrome"


class WS:
    def __init__(self, url):
        assert url.startswith("ws://")
        hostport, path = url[5:].split("/", 1)
        host, port = hostport.split(":")
        self.s = socket.create_connection((host, int(port)))
        key = base64.b64encode(os.urandom(16)).decode()
        req = (f"GET /{path} HTTP/1.1\r\nHost: {hostport}\r\nUpgrade: websocket\r\n"
               f"Connection: Upgrade\r\nSec-WebSocket-Key: {key}\r\nSec-WebSocket-Version: 13\r\n\r\n")
        self.s.sendall(req.encode())
        buf = b""
        while b"\r\n\r\n" not in buf:
            buf += self.s.recv(4096)
        self.rest = buf.split(b"\r\n\r\n", 1)[1]
        self.id = 0

    def _recvn(self, n):
        while len(self.rest) < n:
            chunk = self.s.recv(1 << 20)
            if not chunk:
                raise EOFError
            self.rest += chunk
        out, self.rest = self.rest[:n], self.rest[n:]
        return out

    def send(self, obj):
        data = json.dumps(obj).encode()
        hdr = bytearray([0x81])
        n = len(data)
        if n < 126:
            hdr.append(0x80 | n)
        elif n < 65536:
            hdr.append(0x80 | 126); hdr += struct.pack(">H", n)
        else:
            hdr.append(0x80 | 127); hdr += struct.pack(">Q", n)
        mask = os.urandom(4)
        hdr += mask
        self.s.sendall(bytes(hdr) + bytes(b ^ mask[i % 4] for i, b in enumerate(data)))

    def recv(self):
        msg = b""
        while True:
            b1, b2 = self._recvn(2)
            n = b2 & 0x7F
            if n == 126:
                n = struct.unpack(">H", self._recvn(2))[0]
            elif n == 127:
                n = struct.unpack(">Q", self._recvn(8))[0]
            payload = self._recvn(n)
            msg += payload
            if b1 & 0x80:
                return json.loads(msg)

    def call(self, method, **params):
        self.id += 1
        mid = self.id
        self.send({"id": mid, "method": method, "params": params})
        while True:
            m = self.recv()
            if m.get("id") == mid:
                if "error" in m:
                    raise RuntimeError(m["error"])
                return m.get("result", {})


def launch(width, height):
    port = random.randint(9300, 9900)
    prof = tempfile.mkdtemp(prefix="cdp-")
    p = subprocess.Popen([CHROME, "--headless=new", f"--remote-debugging-port={port}",
                          f"--user-data-dir={prof}", "--hide-scrollbars", "--no-first-run",
                          "--disable-gpu", f"--window-size={width},{height}", "about:blank"],
                         stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
    for _ in range(100):
        try:
            tabs = json.load(urllib.request.urlopen(f"http://127.0.0.1:{port}/json"))
            pages = [t for t in tabs if t["type"] == "page"]
            if pages:
                return p, WS(pages[0]["webSocketDebuggerUrl"])
        except Exception:
            time.sleep(0.2)
    raise RuntimeError("chrome did not start")


def main():
    url, out, w, h = sys.argv[1], sys.argv[2], int(sys.argv[3]), int(sys.argv[4])
    step = int(sys.argv[5]) if len(sys.argv) > 5 else h
    maxshots = int(sys.argv[6]) if len(sys.argv) > 6 else 40
    wait = float(sys.argv[7]) if len(sys.argv) > 7 else 6
    mobile = w < 800
    proc, ws = launch(w, h)
    try:
        ws.call("Emulation.setDeviceMetricsOverride", width=w, height=h, deviceScaleFactor=1, mobile=mobile)
        if mobile:
            ws.call("Emulation.setTouchEmulationEnabled", enabled=True)
        ws.call("Page.enable")
        ws.call("Page.navigate", url=url)
        time.sleep(wait)
        ev = lambda js: ws.call("Runtime.evaluate", expression=js, returnByValue=True)["result"].get("value")
        total = ev("document.documentElement.scrollHeight")
        y, i = 0, 0
        os.makedirs(os.path.dirname(out) or ".", exist_ok=True)
        while i < maxshots:
            ev(f"window.scrollTo(0,{y})")
            time.sleep(float(os.environ.get('SHOT_DELAY', '1.1')))
            shot = ws.call("Page.captureScreenshot", format="jpeg", quality=70)
            open(f"{out}_{i:02d}.jpg", "wb").write(base64.b64decode(shot["data"]))
            i += 1
            total = ev("document.documentElement.scrollHeight")
            if y + h >= total:
                break
            y += step
        meta = {"url": url, "width": w, "height": h, "scrollHeight": total, "shots": i}
        json.dump(meta, open(f"{out}_meta.json", "w"), indent=1)
        print(json.dumps(meta))
    finally:
        proc.terminate()


if __name__ == "__main__":
    main()
