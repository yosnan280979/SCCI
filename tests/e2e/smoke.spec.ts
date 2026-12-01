import { test, expect } from '@playwright/test';

test('login page loads', async ({ page }) => {
  const base = process.env.BASE_URL || 'http://127.0.0.1:8000';
  const res = await page.goto(base + '/login', { waitUntil: 'domcontentloaded' });
  expect(res?.status()).toBeLessThan(500);
  await expect(page.locator('body')).toBeVisible();
});
