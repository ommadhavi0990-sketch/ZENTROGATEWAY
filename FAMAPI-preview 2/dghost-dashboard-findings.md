# Dghost authenticated dashboard inspection

The provided dghost credentials successfully opened `https://pay.dghost.in/auth/dashboard` in read-only inspection mode.

Visible navigation includes Dashboard, Connect Merchant, Payment Links, Profile, User Reports, My Wallet, Helpdesk, Theme Settings, Developers / API, Simple Code, Subscription Plans, Change Password, and Logout.

Dashboard shows Today's Revenue, Success Count, Pending, Failed, Plan Expiry, API Usage, Account Status, UPI Status, Weekly Performance, Transaction Overview, Quick Actions, and Recent Transactions. Current account presentation shows Demo User, Premium, Active account, and UPI Status Setup Pending. Recent transactions shown are pending/failure demo/account records.

No account changes, payment submissions, merchant connections, API key actions, webhook updates, or settings saves have been performed.

## Connect Merchant

The page exposes Smart Routing, a gateway selector with HDFC Vyapar, SBI Merchant, PhonePe, Paytm, BharatPe, Mobikwik, and Freecharge UPI, a registered mobile field, and a Connect Settings action. Connected Accounts shows multiple gateway records with UPI identity, limit/volume, status, primary/route state, verify, delete, and enable/disable controls. The account currently displays seven active gateways, including multiple PhonePe and Paytm records and BharatPe/Freecharge records.

## Payment Links

The page provides title, amount, optional description, expiry options of 1 hour, 2 hours, 24 hours, 7 days, or 30 days, and a Generate Link action. Recent links show title, amount, copy control, expiry timestamp, and status such as expired or failed. No link was generated.

## Developers / API

The API page exposes an API token with copy and Generate New Token controls, a webhook callback URL with Update Callback URL, Create Payment Order documentation, and Check Order Status documentation. Create Order uses `POST https://pay.dghost.in/api/create-order` with `user_token`, `amount`, `order_id`, `customer_mobile`, `redirect_url`, optional `remark1`, `remark2`, and `expiry_seconds`. The response contains an order ID and payment URL. Status checking uses `POST https://pay.dghost.in/api/check-order-status` with `user_token` and `order_id`; the page documents a successful status response and error response. No token regeneration or webhook update was performed.

## Simple Code / SDKs

The Simple Code page offers SDK downloads for Android, PHP, Java, Python, C#, Ruby, JavaScript, C++, Kotlin, TypeScript, WordPress/WooCommerce, and Swift. No SDK was downloaded.

## Profile

Profile exposes instance ID, full name, mobile number, email, company name, PAN, Aadhaar, location/city, and preferences for OTP, WhatsApp, and email alerts, with a Save Changes button. Nothing was edited or saved.

## User Reports

Reports include CSV export, quick ranges for Today, Last 7 Days, Last 30 Days, and This Month, date range filters, status filter for SUCCESS/PENDING/FAILURE, search by Order ID/UTR/Mobile, Apply, daily success trend, payment-app mix, summary cards, and a transaction list with View actions. No export or filter action was submitted.

## My Wallet

Wallet shows available balance, a payout request field with a minimum withdrawal amount of ₹500, Submit Request, and payout history with request ID, amount, status, requested date, and processed date. No payout request was made.

## Helpdesk

Helpdesk shows Support Tickets and a Create New Ticket action. No ticket was created.

## Theme Settings

Payment-page themes available are Classic Default, Minimal Light, Soft Blue Float, and Dark Elite. The selected theme is applied to payment links and QR codes. The account currently shows Soft Blue Float as active. No theme was changed or saved.

## Subscription Plans

The account page shows an active Enterprise plan with an expiry date and remaining days. Available one-time plans are Basic, Starter, Business, and Enterprise, each with unlimited QR/transactions, zero transaction fee, realtime transactions, dynamic QR, direct UPI intent, all UPI apps, support, instant settlement, API access, customized checkout, WhatsApp support, and branding features. No purchase action was clicked.

## Change Password

The security page contains Current Password, New Password, Confirm Password, and Change Password controls. No fields were entered and no password change was submitted.
