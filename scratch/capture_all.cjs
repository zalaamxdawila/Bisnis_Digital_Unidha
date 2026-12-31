const fs = require('fs');
const path = require('path');
const { spawn } = require('child_process');

const CHROME_PATH = "C:\\Users\\THINKPAD 13\\AppData\\Local\\Google\\Chrome\\Application\\chrome.exe";
const USER_DATA_DIR = path.join(process.env.TEMP, "chrome_doc_profile_" + Date.now());
const SCREENSHOT_DIR = path.resolve(__dirname, '..', 'docs', 'screenshots');

if (!fs.existsSync(SCREENSHOT_DIR)) {
  fs.mkdirSync(SCREENSHOT_DIR, { recursive: true });
}

const PUBLIC_PAGES = [
  { name: '01_home.png', url: 'http://127.0.0.1:8000/' },
  { name: '02_profil.png', url: 'http://127.0.0.1:8000/profil' },
  { name: '03_visi_misi.png', url: 'http://127.0.0.1:8000/profil/visi-misi' },
  { name: '04_struktur.png', url: 'http://127.0.0.1:8000/profil/struktur' },
  { name: '05_kurikulum.png', url: 'http://127.0.0.1:8000/akademik/kurikulum' },
  { name: '06_kalender.png', url: 'http://127.0.0.1:8000/akademik/kalender' },
  { name: '07_dosen.png', url: 'http://127.0.0.1:8000/dosen' },
  { name: '08_fasilitas.png', url: 'http://127.0.0.1:8000/fasilitas' },
  { name: '09_berita.png', url: 'http://127.0.0.1:8000/berita' },
  { name: '10_pengumuman.png', url: 'http://127.0.0.1:8000/pengumuman' },
  { name: '11_agenda.png', url: 'http://127.0.0.1:8000/agenda' },
  { name: '12_media_prodi.png', url: 'http://127.0.0.1:8000/media-prodi' },
  { name: '13_faq.png', url: 'http://127.0.0.1:8000/faq' },
  { name: '14_kemahasiswaan.png', url: 'http://127.0.0.1:8000/kemahasiswaan' },
  { name: '15_alumni.png', url: 'http://127.0.0.1:8000/alumni' },
  { name: '16_kontak.png', url: 'http://127.0.0.1:8000/kontak' },
];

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

async function main() {
  console.log("Launching headless Chrome...");
  const chromeProcess = spawn(CHROME_PATH, [
    "--remote-debugging-port=9222",
    `--user-data-dir=${USER_DATA_DIR}`,
    "--headless=new",
    "--disable-gpu",
    "--no-first-run",
    "--window-size=1280,900",
    "about:blank"
  ]);

  let cdpUrl = null;
  for (let i = 0; i < 20; i++) {
    await sleep(500);
    try {
      const res = await fetch("http://127.0.0.1:9222/json/new", { method: 'PUT' });
      const data = await res.json();
      cdpUrl = data.webSocketDebuggerUrl;
      if (cdpUrl) break;
    } catch (e) {
      // waiting
    }
  }

  if (!cdpUrl) {
    console.error("Could not obtain CDP WebSocketDebuggerUrl");
    chromeProcess.kill();
    process.exit(1);
  }

  console.log("Connected to CDP:", cdpUrl);
  const ws = new WebSocket(cdpUrl);

  let msgId = 1;
  const pending = new Map();

  ws.onmessage = (event) => {
    try {
      const msg = JSON.parse(event.data);
      if (msg.id && pending.has(msg.id)) {
        const { resolve, reject } = pending.get(msg.id);
        pending.delete(msg.id);
        if (msg.error) reject(msg.error);
        else resolve(msg.result);
      }
    } catch (err) {
      console.error("WS error parse:", err);
    }
  };

  await new Promise((resolve) => {
    ws.onopen = resolve;
  });

  function send(method, params = {}) {
    return new Promise((resolve, reject) => {
      const id = msgId++;
      pending.set(id, { resolve, reject });
      ws.send(JSON.stringify({ id, method, params }));
    });
  }

  await send('Page.enable');
  await send('Emulation.setDeviceMetricsOverride', {
    width: 1280,
    height: 900,
    deviceScaleFactor: 1,
    mobile: false
  });

  async function takeScreenshot(outputPath) {
    let height = 900;
    try {
      const metrics = await send('Page.getLayoutMetrics');
      const contentH = metrics.contentSize?.height || metrics.cssContentSize?.height || 900;
      height = Math.min(Math.max(contentH, 900), 2800);
    } catch (e) {}

    await send('Emulation.setDeviceMetricsOverride', {
      width: 1280,
      height: Math.round(height),
      deviceScaleFactor: 1,
      mobile: false
    });
    await sleep(200);

    const result = await send('Page.captureScreenshot', {
      format: 'png',
      captureBeyondViewport: true
    });

    fs.writeFileSync(outputPath, Buffer.from(result.data, 'base64'));
    console.log(`Saved screenshot: ${path.basename(outputPath)} (${Math.round(result.data.length * 0.75 / 1024)} KB)`);

    // Reset back
    await send('Emulation.setDeviceMetricsOverride', {
      width: 1280,
      height: 900,
      deviceScaleFactor: 1,
      mobile: false
    });
  }

  // 1. PUBLIC PAGES
  console.log("\n=== Taking Screenshots of PUBLIC Pages ===");
  for (const page of PUBLIC_PAGES) {
    try {
      console.log(`Navigating to ${page.url}...`);
      await send('Page.navigate', { url: page.url });
      await sleep(1500);
      const outPath = path.join(SCREENSHOT_DIR, page.name);
      await takeScreenshot(outPath);
    } catch (err) {
      console.error(`Error capturing ${page.name}:`, err.message || err);
    }
  }

  // 2. LOGIN PAGE
  console.log("\n=== Capturing Login Page ===");
  try {
    const loginUrl = 'http://127.0.0.1:8000/login';
    await send('Page.navigate', { url: loginUrl });
    await sleep(1500);
    const loginOut = path.join(SCREENSHOT_DIR, 'admin_00_login.png');
    await takeScreenshot(loginOut);

    console.log("Performing Admin Login...");
    await send('Runtime.evaluate', {
      expression: `
        document.querySelector('#email').value = 'admin@unidha.ac.id';
        document.querySelector('#password').value = 'PasswordAman123!';
        document.querySelector('form').submit();
      `
    });
    await sleep(2500);
  } catch (err) {
    console.error("Error during login capture:", err.message || err);
  }

  // 3. ADMIN PAGES
  console.log("\n=== Taking Screenshots of ADMIN Pages ===");
  for (const page of ADMIN_PAGES) {
    try {
      console.log(`Navigating to ${page.url}...`);
      await send('Page.navigate', { url: page.url });
      await sleep(1500);
      const outPath = path.join(SCREENSHOT_DIR, page.name);
      await takeScreenshot(outPath);
    } catch (err) {
      console.error(`Error capturing ${page.name}:`, err.message || err);
    }
  }

  console.log("\nAll screenshots completed successfully!");
  ws.close();
  chromeProcess.kill();
  process.exit(0);
}

main().catch(err => {
  console.error("Fatal error:", err);
  process.exit(1);
});
