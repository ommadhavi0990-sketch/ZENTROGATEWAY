# ZENTRO PAY GATEWAY — Subscription Email Alerts

## Kya add hua hai

- Paid plan ka **80% quota use** hone par ek email.
- Monthly successful-transaction quota **100% use** hone par ek email, jisme renew CTA hoga.
- Plan expiry se **7, 3 aur 1 din pehle** reminder. Reminder subah 9 baje ke baad bheja jaata hai; cron har 5 minute chalne par system due event ko pehli baar bhejkar duplicate rokta hai.
- Plan expire hone ke baad ek email. Pehli setup par bahut purane expired accounts ko mail nahi jaata; 3 din ka recovery window cron interruption ke liye rakha hai.
- Email account ke `users.email` par, **ZENTRO PAY GATEWAY** display name ke saath jaati hai. Email mein plan, used/remaining quota, expiry, premium dark-space layout, plain-text fallback aur Plans CTA hota hai.
- CTA `/dashboard.php?tab=plans` kholta hai. User signed out ho toh login ke baad safe return link ke through Plans tab khulta hai.
- Paid plan renewal manual hai; **auto-debit nahi**.
- Har period/event ka notification log hota hai, isliye schedule baar-baar run ho tab bhi duplicate email nahi bhejta.

## Email sender setup

`includes/subscription-email.php` authenticated SMTP use karta hai. Default mein Gmail SMTP (`smtp.gmail.com:465`, SSL) aur server `.env` ke `GMAIL_USER` / `GMAIL_APP_PASSWORD` use honge. `GMAIL_APP_PASSWORD` Gmail App Password hona chahiye; secret ko source code ya browser mein mat daalna.

Display name default **ZENTRO PAY GATEWAY** hai. Gmail recipient ko authenticated `GMAIL_USER` address bhi dikha sakta hai. Agar custom-domain SMTP use karna ho, hosting ke private environment mein yeh optional variables set kar sakte ho:

```ini
ZENTRO_SMTP_HOST=smtp.your-mail-provider.example
ZENTRO_SMTP_PORT=465
ZENTRO_SMTP_ENCRYPTION=ssl
ZENTRO_SMTP_USER=your-sender@your-domain.example
ZENTRO_SMTP_PASSWORD=keep-this-private
ZENTRO_MAIL_FROM=your-sender@your-domain.example
ZENTRO_MAIL_FROM_NAME=ZENTRO PAY GATEWAY
ZENTRO_APP_URL=https://your-real-website.example
ZENTRO_TIMEZONE=Asia/Kolkata
```

Custom SMTP variables sirf server-side `.env` / hosting secrets mein set karo. `ZENTRO_APP_URL` actual public domain hona chahiye, warna email CTA galat site par ja sakta hai. Default URL existing source mein mile gateway domain par fallback karta hai.

## Hosting par schedule

Is feature ko site ke server par PHP CLI cron chahiye; Manus/Sandbox mein permanent process start nahi kiya gaya. cPanel **Cron Jobs** mein:

- Schedule: `*/5 * * * *`
- Command: `/usr/bin/php /home/CPANEL_USERNAME/public_html/cron/subscription-notifications.php >> /home/CPANEL_USERNAME/zentro-subscription-notifications.log 2>&1`

Apni hosting mein PHP CLI aur website paths ke actual locations use karo. Log file ko `public_html` ke bahar rakho. Pehle manual preview chalao:

```bash
/usr/bin/php /home/CPANEL_USERNAME/public_html/cron/subscription-notifications.php --dry-run
```

Dry-run due events/user IDs dikhata hai, **email send nahi karta**. Script pehli normal run mein `subscription_email_notifications` table create karti hai, isliye site ke DB user ko table create karne ki permission honi chahiye.

## Deployment ke baad check

1. Updated source files upload karo; current `.env` ko overwrite karke secrets mat khona.
2. SMTP values server par verify karo. Is source package se koi test email abhi send nahi ki gayi.
3. `ZENTRO_APP_URL` ko apne live domain par set karo.
4. Dry-run chalao, phir cPanel cron enable karo.
5. Hosting log mein `sent`, `failed` aur SMTP error check karo. Failed delivery record cooldown ke baad retry hota hai.

### Important

Yeh source change hai; tumhari live hosting par upload/cron enable nahi kiya gaya. Cron aur valid SMTP configuration active hone ke baad hi automated emails jaana shuru honge. Gmail/SMTP provider ki sending limits aur inbox/spam delivery provider par depend karti hai.
