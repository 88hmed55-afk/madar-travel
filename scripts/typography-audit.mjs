/**
 * MADAR GLOBAL TYPOGRAPHY SYSTEM — automated layout diagnostics.
 *
 * Usage:
 *   node scripts/typography-audit.mjs before
 *   node scripts/typography-audit.mjs after
 *
 * Captures computed styles, overflow/clipping/overlap diagnostics, font-load
 * errors and real screenshots for every important page, locale, theme and
 * viewport. Results are written to docs/qa-screenshots/typography/.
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
const OUT = path.join(ROOT, 'docs', 'qa-screenshots', 'typography', PHASE);
fs.mkdirSync(OUT, { recursive: true });

const PAGES = [
  { key: 'home', path: '/', hero: true },
  { key: 'destinations', path: '/destinations' },
  { key: 'destination-detail', path: '/destinations/sanaa-old-city' },
  { key: 'packages', path: '/packages' },
  { key: 'package-detail', path: '/packages/demo-sanaa-old-city-tour-1-en' },
  { key: 'services', path: '/services' },
  { key: 'hotels-search', path: '/hotels' },
  { key: 'flights-search', path: '/flights' },
  { key: 'offers', path: '/offers' },
  { key: 'blog', path: '/blog' },
  { key: 'faq', path: '/faq' },
  { key: 'contact', path: '/contact' },
  { key: 'booking', path: '/booking' },
  { key: 'login', path: '/login' },
  { key: 'register', path: '/register' },
];

const VIEWPORTS = [
  { w: 1920, h: 1080 },
  { w: 1440, h: 900 },
  { w: 1366, h: 768 },
  { w: 1024, h: 768 },
  { w: 768, h: 1024 },
  { w: 430, h: 932 },
  { w: 390, h: 844 },
  { w: 375, h: 812 },
  { w: 360, h: 800 },
];

const SHOT_VIEWPORTS = new Set(['1920x1080', '1440x900', '1024x768', '768x1024', '390x844', '360x800']);

const probe = async () => {
  const cs = (el) => (el ? getComputedStyle(el) : null);
  const pick = (el) => {
    if (!el) return null;
    const s = cs(el);
    const r = el.getBoundingClientRect();
    return {
      tag: el.tagName.toLowerCase(),
      id: el.id || null,
      cls: (el.className && typeof el.className === 'string' ? el.className : '').slice(0, 180),
      text: (el.textContent || '').trim().replace(/\s+/g, ' ').slice(0, 100),
      fontSize: s.fontSize,
      lineHeight: s.lineHeight,
      fontFamily: s.fontFamily,
      fontWeight: s.fontWeight,
      letterSpacing: s.letterSpacing,
      textAlign: s.textAlign,
      direction: s.direction,
      whiteSpace: s.whiteSpace,
      overflow: s.overflow,
      width: Math.round(r.width),
      height: Math.round(r.height),
      scrollWidth: el.scrollWidth,
      clientWidth: el.clientWidth,
      scrollHeight: el.scrollHeight,
      clientHeight: el.clientHeight,
    };
  };

  const hero = document.querySelector('#home-hero-title');
  const subtitle = hero?.parentElement?.querySelector('p.mt-4');
  const headings = [...document.querySelectorAll('h1,h2,h3,h4')].slice(0, 12).map(pick);
  const buttons = [...document.querySelectorAll('.btn, .btn-primary, .btn-secondary, .btn-accent, button')]
    .filter((el) => el.offsetParent !== null && (el.textContent || '').trim())
    .slice(0, 14)
    .map(pick);
  const inputs = [...document.querySelectorAll('input:not([type=hidden]),select,textarea')]
    .filter((el) => el.offsetParent !== null)
    .slice(0, 10)
    .map(pick);
  const tableHeaders = [...document.querySelectorAll('th')].slice(0, 8).map(pick);

  const overflowing = [];
  const clipped = [];
  let intentionalTruncation = 0;
  const all = [...document.querySelectorAll('body *')];
  for (const el of all) {
    const s = cs(el);
    if (!s || s.display === 'none' || s.visibility === 'hidden') continue;
    if (el.classList.contains('sr-only') || el.closest('.sr-only')) continue;
    const r = el.getBoundingClientRect();
    if (!r.width || !r.height) continue;
    const hasText = [...el.childNodes].some((n) => n.nodeType === 3 && n.textContent.trim());
    if (!hasText) continue;
    // Cards and step labels intentionally use truncate / line-clamp. These
    // are not typography defects; count them separately for transparency.
    const intentional = s.textOverflow === 'ellipsis' ||
      (s.webkitLineClamp && s.webkitLineClamp !== 'none') ||
      /\btruncate\b|line-clamp-/.test(String(el.className || ''));
    if (intentional) { intentionalTruncation++; continue; }
    const canScrollX = ['auto', 'scroll'].includes(s.overflowX);
    const canScrollY = ['auto', 'scroll'].includes(s.overflowY);
    if (!canScrollX && el.scrollWidth > el.clientWidth + 2 && s.overflowX === 'hidden') {
      overflowing.push({ ...pick(el), issue: 'horizontal-clip' });
    }
    if (!canScrollY && el.scrollHeight > el.clientHeight + 2 && s.overflowY === 'hidden') {
      clipped.push({ ...pick(el), issue: 'vertical-clip' });
    }
  }

  // Bounding boxes escaping their nearest width-constrained ancestor.
  const escaping = [];
  for (const el of [...document.querySelectorAll('h1,h2,h3,h4,p,a.btn,button,label,th,td')]) {
    if (!el.offsetParent) continue;
    const r = el.getBoundingClientRect();
    if (!r.width) continue;
    let p = el.parentElement;
    while (p && p !== document.body) {
      const ps = cs(p);
      const pr = p.getBoundingClientRect();
      if (['hidden', 'clip', 'auto', 'scroll'].includes(ps.overflowX) && pr.width > 0) {
        if (r.right > pr.right + 2 || r.left < pr.left - 2) {
          escaping.push({ ...pick(el), issue: 'outside-overflow-ancestor', parent: (p.className || '').toString().slice(0, 90) });
        }
        break;
      }
      p = p.parentElement;
    }
  }

  const absoluteText = [...document.querySelectorAll('h1,h2,h3,h4,p,span,div')].filter((el) => {
    const s = cs(el);
    return s.position === 'absolute' && [...el.childNodes].some((n) => n.nodeType === 3 && n.textContent.trim());
  });
  const overlaps = [];
  for (let i = 0; i < absoluteText.length; i++) {
    for (let j = i + 1; j < absoluteText.length; j++) {
      const a = absoluteText[i].getBoundingClientRect();
      const b = absoluteText[j].getBoundingClientRect();
      const iw = Math.min(a.right, b.right) - Math.max(a.left, b.left);
      const ih = Math.min(a.bottom, b.bottom) - Math.max(a.top, b.top);
      if (iw > 4 && ih > 4) {
        overlaps.push({ a: pick(absoluteText[i]), b: pick(absoluteText[j]), area: Math.round(iw * ih) });
      }
    }
  }

  const fontChecks = {};
  for (const spec of [
    '700 64px "Alexandria"',
    '600 20px "Alexandria"',
    '400 16px "IBM Plex Sans Arabic"',
    '700 16px "IBM Plex Sans Arabic"',
    '400 40px "DM Serif Display"',
    '400 16px "Manrope"',
    '700 16px "Manrope"',
  ]) {
    try { await document.fonts.load(spec); } catch { /* reported by check below */ }
    fontChecks[spec] = document.fonts.check(spec);
  }

  return {
    url: location.href,
    lang: document.documentElement.lang,
    dir: document.documentElement.dir,
    theme: document.documentElement.dataset.theme,
    docScrollWidth: document.documentElement.scrollWidth,
    viewportWidth: innerWidth,
    horizontalScroll: document.documentElement.scrollWidth > innerWidth + 1,
    hero: pick(hero),
    heroSubtitle: pick(subtitle),
    headings,
    buttons,
    inputs,
    tableHeaders,
    overflowing: overflowing.slice(0, 25),
    clipped: clipped.slice(0, 25),
    intentionalTruncation,
    escaping: escaping.slice(0, 25),
    overlaps: overlaps.slice(0, 10),
    fontChecks,
    fontsLoaded: document.fonts.status,
    fonts: [...document.fonts].filter((f) => f.status === 'loaded').map((f) => `${f.family} ${f.weight}`).slice(0, 20),
  };
};

