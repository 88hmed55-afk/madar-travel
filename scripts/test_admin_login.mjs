import puppeteer from 'puppeteer-core';
import fs from 'fs';
import path from 'path';

const EDGE_PATH = 'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe';
const BASE_URL = 'http://127.0.0.1:8000';
const OUTPUT_DIR = path.resolve('docs/qa-screenshots');

async function testAdminLogin() {
  const browser = await puppeteer.launch({
    executablePath: EDGE_PATH,
    headless: true,
    args: ['--no-sandbox', '--disable-setuid-sandbox']
  });

  const page = await browser.newPage();
  await page.setViewport({ width: 1440, height: 900 });

  console.log('Navigating to /ar/login for admin...');
  await page.goto(`${BASE_URL}/ar/login`, { waitUntil: 'networkidle0' });
  
  await page.waitForSelector('input[name="email"]');
  await page.type('input[name="email"]', 'admin@madar.local');
  await page.type('input[name="password"]', '907270685eca495032bd0a8edefa7abc391ada5069c2ced4');
  
  console.log('Submitting admin login form via Enter...');
  await Promise.all([
    page.keyboard.press('Enter'),
    page.waitForNavigation({ waitUntil: 'networkidle0' })
  ]);

  console.log('Current URL after admin login:', page.url());
  await new Promise(r => setTimeout(r, 800));

  await page.screenshot({ path: path.join(OUTPUT_DIR, 'admin-post-login-1440x900.png') });
  console.log('✓ Saved admin-post-login-1440x900.png');

  await browser.close();
}

testAdminLogin().catch(console.error);
