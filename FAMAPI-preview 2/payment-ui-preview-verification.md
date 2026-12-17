# Payment UI Preview Verification

Preview URL: https://8000-iklqd5bpi2ccft7614090-1b69fec6.us3.manus.computer/payment-ui-preview.php

The page is a visual-only preview with two switchable states:

- `QR checkout`: premium ZENTRO checkout card with demo amount ₹2,400, demo QR image, UPI app chips, expiry timer, order ID, secure badge, and waiting status.
- `Payment success`: premium verified state with animated neon purple/pink/blue success ring, verified badge, Payment secured headline, demo transaction details, and receipt footer.

The preview file contains no gateway calls, database queries, payment verification calls, XMLHttpRequest, or fetch requests. It cannot create or modify a real payment.

Validation: `payment-ui-preview.php` passes PHP syntax check and returns HTTP 200. Browser inspection verified both QR and success states.
