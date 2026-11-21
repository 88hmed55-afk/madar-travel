import puppeteer from 'puppeteer-core';
import fs from 'fs';
import path from 'path';

const EDGE_PATH = 'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe';
const BASE_URL = 'http://127.0.0.1:8000';
const OUTPUT_DIR = path.resolve('docs/qa-screenshots');

if (!fs.existsSync(OUTPUT_DIR)) {
  fs.mkdirSync(OUTPUT_DIR, { recursive: true });
}

const VIEWPORTS = {
  '1440x900': { width: 1440, height: 900 },
  '1366x768': { width: 1366, height: 768 },
  '768x1024': { width: 768, height: 1024 },
  '390x844': { width: 390, height: 844, isMobile: true, hasTouch: true }
};

const PAGES_TO_TEST = [
  // Homepage viewports (all 4 viewports)
  { name: 'home-ar', path: '/', viewports: ['1440x900', '1366x768', '768x1024', '390x844'] },
  { name: 'home-en', path: '/en', viewports: ['1440x900', '1366x768', '768x1024', '390x844'] },
  
  // Key public and booking pages (Desktop & Mobile)
  { name: 'destinations-index', path: '/destinations', viewports: ['1440x900', '390x844'] },
  { name: 'destination-detail', path: '/destinations/sanaa-old-city', viewports: ['1440x900', '390x844'] },
  { name: 'packages-index', path: '/packages', viewports: ['1440x900', '390x844'] },
  { name: 'package-detail', path: '/packages/demo-sanaa-old-city-tour-1-ar', viewports: ['1440x900', '390x844'] },
  { name: 'hotels-search', path: '/hotels', viewports: ['1440x900', '390x844'] },
  { name: 'hotel-detail', path: '/hotels/offers/1', viewports: ['1440x900', '390x844'] },
  { name: 'flights-search', path: '/flights', viewports: ['1440x900', '390x844'] },
  { name: 'booking-wizard', path: '/booking', viewports: ['1440x900', '390x844'] },
  { name: 'contact', path: '/contact', viewports: ['1440x900', '390x844'] },
  { name: 'faq', path: '/faq', viewports: ['1440x900', '390x844'] },
  { name: 'offers-index', path: '/offers', viewports: ['1440x900', '390x844'] },
  { name: 'blog-index', path: '/blog', viewports: ['1440x900', '390x844'] },
  { name: 'services-index', path: '/services', viewports: ['1440x900', '390x844'] },
  { name: 'track', path: '/track', viewports: ['1440x900', '390x844'] },
  { name: 'login', path: '/login', viewports: ['1440x900', '390x844'] },
  { name: 'register', path: '/register', viewports: ['1440x900', '390x844'] },
  { name: 'admin-unauth', path: '/admin', viewports: ['1440x900', '390x844'] },
  { name: 'not-found', path: '/page-that-does-not-exist', viewports: ['1440x900', '390x844'] },
];

async function run() {
  console.log('Launching Edge browser...');
  const browser = await puppeteer.launch({
    executablePath: EDGE_PATH,
    headless: true,
    args: ['--no-sandbox', '--disable-setuid-sandbox']
  });

  const page = await browser.newPage();

  for (const item of PAGES_TO_TEST) {
    for (const vpKey of item.viewports) {
      const vp = VIEWPORTS[vpKey];
      await page.setViewport(vp);
      const url = `${BASE_URL}${item.path}`;
      const outFile = path.join(OUTPUT_DIR, `${item.name}-${vpKey}.png`);
      
      console.log(`Navigating to ${url} [${vpKey}]...`);
      try {
        await page.goto(url, { waitUntil: 'networkidle0', timeout: 15000 });
        // Small wait for font rendering and subtle transitions
        await new Promise(r => setTimeout(r, 600));
        await page.screenshot({ path: outFile, fullPage: false });
        console.log(`  ✓ Saved ${item.name}-${vpKey}.png`);

        // If this is homepage desktop, also capture light theme and 3D globe section
        if ((item.name === 'home-ar' || item.name === 'home-en') && vpKey === '1440x900') {
          // 3D Globe section screenshot
          await page.evaluate(() => {
            const el = document.getElementById('planetary-atelier');
            if (el) el.scrollIntoView({ behavior: 'instant', block: 'center' });
          });
          await new Promise(r => setTimeout(r, 1200));
          const globeFile = path.join(OUTPUT_DIR, `${item.name}-3d-globe-${vpKey}.png`);
          await page.screenshot({ path: globeFile, fullPage: false });
          console.log(`  ✓ Saved 3D globe: ${item.name}-3d-globe-${vpKey}.png`);

          // Scroll back to top
          await page.evaluate(() => window.scrollTo(0, 0));

          // Switch to Light Theme
          await page.evaluate(() => {
            document.documentElement.dataset.theme = 'light';
            document.documentElement.classList.remove('dark');
            localStorage.setItem('madar-theme', 'light');
          });
          await new Promise(r => setTimeout(r, 500));
          const lightFile = path.join(OUTPUT_DIR, `${item.name}-light-${vpKey}.png`);
          await page.screenshot({ path: lightFile, fullPage: false });
          console.log(`  ✓ Saved light mode: ${item.name}-light-${vpKey}.png`);

          // Restore dark mode
          await page.evaluate(() => {
            document.documentElement.dataset.theme = 'dark';
            document.documentElement.classList.add('dark');
            localStorage.setItem('madar-theme', 'dark');
          });
        }
      } catch (err) {
        console.error(`  ✗ Error on ${url} [${vpKey}]:`, err.message);
      }
    }
  }

  await browser.close();
  console.log('Visual QA screenshots capture complete!');
}

run().catch(err => {
  console.error('Fatal error:', err);
  process.exit(1);
});
