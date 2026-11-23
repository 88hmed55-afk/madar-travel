/** Diagnostic: find content-led card containers with unusually large internal gaps. */
import { createRequire } from 'node:module';
import path from 'node:path';

const require = createRequire(import.meta.url);
const puppeteer = require('puppeteer-core');
const BASE = process.env.MADAR_BASE_URL || 'http://127.0.0.1:8000';
const CHROME = process.env.CHROME_PATH || 'C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe';
const PAGES = [
  '/', '/hotels', '/packages', '/destinations', '/offers', '/services', '/blog',
  '/destinations/sanaa-old-city', '/packages/demo-sanaa-old-city-tour-1-en',
  '/hotels/offers/1', '/contact',
];
const SIZE = { width: 1440, height: 900 };

const scan = () => {
  const out = [];
  for (const el of document.querySelectorAll('body *')) {
    const s = getComputedStyle(el);
    if (s.display !== 'flex' || s.flexDirection !== 'column') continue;
    const r = el.getBoundingClientRect();
    if (r.height < 220 || r.width < 240) continue;
    const kids = [...el.children].filter((k) => getComputedStyle(k).display !== 'none');
    if (kids.length < 2) continue;
    const top = Math.round(r.top + parseFloat(s.paddingTop || '0'));
    const bottom = Math.round(r.bottom - parseFloat(s.paddingBottom || '0'));
    let maxGap = 0;
    for (let i = 1; i < kids.length; i += 1) {
      maxGap = Math.max(maxGap, Math.round(kids[i].getBoundingClientRect().top - kids[i - 1].getBoundingClientRect().bottom));
    }
    const tailGap = Math.max(0, Math.round(bottom - kids[kids.length - 1].getBoundingClientRect().bottom));
    const gap = Math.max(maxGap, tailGap);
    if (gap > 90) {
      out.push({
        tag: el.tagName.toLowerCase(),
        cls: String(el.className).slice(0, 110),
        h: Math.round(r.height),
        gap,
        justify: s.justifyContent,
      });
    }
  }
  return out.sort((a, b) => b.gap - a.gap).slice(0, 12);
};

(async () => {
  const browser = await puppeteer.launch({ executablePath: CHROME, headless: true, args: ['--no-sandbox', '--disable-gpu'] });
  for (const locale of ['ar', 'en']) {
    for (const pagePath of PAGES) {
      const page = await browser.newPage();
      await page.setViewport(SIZE);
      try {
        await page.goto(`${BASE}/${locale}${pagePath}`, { waitUntil: 'networkidle2', timeout: 40000 });
        const rows = await page.evaluate(scan);
        console.log(`${locale}${pagePath}: ${rows.length ? JSON.stringify(rows) : 'none'}`);
      } catch (e) {
        console.log(`${locale}${pagePath}: ERROR ${e.message}`);
      }
      await page.close();
    }
  }
  await browser.close();
})().catch((e) => { console.error(e); process.exit(1); });
