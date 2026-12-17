# ZENTRO gateway patch notes

This source patch addresses the IndusInd alert format supplied by the owner (`AX-INDUSB-S`, `credited by Rs 1.00`, `RRN:…`). Bank SMS commonly does not echo the checkout's UPI `tr` order reference, so the previous strict order-ID requirement could leave a genuine credit unmatched.

The receiver now accepts only a matching paired device, configured sender, incoming-credit language, positive amount and RRN/UTR. It verifies only when the exact amount maps to one pending order for that merchant UPI and the order was active when the SMS was received. A UTR already used for that merchant is rejected. Concurrent same-base payment-link orders are assigned distinct paise values; checkout displays the actual amount to pay. A dashboard **Recheck last SMS** control can retry a server-stored unmatched event, using its saved sender, body and original receipt time; it cannot accept a message pasted by a user.

## Modified gateway files

`config.php`, `api.php`, `pay.php`, `qr.php`, and `dashboard.php`. The original project assets and source files are retained. The archive also retains the owner-provided `.env` and pre-existing APK files as requested; treat the archive as confidential.

## Validation performed

- PHP syntax lint passed for the modified server files.
- A representative IndusInd SMS parsed as amount `1.00` with its RRN.
- Unique-amount allocator tests passed for free, occupied and non-contiguous paise slots.
- The Android regression suite and APK build passed; details and the installable APK are in the separate receiver bundle.
- The live webhook endpoint was reachable without credentials and returned HTTP 401 (`Paired device token required`). This validates reachability/auth enforcement only, not the user's paired key or production database.

## Deployment and limits

Upload the changed PHP files to the hosted `FAMAPI-preview` directory before relying on the new Android app. Preserve the hosting server's current production `.env`; do not replace newer production credentials with an older copy from an archive. Back up the database and files before deployment. No production deployment or database write was made from this workspace.

SMS evidence is not equivalent to a bank-signed payment-provider callback. Unique paise values prevent ordinary same-base concurrent-order collisions, but a second payer sending the identical exact amount during the same active order window cannot be distinguished from SMS text alone. Use an official signed provider callback/API if payer identity must be guaranteed.