(async () => {
  const browser = await puppeteer.launch({
    executablePath: CHROME,
    headless: true,
    args: ['--no-sandbox', '--disable-gpu', '--hide-scrollbars', '--font-render-hinting=none'],
  });
  const results = [];
  const FULL_PAGES = new Set(['home', 'destinations', 'packages', 'contact', 'booking', 'login']);
  for (const locale of ['ar', 'en']) {
    for (const theme of ['light', 'dark']) {
      for (const vp of VIEWPORTS) {
        const vpKey = `${vp.w}x${vp.h}`;
        const matrix = theme === 'dark' && !['1440x900', '390x844'].includes(vpKey)
          ? []
          : (['1440x900', '390x844'].includes(vpKey) ? PAGES : PAGES.filter((p) => FULL_PAGES.has(p.key)));
        for (const pageDef of matrix) {
          const page = await browser.newPage();
          const errors = [];
          page.on('pageerror', (e) => errors.push(String(e.message || e)));
          page.on('response', (r) => {
            if (r.status() >= 400 && (r.url().includes('.woff') || r.url().includes('.css'))) {
              errors.push(`HTTP ${r.status()} ${r.url()}`);
            }
          });
          await page.setViewport({ width: vp.w, height: vp.h, deviceScaleFactor: 1 });
          try {
            await page.evaluateOnNewDocument((t) => { localStorage.setItem('madar-theme', t); }, theme);
            await page.goto(`${BASE}/${locale}${pageDef.path}`, { waitUntil: 'networkidle2', timeout: 40000 });
            await page.evaluate(() => document.fonts.ready);
            await new Promise((r) => setTimeout(r, 350));
            const metrics = await page.evaluate(probe);
            const detail = {
              locale, theme, viewport: vpKey, page: pageDef.key,
              ok: !metrics.horizontalScroll && metrics.overflowing.length === 0 &&
                  metrics.clipped.length === 0 && metrics.escaping.length === 0 &&
                  metrics.overlaps.length === 0 && errors.length === 0,
              errors: errors.slice(0, 5), ...metrics,
            };
            results.push(detail);
            if (SHOT_VIEWPORTS.has(vpKey) && (pageDef.key === 'home' || vpKey === '1440x900' || vpKey === '390x844')) {
              const name = `${pageDef.key}-${locale}-${theme}-${vpKey}.png`;
              await page.screenshot({ path: path.join(OUT, name), fullPage: false });
            }
          } catch (e) {
            results.push({ locale, theme, viewport: vpKey, page: pageDef.key, ok: false, error: String(e.message || e) });
          }
          await page.close();
        }
      }
    }
  }
  await browser.close();
  const bad = results.filter((r) => !r.ok);
  const summary = {
    phase: PHASE, generatedAt: new Date().toISOString(),
    total: results.length, failures: bad.length,
    horizontalScroll: results.filter((r) => r.horizontalScroll).length,
    clipped: results.filter((r) => r.clipped?.length).length,
    overflowing: results.filter((r) => r.overflowing?.length).length,
    overlaps: results.filter((r) => r.overlaps?.length).length,
    fontFailures: results.filter((r) => r.fontChecks && Object.values(r.fontChecks).some((v) => !v)).length,
    loadErrors: results.filter((r) => r.errors?.length).length,
  };
  fs.writeFileSync(path.join(OUT, 'report.json'), JSON.stringify({ summary, results }, null, 2));
  console.log(JSON.stringify(summary, null, 2));
  for (const r of bad.slice(0, 30)) {
    console.log(`FAIL ${r.locale}/${r.theme}/${r.viewport}/${r.page}: ` + JSON.stringify({
      horizontalScroll: r.horizontalScroll,
      overflowing: r.overflowing?.length,
      clipped: r.clipped?.length,
      escaping: r.escaping?.length,
      overlaps: r.overlaps?.length,
      errors: r.errors,
    }));
  }
})().catch((e) => { console.error('FATAL', e); process.exit(1); });
