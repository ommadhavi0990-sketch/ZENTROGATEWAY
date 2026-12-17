# v1.3.0 - Premium landing + dashboard + subscription locks + top-up packs
Upload (overwrite): index.php, dashboard.php, api.php, config.php  (backup: index-v2-backup.php)

## Kya naya hai
- index.php: splash same (rocket + logo), landing page naya premium (hero phone demo, features, pricing, top-up, API, FAQ). Mobile/tablet/laptop responsive.
- dashboard.php: premium glass UI + responsive; lock popup; "Buy Transactions" section Subscription Plans me.
- Locked features (jab tak plan nahi): Payment Links, Transaction History, API Keys, Integrations, Connect Merchants. Click -> "Please buy subscription plan first" popup. Dashboard, Subscription Plans, Profile, Docs open rehte hain.
- Server-side lock bhi hai (api.php): bina plan ke key generate / payment link / merchant connect nahi hoga (HTTP 402).
- Plan 499 = 250 transactions. Payment verify hote hi wahi plan unlock + "Your plan" me dikhta hai. 250 poore hone par naye orders band; renew ya top-up se hi chalega.
- Top-up packs: 25 txn = Rs10, 80 txn = Rs50. Same QR + same success flow. Payment verify hone par exact utne transactions add hote hain (sirf active plan par).
- Renewal par unused top-up transactions carry over hote hain.
- Top-up plans DB me auto ban jate hain (plan_code topup_25, topup_80). Admin panel se price/quota edit ho sakta hai.

## Test zaroor karo (maine PHP/DB yaha run nahi kiya)
1. Naya user register -> locked features click -> popup aana chahiye.
2. Rs499 plan buy -> unlock + plan dikhna.
3. Plan active par Rs10 / Rs50 pack buy -> quota me +25 / +80.

## v1.3.2 fix
- Naye user ko register par 10 free transactions milte the, isse features unlock ho jate the. Ab register par 0 quota, aur free/legacy quota se kuch unlock nahi hota. Sirf active paid plan (ya admin) se unlock.
- Jo purane users ke paas 10 free quota pada hai wo bhi locked rahenge. SQL: UPDATE users SET transactions_quota = 0 WHERE role <> 'admin' AND current_plan_id IS NULL;
