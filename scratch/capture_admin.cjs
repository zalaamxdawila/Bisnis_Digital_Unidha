const fs = require('fs');
const path = require('path');
const { spawn } = require('child_process');
const http = require('http');

const CHROME_PATH = "C:\\Users\\THINKPAD 13\\AppData\\Local\\Google\\Chrome\\Application\\chrome.exe";
const USER_DATA_DIR = path.join(process.env.TEMP, "chrome_admin2_" + Date.now());
const SCREENSHOT_DIR = path.resolve(__dirname, '..', 'docs', 'screenshots');

if (!fs.existsSync(SCREENSHOT_DIR)) {
  fs.mkdirSync(SCREENSHOT_DIR, { recursive: true });
}

const ADMIN_PAGES = [
  { name: 'admin_01_dashboard.png', url: 'http://127.0.0.1:8000/admin/dashboard' },
  { name: 'admin_02_beranda.png', url: 'http://127.0.0.1:8000/admin/beranda' },
  { name: 'admin_03_profil.png', url: 'http://127.0.0.1:8000/admin/profil' },
  { name: 'admin_04_dosen.png', url: 'http://127.0.0.1:8000/admin/dosen' },
  { name: 'admin_05_fasilitas.png', url: 'http://127.0.0.1:8000/admin/fasilitas' },
  { name: 'admin_06_posts.png', url: 'http://127.0.0.1:8000/admin/posts' },
  { name: 'admin_07_kurikulum.png', url: 'http://127.0.0.1:8000/admin/kurikulum' },
  { name: 'admin_08_kalender.png', url: 'http://127.0.0.1:8000/admin/kalender' },
  { name: 'admin_09_album_media.png', url: 'http://127.0.0.1:8000/admin/album-media' },
  { name: 'admin_10_faq.png', url: 'http://127.0.0.1:8000/admin/faq' },
  { name: 'admin_11_kemahasiswaan.png', url: 'http://127.0.0.1:8000/admin/kemahasiswaan' },
  { name: 'admin_12_alumni.png', url: 'http://127.0.0.1:8000/admin/alumni' },
  { name: 'admin_13_messages.png', url: 'http://127.0.0.1:8000/admin/messages' },
  { name: 'admin_14_settings.png', url: 'http://127.0.0.1:8000/admin/settings' },
  { name: 'admin_15_navigasi.png', url: 'http://127.0.0.1:8000/admin/navigations' },
];

function sleep(ms) {
  return new Promise(resolve => setTimeout(resolve, ms));
}

