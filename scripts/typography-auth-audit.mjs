/**
 * MADAR typography QA — authenticated dashboard audit.
 * Prerequisite: php scripts/typography-qa-login.php
 * Usage: node scripts/typography-auth-audit.mjs [before|after]
 */
import { createRequire } from 'node:module';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';

const require = createRequire(import.meta.url);
const puppeteer = require('puppeteer-core');
const ROOT = path.resolve(import.meta.dirname, '..');
const PHASE = process.argv[2] || 'audit';
const BASE = 'http://127.0.0.1:8000';
const CHROME = 'C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe';
const OUT = path.join(ROOT, 'docs', 'qa-screenshots', 'typography', PHASE, 'authenticated');
fs.mkdirSync(OUT, { recursive: true });

const ADMIN_PAGES = [
  'admin', 'admin/requests', 'admin/bookings', 'admin/quotes', 'admin/payments',
  'admin/invoices', 'admin/refunds', 'admin/customers', 'admin/travelers',
  'admin/flight-desk', 'admin/hotel-desk', 'admin/service-orders', 'admin/media',
  'admin/notifications', 'admin/notifications/create', 'admin/reports', 'admin/logs',
  'admin/settings', 'admin/roles', 'admin/contacts', 'admin/reviews',
];
const CUSTOMER_PAGES = [
  'customer', 'customer/bookings', 'customer/notifications', 'customer/profile',
];

function readCookies(file) {
  return fs.readFileSync(file, 'utf8').split(/\r?\n/)
    .map((line) => {
      const httpOnly = line.startsWith('#HttpOnly_');
      return { httpOnly, raw: httpOnly ? line.slice('#HttpOnly_'.length) : line };
    })
    .filter(({ raw }) => raw && !raw.startsWith('#'))
    .map(({ raw, httpOnly }) => ({ parts: raw.split('\t'), httpOnly }))
    .filter(({ parts }) => parts.length >= 7)
    .map(({ parts, httpOnly }) => ({
      name: parts[5],
      value: decodeURIComponent(parts[6]),
      domain: '127.0.0.1',
      path: '/',
      httpOnly,
      secure: false,
    }));
}

const probe = () => {
  const visibleText = (el) => [...el.childNodes].some((n) => n.nodeType === 3 && n.textContent.trim());
  const clipped = [];
  const overflowing = [];
  for (const el of document.querySelectorAll('body *')) {
    const s = getComputedStyle(el);
    if (s.display === 'none' || s.visibility === 'hidden' || el.classList.contains('sr-only') || el.closest('.sr-only')) continue;
    if (s.textOverflow === 'ellipsis' || (s.webkitLineClamp && s.webkitLineClamp !== 'none') ||
        /\btruncate\b|line-clamp-/.test(String(el.className || ''))) continue;
    const r = el.getBoundingClientRect();
    if (!r.width || !r.height || !visibleText(el)) continue;
    if (s.overflowX === 'hidden' && el.scrollWidth > el.clientWidth + 2) {
      clipped.push({ tag: el.tagName, cls: String(el.className).slice(0, 100), text: el.textContent.trim().slice(0, 60) });
    }
    if (s.overflowY === 'hidden' && el.scrollHeight > el.clientHeight + 2) {
      clipped.push({ tag: el.tagName, cls: String(el.className).slice(0, 100), text: el.textContent.trim().slice(0, 60), vertical: true });
    }
  }
  const headings = [...document.querySelectorAll('h1,h2,h3,h4,th')].slice(0, 14).map((el) => {
    const s = getComputedStyle(el);
    return {
      tag: el.tagName, text: el.textContent.trim().replace(/\s+/g, ' ').slice(0, 60),
      size: s.fontSize, lineHeight: s.lineHeight, tracking: s.letterSpacing, weight: s.fontWeight,
    };
  });
  return {
    url: location.href,
    horizontalScroll: document.documentElement.scrollWidth > innerWidth + 1,
    clipped: clipped.slice(0, 10),
    headings,
  };
};

(async () => {
  const browser = await puppeteer.launch({
    executablePath: CHROME, headless: true,
    args: ['--no-sandbox', '--disable-gpu', '--hide-scrollbars'],
  });
  const sessions = {
    admin: readCookies(path.join(os.tmpdir(), 'madar-typography-admin.cookies.txt')),
    customer: readCookies(path.join(os.tmpdir(), 'madar-typography-customer.cookies.txt')),
  };
  const results = [];
  for (const [role, pages] of [['admin', ADMIN_PAGES], ['customer', CUSTOMER_PAGES]]) {
    for (const locale of ['ar', 'en']) {
      for (const theme of ['light', 'dark']) {
        for (const [w, h] of [[1440, 900], [390, 844]]) {
          for (const p of pages) {
            const page = await browser.newPage();
            await page.setViewport({ width: w, height: h, deviceScaleFactor: 1 });
            await page.setCookie(...sessions[role]);
            await page.evaluateOnNewDocument((t) => localStorage.setItem('madar-theme', t), theme);
            try {
              await page.goto(`${BASE}/${locale}/${p}`, { waitUntil: 'networkidle2', timeout: 40000 });
              await page.evaluate(() => document.fonts.ready);
              const m = await page.evaluate(probe);
              const ok = !m.horizontalScroll && m.clipped.length === 0 && m.url.includes('/' + p);
              results.push({ role, locale, theme, viewport: `${w}x${h}`, page: p, ok, ...m });
              if (ok && (p === 'admin' || p === 'customer' || p === 'admin/reports') && theme === 'light') {
                await page.screenshot({ path: path.join(OUT, `${p.replaceAll('/', '-')}-${locale}-${w}x${h}.png`) });
              }
            } catch (e) {
              results.push({ role, locale, theme, viewport: `${w}x${h}`, page: p, ok: false, error: String(e.message || e) });
            }
            await page.close();
          }
        }
      }
    }
  }
  await browser.close();
  const bad = results.filter((r) => !r.ok);
  fs.writeFileSync(path.join(OUT, 'report.json'), JSON.stringify({ phase: PHASE, total: results.length, failures: bad.length, results }, null, 2));
  console.log(`AUTH_TOTAL=${results.length} AUTH_FAILURES=${bad.length}`);
  for (const r of bad.slice(0, 40)) {
    console.log('FAIL ' + JSON.stringify({ role: r.role, locale: r.locale, theme: r.theme, viewport: r.viewport, page: r.page, url: r.url, clipped: r.clipped, error: r.error }));
  }
})().catch((e) => { console.error(e); process.exit(1); });
