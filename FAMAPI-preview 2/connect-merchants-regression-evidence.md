# Connect Merchants Regression Evidence

The original gateway was checked after adding the separate Connect Merchants tab and API route.

| Area | Validation | Result |
|---|---|---|
| PHP syntax | `pay.php`, `qr.php`, `verify.php`, `dashboard.php`, and `api.php` linted with PHP 8.3 | Passed |
| Payment QR | `pay.php` still contains the QuickChart QR construction | Present |
| Payment success | `pay.php` still contains `showSuccessUI()` | Present |
| Auto verification | `pay.php` still contains the polling interval marker | Present |
| FamPay integration connect | `api.php` still contains `user/keys/generate` | Present |
| FamPay integration delete | `api.php` still contains `user/keys/delete` | Present |
| FamPay integration UI | `dashboard.php` still contains the Integrations tab, `switchTab('integrations')`, and the FamPay Registered Email field | Present |
| New receiver route | `api.php` contains the separate `user/merchant-connections/save` route | Present |

The payment page, QR generator, verification endpoint, and existing FamPay key-generation/deletion route were not replaced by the new Connect Merchants code. The new feature is isolated to the additional dashboard tab and its separate API route/table.

File hashes recorded after validation:

- `pay.php`: `1d51e51a033f4aa214e4a81ff3014cd9cbd9d3226a1d74d355c99a31709e5a0c`
- `qr.php`: `0641a5379c298c10fbc1e7478c12578a03dcd7a214ba01403c9846d3b282f03d`
- `verify.php`: `6a6d97f19c40786d427c79e75d3ac385c2fc19834db60c8f39dbabde385c91c5`
