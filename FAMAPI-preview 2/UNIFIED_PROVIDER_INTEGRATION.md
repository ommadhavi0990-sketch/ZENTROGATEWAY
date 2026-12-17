# ZENTRO unified provider integration

ZENTRO now uses one provider-neutral API key per seller. The key is generated with the `zentro_` prefix and works with the seller’s active PhonePe, Google Pay, Paytm, and bank SMS merchant connections. The existing dashboard controls continue to support activating, pausing, and selecting a primary connection.

## Payment flow

1. Generate or retain the seller’s ZENTRO API key from the dashboard.
2. Configure one or more merchant connections with the provider label, UPI ID, registered mobile number, sender filter, and SMS-forwarder webhook settings.
3. Generate an order through `/qr?api_key=KEY&upi=UPI_ID&amount=AMOUNT` or use a payment link.
4. Display the returned QR/payment page. The connected provider’s display name and logo are used; if no provider is matched, the neutral `UPI` label is used.
5. The SMS-forwarding device sends the credited-payment SMS to `/receiver/webhook`.
6. Poll `/verify_order?order_id=ORDER_ID` until the response is `success` or the order expires.

A customer may pay from PhonePe, Google Pay, Paytm, or another UPI app. The provider label is presentation metadata; payment confirmation still depends on the SMS webhook matching the active merchant connection, UPI ID, amount, and UTR.

## Files changed

- `api.php`: key generation is provider-neutral, accepts the optional `merchant_upi` field, skips Gmail verification for SMS-only accounts, and generates new `zentro_` API keys. Existing legacy keys remain readable until revoked.
- `config.php`: migrates legacy Gmail/UPI columns to nullable values and creates the legacy UPI column when it is missing.
- `qr.php`: uses the connected provider’s name/logo, with neutral UPI fallback, and generates `ZENTRO...` order IDs.
- `pay.php`: uses connected-provider QR branding, neutral UPI fallback, ZENTRO order IDs, and ZENTRO checkout branding.
- `verify.php`: SMS-connected orders wait for webhook confirmation instead of falling through to the legacy email verifier.
- `dashboard.php` and `docs.php`: replace visible FamPay branding with ZENTRO and connected-provider terminology.
- `zentro-fampay-logo.png`: replaced in-place with the FamPay-free ZENTRO UPI Gateway logo so existing asset paths continue to work.

## Migration notes

New API keys use the `zentro_` prefix. Existing `fmpay_` keys are intentionally retained for backward compatibility and will continue to resolve through the database. If a clean ZENTRO-prefixed key is required, revoke the existing key from the dashboard and generate a new one. Do not change the existing password-hash salt or database environment values during migration, because those are compatibility settings rather than visible branding.

The old database column names and legacy email-verification source values remain internally supported so existing records do not break. They are not used as the visible provider/default for new SMS-provider integrations.
