/**
 * MADAR card-layout acceptance checks.
 * Verifies data honesty, image fill, group spacing, clipping, header offsets
 * and sticky offsets across locales, viewports and themes.
 * Usage: node scripts/card-layout-verify.mjs
 */
import { createRequire } from 'node:module';
import path from 'node:path';

const require = createRequire(import.meta.url);
const puppeteer = require('puppeteer-core');

const ROOT = path.resolve(import.meta.dirname, '..');
const BASE = process.env.MADAR_BASE_URL || 'http://127.0.0.1:8000';
const CHROME = process.env.CHROME_PATH || 'C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe';
const VIEWPORTS = [
  { w: 1440, h: 900 },
  { w: 1024, h: 768 },
  { w: 768, h: 1024 },
  { w: 390, h: 844 },
  { w: 360, h: 800 },
];

const inspect = () => {
  const cs = (el, prop) => getComputedStyle(el).getPropertyValue(prop).trim();
  const rect = (el) => {
    const r = el.getBoundingClientRect();
    return { w: Math.round(r.width), h: Math.round(r.height), top: Math.round(r.top), bottom: Math.round(r.bottom) };
  };
  const failures = [];
  const card = document.querySelector('#exceptional-stays .stay-card--feature');
  const header = document.querySelector('.site-header');
  const headerH = Math.round(header.getBoundingClientRect().height);

  if (!card) {
    failures.push('feature stay card missing');
    return { failures, headerH };
  }

  const media = card.querySelector('.stay-card__media');
  const image = card.querySelector('.stay-card__image');
  const panel = card.querySelector('.stay-card__panel');
  const groups = [...panel.querySelectorAll(':scope > .stay-card__group')];
  const amenityGroup = groups.find((g) => g.querySelector('.stay-card__amenities'));
  const priceGroup = groups.find((g) => g.querySelector('.stay-card__price'));
  const cardText = card.textContent.replace(/\s+/g, ' ');

  if (cs(panel, 'justify-content') === 'space-between') failures.push('panel still uses space-between');
  if (cs(media, 'min-height') === '380px') failures.push('media still has min-height 380px');
  if (groups.length < 5) failures.push(`expected 5 logical groups, found ${groups.length}`);

  if (amenityGroup && priceGroup) {
    const gap = priceGroup.getBoundingClientRect().top - amenityGroup.getBoundingClientRect().bottom;
    if (gap > 32) failures.push(`amenities-to-price gap ${Math.round(gap)}px`);
  }

  const mr = media.getBoundingClientRect();
  const ir = image.getBoundingClientRect();
  if (Math.abs(mr.width - ir.width) > 2 || Math.abs(mr.height - ir.height) > 2) {
    failures.push('image does not fill media column');
  }
  if (cs(image, 'object-fit') !== 'cover') failures.push('image object-fit is not cover');

  for (const marker of ['PREMIER 5-STAR', 'LUXURY RATING', 'Taxes and privileges included', '🍳', '💎', '🛎️']) {
    if (cardText.includes(marker)) failures.push(`fabricated marker present: ${marker}`);
  }
  if (!cardText.includes('Illustrative') && !cardText.includes('نموذجية')) {
    failures.push('sample-rate note missing');
  }
  if (!card.querySelector('.stay-card__actions a.btn-primary')) failures.push('primary action missing');

  for (const el of panel.querySelectorAll('.stay-card__title, .stay-card__description, .stay-card__amenity, .stay-card__note')) {
    if (el.classList.contains('line-clamp-2')) continue;
    if (el.scrollWidth > el.clientWidth + 2) failures.push(`horizontal clip: ${el.className}`);
    if (el.scrollHeight > el.clientHeight + 2) failures.push(`vertical clip: ${el.className}`);
  }

  const probe = document.createElement('div');
  probe.className = 'sticky-below-header';
  document.body.appendChild(probe);
  const stickyTop = parseInt(cs(probe, 'top'), 10);
  probe.remove();
  const expectedSticky = Math.round(headerH + 24);
  if (Math.abs(stickyTop - expectedSticky) > 2) {
    failures.push(`sticky offset ${stickyTop}px != header+24 (${expectedSticky}px)`);
  }

  return {
    failures,
    headerH,
    headerPosition: cs(header, 'position'),
    headerZ: cs(header, 'z-index'),
    card: rect(card),
    media: rect(media),
    panel: rect(panel),
    panelJustify: cs(panel, 'justify-content'),
    imageFit: cs(image, 'object-fit'),
    stickyTop,
    horizontalScroll: document.documentElement.scrollWidth > innerWidth + 1,
  };
};

