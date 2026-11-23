/**
 * MADAR destination card diagnostics.
 * Usage: node scripts/destination-card-audit.mjs [before|after]
 * Captures card/image geometry, image fill, layer structure, CTA visibility
 * and real screenshots for every featured destination card family.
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
const OUT = path.join(ROOT, 'docs', 'qa-screenshots', 'destinations', PHASE);
fs.mkdirSync(OUT, { recursive: true });

const VIEWPORTS = [
  { w: 1440, h: 900 },
  { w: 1024, h: 768 },
  { w: 390, h: 844 },
];

const probe = (rootSelector) => {
  const round = (n) => Math.round(n * 10) / 10;
  const rect = (el) => {
    if (!el) return null;
    const r = el.getBoundingClientRect();
    return { x: round(r.x), y: round(r.y), w: round(r.width), h: round(r.height), bottom: round(r.bottom) };
  };
  const cards = [...document.querySelectorAll(`${rootSelector} a[href*="/destinations/"]`)].map((a, i) => {
    const s = getComputedStyle(a);
    const parent = a.parentElement;
    const parentIsGrid = parent && getComputedStyle(parent).display.includes('grid');
    const wrapper = parentIsGrid ? a : parent;
    const ws = wrapper ? getComputedStyle(wrapper) : null;
    const container = a.closest('.container-madar');
    const cr = container ? rect(container) : { x: 0, y: 0, w: innerWidth, h: innerHeight, bottom: innerHeight };
    const img = a.querySelector('img');
    const is = img ? getComputedStyle(img) : null;
    const ir = rect(img);
    const ar = rect(a);
    const wr = rect(wrapper);
    const cta = a.querySelector('.featured-destination-card__cta, .btn-primary, .btn, button');
    const overlay = [...a.querySelectorAll('*')].find((el) => {
      const cs = getComputedStyle(el);
      return cs.backgroundImage.includes('gradient') && el.getBoundingClientRect().width > 10;
    });
    const os = overlay ? getComputedStyle(overlay) : null;
    const content = a.querySelector('.featured-destination-card__content');
    const cs = content ? getComputedStyle(content) : null;
    const footer = a.querySelector('.featured-destination-card__footer');
    const fr = rect(footer);
    const outside = [...a.querySelectorAll('p, h3, h4, span')].filter((el) => {
      if (!el.textContent.trim()) return false;
      const r = rect(el);
      return r.y < ar.y - 1 || r.bottom > ar.bottom + 1 || r.x < ar.x - 1 || r.x + r.w > ar.x + ar.w + 1;
    });
    const outsideText = outside.length;
    return {
      i,
      title: a.querySelector('h3, h4')?.textContent?.trim() || '',
      card: ar,
      wrapperH: wr?.h ?? null,
      cardBg: s.backgroundColor,
      radius: s.borderRadius,
      img: ir,
      objectFit: is?.objectFit || null,
      objectPosition: is?.objectPosition || null,
      imageFillX: ar && ir ? round(ir.w / ar.w) : null,
      imageFillY: ar && ir ? round(ir.h / ar.h) : null,
      imgBottomGap: ar && ir ? round(ar.bottom - ir.y - ir.h) : null,
      imgTopGap: ar && ir ? round(ir.y - ar.y) : null,
      wrapperBottomGap: wr && ir ? round(wr.y + wr.h - ir.y - ir.h) : null,
      wrapperBg: ws?.backgroundColor || null,
      container: cr,
      withinContainer: ar ? ar.x >= cr.x - 1 && ar.x + ar.w <= cr.x + cr.w + 1 : false,
      overlayGradient: os?.backgroundImage.includes('gradient') || false,
      overlayInset: overlay ? Math.abs(overlay.getBoundingClientRect().width - a.getBoundingClientRect().width) <= 2 : false,
      contentColor: cs?.color || null,
      hasCountry: /[A-Za-z\u0600-\u06FF]/.test(a.querySelector('p')?.textContent || ''),
      badges: a.querySelectorAll('.featured-destination-card__badge').length,
      summary: !!a.querySelector('.line-clamp-2'),
      bestTime: [...a.querySelectorAll('span')].some((el) => (el.textContent || '').includes('best_time') || /\b(أفضل|best)/i.test(el.textContent || '')),
      cta: rect(cta),
      ctaLabel: cta?.textContent?.trim() || '',
      ctaInsideImage: cta && ar && ir
        ? rect(cta).bottom <= ar.bottom + 1 && rect(cta).y >= ar.y - 1
        : null,
      footerRect: fr,
      footerInside: fr ? fr.bottom <= ar.bottom + 1 && fr.y >= ar.y - 1 : false,
      outsideText,
      outsideLabels: outside.map((el) => `${el.tagName}:${el.textContent.trim().slice(0, 28)}`),
      overflow: s.overflow,
    };
  });
  const section = document.querySelector(rootSelector);
  return {
    url: location.href,
    lang: document.documentElement.lang,
    viewport: `${innerWidth}x${innerHeight}`,
    horizontalScroll: document.documentElement.scrollWidth > innerWidth + 1,
    section: rect(section),
    cards,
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
      for (const pageSpec of [
        { name: 'home', path: `/${locale}`, selector: '#curated-destinations' },
        { name: 'index', path: `/${locale}/destinations`, selector: 'main' },
      ]) {
        const page = await browser.newPage();
        await page.setViewport({ width: vp.w, height: vp.h, deviceScaleFactor: 1 });
        const errors = [];
        page.on('pageerror', (e) => errors.push(String(e.message || e)));
        try {
          await page.goto(BASE + pageSpec.path, { waitUntil: 'networkidle2', timeout: 45000 });
          await page.evaluate(() => document.fonts.ready);
          const metrics = await page.evaluate(probe, pageSpec.selector);
          const root = await page.$(pageSpec.selector);
          if (root) {
            await root.screenshot({ path: path.join(OUT, `${pageSpec.name}-${locale}-${vp.w}.png`) });
          }
          if (pageSpec.name === 'home' && locale === 'ar' && (vp.w === 1440 || vp.w === 390)) {
            await page.screenshot({ path: path.join(OUT, `full-page-ar-${vp.w}.png`), fullPage: true });
          }
          results.push({ locale, page: pageSpec.name, ...metrics, errors });
        } catch (error) {
          results.push({ locale, page: pageSpec.name, viewport: `${vp.w}x${vp.h}`, fatal: String(error), errors });
        }
        await page.close();
      }
    }
  }
  const hoverPage = await browser.newPage();
  await hoverPage.setViewport({ width: 1440, height: 900, deviceScaleFactor: 1 });
  const hoverRead = () => hoverPage.evaluate(() => {
    const card = document.querySelector('#curated-destinations .featured-destination-card');
    const img = card?.querySelector('.featured-destination-card__image');
    const cta = card?.querySelector('.featured-destination-card__cta');
    return {
      imageTransform: img ? getComputedStyle(img).transform : '',
      imageDuration: img ? getComputedStyle(img).transitionDuration : '',
      ctaTransform: cta ? getComputedStyle(cta).transform : '',
    };
  });
  try {
    await hoverPage.goto(`${BASE}/ar`, { waitUntil: 'networkidle2', timeout: 45000 });
    await hoverPage.evaluate(() => document.fonts.ready);
    const before = await hoverRead();
    const firstCard = await hoverPage.$('#curated-destinations .featured-destination-card');
    if (firstCard) await firstCard.hover();
    await new Promise((resolve) => setTimeout(resolve, 600));
    const after = await hoverRead();
    results.push({
      locale: 'ar',
      page: 'hover',
      viewport: '1440x900',
      before,
      after,
      zoomed: before.imageTransform !== after.imageTransform,
      ctaMoved: before.ctaTransform !== after.ctaTransform,
      horizontalScroll: false,
      cards: [],
      errors: [],
    });
  } catch (error) {
    results.push({ locale: 'ar', page: 'hover', fatal: String(error), cards: [], errors: [] });
  }
  await hoverPage.close();
  await browser.close();
  fs.writeFileSync(path.join(OUT, 'report.json'), JSON.stringify(results, null, 2));

  let failures = 0;
  for (const r of results) {
    if (r.page === 'hover') {
      if (!r.zoomed || !r.ctaMoved) failures += 1;
      console.log(`hover zoom=${r.zoomed} ctaMotion=${r.ctaMoved} imageDuration=${r.before?.imageDuration} transform=${r.after?.imageTransform}`);
      continue;
    }
    console.log(`${r.page} ${r.locale} ${r.viewport} hscroll=${r.horizontalScroll} errors=${r.errors.length}`);
    for (const c of r.cards || []) {
      const ok = c.objectFit === 'cover'
        && c.imageFillX >= 0.995 && c.imageFillY >= 0.995
        && c.imgBottomGap <= 2 && c.wrapperBottomGap <= 2
        && c.overlayGradient && c.overlayInset
        && c.ctaInsideImage && c.footerInside
        && c.withinContainer
        && c.outsideText === 0
        && c.radius !== '0px';
      if (!ok) failures += 1;
      console.log(`  ${ok ? 'OK ' : 'BAD'} #${c.i} ${c.title} w=${c.card?.w} h=${c.card?.h} x=${c.card?.x} cont=${c.container?.x}..${c.container?.x + c.container?.w} in=${c.withinContainer} fill=${c.imageFillX}/${c.imageFillY} gap=${c.imgBottomGap}/${c.wrapperBottomGap} fit=${c.objectFit} pos=${c.objectPosition} cta=${c.ctaLabel.slice(0, 20)}`);
    }
  }
  console.log(`failures=${failures}`);
  process.exitCode = failures === 0 ? 0 : 1;
})();
