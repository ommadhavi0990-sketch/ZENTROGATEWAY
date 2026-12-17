# ZENTRO PAY GATEWAY — Final Space UI Update

## Is update mein

- Dashboard available screen width par expand hota hai. Right-side toast/panel compact floating notification rahega, layout ki width nahi lega.
- Checkout ke **actual `Payment received` overlay** mein space scene, planets, orbits, stars, spacecraft, premium glass card aur supplied ZENTRO logo hain; desktop/mobile par card fit hota hai. Purana pseudo-wordmark hata diya gaya hai.
- Landing page par rocket intro hai: rocket fly-through ke saath supplied logo drop/bounce karke bada hota hai. Intro khud close hota hai; `Skip intro` aur `Esc` bhi chalta hai.
- Browser cache ko old image reuse karne se rokne ke liye UI ab nayi, unique file **`zentro-logo-2026.png`** ko cache-busted URL se load karta hai. Canonical old logo filenames ki copies bhi supplied logo se replace ki gayi hain.

## Deploy karne ka tareeqa

1. Server ke existing project ka private backup bana lein.
2. Is ZIP ko extract karke `FAMAPI-preview/` folder ke **saare contents** apne existing website/application folder mein upload/replace karein. **`zentro-logo-2026.png` ko website document-root mein zaroor upload karein**, `index.php`, `dashboard.php` aur `pay.php` ke saath. `assets/zentro-logo-2026.png` compatibility copy bhi included hai.
3. Hosting ka existing PHP/database setup waise hi rakhein. Archive mein original source ka `.env` bhi shamil hai; ise public repository/chat ya kisi untrusted person ke saath share na karein.
4. Landing page, dashboard, payment links aur ek test payment ka received screen desktop/mobile par check karein. Agar purana UI rahe, confirm karein ki **yeh naya logo filename aur tino updated PHP pages** server par upload hue hain, phir hard refresh/cache clear karein.

> Yeh poora original source archive hai—sirf patch nahi. Original project files/assets ke saath `.env` bhi included hai, kyunki complete source manga gaya tha. Public release se pehle sensitive configuration ko remove/rotate karein.

## Naya splash aur ZENTRO brand refresh

- Website khulne se pehle wale launch splash mein pehle se text-wala circular logo ab custom **orbital Z** symbol se replace hai; `ZENTRO PAY GATEWAY` caption neeche alag, saaf spacing ke saath aata hai.
- Header aur footer mein brand name ab **ZENTRO PAY GATEWAY** hai. Header par neon cyan-violet-pink custom Z mark hai.
- Naya editable vector asset: `assets/zentro-z-mark.svg`.
- Is update ke liye server par `index.php` aur `assets/zentro-z-mark.svg` upload/replace karein. Existing dashboard mobile-layout fix bhi full source mein retained hai.

## Quota plans space-theme correction

Dashboard ke **Monthly plans / quota plans** tab par jo light cards reh gaye the, unhe dark space-card palette, cyan/violet highlights aur matching mobile layout diya gaya. Yeh sirf visual CSS update hai: plans paid hi hain; listed prices/quotas, choose-plan action, payment QR, purchase endpoint aur payment verification flow change nahi kiye gaye. Deploy karne ke liye updated `dashboard.php` upload karein.
