# Live ZENTRO/FamAPI gateway findings

Inspected public URLs:

- Landing page: https://zentrogateway-xa17.onrender.com/
- Documentation page: https://zentrogateway-xa17.onrender.com/docs (the provided `/docs.php` redirects to `/docs`)

The landing page identifies the product as `ZENTRO FAM API`, branded `MADE BY ZEROX`, with support handle `@ONExZEROXX`.

The documentation states a separate base URL: `https://py.freepanel.in/api/{endpoint}`. This differs from the public landing domain and must be confirmed before production integration.

Authentication:

- Register: `POST /api/auth/register`
- Login: `POST /api/auth/login`
- Protected calls use `Authorization: Bearer <JWT>`.

User endpoints:

- `GET /api/user/stats`
- `GET /api/user/orders`
- `POST /api/user/keys/generate` with `gmail_user`, `gmail_pass` (Gmail App Password), and `fampay_upi`
- `POST /api/user/keys/delete`

Payment-link endpoints:

- `POST /api/payment-links/create` with `amount`, optional `slug`, optional `expiry`
- `GET /api/payment-links/list`
- `POST /api/payment-links/delete` with `id`
- Payment URLs documented as `https://py.freepanel.in/pay/{slug}`.

Payment endpoints:

- `GET /api/qr?api_key=<FAM_API_KEY>&upi=<MERCHANT_UPI>&amount=<INR_AMOUNT>`
- QR response includes `status`, `data.order_id`, `data.qr_url`, `data.upi_id`, `data.amount`, and `data.expires_at_ist`.
- `GET /api/verify_order?order_id=<ORDER_ID>&slug=<OPTIONAL_SLUG>`
- Pending response uses `status: pending`.
- Success response uses `status: success` and includes `data.order_id`, `transaction_id`, `amount`, `utr`, `sender_name`, and `payment_time_ist`.

Important discrepancy:

The public host is `zentrogateway-xa17.onrender.com`, but the docs’ API base URL and payment-link host are `py.freepanel.in`. Do not hard-code one blindly. Confirm which host is live for API requests and payment links before integration.

No login, form submission, payment creation, or secret access was performed.

Screenshots:

- `/home/ubuntu/screenshots/zero-x-fam-api_vuna__2026-08-19_16-18-40_5541.webp`
- `/home/ubuntu/screenshots/zero-x-fam-api_vuna__2026-08-19_16-18-50_4227.webp`
