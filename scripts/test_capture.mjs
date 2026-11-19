import puppeteer from 'puppeteer-core';
import fs from 'fs';
import path from 'path';

const EDGE_PATH = 'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe';
const OUTPUT_DIR = path.resolve('docs/qa-screenshots');

if (!fs.existsSync(OUTPUT_DIR)) {
  fs.mkdirSync(OUTPUT_DIR, { recursive: true });
}

async function testCapture() {
  const browser = await puppeteer.launch({
    executablePath: EDGE_PATH,
    headless: true,
    args: ['--no-sandbox', '--disable-setuid-sandbox']
  });

  const page = await browser.newPage();
  await page.setViewport({ width: 1440, height: 900 });
  await page.goto('http://127.0.0.1:8000', { waitUntil: 'networkidle0' });
  const outPath = path.join(OUTPUT_DIR, 'home-ar-1440x900-test.png');
  await page.screenshot({ path: outPath });
  console.log('Saved test screenshot to', outPath);
  await browser.close();
}

testCapture().catch(err => {
  console.error('Error capturing screenshot:', err);
  process.exit(1);
});
