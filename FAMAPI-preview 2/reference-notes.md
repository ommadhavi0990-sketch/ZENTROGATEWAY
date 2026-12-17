# Reference Dashboard Findings

Source inspected: https://pay.dghost.in/auth/dashboard and the user-provided Connected Merchant screenshot from the same dashboard.

Observed pattern: the merchant panel has a left navigation with Dashboard, Connect Merchant, Payment Links, User Reports, My Wallet, Helpdesk, Theme Settings, Developers/API, Simple Code, Subscription Plans, and Change Password. The Connect Merchant view uses a green Gateway Settings banner with a Smart Routing toggle. It has an Add New Merchant card with Platform/Gateway selection, Registered Mobile Number, and a Connect Settings action. Below that is a Connected Accounts table.

The Connected Accounts table includes a provider/gateway profile with provider icon, UPI Identity, Limit & Volume, individual Active switch, Primary/route state, and Actions containing view and delete controls. The screenshot shows multiple PhonePe and Paytm accounts independently listed, each with its own active state. This is the target pattern for ZENTRO's Connect Merchants redesign while preserving the existing FamPay integration and SMS verification flow.