const inspectGrid = () => {
  const failures = [];
  const cards = [...document.querySelectorAll('.stay-card--grid')];
  if (cards.length === 0) failures.push('no compact stay cards rendered');

  for (const card of cards) {
    const text = card.textContent.replace(/\s+/g, ' ');
    for (const marker of ['5.0', 'LUXURY', 'Taxes included', '🍳', '💎']) {
      if (text.includes(marker)) failures.push(`fabricated marker: ${marker}`);
    }
    if (!card.querySelector('.stay-card__actions a.btn-primary')) failures.push('grid action missing');
    const media = card.querySelector('.stay-card__media');
    const image = card.querySelector('.stay-card__image');
    if (media && image) {
      const mr = media.getBoundingClientRect();
      const ir = image.getBoundingClientRect();
      if (Math.abs(mr.width - ir.width) > 2 || Math.abs(mr.height - ir.height) > 2) failures.push('grid image does not fill media');
    }
  }

  return { failures, cards: cards.length, horizontalScroll: document.documentElement.scrollWidth > innerWidth + 1 };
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
      for (const theme of ['light', 'dark']) {
        const page = await browser.newPage();
        await page.setViewport({ width: vp.w, height: vp.h, deviceScaleFactor: 1 });
        try {
          await page.goto(`${BASE}/${locale}#exceptional-stays`, { waitUntil: 'networkidle2', timeout: 40000 });
          await page.evaluate(() => document.fonts.ready);
          await page.evaluate((t) => { document.documentElement.dataset.theme = t; }, theme);
          // Re-apply the hash after theme/font reflow so the anchor offset is measured on the settled layout.
          await page.evaluate(() => new Promise((resolve) => {
            location.hash = '';
            requestAnimationFrame(() => {
              location.hash = '#exceptional-stays';
              requestAnimationFrame(() => resolve());
            });
          }));
          const data = await page.evaluate(inspect);
          const anchorTop = await page.evaluate(() => Math.round(document.querySelector('#exceptional-stays').getBoundingClientRect().top));
          if (anchorTop < data.headerH - 1) data.failures.push(`anchor under header (top ${anchorTop}, header ${data.headerH})`);
          results.push({ locale, viewport: `${vp.w}x${vp.h}`, theme, anchorTop, ...data });
        } catch (e) {
          results.push({ locale, viewport: `${vp.w}x${vp.h}`, theme, failures: [`error: ${e.message}`] });
        }
        await page.close();
      }
    }
  }

  for (const locale of ['ar', 'en']) {
    for (const vp of VIEWPORTS) {
      const page = await browser.newPage();
      await page.setViewport({ width: vp.w, height: vp.h, deviceScaleFactor: 1 });
      try {
        await page.goto(`${BASE}/${locale}/hotels`, { waitUntil: 'networkidle2', timeout: 40000 });
        await page.evaluate(() => document.fonts.ready);
        const data = await page.evaluate(inspectGrid);
        results.push({ locale, viewport: `${vp.w}x${vp.h}`, theme: 'light', surface: 'hotels', ...data });
      } catch (e) {
        results.push({ locale, viewport: `${vp.w}x${vp.h}`, theme: 'light', surface: 'hotels', failures: [`error: ${e.message}`] });
      }
      await page.close();
    }
  }

  await browser.close();

  const failed = results.filter((r) => r.failures.length || r.horizontalScroll);
  const summary = {
    cases: results.length,
    failedCases: failed.length,
    totalFailures: failed.reduce((n, r) => n + r.failures.length + (r.horizontalScroll ? 1 : 0), 0),
  };
  console.log(JSON.stringify(summary, null, 2));
  for (const r of failed) console.log(`${r.locale}/${r.viewport}/${r.theme}: ${r.failures.join(' | ')}${r.horizontalScroll ? ' | horizontal scroll' : ''}`);
  if (failed.length) process.exitCode = 1;
})().catch((e) => { console.error('FATAL', e); process.exit(1); });
