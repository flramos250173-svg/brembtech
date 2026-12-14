# Defense Demo Runbook

## Before the defense

- Open the Render service early and confirm `/up` returns successfully. Free
  instances may need time to wake up.
- Confirm Firebase email/password and Google sign-in are enabled and the Render
  hostname is listed as an authorized domain.
- Confirm Render has `FIRESTORE_SYNC_ENABLED=true`, the Firebase secret file,
  the Neocities API key, and a stable `APP_KEY`. Do not rotate `APP_KEY` after
  private uploads have been created.
- Prepare separate buyer, seller, delivery, and admin accounts. Create buyer,
  seller, and delivery accounts through the app so Firebase and Laravel roles
  are linked. The admin comes from `ADMIN_EMAIL` and `ADMIN_PASSWORD`.
- Submit fake delivery ID/license files and approve the delivery account before
  the demo. Use synthetic names, addresses, receipts, and proof images only.
- As the seller, create a few products with stock and Neocities-hosted images.
  Keep the demo order quantity within available stock.
- Use separate browser profiles or private windows for buyer, seller, and
  delivery sessions; one browser shares its login cookie across tabs.
- Do not show passwords while presenting or recording. Remove saved credentials
  from the presentation browser.

## Suggested walkthrough

1. As a guest, search the catalog, open a product, and show the seller,
   description, price, and stock.
2. As the buyer, place a cash-on-delivery order using a fictional address.
   Show the order number and pending seller approval state.
3. As the seller, approve the order and assign the pre-approved delivery
   account.
4. As delivery, mark the order out for delivery and then delivered with a
   synthetic proof photo.
5. Return to the buyer session and show the updated order status. Finish on the
   admin dashboard with the order and activity log.

For a short demo, skip payment verification and use cash on delivery. If you
demonstrate GCash or bank transfer, use a fabricated receipt and show the seller
verification step.

## Architecture summary for the presentation

- Laravel serves the role-based marketplace and validates each workflow.
- Firebase Authentication handles email/password and Google sign-in.
- Firestore preserves application records when the Render free instance sleeps
  or restarts; local SQLite is rebuilt as the query cache.
- Neocities hosts public product/profile images. Private receipts and delivery
  documents are encrypted with `APP_KEY` before upload and are decrypted only
  through authorized app routes.
- Render hosts the Laravel app on its free web-service tier, which can sleep
  after inactivity and have a cold start.

## Evidence to capture

- A successful login for each role, without exposing passwords.
- Product create/edit/delete and a search result.
- Buyer order creation, seller approval/assignment, delivery completion, and
  buyer order history.
- Admin delivery approval, order overview, and activity log.
- The passing GitHub Actions run and the architecture summary above.

Never use real IDs, licenses, payment receipts, or shipping addresses in the
demo dataset or screenshots.
