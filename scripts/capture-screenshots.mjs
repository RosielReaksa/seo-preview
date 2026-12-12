import puppeteer from 'puppeteer-core';
import path from 'node:path';
import fs from 'node:fs';

const edge = 'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe';
const outDir = path.resolve('docs/slides-assets');
fs.mkdirSync(outDir, { recursive: true });

const baseUrl = 'http://127.0.0.1:8000';

const browser = await puppeteer.launch({
  executablePath: edge,
  headless: 'new',
  args: ['--no-sandbox', '--hide-scrollbars', '--force-device-scale-factor=2'],
});

const page = await browser.newPage();
await page.setViewport({ width: 1440, height: 960, deviceScaleFactor: 2 });

await page.goto(`${baseUrl}/`, { waitUntil: 'networkidle0' });
await page.screenshot({ path: path.join(outDir, 'public-home.png') });

await page.goto(`${baseUrl}/about-us`, { waitUntil: 'networkidle0' });
await page.screenshot({ path: path.join(outDir, 'public-about.png') });

await page.goto(`${baseUrl}/login`, { waitUntil: 'networkidle0' });
await page.type('#email', 'admin@example.com');
await page.type('#password', 'password');
await Promise.all([
  page.waitForNavigation({ waitUntil: 'networkidle0' }),
  page.click('button[type=submit]'),
]);

await page.screenshot({ path: path.join(outDir, 'admin-pages.png') });

await page.setViewport({ width: 1440, height: 1060, deviceScaleFactor: 2 });
await page.goto(`${baseUrl}/admin/pages/create`, { waitUntil: 'networkidle0' });
await page.type('#title', 'Our Fresh Coffee Menu');
await page.type('#seo_title', 'Our Menu — Espresso, Latte & Khmer Coffee');
await page.type('#meta_description', 'Browse our espresso drinks, iced lattes and traditional Khmer coffee, roasted in-house every morning in Phnom Penh.');
await page.click('#content');
await page.type('#content', 'Espresso — 2.00 USD\nIced Latte — 2.75 USD\nKhmer Coffee — 2.50 USD');
await new Promise((r) => setTimeout(r, 400));
await page.screenshot({ path: path.join(outDir, 'admin-seo-preview.png') });

await page.goto(`${baseUrl}/admin/pages/create`, { waitUntil: 'networkidle0' });
await page.type('#title', 'Our Fresh Coffee Menu');
await page.type('#seo_title', 'Our Fresh Coffee Menu — Espresso, Latte and Khmer Coffee in Phnom Penh 2026');
await page.type('#meta_description', 'Browse our menu of espresso drinks, iced lattes and traditional Khmer coffee, roasted in-house every morning. All drinks can be made with oat milk. Come visit us by the riverside for the best sunrise coffee in Phnom Penh.');
await page.evaluate(() => window.scrollTo(0, 260));
await new Promise((r) => setTimeout(r, 400));
await page.screenshot({ path: path.join(outDir, 'admin-seo-preview-over.png') });

console.log('screenshots done: ' + fs.readdirSync(outDir).join(', '));
await browser.close();