function fetchJson(url, opts) {
  return new Promise((resolve, reject) => {
    const options = new URL(url);
    const req = http.request({
      hostname: options.hostname,
      port: options.port,
      path: options.pathname + options.search,
      method: (opts && opts.method) || 'GET',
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
  console.log("Launching Chrome with fresh profile for admin session...");
  const chromeProcess = spawn(CHROME_PATH, [
    "--remote-debugging-port=9223",
    `--user-data-dir=${USER_DATA_DIR}`,
    "--headless=new",
    "--disable-gpu",
    "--no-first-run",
    "--window-size=1280,900",
    "about:blank"
  ]);

  // Wait for CDP to be ready
  let cdpUrl = null;
  for (let i = 0; i < 30; i++) {
    await sleep(400);
    try {
      const tabs = await fetchJson("http://127.0.0.1:9223/json/new?http://127.0.0.1:8000/login", { method: 'GET' });
      if (tabs && tabs.webSocketDebuggerUrl) {
        cdpUrl = tabs.webSocketDebuggerUrl;
        break;
      }
    } catch (e) {}
    // Also try /json
    try {
      const list = await fetchJson("http://127.0.0.1:9223/json");
      if (Array.isArray(list) && list.length > 0 && list[0].webSocketDebuggerUrl) {
        cdpUrl = list[0].webSocketDebuggerUrl;
        break;
      }
    } catch (e) {}
  }

  if (!cdpUrl) {
    console.error("Could not connect to Chrome CDP");
    chromeProcess.kill();
    process.exit(1);
  }

  console.log("CDP connected:", cdpUrl);
  const ws = new WebSocket(cdpUrl);
  let msgId = 1;
  const pending = new Map();
  const events = [];

  ws.onmessage = (event) => {
    try {
      const msg = JSON.parse(event.data);
      if (msg.id && pending.has(msg.id)) {
        const { resolve, reject } = pending.get(msg.id);
        pending.delete(msg.id);
        if (msg.error) reject(new Error(JSON.stringify(msg.error)));
        else resolve(msg.result);
      } else if (msg.method) {
        events.push(msg);
      }
    } catch (err) {}
  };

  await new Promise((resolve) => { ws.onopen = resolve; });
  console.log("WebSocket open");

  function send(method, params = {}) {
    return new Promise((resolve, reject) => {
      const id = msgId++;
      pending.set(id, { resolve, reject });
      ws.send(JSON.stringify({ id, method, params }));
    });
  }

  await send('Page.enable');
  await send('Network.enable');
  await send('Emulation.setDeviceMetricsOverride', {
    width: 1280, height: 900, deviceScaleFactor: 1, mobile: false
  });

  async function waitForNavigation(timeoutMs = 5000) {
    return new Promise((resolve) => {
      const start = Date.now();
      const check = setInterval(() => {
        const loaded = events.find(e => e.method === 'Page.loadEventFired');
        if (loaded || (Date.now() - start) > timeoutMs) {
          // Clear events
          events.length = 0;
          clearInterval(check);
          resolve();
        }
      }, 100);
    });
  }

  async function takeFullPageScreenshot(outputPath) {
    await sleep(800);
    let height = 900;
    try {
      const metrics = await send('Page.getLayoutMetrics');
      const h = metrics.cssContentSize?.height || metrics.contentSize?.height || 900;
      height = Math.min(Math.round(h), 3000);
    } catch (e) {}

    await send('Emulation.setDeviceMetricsOverride', {
      width: 1280, height: Math.max(height, 900), deviceScaleFactor: 1, mobile: false
    });
    await sleep(300);

    const result = await send('Page.captureScreenshot', {
      format: 'png', captureBeyondViewport: true
    });
    fs.writeFileSync(outputPath, Buffer.from(result.data, 'base64'));
    const sizeKB = Math.round(result.data.length * 0.75 / 1024);
    console.log(`  Saved: ${path.basename(outputPath)} (${sizeKB} KB)`);

    await send('Emulation.setDeviceMetricsOverride', {
      width: 1280, height: 900, deviceScaleFactor: 1, mobile: false
    });
  }

  // --- STEP 1: Navigate to login page ---
  console.log("\nNavigating to login page...");
  events.length = 0;
  await send('Page.navigate', { url: 'http://127.0.0.1:8000/login' });
  await waitForNavigation(5000);
  await sleep(1000);

  // Check current URL
  let frameUrl = '';
  try {
    const r = await send('Runtime.evaluate', { expression: 'window.location.href', returnByValue: true });
    frameUrl = r.result.value;
  } catch (e) {}
  console.log("Current URL:", frameUrl);

  // --- STEP 2: Get CSRF token from meta tag or form input ---
  let csrfToken = '';
  try {
    const r = await send('Runtime.evaluate', {
      expression: `document.querySelector('input[name="_token"]') ? document.querySelector('input[name="_token"]').value : ''`,
      returnByValue: true
    });
    csrfToken = r.result.value;
  } catch (e) {}
  console.log("CSRF Token:", csrfToken ? csrfToken.substring(0, 20) + "..." : "NOT FOUND");

  // --- STEP 3: Fill and submit the login form ---
  console.log("Filling login form...");
  try {
    // Click email field, type email
    await send('Runtime.evaluate', {
      expression: `
        const email = document.querySelector('#email, input[name="email"]');
        const pass = document.querySelector('#password, input[name="password"]');
        if (email) { email.value = 'yulihana@unidha.ac.id'; email.dispatchEvent(new Event('input')); }
        if (pass) { pass.value = 'Admin2026!'; pass.dispatchEvent(new Event('input')); }
        "filled";
      `,
      returnByValue: true
    });
    console.log("Form filled. Submitting...");

    events.length = 0;
    await send('Runtime.evaluate', {
      expression: `document.querySelector('form').submit(); "submitted";`,
      returnByValue: true
    });
    // Wait for navigation after submit
    await waitForNavigation(6000);
    await sleep(1500);
  } catch (e) {
    console.error("Login error:", e.message);
  }

  // Check URL after login
  try {
    const r = await send('Runtime.evaluate', { expression: 'window.location.href', returnByValue: true });
    frameUrl = r.result.value;
    console.log("URL after login attempt:", frameUrl);
  } catch (e) {}

  // Check if still on login page
  if (frameUrl.includes('/login')) {
    console.log("Still on login page! Checking page title / errors...");
    try {
      const r = await send('Runtime.evaluate', {
        expression: `document.querySelector('.error-box, .alert')?.textContent?.trim() || document.title`,
        returnByValue: true
      });
      console.log("Page info:", r.result.value);
    } catch (e) {}

    // Try the alternative: post via fetch with CSRF
    console.log("Trying fetch POST login...");
    events.length = 0;
    try {
      const loginResult = await send('Runtime.evaluate', {
        expression: `
          (async () => {
            const tokenEl = document.querySelector('input[name="_token"]');
            const token = tokenEl ? tokenEl.value : '';
            const form = new FormData();
            form.append('_token', token);
            form.append('email', 'yulihana@unidha.ac.id');
            form.append('password', 'Admin2026!');
            const r = await fetch('http://127.0.0.1:8000/login', {
              method: 'POST',
              body: form,
              credentials: 'include',
              redirect: 'follow'
            });
            return r.url + ' status=' + r.status;
          })()
        `,
        awaitPromise: true,
        returnByValue: true
      });
      console.log("Fetch result:", loginResult.result.value);
    } catch (e) {
      console.error("Fetch login err:", e.message);
    }

    // Navigate to dashboard now
    events.length = 0;
    await send('Page.navigate', { url: 'http://127.0.0.1:8000/admin/dashboard' });
    await waitForNavigation(5000);
    await sleep(1000);

    try {
      const r = await send('Runtime.evaluate', { expression: 'window.location.href', returnByValue: true });
      console.log("After fetch-login nav:", r.result.value);
    } catch (e) {}
  }

  // Final URL check
  try {
    const r = await send('Runtime.evaluate', { expression: 'window.location.href', returnByValue: true });
    frameUrl = r.result.value;
    console.log("Final URL:", frameUrl);
  } catch (e) {}

  if (frameUrl.includes('/login')) {
    console.error("LOGIN FAILED - cannot take admin screenshots");
    ws.close();
    chromeProcess.kill();
    process.exit(1);
  }

  console.log("Login successful! Taking admin screenshots...\n");

  for (const page of ADMIN_PAGES) {
    try {
      events.length = 0;
      console.log(`Navigating to ${page.url}...`);
      await send('Page.navigate', { url: page.url });
      await waitForNavigation(5000);

      const r = await send('Runtime.evaluate', { expression: 'window.location.href', returnByValue: true });
      const curUrl = r.result.value;
      if (curUrl.includes('/login')) {
        console.log(`  Redirected to login for ${page.name} - skipping`);
        continue;
      }

      const outPath = path.join(SCREENSHOT_DIR, page.name);
      await takeFullPageScreenshot(outPath);
    } catch (err) {
      console.error(`  Error on ${page.name}:`, err.message);
    }
  }

  console.log("\nAll admin screenshots done!");
  ws.close();
  chromeProcess.kill();
  process.exit(0);
}

main().catch(err => {
  console.error("Fatal:", err);
  process.exit(1);
});
