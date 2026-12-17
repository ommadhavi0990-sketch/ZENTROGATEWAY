# Branding and Dashboard Preview Verification

Landing-page Telegram destination is now `https://t.me/ONExZEROXX` for the floating button, footer support link, and displayed handle.

Landing-page top and footer branding now include `MADE BY ZEROX` beside the ZENTRO name.

Login page includes a visible `Preview Dashboard — no login needed` link to `dashboard.php?preview=1`.

Dashboard preview route: https://8000-iklqd5bpi2ccft7614090-1b69fec6.us3.manus.computer/dashboard.php?preview=1

Preview mode shows a `PREVIEW MODE` banner, static demo values, and does not call protected dashboard APIs or start plan polling. Normal dashboard access without `?preview=1` still requires the existing localStorage token and redirects to auth as before.

Validation: `index.php`, `auth.php`, and `dashboard.php` pass PHP syntax checks. QR files `qr.php`, `pay.php`, and `verify.php` were not edited.

Screenshot: `/home/ubuntu/screenshots/8000-iklqd5bpi2ccft7_2026-08-19_12-22-08_5889.webp`
