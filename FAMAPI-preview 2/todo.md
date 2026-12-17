
# Packaging Verification TODO

- [x] Audit every working-tree file against the previous ZIP
- [x] Confirm required PHP, asset, configuration, and database-related files are included
- [x] Validate the merchant-specific payment-link integration and existing FamPay fallback
- [x] Build and integrity-test a complete replacement ZIP
- [x] Deliver the corrected full source archive

# Environment Packaging TODO

- [x] Inspect local environment files and required configuration keys
- [x] Preserve the original environment configuration from the original source archive and document its presence
- [x] Rebuild and validate the archive with the original environment configuration included
- [x] Deliver the environment-complete archive

# Original Source Preservation TODO

- [x] Locate the original source archive or directory and compare it to the current working source
- [x] Preserve every original file and configuration artifact, including environment structure
- [x] Rebuild and verify a byte-complete archive without removing existing FamPay logic

# Merchant Connection Bug TODO

- [x] Trace the Connect Merchants save request and its actual response
- [x] Fix blank/non-JSON save responses and preserve existing merchant behavior
- [x] Improve frontend handling for non-JSON API failures
- [x] Run PHP syntax and endpoint regression validation

# Merchant Persistence and Payment Routing TODO

- [x] Persist each provider/UPI connection independently across refreshes and provider switches
- [x] Render saved merchant connections as connected after reload
- [x] Ensure selected merchant UPI is stored on payment links and used by checkout QR generation
- [x] Validate FamPay fallback and multi-provider switching behavior

# Webhook Truthful Status TODO

- [x] Inspect whether `/receiver/webhook` exists and is wired to merchant status updates
- [x] Track last webhook received independently from saved connection status
- [x] Show truthful forwarding/webhook status in the dashboard
- [x] Validate the receiver path and forwarding configuration contract; real-device delivery still requires the user's live test

# Genuine SMS Verification TODO

- [x] Prevent FamPay IMAP verification for payment links tied to a connected external merchant
- [x] Parse webhook amount and UTR and match them to the selected merchant order
- [x] Reject duplicate or ambiguous webhook payments safely
- [x] Preserve FamPay verification for default FamPay links and validate both paths

# Source-Aware Transaction History TODO

- [x] Trace existing orders, UTR, provider, and verification fields
- [x] Add explicit verification source and outcome fields where needed
- [x] Add separate FamPay and external SMS transaction history views
- [x] Validate source labels, duplicate outcomes, and refresh behavior

# Provider Controls and QR Branding TODO

- [x] Inspect the reference dashboard merchant-control pattern
- [x] Add provider-wise connected/ON/OFF controls without removing existing connections
- [x] Resolve QR center logo from the active selected provider
- [x] Preserve FamPay integration and validate all provider selections

# Reference Connected Accounts TODO

- [x] Match the reference Add New Merchant form with gateway and registered-mobile fields
- [x] Add Connected Accounts table with provider identity, limits, volume, status, primary route, view, and delete actions
- [x] Add Smart Routing ON/OFF control and route-aware payment-link selection
- [x] Preserve SMS verification, QR logos, FamPay integration, and source-aware history
