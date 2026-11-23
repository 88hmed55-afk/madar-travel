/**
 * MADAR card-layout diagnostics.
 * Usage: node scripts/card-layout-audit.mjs [before|after]
 * Captures measurements and real screenshots for the split information cards.
 */
import { createRequire } from 'node:module';
import fs from 'node:fs';
import path from 'node:path';

const require = createRequire(import.meta.url);
const puppeteer = require('puppeteer-core');

const ROOT = path.resolve(import.meta.dirname, '..');
const PHASE = process.argv[2] || 'audit';
const BASE = process.env.MADAR_BASE_URL || 'http://127.0.0.1:8000';
const CHROME = process.env.CHROME_PATH || 'C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe';
const OUT = path.join(ROOT, 'docs', 'qa-screenshots', 'cards', PHASE);
fs.mkdirSync(OUT, { recursive: true });

const VIEWPORTS = [
  { w: 1440, h: 900 },
  { w: 1024, h: 768 },
  { w: 768, h: 1024 },
  { w: 390, h: 844 },
  { w: 360, h: 800 },
];

const probe = () => {
  const rect = (el) => {
    if (!el) return null;
    const r = el.getBoundingClientRect();
    const s = getComputedStyle(el);
    return {
      x: Math.round(r.x), y: Math.round(r.y),
      w: Math.round(r.width), h: Math.round(r.height),
      top: Math.round(r.top), bottom: Math.round(r.bottom),
      display: s.display, position: s.position,
      minHeight: s.minHeight, justifyContent: s.justifyContent,
      padding: s.padding, overflow: s.overflow,
    };
  };
  const card = document.querySelector('#exceptional-stays .stay-card--feature');
  const media = card?.querySelector('.stay-card__media') ?? null;
  const panel = card?.querySelector('.stay-card__panel') ?? null;
  const groups = panel ? [...panel.querySelectorAll(':scope > .stay-card__group')] : [];
  const features = groups.find((g) => g.querySelector('.stay-card__amenities')) ?? null;
  const price = groups.find((g) => g.querySelector('.stay-card__price')) ?? null;
  const header = document.querySelector('.site-header');
  const main = document.querySelector('#main-content');
  const fr = features?.getBoundingClientRect();
  const pr = price?.getBoundingClientRect();
  return {
    url: location.href,
    lang: document.documentElement.lang,
    dir: document.documentElement.dir,
    viewport: `${innerWidth}x${innerHeight}`,
    headerHeight: header ? Math.round(header.getBoundingClientRect().height) : null,
    headerPosition: header ? getComputedStyle(header).position : null,
    mainTop: main ? Math.round(main.getBoundingClientRect().top) : null,
    card: rect(card),
    media: rect(media),
    panel: rect(panel),
    groups: groups.length,
    features: rect(features),
    price: rect(price),
    gapFeaturesToPrice: fr && pr ? Math.round(pr.top - fr.bottom) : null,
    panelScrollHeight: panel ? panel.scrollHeight : null,
    panelClientHeight: panel ? panel.clientHeight : null,
    horizontalScroll: document.documentElement.scrollWidth > innerWidth + 1,
  };
};

(async () => {
  const browser = await puppeteer.launch({
    executablePath: CHROME,
    headless: true,
    args: ['--no-sandbox', '--disable-gpu', '--hide-scrollbars'],
  });
  const results = [];
  for (const locale of ['ar', 'en']) {
    for (const vp of VIEWPORTS) {
      const page = await browser.newPage();
      await page.setViewport({ width: vp.w, height: vp.h, deviceScaleFactor: 1 });
      const errors = [];
      page.on('pageerror', (e) => errors.push(String(e.message || e)));
      try {
        await page.goto(`${BASE}/${locale}`, { waitUntil: 'networkidle2', timeout: 40000 });
        await page.evaluate(() => document.fonts.ready);
        const metrics = await page.evaluate(probe);
        results.push({ locale, ...metrics, errors });
        const name = `lead-stay-${locale}-${vp.w}x${vp.h}`;
        await page.screenshot({ path: path.join(OUT, `${name}-viewport.png`) });
        const card = await page.$('#exceptional-stays .stay-card--feature');
        if (card) await card.screenshot({ path: path.join(OUT, `${name}-card.png`) });
      } catch (e) {
        results.push({ locale, viewport: `${vp.w}x${vp.h}`, error: String(e.message || e) });
      }
      await page.close();
    }
  }
  await browser.close();
  const summary = {
    phase: PHASE,
    generatedAt: new Date().toISOString(),
    cases: results.length,
    maxGap: Math.max(...results.map((r) => r.gapFeaturesToPrice ?? 0)),
    horizontalScroll: results.filter((r) => r.horizontalScroll).length,
    errors: results.filter((r) => r.errors?.length).length,
  };
  fs.writeFileSync(path.join(OUT, 'report.json'), JSON.stringify({ summary, results }, null, 2));
  console.log(JSON.stringify(summary, null, 2));
  for (const r of results) {
    console.log(`${r.locale}/${r.viewport} card=${r.card?.h} media=${r.media?.h} panel=${r.panel?.h} gap=${r.gapFeaturesToPrice} justify=${r.panel?.justifyContent}`);
  }
})().catch((e) => { console.error('FATAL', e); process.exit(1); });
