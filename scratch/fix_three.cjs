const fs = require('fs');
const path = require('path');
const { spawn } = require('child_process');
const http = require('http');

const CHROME_PATH = "C:\\Users\\THINKPAD 13\\AppData\\Local\\Google\\Chrome\\Application\\chrome.exe";
const USER_DATA_DIR = path.join(process.env.TEMP, "chrome_fix3_" + Date.now());
const SCREENSHOT_DIR = path.resolve(__dirname, '..', 'docs', 'screenshots');

const PAGES = [
  { name: 'admin_01_dashboard.png', url: 'http://127.0.0.1:8000/admin' },
  { name: 'admin_02_beranda.png', url: 'http://127.0.0.1:8000/admin/settings?group=hero' },
  { name: 'admin_03_profil.png', url: 'http://127.0.0.1:8000/admin/settings?group=profil' },
];

function sleep(ms) {
  return new Promise(resolve => setTimeout(resolve, ms));
}

function fetchJson(url) {
  return new Promise((resolve, reject) => {
    const options = new URL(url);
    const req = http.request({
      hostname: options.hostname,
      port: options.port,
      path: options.pathname + options.search,
      method: 'GET',
    }, (res) => {
      let data = '';
      res.on('data', chunk => data += chunk);
      res.on('end', () => {
        try { resolve(JSON.parse(data)); }
        catch (e) { resolve(data); }
      });
    });
    req.on('error', reject);
    req.end();
  });
}

async function main() {
  console.log("Launching Chrome...");
  const chromeProcess = spawn(CHROME_PATH, [
    "--remote-debugging-port=9222",
    `--user-data-dir=${USER_DATA_DIR}`,
    "--headless=new",
    "--disable-gpu",
    "--no-first-run",
    "--window-size=1280,900",
    "http://127.0.0.1:8000/login"
  ]);

  let cdpUrl = null;
  for (let i = 0; i < 25; i++) {
    await sleep(400);
    try {
      const list = await fetchJson("http://127.0.0.1:9222/json/list");
      if (Array.isArray(list) && list.length > 0 && list[0].webSocketDebuggerUrl) {
        cdpUrl = list[0].webSocketDebuggerUrl;
        break;
      }
    } catch (e) {}
  }

  if (!cdpUrl) {
    console.error("Could not connect to CDP");
    chromeProcess.kill();
    process.exit(1);
  }

  console.log("CDP connected:", cdpUrl);
  const ws = new WebSocket(cdpUrl);
  let msgId = 1;
  const pending = new Map();

  ws.onmessage = (event) => {
    try {
      const msg = JSON.parse(event.data);
      if (msg.id && pending.has(msg.id)) {
        const { resolve, reject } = pending.get(msg.id);
        pending.delete(msg.id);
        if (msg.error) reject(new Error(JSON.stringify(msg.error)));
        else resolve(msg.result);
      }
    } catch (err) {}
  };

  await new Promise((resolve) => { ws.onopen = resolve; });

  function send(method, params = {}) {
    return new Promise((resolve, reject) => {
      const id = msgId++;
      pending.set(id, { resolve, reject });
      ws.send(JSON.stringify({ id, method, params }));
    });
  }

  await send('Page.enable');
  await send('Emulation.setDeviceMetricsOverride', {
    width: 1280, height: 900, deviceScaleFactor: 1, mobile: false
  });

  // Login
  console.log("Logging in...");
  await send('Page.navigate', { url: 'http://127.0.0.1:8000/login' });
  await sleep(1500);

  await send('Runtime.evaluate', {
    expression: `
      (async () => {
        const tokenEl = document.querySelector('input[name="_token"]');
        const token = tokenEl ? tokenEl.value : '';
        const form = new FormData();
        form.append('_token', token);
        form.append('email', 'yulihana@unidha.ac.id');
        form.append('password', 'Admin2026!');
        await fetch('http://127.0.0.1:8000/login', {
          method: 'POST',
          body: form,
          credentials: 'include'
        });
      })()
    `,
    awaitPromise: true
  });
  await sleep(2000);

  // Take the 3 screenshots
  for (const page of PAGES) {
    console.log(`Navigating to ${page.url}...`);
    await send('Page.navigate', { url: page.url });
    await sleep(2000);

    let height = 900;
    try {
      const metrics = await send('Page.getLayoutMetrics');
      const h = metrics.cssContentSize?.height || metrics.contentSize?.height || 900;
      height = Math.min(Math.max(Math.round(h), 900), 2800);
    } catch (e) {}

    await send('Emulation.setDeviceMetricsOverride', {
      width: 1280, height: height, deviceScaleFactor: 1, mobile: false
    });
    await sleep(300);

    const result = await send('Page.captureScreenshot', {
      format: 'png', captureBeyondViewport: true
    });
    const outPath = path.join(SCREENSHOT_DIR, page.name);
    fs.writeFileSync(outPath, Buffer.from(result.data, 'base64'));
    console.log(`Saved: ${page.name} (${Math.round(result.data.length * 0.75 / 1024)} KB)`);

    await send('Emulation.setDeviceMetricsOverride', {
      width: 1280, height: 900, deviceScaleFactor: 1, mobile: false
    });
  }

  ws.close();
  chromeProcess.kill();
  console.log("All 3 screenshots fixed!");
  process.exit(0);
}

main().catch(e => { console.error(e); process.exit(1); });
