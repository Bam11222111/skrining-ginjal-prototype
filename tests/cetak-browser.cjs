// Jalankan: NODE_PATH menunjuk instalasi Playwright, lalu node tests/cetak-browser.cjs.
const { chromium } = require('playwright');
const assert = require('node:assert/strict');
(async () => {
  const browser = await chromium.launch({ channel: 'msedge', headless: true });
  try {
    const page = await browser.newPage({ viewport: { width: 1280, height: 900 } });
    await page.goto(process.env.TEST_URL || 'http://127.0.0.1:8020/simulasi-cf?pasien=DEMO-001');
    await page.locator('select[name="jawaban[F01]"]').selectOption('yakin');
    await page.locator('select[name="jawaban[F02]"]').selectOption('cukup_yakin');
    await page.locator('select[name="jawaban[G03]"]').selectOption('yakin');
    await page.locator('button[type="submit"]').click();
    await page.waitForURL('**/simulasi-cf/hasil');
    assert((await page.locator('body').innerText()).includes('0,9326'));
    await page.screenshot({ path: 'storage/app/hasil-desktop.png', fullPage: true });
    await page.setViewportSize({ width: 375, height: 812 });
    assert(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth));
    await page.screenshot({ path: 'storage/app/hasil-mobile.png', fullPage: true });
    await page.locator('details').evaluateAll(items => items.forEach(item => item.open = false));
    await page.emulateMedia({ media: 'print' });
    await page.evaluate(() => window.dispatchEvent(new Event('beforeprint')));
    assert(await page.locator('details').evaluateAll(items => items.every(item => item.open)));
    assert.equal(await page.locator('button').first().isVisible(), false);
    await page.pdf({ path: 'storage/app/contoh-hasil-cf.pdf', format: 'A4', preferCSSPageSize: true });
    console.log('Lulus: hasil CF, lebar seluler, rincian cetak terbuka, tombol tersembunyi, PDF dibuat.');
  } finally { await browser.close(); }
})().catch(error => { console.error(error); process.exitCode = 1; });
