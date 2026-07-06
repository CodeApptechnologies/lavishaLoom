/**
 * End-to-end Razorpay checkout test (test mode).
 * Usage: node scripts/test-razorpay-checkout.mjs
 */
import { chromium } from 'playwright';

const BASE = process.env.APP_URL || 'http://127.0.0.1:8000';
const EMAIL = process.env.TEST_EMAIL || 'codeappmohali@gmail.com';
const PASSWORD = process.env.TEST_PASSWORD || 'Test@12345';
const PRODUCT_ID = process.env.TEST_PRODUCT_ID || '2';

async function main() {
  const browser = await chromium.launch({ headless: true });
  const context = await browser.newContext();
  const page = await context.newPage();

  console.log('1. Logging in...');
  await page.goto(`${BASE}/customer/login`);
  await page.fill('input[name="email"]', EMAIL);
  await page.fill('input[name="password"]', PASSWORD);
  await page.click('button[type="submit"]');
  await page.waitForURL((url) => !url.pathname.includes('/login'), { timeout: 15000 });

  console.log('2. Adding product to cart...');
  const csrf = await page.locator('meta[name="csrf-token"]').getAttribute('content');
  const addRes = await page.request.post(`${BASE}/add-to-cart/${PRODUCT_ID}`, {
    headers: {
      'X-CSRF-TOKEN': csrf,
      'X-Requested-With': 'XMLHttpRequest',
    },
    form: { quantity: '1', _token: csrf },
  });
  if (!addRes.ok()) {
    throw new Error(`Add to cart failed: ${addRes.status()} ${await addRes.text()}`);
  }

  console.log('3. Opening checkout...');
  await page.goto(`${BASE}/checkout`);
  await page.waitForSelector('input[name="payment_method"][value="razorpay"]');
  await page.check('input[name="payment_method"][value="razorpay"]');

  const addressRadio = page.locator('input[name="address_id"]').first();
  if (await addressRadio.count()) {
    await addressRadio.check();
  }

  console.log('4. Placing order (Razorpay)...');
  await Promise.all([
    page.waitForURL(/checkout\/payment\//, { timeout: 30000 }),
    page.click('button[type="submit"], input[type="submit"]'),
  ]);

  const paymentUrl = page.url();
  console.log('   Payment page:', paymentUrl);

  console.log('5. Opening Razorpay checkout...');
  const razorpayBtn = page.locator('#razorpay-button');
  await razorpayBtn.waitFor({ state: 'visible' });

  const [razorpayPage] = await Promise.all([
    context.waitForEvent('page', { timeout: 20000 }).catch(() => null),
    razorpayBtn.click(),
  ]);

  const target = razorpayPage || page;
  await target.waitForTimeout(3000);

  const frames = target.frames();
  let paid = false;

  for (const frame of frames) {
    try {
      const card = frame.locator('input[name="card[number]"], input[placeholder*="card" i], input[data-testid="card-number"]').first();
      if (await card.count() && (await card.isVisible())) {
        await card.fill('4111111111111111');
        const expiry = frame.locator('input[name="card[expiry]"], input[placeholder*="MM" i]').first();
        if (await expiry.count()) await expiry.fill('12/30');
        const cvv = frame.locator('input[name="card[cvv]"], input[placeholder*="CVV" i]').first();
        if (await cvv.count()) await cvv.fill('123');
        const pay = frame.locator('button:has-text("Pay"), button[type="submit"]').first();
        if (await pay.count()) {
          await pay.click();
          paid = true;
          break;
        }
      }
    } catch {
      /* try next frame */
    }
  }

  if (!paid) {
    const iframe = target.frameLocator('iframe').first();
    try {
      await iframe.locator('input').first().waitFor({ timeout: 8000 });
      const inputs = iframe.locator('input');
      const count = await inputs.count();
      if (count >= 1) await inputs.nth(0).fill('4111111111111111');
      if (count >= 2) await inputs.nth(1).fill('12/30');
      if (count >= 3) await inputs.nth(2).fill('123');
      await iframe.locator('button').filter({ hasText: /pay/i }).first().click({ timeout: 10000 });
      paid = true;
    } catch (e) {
      console.warn('   Could not auto-fill Razorpay iframe:', e.message);
    }
  }

  console.log('6. Waiting for success redirect...');
  try {
    await page.waitForURL(/order-success/, { timeout: 90000 });
  } catch {
    await page.waitForTimeout(5000);
  }

  const finalUrl = page.url();
  console.log('   Final URL:', finalUrl);

  if (!finalUrl.includes('order-success')) {
    await page.screenshot({ path: 'storage/logs/razorpay-test-failure.png', fullPage: true });
    throw new Error('Payment did not complete — see storage/logs/razorpay-test-failure.png');
  }

  const orderId = finalUrl.split('/').pop();
  console.log('SUCCESS: Order completed. Order ID:', orderId);
  console.log('Check Razorpay Dashboard (Test Mode) → Transactions → Payments');

  await browser.close();
}

main().catch((err) => {
  console.error('FAILED:', err.message);
  process.exit(1);
});
