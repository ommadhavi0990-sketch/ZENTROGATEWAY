# ZENTRO Android SMS Receiver deployment

## Files
- `zentro-sms-receiver.apk` — Android package linked from Connect Merchants.
- `dashboard.php` — responsive premium download card, showing Android v1.2.0 Premium.
- `robots.txt` and `sitemap.xml` — existing Google indexing setup.

## Deploy
Upload the complete contents of `FAMAPI-preview/` to the site's existing web root, preserving the existing PHP configuration and data files. The APK is a public downloadable application; do not place credentials or device keys inside it. Confirm `https://zentrogateway-xa17.onrender.com/zentro-sms-receiver.apk` downloads successfully over HTTPS and the Connect Merchants link points to it.

## Android install behavior
A website cannot silently install an Android package or bypass the user's approval. Tapping the button downloads the APK. The user opens the downloaded APK, grants the browser permission to install unknown apps if Android asks, and confirms installation. Android's package installer provides its own **Open** button when installation succeeds. SMS access is separately permission-gated inside Android and must be explicitly granted by the device user.

## Signing note
This delivery is a locally built debug-signed APK for direct testing/deployment. Android can reject it as an update if another copy of the same application ID was signed with a different key. If so, uninstall the old copy first (this may erase local app settings), install this APK, grant permissions, and pair the device again using a newly created/revocable device key. For a public production release, build/sign with the app owner's private release keystore and keep that key private; do not publish it in the gateway source ZIP.
