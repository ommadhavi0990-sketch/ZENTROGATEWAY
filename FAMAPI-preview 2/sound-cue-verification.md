# ZENTRO sound cue verification

Updated sound-enabled surfaces:

- `index.php`: browser-safe Web Audio launch cue, subtle hover cue, and button click cue. Audio unlocks on the first pointer interaction because browsers block autoplay audio. Existing landing links and UI logic remain unchanged.
- `pay.php`: retains the existing `/success.mp3` playback and adds a layered Web Audio success chime inside `showSuccessUI`. Payment polling, verification, redirect, and QR generation logic remain unchanged.
- `payment-ui-preview.php`: visual-only preview has launch, hover/click, and payment-success cues. It never calls the gateway, database, or verification endpoint.

Validation:

- `index.php`, `pay.php`, and `payment-ui-preview.php` pass PHP syntax checks.
- Landing and payment preview routes return HTTP 200.
- Payment verification function remains present.
- Existing `/success.mp3` remains preserved.
- Browser inspection verified QR checkout and Payment secured states.

Preview URL: https://8000-iklqd5bpi2ccft7614090-1b69fec6.us3.manus.computer/payment-ui-preview.php
