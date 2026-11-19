import puppeteer from 'puppeteer-core';
import fs from 'fs';
import path from 'path';

const EDGE_PATH = 'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe';
const BASE_URL = 'http://127.0.0.1:8000';
const OUTPUT_DIR = path.resolve('docs/qa-screenshots');

async function captureCustomerDashboard() {
  const browser = await puppeteer.launch({
    executablePath: EDGE_PATH,
    headless: true,
    args: ['--no-sandbox', '--disable-setuid-sandbox']
  });

  const page = await browser.newPage();
  await page.setViewport({ width: 1440, height: 900 });

  console.log('Navigating to /ar/login...');
  await page.goto(`${BASE_URL}/ar/login`, { waitUntil: 'networkidle0' });
  
  await page.waitForSelector('input[name="email"]');
  await page.type('input[name="email"]', 'customer@madar.local');
  await page.type('input[name="password"]', 'Password123!');
  
  console.log('Submitting login form via Enter...');
  await Promise.all([
    page.keyboard.press('Enter'),
    page.waitForNavigation({ waitUntil: 'networkidle0' })
  ]);

  console.log('Current URL after login:', page.url());
  await new Promise(r => setTimeout(r, 800));

  await page.screenshot({ path: path.join(OUTPUT_DIR, 'customer-dashboard-auth-1440x900.png') });
  console.log('✓ Saved customer-dashboard-auth-1440x900.png');

  await page.setViewport({ width: 390, height: 844, isMobile: true, hasTouch: true });
  await page.screenshot({ path: path.join(OUTPUT_DIR, 'customer-dashboard-auth-390x844.png') });
  console.log('✓ Saved customer-dashboard-auth-390x844.png');

  await browser.close();
}

captureCustomerDashboard().catch(console.error);
