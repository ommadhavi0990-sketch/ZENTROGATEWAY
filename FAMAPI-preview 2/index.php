<?php
// ZENTRO PAY GATEWAY premium landing page v2. Functional PHP routes remain unchanged.
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>ZENTRO UPI Payment Gateway &amp; Verification API</title>
<meta name="description" content="Accept UPI collections with dynamic QR codes and verify payment status through the ZENTRO API. Read integration docs and build payment flows.">
<meta name="keywords" content="UPI payment gateway, UPI payment API, payment verification API, dynamic QR payments, payment collection API, India UPI collections">
<meta property="og:type" content="website">
<meta property="og:site_name" content="ZENTRO PAY GATEWAY">
<meta property="og:url" content="https://zentrogateway-xa17.onrender.com/">
<meta property="og:title" content="ZENTRO UPI Payment Gateway &amp; Verification API">
<meta property="og:description" content="Accept UPI collections with dynamic QR codes and verify payment status through the ZENTRO API.">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="ZENTRO UPI Payment Gateway &amp; Verification API">
<meta name="twitter:description" content="Accept UPI collections with dynamic QR codes and verify payment status through the ZENTRO API.">
<link rel="canonical" href="https://zentrogateway-xa17.onrender.com/">
<link rel="icon" type="image/png" href="/zentro-logo-2026.png?v=20261218">
<link rel="preload" as="image" href="/zentro-logo-circle.webp?v=20261218">
<meta name="theme-color" content="#030510">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700;800&family=DM+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@600;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
:root{--void:#030510;--panel:rgba(14,20,50,.58);--line:rgba(160,200,255,.15);--text:#f3f6ff;--muted:#9aa6c7;--cyan:#6ee7ff;--violet:#8b7cff;--pink:#ff5bd6;--gold:#f5c04a;--lime:#7dffb0;
--grad:linear-gradient(120deg,var(--cyan),var(--violet) 55%,var(--pink));--display:'Sora','Plus Jakarta Sans',system-ui,sans-serif;--body:'DM Sans',system-ui,-apple-system,sans-serif;--mono:'JetBrains Mono',ui-monospace,monospace;--max:1180px}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth;overflow-x:clip;-webkit-text-size-adjust:100%}
body{background:var(--void);color:var(--text);font-family:var(--body);line-height:1.6;overflow-x:hidden;-webkit-font-smoothing:antialiased}
a{color:inherit;text-decoration:none}img,svg{max-width:100%;display:block}
:focus-visible{outline:2px solid var(--cyan);outline-offset:3px;border-radius:8px}
.wrap{width:min(var(--max),100% - 36px);margin-inline:auto}
#stars{position:fixed;inset:0;width:100%;height:100%;z-index:0}
.aurora{position:fixed;inset:0;z-index:0;pointer-events:none;background:radial-gradient(60vw 50vh at 85% 6%,rgba(139,124,255,.26),transparent 70%),radial-gradient(50vw 45vh at 4% 48%,rgba(255,91,214,.14),transparent 70%),radial-gradient(55vw 40vh at 62% 100%,rgba(110,231,255,.14),transparent 70%)}
main,header,footer{position:relative;z-index:2}
section{padding:96px 0}
/* nav */
.nav{position:fixed;top:12px;left:0;right:0;z-index:60;display:flex;justify-content:center;padding-inline:12px}
.nav-in{width:min(1120px,100%);display:flex;align-items:center;justify-content:space-between;gap:14px;padding:9px 10px 9px 16px;border:1px solid var(--line);border-radius:999px;background:rgba(7,11,34,.6);backdrop-filter:blur(18px) saturate(1.4);-webkit-backdrop-filter:blur(18px) saturate(1.4);transition:background .3s,box-shadow .3s}
.nav.scrolled .nav-in{background:rgba(5,8,26,.88);box-shadow:0 12px 40px rgba(0,0,0,.5)}
.brand{display:flex;align-items:center;gap:10px;font:800 1.02rem var(--display);letter-spacing:.04em}
.brand img{width:34px;height:34px;border-radius:10px;box-shadow:0 0 0 1px var(--line),0 0 22px rgba(139,124,255,.5)}
.links{display:flex;align-items:center;gap:6px}
.links a{padding:9px 14px;border-radius:999px;color:#c3cdea;font-size:.92rem;font-weight:500;transition:.2s}
.links a:hover{color:#fff;background:rgba(255,255,255,.07)}
.links .cta-mini{background:var(--grad);color:#05071a;font-weight:800;box-shadow:0 8px 24px rgba(110,100,255,.4)}
.links .cta-mini:hover{filter:brightness(1.1);background:var(--grad);color:#05071a}
.burger{display:none;width:42px;height:42px;border-radius:50%;border:1px solid var(--line);background:rgba(255,255,255,.05);color:#fff;font-size:1.2rem;cursor:pointer}
/* buttons */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;min-height:50px;padding:0 26px;border-radius:16px;font:700 .98rem var(--display);cursor:pointer;border:0;transition:transform .2s,filter .2s,box-shadow .2s}
.btn.primary{background:var(--grad);color:#05071a;box-shadow:0 14px 40px rgba(110,100,255,.45)}
.btn.primary:hover{transform:translateY(-3px);filter:brightness(1.08);box-shadow:0 20px 50px rgba(110,100,255,.55)}
.btn.ghost{background:rgba(255,255,255,.06);color:#fff;border:1px solid var(--line)}
.btn.ghost:hover{background:rgba(255,255,255,.12);transform:translateY(-3px)}
.btn.wide{width:100%}
/* hero */
.hero{min-height:100svh;display:flex;align-items:center;padding:120px 0 70px}
.hero-grid{display:grid;grid-template-columns:1.08fr .92fr;gap:48px;align-items:center}
.pill{display:inline-flex;align-items:center;gap:9px;padding:7px 14px;border-radius:999px;border:1px solid var(--line);background:rgba(14,20,50,.6);font:600 .78rem var(--mono);color:#bcd0ff;letter-spacing:.04em}
.pill i{width:8px;height:8px;border-radius:50%;background:var(--lime);box-shadow:0 0 12px var(--lime);animation:pulse 1.8s infinite}
h1{font:800 clamp(2.5rem,6.2vw,4.9rem)/1.04 var(--display);letter-spacing:-.035em;margin:20px 0 20px}
.gt{background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent;background-size:200% 100%;animation:shift 6s linear infinite}
.lead{font-size:clamp(1.02rem,2vw,1.2rem);color:var(--muted);max-width:540px}
.hero-cta{display:flex;gap:14px;flex-wrap:wrap;margin:30px 0 26px}
.chips{display:flex;gap:10px;flex-wrap:wrap}
.chips span{padding:7px 13px;border-radius:999px;font-size:.8rem;color:#c9d6f7;border:1px solid var(--line);background:rgba(255,255,255,.04)}
/* phone */
.scene{position:relative;display:grid;place-items:center;min-height:540px}
.orbit{position:absolute;width:min(470px,96%);aspect-ratio:1;border-radius:50%;border:1px dashed rgba(139,124,255,.35);animation:spin 40s linear infinite}
.orbit:after{content:"";position:absolute;top:-7px;left:50%;width:14px;height:14px;border-radius:50%;background:var(--cyan);box-shadow:0 0 22px var(--cyan)}
.phone{position:relative;width:min(290px,78vw);aspect-ratio:9/16.6;border-radius:40px;padding:11px;background:linear-gradient(160deg,#1c2552,#0a0f2c);border:1px solid rgba(160,200,255,.3);box-shadow:0 40px 90px rgba(0,0,0,.65),0 0 80px rgba(110,100,255,.32);animation:float 6s ease-in-out infinite}
.screen{height:100%;border-radius:30px;background:linear-gradient(180deg,#0b1130,#060a20);padding:22px 18px;display:flex;flex-direction:column;align-items:center;text-align:center;overflow:hidden;position:relative}
.notch{position:absolute;top:9px;left:50%;width:76px;height:20px;margin-left:-38px;border-radius:12px;background:#02040f}
.pm{margin-top:20px;font:600 .72rem var(--mono);color:var(--muted);letter-spacing:.14em}
.pa{font:800 2.2rem var(--display);margin:6px 0 14px}
.qr{width:150px;height:150px;border-radius:18px;background:#fff;padding:10px;position:relative}
.qr svg{width:100%;height:100%}
.qr .scan{position:absolute;left:8px;right:8px;height:3px;border-radius:3px;background:var(--grad);box-shadow:0 0 14px var(--cyan);animation:scan 2.4s ease-in-out infinite}
.apps{display:flex;gap:8px;margin:14px 0 0}
.apps b{font:700 .66rem var(--body);padding:5px 9px;border-radius:8px;background:rgba(255,255,255,.08);color:#d7e2ff}
.wait{margin-top:auto;display:flex;align-items:center;gap:8px;padding:10px 14px;border-radius:12px;background:rgba(110,231,255,.08);border:1px solid var(--line);font:600 .74rem var(--mono);color:#bcd0ff}.wait i{width:8px;height:8px;border-radius:50%;background:var(--cyan);animation:pulse 1.2s infinite}
.ok{position:absolute;inset:0;background:linear-gradient(180deg,#0b1130,#06122a);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;opacity:0;animation:okc 7s 2.5s infinite}
.ok .tick{width:78px;height:78px;border-radius:50%;display:grid;place-items:center;font-size:2.3rem;background:linear-gradient(135deg,#34d399,#6ee7ff);color:#04201a;box-shadow:0 0 50px rgba(52,211,153,.6)}
.ok strong{font:800 1.15rem var(--display)}.ok small{color:var(--muted);font:500 .74rem var(--mono)}
.float-card{position:absolute;z-index:4;padding:11px 15px;border-radius:16px;background:rgba(10,15,40,.82);border:1px solid var(--line);backdrop-filter:blur(12px);font-size:.8rem;box-shadow:0 18px 40px rgba(0,0,0,.45);display:flex;align-items:center;gap:10px}
.float-card b{display:block;font:700 .86rem var(--display)}.float-card em{font-style:normal;color:var(--muted);font-size:.72rem}
.fc1{left:-4%;top:14%;animation:float 5s ease-in-out infinite}.fc2{right:-2%;bottom:16%;animation:float 6.5s .8s ease-in-out infinite}
.dot{width:34px;height:34px;border-radius:10px;display:grid;place-items:center;font-size:1rem}
/* stats */
.stats{padding:0 0 30px}
.stat-row{display:grid;grid-template-columns:repeat(4,1fr);gap:1px;border:1px solid var(--line);border-radius:24px;overflow:hidden;background:var(--line)}
.stat{background:rgba(7,11,34,.8);padding:26px 20px;text-align:center}
.stat b{display:block;font:800 clamp(1.7rem,3.4vw,2.5rem) var(--display);background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.stat span{color:var(--muted);font-size:.85rem}
/* headings */
.eyebrow{font:600 .78rem var(--mono);letter-spacing:.2em;color:var(--cyan);text-transform:uppercase}
.sh{text-align:center;max-width:680px;margin:0 auto 52px}
.sh h2{font:800 clamp(1.9rem,4.4vw,3.1rem)/1.1 var(--display);letter-spacing:-.025em;margin:12px 0 14px}
.sh p{color:var(--muted);font-size:1.05rem}
/* cards */
.grid3{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.card{position:relative;padding:28px;border-radius:24px;background:var(--panel);border:1px solid var(--line);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);transition:transform .3s,border-color .3s,box-shadow .3s;overflow:hidden}
.card:before{content:"";position:absolute;inset:0;background:radial-gradient(400px 160px at var(--mx,50%) -20%,rgba(139,124,255,.28),transparent 70%);opacity:0;transition:.3s}
.card:hover{transform:translateY(-6px);border-color:rgba(139,124,255,.55);box-shadow:0 26px 60px rgba(70,60,200,.3)}
.card:hover:before{opacity:1}
.ico{width:52px;height:52px;border-radius:16px;display:grid;place-items:center;font-size:1.5rem;margin-bottom:18px;background:linear-gradient(135deg,rgba(110,231,255,.2),rgba(139,124,255,.3));border:1px solid rgba(139,124,255,.4)}
.card h3{font:700 1.15rem var(--display);margin-bottom:8px}.card p{color:var(--muted);font-size:.95rem}
/* steps */
.steps{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;counter-reset:s}
.step{padding:26px;border-radius:24px;background:var(--panel);border:1px solid var(--line);position:relative}
.step:before{counter-increment:s;content:"0" counter(s);font:800 2.6rem var(--display);background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent;display:block;margin-bottom:8px}
.step h3{font:700 1.05rem var(--display);margin-bottom:6px}.step p{color:var(--muted);font-size:.9rem}
/* pricing */
.price-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;align-items:stretch}
.plan{padding:32px 28px;border-radius:28px;background:var(--panel);border:1px solid var(--line);display:flex;flex-direction:column;position:relative;transition:transform .3s,box-shadow .3s}
.plan:hover{transform:translateY(-6px)}
.plan.hot{background:linear-gradient(150deg,rgba(110,231,255,.14),rgba(139,124,255,.22) 55%,rgba(255,91,214,.14));border-color:rgba(139,124,255,.7);box-shadow:0 30px 80px rgba(80,70,230,.38)}
.badge{position:absolute;top:-13px;left:50%;transform:translateX(-50%);padding:5px 14px;border-radius:999px;background:var(--grad);color:#05071a;font:800 .7rem var(--display);letter-spacing:.1em;white-space:nowrap}
.plan h3{font:700 1.15rem var(--display);color:#cfd9fb}
.plan .pr{font:800 3rem var(--display);margin:10px 0 2px;letter-spacing:-.03em}.plan .pr small{font-size:.95rem;color:var(--muted);font-weight:500}
.plan .tx{color:var(--cyan);font-weight:700;margin-bottom:18px}
.plan ul{list-style:none;display:grid;gap:11px;margin-bottom:26px;flex:1}
.plan li{color:#c3cdea;font-size:.93rem;display:flex;gap:10px}.plan li:before{content:"✓";color:var(--lime);font-weight:800}
.topup{margin-top:26px;padding:26px;border-radius:26px;border:1px solid rgba(245,192,74,.45);background:linear-gradient(120deg,rgba(245,192,74,.1),rgba(139,124,255,.14))}
.topup h3{font:800 1.25rem var(--display);margin-bottom:4px}.topup>p{color:var(--muted);margin-bottom:18px;font-size:.92rem}
.tp-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:14px}
.tp{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:18px 20px;border-radius:18px;background:rgba(5,8,26,.6);border:1px solid var(--line)}
.tp b{font:800 1.5rem var(--display)}.tp b small{font-size:.8rem;color:var(--muted);font-weight:500}.tp span{font:800 1.2rem var(--display);color:var(--gold)}
/* code */
.split{display:grid;grid-template-columns:1fr 1.1fr;gap:44px;align-items:center}
.split h2{font:800 clamp(1.9rem,4vw,2.9rem)/1.1 var(--display);letter-spacing:-.025em;margin:12px 0 16px}
.split p{color:var(--muted);margin-bottom:24px}
.code{border-radius:22px;border:1px solid var(--line);background:#050820;overflow:hidden;box-shadow:0 30px 70px rgba(0,0,0,.5)}
.code-top{display:flex;gap:7px;padding:13px 16px;border-bottom:1px solid var(--line);align-items:center}
.code-top i{width:11px;height:11px;border-radius:50%;background:#ff5f57}.code-top i:nth-child(2){background:#febc2e}.code-top i:nth-child(3){background:#28c840}
.code-top span{margin-left:10px;font:500 .74rem var(--mono);color:var(--muted)}
.code pre{padding:20px;font:400 .82rem/1.75 var(--mono);color:#cdd9ff;overflow-x:auto;-webkit-overflow-scrolling:touch}
.code .k{color:var(--pink)}.code .s{color:var(--lime)}.code .c{color:#6b7aa8}
/* faq */
.faq{max-width:780px;margin:0 auto;display:grid;gap:12px}
details{border-radius:18px;border:1px solid var(--line);background:var(--panel);padding:0 22px;transition:.25s}
details[open]{border-color:rgba(139,124,255,.55)}
summary{cursor:pointer;list-style:none;padding:19px 0;font:700 1rem var(--display);display:flex;justify-content:space-between;gap:14px;align-items:center}
summary::-webkit-details-marker{display:none}summary:after{content:"+";font-size:1.4rem;color:var(--cyan);transition:.25s}
details[open] summary:after{transform:rotate(45deg)}
details p{color:var(--muted);padding-bottom:20px;font-size:.95rem}
/* cta */
.cta{padding:70px 28px;border-radius:34px;text-align:center;border:1px solid rgba(139,124,255,.5);background:radial-gradient(500px 220px at 50% 0,rgba(139,124,255,.38),transparent 70%),var(--panel)}
.cta h2{font:800 clamp(1.9rem,4.4vw,3.2rem)/1.1 var(--display);letter-spacing:-.025em;margin-bottom:14px}.cta p{color:var(--muted);max-width:520px;margin:0 auto 28px}
footer{padding:50px 0 34px;border-top:1px solid var(--line);margin-top:70px}
.f-top{display:flex;justify-content:space-between;gap:20px;flex-wrap:wrap;align-items:center}
.f-links{display:flex;gap:22px;flex-wrap:wrap;color:var(--muted);font-size:.92rem}.f-links a:hover{color:#fff}
.f-bot{margin-top:26px;display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;color:#6f7ca6;font-size:.8rem}
.tg{position:fixed;right:16px;bottom:calc(16px + env(safe-area-inset-bottom));z-index:55;width:54px;height:54px;border-radius:50%;display:grid;place-items:center;background:linear-gradient(135deg,#29b6f6,#0288d1);box-shadow:0 12px 34px rgba(2,136,209,.55);transition:.2s}.tg:hover{transform:scale(1.1)}
.rv{opacity:0;transform:translateY(28px);transition:opacity .8s cubic-bezier(.2,.8,.2,1),transform .8s cubic-bezier(.2,.8,.2,1)}.rv.in{opacity:1;transform:none}
.hero .pill,.hero h1,.hero .lead,.hero-cta,.chips,.scene{opacity:0;transform:translateY(24px)}
.ready .hero .pill,.ready .hero h1,.ready .hero .lead,.ready .hero-cta,.ready .chips,.ready .scene{animation:rise .9s cubic-bezier(.2,.8,.2,1) forwards}
.ready .hero h1{animation-delay:.12s}.ready .hero .lead{animation-delay:.24s}.ready .hero-cta{animation-delay:.36s}.ready .chips{animation-delay:.48s}.ready .scene{animation-delay:.3s}
@keyframes rise{to{opacity:1;transform:none}}@keyframes float{50%{transform:translateY(-14px)}}@keyframes spin{to{transform:rotate(360deg)}}@keyframes shift{to{background-position:200% 0}}@keyframes pulse{50%{opacity:.35}}
@keyframes scan{0%,100%{top:10px}50%{top:calc(100% - 13px)}}@keyframes okc{0%,8%{opacity:0}14%,46%{opacity:1}54%,100%{opacity:0}}
/* responsive */
@media(max-width:1020px){.hero-grid,.split{grid-template-columns:1fr}.hero{padding-top:110px;text-align:center}.lead{margin-inline:auto}.hero-cta,.chips{justify-content:center}.scene{min-height:500px}.grid3,.price-grid{grid-template-columns:repeat(2,1fr)}.steps{grid-template-columns:repeat(2,1fr)}.stat-row{grid-template-columns:repeat(2,1fr)}}
@media(max-width:760px){section{padding:68px 0}.burger{display:block}.links{position:absolute;top:calc(100% + 10px);left:12px;right:12px;flex-direction:column;align-items:stretch;padding:12px;border-radius:24px;background:rgba(5,8,26,.97);border:1px solid var(--line);display:none}.links.open{display:flex}.links a{padding:14px;text-align:center}.grid3,.price-grid,.steps,.tp-grid{grid-template-columns:1fr}.fc1{left:0}.fc2{right:0}.hero-cta .btn{flex:1 1 100%}.f-top,.f-bot{flex-direction:column;align-items:flex-start}.cta{padding:48px 20px}.plan.hot{order:-1}}
@media(max-width:380px){.float-card{display:none}}
@media(prefers-reduced-motion:reduce){*{animation-duration:.01ms!important;animation-iteration-count:1!important}.rv,.hero .pill,.hero h1,.hero .lead,.hero-cta,.chips,.scene{opacity:1;transform:none}}
</style>
<style id="zentro-premium-splash">
/* ZENTRO premium launch splash: rocket flies in, drops the logo, logo bounces up to full size.
   Only transform/opacity are animated (GPU composited) = smooth, no lag. */
#launchSplash{position:fixed;inset:0;z-index:100000;display:flex;flex-direction:column;align-items:center;justify-content:center;overflow:hidden;contain:layout paint;background:radial-gradient(ellipse 70% 55% at 50% 46%,#0d1d52 0,#060c28 52%,#02040f 100%);opacity:1;visibility:visible;transform:translateZ(0);transition:opacity .6s cubic-bezier(.4,0,.2,1),visibility .6s;animation:spFallbackOut .6s 6.5s ease forwards}
#launchSplash.splash-exit{opacity:0;visibility:hidden;pointer-events:none;animation:none}
#launchSplash.splash-exit .sp-center{transform:scale(1.06);transition:transform .6s cubic-bezier(.4,0,.2,1)}
#launchSplash .sp-stars{position:absolute;inset:0;pointer-events:none;opacity:.85;background-image:url("data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20width='600'%20height='600'%3E%3Ccircle%20cx='339'%20cy='162'%20r='1'%20fill='%23ffffff'%20fill-opacity='0.35'/%3E%3Ccircle%20cx='556'%20cy='104'%20r='1'%20fill='%23ffffff'%20fill-opacity='0.35'/%3E%3Ccircle%20cx='227'%20cy='46'%20r='0.6'%20fill='%23ffffff'%20fill-opacity='0.9'/%3E%3Ccircle%20cx='79'%20cy='254'%20r='0.6'%20fill='%23ffffff'%20fill-opacity='0.9'/%3E%3Ccircle%20cx='587'%20cy='134'%20r='0.8'%20fill='%23ffffff'%20fill-opacity='0.35'/%3E%3Ccircle%20cx='414'%20cy='58'%20r='0.8'%20fill='%23ffffff'%20fill-opacity='0.35'/%3E%3Ccircle%20cx='144'%20cy='304'%20r='1'%20fill='%23ffffff'%20fill-opacity='0.5'/%3E%3Ccircle%20cx='128'%20cy='592'%20r='1'%20fill='%23ffffff'%20fill-opacity='0.5'/%3E%3Ccircle%20cx='592'%20cy='200'%20r='1'%20fill='%23ffffff'%20fill-opacity='0.35'/%3E%3Ccircle%20cx='72'%20cy='585'%20r='0.6'%20fill='%23ffffff'%20fill-opacity='0.5'/%3E%3Ccircle%20cx='552'%20cy='445'%20r='1'%20fill='%23ffffff'%20fill-opacity='0.9'/%3E%3Ccircle%20cx='472'%20cy='378'%20r='1'%20fill='%23bfeaff'%20fill-opacity='0.5'/%3E%3Ccircle%20cx='257'%20cy='91'%20r='1.3'%20fill='%23ffffff'%20fill-opacity='0.7'/%3E%3Ccircle%20cx='514'%20cy='359'%20r='1'%20fill='%23ffffff'%20fill-opacity='0.7'/%3E%3Ccircle%20cx='82'%20cy='128'%20r='1.3'%20fill='%23bfeaff'%20fill-opacity='0.9'/%3E%3Ccircle%20cx='358'%20cy='163'%20r='1'%20fill='%23ffffff'%20fill-opacity='0.9'/%3E%3Ccircle%20cx='87'%20cy='579'%20r='1.3'%20fill='%23d2c8ff'%20fill-opacity='0.7'/%3E%3Ccircle%20cx='366'%20cy='516'%20r='1.3'%20fill='%23ffffff'%20fill-opacity='0.9'/%3E%3Ccircle%20cx='103'%20cy='284'%20r='1'%20fill='%23ffffff'%20fill-opacity='0.35'/%3E%3Ccircle%20cx='325'%20cy='464'%20r='1'%20fill='%23d2c8ff'%20fill-opacity='0.9'/%3E%3Ccircle%20cx='31'%20cy='480'%20r='1'%20fill='%23ffffff'%20fill-opacity='0.5'/%3E%3Ccircle%20cx='127'%20cy='513'%20r='0.6'%20fill='%23d2c8ff'%20fill-opacity='0.5'/%3E%3Ccircle%20cx='140'%20cy='261'%20r='1'%20fill='%23ffffff'%20fill-opacity='0.9'/%3E%3Ccircle%20cx='90'%20cy='178'%20r='1'%20fill='%23ffffff'%20fill-opacity='0.9'/%3E%3Ccircle%20cx='292'%20cy='148'%20r='1'%20fill='%23ffffff'%20fill-opacity='0.7'/%3E%3Ccircle%20cx='375'%20cy='397'%20r='0.8'%20fill='%23ffffff'%20fill-opacity='0.5'/%3E%3Ccircle%20cx='188'%20cy='162'%20r='0.8'%20fill='%23ffffff'%20fill-opacity='0.5'/%3E%3Ccircle%20cx='504'%20cy='194'%20r='1'%20fill='%23ffffff'%20fill-opacity='0.7'/%3E%3Ccircle%20cx='157'%20cy='437'%20r='1.3'%20fill='%23ffffff'%20fill-opacity='0.7'/%3E%3Ccircle%20cx='587'%20cy='334'%20r='0.8'%20fill='%23ffffff'%20fill-opacity='0.35'/%3E%3Ccircle%20cx='580'%20cy='409'%20r='1'%20fill='%23ffffff'%20fill-opacity='0.9'/%3E%3Ccircle%20cx='114'%20cy='501'%20r='1'%20fill='%23bfeaff'%20fill-opacity='0.35'/%3E%3Ccircle%20cx='76'%20cy='221'%20r='1'%20fill='%23ffffff'%20fill-opacity='0.5'/%3E%3Ccircle%20cx='356'%20cy='61'%20r='0.6'%20fill='%23ffffff'%20fill-opacity='0.35'/%3E%3Ccircle%20cx='162'%20cy='557'%20r='0.6'%20fill='%23ffffff'%20fill-opacity='0.7'/%3E%3Ccircle%20cx='34'%20cy='80'%20r='0.8'%20fill='%23bfeaff'%20fill-opacity='0.9'/%3E%3Ccircle%20cx='266'%20cy='363'%20r='1.3'%20fill='%23ffffff'%20fill-opacity='0.7'/%3E%3Ccircle%20cx='133'%20cy='126'%20r='1'%20fill='%23ffffff'%20fill-opacity='0.9'/%3E%3Ccircle%20cx='503'%20cy='327'%20r='0.6'%20fill='%23ffffff'%20fill-opacity='0.5'/%3E%3Ccircle%20cx='358'%20cy='279'%20r='1'%20fill='%23ffffff'%20fill-opacity='0.5'/%3E%3Ccircle%20cx='31'%20cy='218'%20r='1.3'%20fill='%23bfeaff'%20fill-opacity='0.7'/%3E%3Ccircle%20cx='564'%20cy='35'%20r='1.3'%20fill='%23ffffff'%20fill-opacity='0.7'/%3E%3Ccircle%20cx='275'%20cy='538'%20r='1'%20fill='%23d2c8ff'%20fill-opacity='0.5'/%3E%3Ccircle%20cx='236'%20cy='553'%20r='1.3'%20fill='%23bfeaff'%20fill-opacity='0.7'/%3E%3Ccircle%20cx='207'%20cy='253'%20r='1'%20fill='%23bfeaff'%20fill-opacity='0.5'/%3E%3Ccircle%20cx='538'%20cy='512'%20r='1'%20fill='%23ffffff'%20fill-opacity='0.35'/%3E%3C/svg%3E");background-size:600px 600px}
#launchSplash .sp-glow{position:absolute;left:50%;top:46%;width:min(120vw,720px);aspect-ratio:1;margin:calc(min(120vw,720px)/-2) 0 0 calc(min(120vw,720px)/-2);border-radius:50%;pointer-events:none;background:radial-gradient(circle,rgba(70,110,255,.30) 0,rgba(110,231,255,.10) 32%,transparent 66%);opacity:0;will-change:transform,opacity}
#launchSplash .sp-center{position:relative;z-index:2;display:flex;flex-direction:column;align-items:center;gap:clamp(20px,3.6vh,32px);will-change:transform}
/* --- rocket --- */
#launchSplash .sp-rocket{position:absolute;z-index:6;left:50%;top:13%;width:clamp(58px,12vw,88px);aspect-ratio:64/112;margin-left:calc(clamp(58px,12vw,88px)/-2);opacity:0;will-change:transform,opacity;pointer-events:none}
#launchSplash .sp-rocket svg{display:block;width:100%;height:100%;overflow:visible}
#launchSplash .sp-flame{position:absolute;left:50%;top:92%;width:46%;height:92%;margin-left:-23%;transform-origin:50% 0;pointer-events:none;will-change:transform}
#launchSplash .sp-flame:before,#launchSplash .sp-flame:after{content:"";position:absolute;left:0;right:0;top:0;bottom:0;border-radius:50% 50% 55% 55%/18% 18% 82% 82%}
#launchSplash .sp-flame:before{background:linear-gradient(180deg,#fff 0,#9cf3ff 22%,#6ee7ff 45%,#8b7cff 72%,rgba(255,91,214,0) 100%);clip-path:polygon(0 0,100% 0,78% 55%,50% 100%,22% 55%)}
#launchSplash .sp-flame:after{left:-45%;right:-45%;top:-10%;bottom:-18%;background:radial-gradient(ellipse at 50% 12%,rgba(110,231,255,.55),rgba(139,124,255,.22) 48%,transparent 72%)}
/* --- logo (lands in a fixed slot so layout never jumps) --- */
#launchSplash .sp-slot{position:relative;width:clamp(168px,44vw,236px);aspect-ratio:1}
#launchSplash .sp-stage{position:absolute;inset:0;opacity:0;transform-origin:50% 100%;will-change:transform,opacity}
#launchSplash .sp-logo{position:relative;display:block;width:100%;height:100%;border-radius:50%;overflow:hidden;box-shadow:0 0 0 1px rgba(110,231,255,.35),0 14px 50px rgba(0,0,0,.65)}
#launchSplash .sp-logo img{display:block;width:100%;height:100%;object-fit:cover;border-radius:50%;user-select:none;-webkit-user-drag:none}
#launchSplash .sp-shine{position:absolute;inset:0;border-radius:50%;pointer-events:none;background:linear-gradient(105deg,transparent 35%,rgba(255,255,255,.36) 50%,transparent 65%);transform:translateX(-120%);will-change:transform}
#launchSplash .sp-ring,#launchSplash .sp-halo{position:absolute;inset:-11px;border-radius:50%;pointer-events:none}
#launchSplash .sp-halo{border:1px solid rgba(110,231,255,.22);opacity:0}
#launchSplash .sp-ring{opacity:0;background:conic-gradient(from 0deg,transparent 0 50%,rgba(110,231,255,0) 52%,#6ee7ff 80%,#a99bff 93%,#fff 100%);-webkit-mask:radial-gradient(farthest-side,transparent calc(100% - 3px),#000 calc(100% - 2.5px));mask:radial-gradient(farthest-side,transparent calc(100% - 3px),#000 calc(100% - 2.5px));will-change:transform,opacity}
#launchSplash .sp-shock{position:absolute;left:4%;right:4%;bottom:-10px;height:30px;border-radius:50%;border:2px solid rgba(110,231,255,.8);opacity:0;pointer-events:none;will-change:transform,opacity}
#launchSplash .sp-brand{text-align:center;color:#eaf7ff;font:800 clamp(.8rem,3.4vw,1.05rem)/1.3 'Plus Jakarta Sans',sans-serif;letter-spacing:.26em;text-indent:.26em;opacity:0;will-change:transform,opacity}
#launchSplash .sp-brand span{display:block;margin-top:9px;color:#8fbfe0;font:500 .6rem/1.2 'DM Mono',monospace;letter-spacing:.24em;text-indent:.24em}
#launchSplash .sp-bar{width:clamp(110px,30vw,150px);height:2px;border-radius:2px;background:rgba(140,190,255,.16);overflow:hidden;opacity:0}
#launchSplash .sp-bar i{display:block;width:100%;height:100%;border-radius:2px;background:linear-gradient(90deg,#6ee7ff,#8b7cff,#ff5bd6);transform:scaleX(0);transform-origin:left;will-change:transform}
#launchSplash .splash-skip{position:absolute;z-index:10;right:clamp(14px,3vw,38px);top:clamp(14px,3vh,30px);padding:9px 14px;border:1px solid rgba(168,213,255,.25);border-radius:999px;background:rgba(5,14,34,.7);color:#c8dcf3;font:600 .68rem 'Plus Jakarta Sans',sans-serif;cursor:pointer}
#launchSplash .splash-skip:hover{border-color:#6ee7ff;color:#6ee7ff}
/* Timeline (starts once the logo image is decoded -> class sp-go):
   0.0s rocket flies in | 1.0s logo released | 1.74/2.24/2.63/2.93s four landings, growing each time | 3.0s ring+shine+title | 4.5s exit */
#launchSplash.sp-go .sp-glow{animation:spGlowIn 1.2s .05s ease-out forwards,spBreathe 3.2s 1.3s ease-in-out infinite}
#launchSplash.sp-go .sp-rocket{animation:spRocket 2.5s cubic-bezier(.4,0,.6,1) forwards}
#launchSplash.sp-go .sp-flame{animation:spFlame .14s ease-in-out infinite alternate}
#launchSplash.sp-go .sp-stage{animation:spDrop 2.3s 1s linear forwards}
#launchSplash.sp-go .sp-shock{animation:spShock .6s 1.74s ease-out,spShock .6s 2.24s ease-out,spShock .6s 2.63s ease-out,spShock .7s 2.93s ease-out}
#launchSplash.sp-go .sp-ring{animation:spRingIn .5s 3s ease-out forwards,spSpin 1.7s 3s linear infinite}
#launchSplash.sp-go .sp-halo{animation:spFadeIn .7s 3s ease-out forwards}
#launchSplash.sp-go .sp-shine{animation:spShine .95s 3.15s cubic-bezier(.4,0,.2,1) forwards}
#launchSplash.sp-go .sp-brand{animation:spRise .7s 3s cubic-bezier(.16,1,.3,1) forwards}
#launchSplash.sp-go .sp-bar{animation:spFadeIn .4s .3s ease-out forwards}
#launchSplash.sp-go .sp-bar i{animation:spProgress 4.1s .3s cubic-bezier(.3,.1,.3,1) forwards}
@keyframes spRocket{
 0%{opacity:0;transform:translate3d(-58vw,78vh,0) rotate(40deg) scale(.7);animation-timing-function:cubic-bezier(.2,.75,.3,1)}
 4%{opacity:1}
 40%{opacity:1;transform:translate3d(0,0,0) rotate(0) scale(1)}
 50%{transform:translate3d(0,-7px,0) rotate(-1.5deg)}
 58%{opacity:1;transform:translate3d(0,-3px,0) rotate(1deg);animation-timing-function:cubic-bezier(.5,0,.9,.4)}
 93%{opacity:1}
 100%{opacity:0;transform:translate3d(6vw,-88vh,0) rotate(6deg) scale(1.12)}}
@keyframes spFlame{from{transform:scaleY(.82) scaleX(.94)}to{transform:scaleY(1.12) scaleX(1.04)}}
@keyframes spDrop{
 0%{opacity:0;transform:translate3d(0,calc(var(--drop,220px)*-1),0) scale(.2);animation-timing-function:linear}
 2%{opacity:1;transform:translate3d(0,calc(var(--drop,220px)*-1),0) scale(.2);animation-timing-function:cubic-bezier(.5,0,1,.6)}
 32%{opacity:1;transform:translate3d(0,0,0) scale(.53,.37);animation-timing-function:cubic-bezier(0,.5,.4,1)}
 44%{transform:translate3d(0,-92px,0) scale(.57,.58);animation-timing-function:cubic-bezier(.5,0,1,.6)}
 54%{transform:translate3d(0,0,0) scale(.77,.52);animation-timing-function:cubic-bezier(0,.5,.4,1)}
 63%{transform:translate3d(0,-54px,0) scale(.73,.74);animation-timing-function:cubic-bezier(.5,0,1,.6)}
 71%{transform:translate3d(0,0,0) scale(.95,.7);animation-timing-function:cubic-bezier(0,.5,.4,1)}
 78%{transform:translate3d(0,-26px,0) scale(.91,.93);animation-timing-function:cubic-bezier(.5,0,1,.6)}
 84%{transform:translate3d(0,0,0) scale(1.13,.9);animation-timing-function:cubic-bezier(0,.5,.4,1)}
 92%{transform:translate3d(0,-7px,0) scale(1.02,1.05);animation-timing-function:cubic-bezier(.5,0,1,.6)}
 100%{opacity:1;transform:translate3d(0,0,0) scale(1)}}
@keyframes spShock{0%{opacity:.9;transform:scale(.3,.3)}100%{opacity:0;transform:scale(1.7,1.25)}}
@keyframes spGlowIn{from{opacity:0;transform:scale(.7)}to{opacity:1;transform:scale(1)}}
@keyframes spBreathe{50%{transform:scale(1.07);opacity:.82}}
@keyframes spRingIn{to{opacity:1}}
@keyframes spSpin{to{transform:rotate(360deg)}}
@keyframes spFadeIn{to{opacity:1}}
@keyframes spRise{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:translateY(0)}}
@keyframes spShine{to{transform:translateX(120%)}}
@keyframes spProgress{to{transform:scaleX(1)}}
@keyframes spFallbackOut{to{opacity:0;visibility:hidden;pointer-events:none}}
@media(prefers-reduced-motion:reduce){
 #launchSplash{animation:spFallbackOut .35s 1.6s ease forwards}
 #launchSplash .sp-glow,#launchSplash .sp-stage,#launchSplash .sp-brand,#launchSplash .sp-bar,#launchSplash .sp-halo,#launchSplash .sp-ring{animation:none!important;opacity:1}
 #launchSplash .sp-rocket,#launchSplash .sp-ring,#launchSplash .sp-shine,#launchSplash .sp-shock{display:none}
 #launchSplash .sp-stage{transform:none}
 #launchSplash .sp-bar i{animation:none!important;transform:scaleX(1)}
}
</style>
<style id="zentro-cosmos-v4">
/* ===== ZENTRO COSMOS v4 : landing upgrade (splash untouched) ===== */
@property --zxa{syntax:'<angle>';inherits:false;initial-value:0deg}
body{background:#02030b}
.zx-progress{position:fixed;left:0;right:0;top:0;height:3px;z-index:90;pointer-events:none}
.zx-progress i{display:block;height:100%;transform-origin:0 50%;transform:scaleX(0);background:linear-gradient(90deg,var(--cyan),var(--violet),var(--pink));box-shadow:0 0 14px rgba(139,124,255,.9)}
.zx-cosmos{position:fixed;inset:0;z-index:0;pointer-events:none;overflow:hidden}
.zx-cosmos .zp{position:absolute;border-radius:50%;will-change:transform}
.zp1{width:clamp(180px,26vw,380px);aspect-ratio:1;right:-5%;top:14%;background:radial-gradient(circle at 30% 26%,#c4f7ff,#4f78ee 36%,#1b1463 70%,#05031a);box-shadow:0 0 120px rgba(110,231,255,.22),inset -30px -22px 60px rgba(0,0,0,.6);opacity:.55;transform:translate3d(0,calc(var(--sy,0)*-.07px),0)}
.zp1:after{content:'';position:absolute;left:-42%;right:-42%;top:44%;height:15%;border-radius:50%;border:2px solid rgba(190,230,255,.4);transform:rotate(-14deg);box-shadow:0 0 30px rgba(110,231,255,.2)}
.zp2{width:clamp(70px,9vw,130px);aspect-ratio:1;left:4%;top:62%;background:radial-gradient(circle at 32% 28%,#ffd0f2,#d24fb7 42%,#4a1456 78%,#13041a);box-shadow:0 0 70px rgba(255,91,214,.3),inset -12px -9px 26px rgba(0,0,0,.55);opacity:.6;transform:translate3d(0,calc(var(--sy,0)*-.14px),0)}
.zp3{width:clamp(40px,5vw,70px);aspect-ratio:1;left:46%;top:92%;background:radial-gradient(circle at 34% 30%,#fff2c4,#e0a93a 44%,#5c3a0a 80%,#1a0f02);box-shadow:0 0 50px rgba(245,192,74,.28);opacity:.55;transform:translate3d(0,calc(var(--sy,0)*-.22px),0)}
.zx-cosmos .zs{position:absolute;width:150px;height:1.5px;background:linear-gradient(90deg,transparent,#fff 60%,var(--cyan));opacity:0;animation:zxsh 8s linear infinite}
.zs1{left:66%;top:8%}.zs2{left:30%;top:24%;animation-delay:4s}.zs3{left:80%;top:52%;animation-delay:6.2s}
@keyframes zxsh{0%{opacity:0;transform:translate3d(0,0,0) rotate(-28deg)}3%{opacity:1}12%{opacity:0;transform:translate3d(-340px,190px,0) rotate(-28deg)}100%{opacity:0}}
/* hero extras */
.hero h1{filter:drop-shadow(0 0 28px rgba(139,124,255,.22))}
.hx{position:absolute;inset:0;pointer-events:none;transform:translate3d(var(--tx,0),var(--ty,0),0);transition:transform .25s ease-out}
.hx-planet{position:absolute;right:-2%;top:2%;width:112px;aspect-ratio:1;border-radius:50%;background:radial-gradient(circle at 30% 26%,#b8f6ff,#4a74e8 38%,#1b1560 72%,#06041a);box-shadow:0 0 60px rgba(110,231,255,.3),inset -12px -9px 24px rgba(0,0,0,.55);animation:zxbob 7s ease-in-out infinite alternate}
.hx-planet:after{content:'';position:absolute;left:-40%;right:-40%;top:42%;height:16%;border-radius:50%;border:2px solid rgba(190,230,255,.55);transform:rotate(-16deg);box-shadow:0 0 18px rgba(110,231,255,.3)}
.hx-moon{position:absolute;left:0;bottom:12%;width:54px;aspect-ratio:1;border-radius:50%;background:radial-gradient(circle at 32% 28%,#ffd0f2,#d24fb7 44%,#4a1456 80%,#13041a);box-shadow:0 0 36px rgba(255,91,214,.34);animation:zxbob 9s 1s ease-in-out infinite alternate-reverse}
.hx-sat{position:absolute;left:50%;top:50%;width:min(560px,112%);aspect-ratio:1;margin:calc(min(560px,112%)/-2) 0 0 calc(min(560px,112%)/-2);border-radius:50%;border:1px solid rgba(110,231,255,.14);animation:zxrot 34s linear infinite}
.hx-sat:after{content:'';position:absolute;left:50%;top:-5px;width:10px;height:10px;margin-left:-5px;border-radius:50%;background:var(--cyan);box-shadow:0 0 16px 3px rgba(110,231,255,.8)}
@keyframes zxbob{to{transform:translate3d(0,-14px,0)}}
@keyframes zxrot{to{transform:rotate(360deg)}}
/* marquee strip */
.zx-strip{padding:6px 0 34px!important;overflow:hidden;-webkit-mask:linear-gradient(90deg,transparent,#000 12%,#000 88%,transparent);mask:linear-gradient(90deg,transparent,#000 12%,#000 88%,transparent)}
.zx-track{display:flex;width:max-content;animation:zxmq 38s linear infinite}
.zx-set{display:flex;align-items:center;gap:44px;padding-right:44px;flex:none}
.zx-set span{display:flex;align-items:center;gap:11px;font:700 1.05rem var(--display);color:#c9d6f5;white-space:nowrap;letter-spacing:-.01em}
.zx-set span img{width:30px;height:30px;border-radius:9px;background:#fff;padding:3px}
.zx-set span.sep{color:var(--violet);font-size:.9rem}
@keyframes zxmq{to{transform:translate3d(-50%,0,0)}}
/* cards: no backdrop blur (lag-free), spotlight + gradient edge */
.card,.step,.plan,.tp,.topup,.code,details{-webkit-backdrop-filter:none!important;backdrop-filter:none!important}
.card,.step,.plan{background:linear-gradient(165deg,rgba(18,26,66,.72),rgba(7,11,34,.82))!important;transition:transform .35s cubic-bezier(.2,.8,.2,1),border-color .35s,box-shadow .35s!important}
.card:before{background:radial-gradient(320px circle at var(--mx,50%) var(--my,0%),rgba(110,231,255,.16),transparent 60%)!important;opacity:0;transition:opacity .3s!important;content:'';position:absolute;inset:0;pointer-events:none}
.card:hover:before{opacity:1!important}
.card.in:hover,.card.in:hover,.card:hover{transform:translate3d(0,-6px,0)!important;border-color:rgba(110,231,255,.45)!important;box-shadow:0 26px 60px rgba(0,0,0,.45),0 0 40px rgba(88,76,255,.2)!important}
.ico{box-shadow:0 0 26px rgba(139,124,255,.28),inset 0 1px 0 rgba(255,255,255,.2)}
@media(min-width:1021px){.grid3{grid-template-columns:repeat(6,1fr)}.grid3 .card{grid-column:span 2}.grid3 .card:nth-child(1),.grid3 .card:nth-child(4){grid-column:span 3}.grid3 .card:nth-child(1) h3,.grid3 .card:nth-child(4) h3{font-size:1.35rem}}
/* steps: constellation line that fills on scroll */
.steps{position:relative}
.steps:before{content:'';position:absolute;left:8%;right:8%;top:49px;height:2px;border-radius:2px;background:linear-gradient(90deg,var(--cyan),var(--violet),var(--pink));transform-origin:0 50%;transform:scaleX(var(--p,0));opacity:.75;box-shadow:0 0 14px rgba(139,124,255,.8)}
.steps:after{content:'';position:absolute;left:8%;right:8%;top:49px;height:2px;border-radius:2px;background:rgba(160,200,255,.12);z-index:0}
.step{z-index:1;overflow:hidden}
.step.in:hover,.step:hover{transform:translate3d(0,-5px,0)!important;border-color:rgba(139,124,255,.55)!important;box-shadow:0 22px 50px rgba(0,0,0,.4),0 0 36px rgba(139,124,255,.22)}
@media(max-width:1020px){.steps:before,.steps:after{display:none}}
/* pricing */
.plan.in:hover,.plan:hover{transform:translate3d(0,-8px,0)!important}
.plan.hot{position:relative;border:0!important;background:linear-gradient(165deg,rgba(26,34,92,.92),rgba(10,14,44,.96))!important;box-shadow:0 34px 90px rgba(80,70,230,.42),0 0 70px rgba(110,231,255,.14)!important}
.plan.hot:before{content:'';position:absolute;inset:0;border-radius:inherit;padding:2px;pointer-events:none;background:conic-gradient(from var(--zxa),rgba(110,231,255,0) 0 40%,#6ee7ff 58%,#8b7cff 72%,#ff5bd6 88%,rgba(255,91,214,0));-webkit-mask:linear-gradient(#000 0 0) content-box,linear-gradient(#000 0 0);-webkit-mask-composite:xor;mask-composite:exclude;animation:zxspin 6s linear infinite}
@keyframes zxspin{to{--zxa:360deg}}
.plan .pr{font-family:var(--display);letter-spacing:-.04em}
.tp{transition:transform .3s,border-color .3s}.tp:hover{transform:translate3d(0,-3px,0);border-color:rgba(245,192,74,.6)}
/* stats */
.stat-row{position:relative}
.stat b{filter:drop-shadow(0 0 18px rgba(139,124,255,.45))}
/* final CTA as planet horizon */
.cta{position:relative;overflow:hidden;border:0!important;background:radial-gradient(520px 240px at 50% 0,rgba(139,124,255,.42),transparent 70%),linear-gradient(180deg,rgba(14,20,56,.9),rgba(5,8,28,.96))!important;box-shadow:0 0 90px rgba(88,76,255,.22)}
.cta:before{content:'';position:absolute;inset:0;border-radius:inherit;padding:1.5px;pointer-events:none;background:conic-gradient(from var(--zxa),rgba(110,231,255,0) 0 45%,#6ee7ff 62%,#8b7cff 78%,#ff5bd6 92%,rgba(255,91,214,0));-webkit-mask:linear-gradient(#000 0 0) content-box,linear-gradient(#000 0 0);-webkit-mask-composite:xor;mask-composite:exclude;animation:zxspin 8s linear infinite}
.cta:after{content:'';position:absolute;left:-10%;right:-10%;bottom:-210px;height:280px;border-radius:50%;background:radial-gradient(ellipse at 50% 0,rgba(110,231,255,.35),rgba(139,124,255,.18) 40%,transparent 70%);border-top:1px solid rgba(190,230,255,.45);pointer-events:none}
.cta>*{position:relative;z-index:1}
/* buttons */
.btn.primary{position:relative;overflow:hidden}
.btn.primary:after{content:'';position:absolute;top:0;bottom:0;left:0;width:40%;background:linear-gradient(100deg,transparent,rgba(255,255,255,.35),transparent);transform:translateX(-140%) skewX(-18deg);animation:zxbtn 4.5s 2s ease-in-out infinite}
@keyframes zxbtn{0%,60%{transform:translateX(-140%) skewX(-18deg)}100%{transform:translateX(420%) skewX(-18deg)}}
/* smoother reveals */
.rv{transform:translate3d(0,34px,0) scale(.985)!important;transition:opacity .9s cubic-bezier(.2,.8,.2,1),transform .9s cubic-bezier(.2,.8,.2,1)!important}
.rv.in{opacity:1;transform:none!important}
/* perf: skip rendering far sections until near */
#features,#how,#pricing,#api,footer{content-visibility:auto;contain-intrinsic-size:auto 640px}
.sh h2{text-shadow:0 0 40px rgba(139,124,255,.18)}
details{transition:border-color .3s,background .3s}details:hover{border-color:rgba(110,231,255,.35)}
@media(max-width:760px){.zp1{opacity:.32}.zp3,.zs,.hx-moon{display:none}.hx-planet{width:78px}.zx-set{gap:30px;padding-right:30px}.zx-set span{font-size:.92rem}}
@media(prefers-reduced-motion:reduce){.zx-track,.zs,.hx-planet,.hx-moon,.hx-sat,.plan.hot:before,.cta:before,.btn.primary:after{animation:none!important}.zp1,.zp2,.zp3{transform:none!important}.rv{transform:none!important;opacity:1!important}}

/* v4.1 fix: seam-free gradient borders */
.plan.hot:before,.cta:before{content:none!important;display:none!important}
.plan.hot{border:2px solid transparent!important;background:linear-gradient(165deg,#1a225c,#0a0e2c) padding-box,conic-gradient(from var(--zxa),rgba(110,231,255,.14) 0 52%,#6ee7ff 68%,#8b7cff 82%,#ff5bd6 93%,rgba(110,231,255,.14)) border-box!important;animation:zxspin 6s linear infinite}
.cta{border:1.5px solid transparent!important;background:radial-gradient(520px 240px at 50% 0,rgba(139,124,255,.42),transparent 70%),linear-gradient(180deg,#0e1438,#05081c) padding-box,conic-gradient(from var(--zxa),rgba(110,231,255,.14) 0 52%,#6ee7ff 68%,#8b7cff 82%,#ff5bd6 93%,rgba(110,231,255,.14)) border-box!important;animation:zxspin 8s linear infinite}
@media(prefers-reduced-motion:reduce){.plan.hot,.cta{animation:none!important}}

</style>
<style id="zentro-setup-video">
.zsv-modal{position:fixed;inset:0;z-index:2147483000;display:none;align-items:center;justify-content:center;padding:18px;background:rgba(2,3,11,.82);-webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px)}
.zsv-modal.open{display:flex;animation:zsvfade .25s ease}
.zsv-box{position:relative;width:min(920px,100%);border-radius:20px;padding:2px;background:linear-gradient(120deg,#6ee7ff,#8b7cff 55%,#ff5bd6);box-shadow:0 30px 120px rgba(80,70,230,.5);animation:zsvpop .3s cubic-bezier(.2,.8,.2,1)}
.zsv-frame{position:relative;aspect-ratio:16/9;border-radius:18px;overflow:hidden;background:#000}
.zsv-frame iframe{position:absolute;inset:0;width:100%;height:100%;border:0}
.zsv-x{position:absolute;right:0;top:-48px;width:40px;height:40px;border-radius:50%;border:1px solid rgba(160,200,255,.3);background:rgba(255,255,255,.08);color:#fff;font-size:1.1rem;cursor:pointer;line-height:1}
.zsv-x:hover{background:rgba(255,255,255,.18)}
@keyframes zsvfade{from{opacity:0}to{opacity:1}}
@keyframes zsvpop{from{opacity:0;transform:scale(.96) translateY(10px)}to{opacity:1;transform:none}}
@media(max-width:600px){.zsv-modal{padding:12px}.zsv-x{top:-46px}}
@media(prefers-reduced-motion:reduce){.zsv-modal.open,.zsv-box{animation:none}}

#setup-video{padding:30px 0 70px}
.zsv-card{position:relative;display:grid;grid-template-columns:1.05fr .95fr;gap:34px;align-items:center;padding:26px;border-radius:28px;border:1.5px solid transparent;background:linear-gradient(165deg,#10163f,#060a22) padding-box,conic-gradient(from var(--zxa,0deg),rgba(110,231,255,.14) 0 52%,#6ee7ff 68%,#8b7cff 82%,#ff5bd6 93%,rgba(110,231,255,.14)) border-box;box-shadow:0 30px 90px rgba(80,70,230,.3);animation:zxspin 8s linear infinite}
.zsv-copy h2{font:800 clamp(1.5rem,3vw,2.2rem)/1.15 var(--display);letter-spacing:-.03em;margin-bottom:12px}
.zsv-copy p{color:var(--muted);max-width:44ch;margin-bottom:22px}
.zsv-thumb{position:relative;display:block;width:100%;aspect-ratio:16/9;border-radius:20px;overflow:hidden;border:1px solid var(--line);cursor:pointer;padding:0;background:radial-gradient(circle at 30% 20%,#2a2f8a,#070b27 70%) center/cover no-repeat;box-shadow:0 20px 60px rgba(0,0,0,.5)}
.zsv-thumb img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .6s cubic-bezier(.2,.8,.2,1),filter .3s}
.zsv-thumb:after{content:'';position:absolute;inset:0;background:linear-gradient(180deg,rgba(3,5,16,.05),rgba(3,5,16,.55))}
.zsv-thumb:hover img{transform:scale(1.05)}
.zsv-play{position:absolute;left:50%;top:50%;z-index:2;width:76px;height:76px;margin:-38px 0 0 -38px;border-radius:50%;display:grid;place-items:center;background:var(--grad);box-shadow:0 0 0 10px rgba(139,124,255,.22),0 16px 50px rgba(110,100,255,.7);transition:transform .25s}
.zsv-play:before{content:'';width:0;height:0;margin-left:5px;border-left:22px solid #05071a;border-top:13px solid transparent;border-bottom:13px solid transparent}
.zsv-thumb:hover .zsv-play{transform:scale(1.08)}
@media(max-width:860px){.zsv-card{grid-template-columns:1fr;gap:22px;padding:18px;border-radius:24px}.zsv-copy{text-align:center}.zsv-copy p{margin-inline:auto}#setup-video{padding:10px 0 50px}.zsv-play{width:62px;height:62px;margin:-31px 0 0 -31px}.zsv-play:before{border-left-width:18px;border-top-width:11px;border-bottom-width:11px}}
@media(prefers-reduced-motion:reduce){.zsv-card{animation:none}}
</style>
</head>
<body id="top">
<div id="launchSplash" role="status" aria-label="ZENTRO PAY GATEWAY launching">
  <div class="sp-stars" aria-hidden="true"></div><div class="sp-glow" aria-hidden="true"></div>
  <div class="sp-rocket" aria-hidden="true">
    <span class="sp-flame"></span>
    <svg viewBox="0 0 64 112" fill="none"><defs>
      <linearGradient id="spHull" x1="14" y1="0" x2="50" y2="0" gradientUnits="userSpaceOnUse"><stop stop-color="#9fb6d8"/><stop offset=".32" stop-color="#ffffff"/><stop offset=".62" stop-color="#dbe8fb"/><stop offset="1" stop-color="#7d93bd"/></linearGradient>
      <linearGradient id="spNose" x1="20" y1="2" x2="44" y2="24" gradientUnits="userSpaceOnUse"><stop stop-color="#9cf3ff"/><stop offset=".55" stop-color="#6ee7ff"/><stop offset="1" stop-color="#8b7cff"/></linearGradient>
      <linearGradient id="spFin" x1="0" y1="62" x2="0" y2="100" gradientUnits="userSpaceOnUse"><stop stop-color="#a99bff"/><stop offset="1" stop-color="#ff5bd6"/></linearGradient>
      <radialGradient id="spWin" cx=".35" cy=".3" r=".9"><stop stop-color="#6ee7ff"/><stop offset=".45" stop-color="#1a2f7a"/><stop offset="1" stop-color="#070d2b"/></radialGradient></defs>
      <path d="M14 64 2 90v11l12-10Z" fill="url(#spFin)"/><path d="M50 64l12 26v11L50 91Z" fill="url(#spFin)"/><path d="M28 80h8v22l-4 6-4-6Z" fill="#6a5cff"/>
      <path d="M32 2C44 16 50 36 50 62v24H14V62C14 36 20 16 32 2Z" fill="url(#spHull)"/>
      <path d="M32 2C44 16 50 36 50 62v24H38c4-6 6-30 6-52C44 22 40 10 32 2Z" fill="#5b6fa0" opacity=".28"/>
      <path d="M32 2c5.6 6 9.6 13 11.6 20H20.4C22.4 15 26.4 8 32 2Z" fill="url(#spNose)"/>
      <rect x="14" y="70" width="36" height="5" fill="#2a3a78"/><rect x="14" y="77" width="36" height="2" fill="#6ee7ff" opacity=".7"/>
      <circle cx="32" cy="44" r="10.5" fill="#c9d8f0" stroke="#5b6fa0" stroke-width="1"/><circle cx="32" cy="44" r="8.2" fill="url(#spWin)" stroke="#6ee7ff" stroke-width="1.6"/><ellipse cx="29" cy="40.5" rx="3" ry="1.8" fill="#fff" opacity=".7" transform="rotate(-30 29 40.5)"/>
      <path d="M22 86h20l-3 8H25Z" fill="#2a2f5c"/></svg>
  </div>
  <div class="sp-center">
    <div class="sp-slot"><span class="sp-shock" aria-hidden="true"></span>
      <div class="sp-stage"><span class="sp-halo" aria-hidden="true"></span><span class="sp-ring" aria-hidden="true"></span><div class="sp-logo"><img src="/zentro-logo-circle.webp?v=20261218" width="296" height="296" decoding="async" fetchpriority="high" alt="ZENTRO PAY GATEWAY logo"><span class="sp-shine" aria-hidden="true"></span></div></div>
    </div>
    <div class="sp-brand">ZENTRO PAY GATEWAY<span>FAST · SECURE · GLOBAL</span></div>
    <div class="sp-bar" aria-hidden="true"><i></i></div>
  </div>
  <button class="splash-skip" type="button" aria-label="Skip intro">Skip intro</button>
</div>

<div class="aurora" aria-hidden="true"></div>
<canvas id="stars" aria-hidden="true"></canvas>
<div class="zx-progress" aria-hidden="true"><i></i></div>
<div class="zx-cosmos" aria-hidden="true"><i class="zp zp1"></i><i class="zp zp2"></i><i class="zp zp3"></i><i class="zs zs1"></i><i class="zs zs2"></i><i class="zs zs3"></i></div>

<header class="nav" id="nav">
  <div class="nav-in">
    <a href="#top" class="brand"><img src="zentro-logo-2026.png?v=20261218" alt="ZENTRO logo" width="34" height="34"><span>ZENTRO</span></a>
    <nav class="links" id="links" aria-label="Main">
      <a href="#features">Features</a><a href="#how">How it works</a><a href="#pricing">Pricing</a><a href="docs.php">Docs</a><a href="auth.php">Login</a>
      <a href="auth.php" class="cta-mini">Get started</a>
    </nav>
    <button class="burger" id="burger" aria-label="Open menu" aria-expanded="false">☰</button>
  </div>
</header>

<main>
<section class="hero">
  <div class="wrap hero-grid">
    <div>
      <span class="pill"><i></i> LIVE · UPI PAYMENT GATEWAY</span>
      <h1>Accept UPI payments <span class="gt">at light speed.</span></h1>
      <p class="lead">Dynamic QR, instant bank-credit verification and a clean API. Payments verify automatically, so you stop chasing screenshots and start shipping.</p>
      <div class="hero-cta">
        <a class="btn primary" href="auth.php">Start free · Get API key →</a>
        <a class="btn ghost" href="#pricing">See pricing</a>
      </div>
      <div class="chips"><span>⚡ Auto verification</span><span>🔒 Secure by design</span><span>📱 PhonePe · GPay · Paytm</span></div>
    </div>
    <div class="scene">
      <div class="orbit" aria-hidden="true"></div>
      <div class="hx" aria-hidden="true"><i class="hx-sat"></i><i class="hx-planet"></i><i class="hx-moon"></i></div>
      <div class="float-card fc1"><span class="dot" style="background:rgba(52,211,153,.18)">✅</span><div><b>₹499.00 received</b><em>Verified in 2.1s</em></div></div>
      <div class="phone" aria-label="Payment demo">
        <div class="screen"><span class="notch"></span>
          <div class="pm">PAY ZENTRO</div><div class="pa">₹499.00</div>
          <div class="qr"><span class="scan"></span><svg viewBox="0 0 29 29" shape-rendering="crispEdges" aria-hidden="true"><rect width="29" height="29" fill="#fff"/><g fill="#050820"><path d="M1 1h7v7H1zM21 1h7v7h-7zM1 21h7v7H1z"/><path fill="#fff" d="M2 2h5v5H2zM22 2h5v5h-5zM2 22h5v5H2z"/><path d="M3 3h3v3H3zM23 3h3v3h-3zM3 23h3v3H3zM10 1h2v2h-2zM13 3h3v2h-3zM10 6h4v2h-4zM16 1h2v4h-2zM1 10h2v3H1zM5 10h3v2H5zM10 10h3v3h-3zM15 9h4v2h-4zM20 10h3v3h-3zM25 10h3v2h-3zM1 15h4v2H1zM7 14h2v4H7zM11 15h5v2h-5zM18 14h2v5h-2zM22 15h3v3h-3zM26 14h2v4h-2zM10 19h3v3h-3zM15 20h2v4h-2zM19 21h4v2h-4zM24 20h4v3h-4zM11 25h4v3h-4zM18 25h3v3h-3zM23 25h2v3h-2zM26 25h2v3h-2z"/></g></svg></div>
          <div class="apps"><b>PhonePe</b><b>GPay</b><b>Paytm</b></div><div class="wait"><i></i>Waiting for payment…</div>
          <div class="ok"><div class="tick">✓</div><strong>Payment successful</strong><small>ORDER ZENTRO2610…</small></div>
        </div>
      </div>
      <div class="float-card fc2"><span class="dot" style="background:rgba(139,124,255,.22)">🔑</span><div><b>API verified</b><em>status: success</em></div></div>
    </div>
  </div>
</section>

<section class="zx-strip" aria-label="Works with every UPI app"><div class="zx-track"><div class="zx-set"><span><img src="assets/phonepe.svg" alt="" width="30" height="30" loading="lazy">PhonePe</span><span class="sep">✦</span><span><img src="assets/googlepay.svg" alt="" width="30" height="30" loading="lazy">Google Pay</span><span class="sep">✦</span><span><img src="assets/paytm.svg" alt="" width="30" height="30" loading="lazy">Paytm</span><span class="sep">✦</span><span>Any UPI app</span><span class="sep">✦</span><span>Dynamic QR</span><span class="sep">✦</span><span>SMS verification</span><span class="sep">✦</span><span>Instant API</span><span class="sep">✦</span></div><div class="zx-set" aria-hidden="true"><span><img src="assets/phonepe.svg" alt="" width="30" height="30" loading="lazy">PhonePe</span><span class="sep">✦</span><span><img src="assets/googlepay.svg" alt="" width="30" height="30" loading="lazy">Google Pay</span><span class="sep">✦</span><span><img src="assets/paytm.svg" alt="" width="30" height="30" loading="lazy">Paytm</span><span class="sep">✦</span><span>Any UPI app</span><span class="sep">✦</span><span>Dynamic QR</span><span class="sep">✦</span><span>SMS verification</span><span class="sep">✦</span><span>Instant API</span><span class="sep">✦</span></div></div></section>

<section class="stats rv"><div class="wrap"><div class="stat-row">
  <div class="stat"><b data-n="2">&lt;3s</b><span>Avg. verification</span></div>
  <div class="stat"><b>24×7</b><span>Always-on gateway</span></div>
  <div class="stat"><b>₹0</b><span>Setup fee</span></div>
  <div class="stat"><b>1 API</b><span>To verify any order</span></div>
</div></div></section>

<section id="features"><div class="wrap">
  <div class="sh rv"><span class="eyebrow">Platform</span><h2>Everything to collect payments, <span class="gt">nothing you don't need.</span></h2><p>One dashboard to create links, connect merchants and track every rupee.</p></div>
  <div class="grid3">
    <div class="card rv"><div class="ico">🧾</div><h3>Dynamic QR checkout</h3><p>Branded payment pages with a unique QR per order. Customers pay from any UPI app.</p></div>
    <div class="card rv"><div class="ico">⚡</div><h3>Instant verification</h3><p>Bank-credit SMS is matched to the exact order, so success is confirmed in seconds.</p></div>
    <div class="card rv"><div class="ico">🔗</div><h3>Payment links</h3><p>Share a link on WhatsApp or Instagram. No code, no website needed.</p></div>
    <div class="card rv"><div class="ico">🔑</div><h3>Developer API</h3><p>Create orders, generate QR and verify status with simple REST calls and clear docs.</p></div>
    <div class="card rv"><div class="ico">📊</div><h3>Live analytics</h3><p>Revenue, success rate and full transaction history in a premium dashboard.</p></div>
    <div class="card rv"><div class="ico">🛡️</div><h3>Duplicate-safe</h3><p>Every UTR is used once only. No double credits, no fake screenshots.</p></div>
  </div>
</div></section>

<section id="how"><div class="wrap">
  <div class="sh rv"><span class="eyebrow">How it works</span><h2>Live in <span class="gt">4 simple steps</span></h2></div>
  <div class="steps">
    <div class="step rv"><h3>Create account</h3><p>Sign up and open your dashboard in under a minute.</p></div>
    <div class="step rv"><h3>Pick a plan</h3><p>Choose a monthly plan to unlock every gateway feature.</p></div>
    <div class="step rv"><h3>Connect merchant</h3><p>Add your UPI and pair the SMS receiver once.</p></div>
    <div class="step rv"><h3>Get paid</h3><p>Share links or call the API. Verified payments count automatically.</p></div>
  </div>
</div></section>

<section id="setup-video"><div class="wrap">
  <div class="zsv-card rv">
    <div class="zsv-copy"><span class="eyebrow">Setup video</span><h2>Watch the setup, <span class="gt">go live in minutes.</span></h2><p>A quick walkthrough: connect your merchant, pair the SMS receiver and take your first verified payment.</p><button class="btn primary" type="button" data-zsv-open>▶ Watch setup video</button></div>
    <button class="zsv-thumb" type="button" data-zsv-open aria-label="Play setup video"><img src="https://i.ytimg.com/vi/l1m_3R_Cw6U/hqdefault.jpg" alt="" loading="lazy" decoding="async" onerror="this.remove()"><span class="zsv-play"></span></button>
  </div>
</div></section>

<section id="pricing"><div class="wrap">
  <div class="sh rv"><span class="eyebrow">Pricing</span><h2>Simple plans. <span class="gt">Pay only for success.</span></h2><p>Only verified successful payments use your quota. Manual renewal, no auto-debit.</p></div>
  <div class="price-grid">
    <div class="plan rv"><h3>Starter</h3><div class="pr">₹499<small> /month</small></div><div class="tx">250 successful transactions</div><ul><li>All gateway features unlocked</li><li>Dynamic QR and payment links</li><li>API access and live dashboard</li></ul><a class="btn ghost wide" href="auth.php">Choose Starter</a></div>
    <div class="plan hot rv"><span class="badge">MOST POPULAR</span><h3>Growth</h3><div class="pr">₹999<small> /month</small></div><div class="tx">750 successful transactions</div><ul><li>Everything in Starter</li><li>Best value per transaction</li><li>Priority support on Telegram</li></ul><a class="btn primary wide" href="auth.php">Choose Growth</a></div>
    <div class="plan rv"><h3>Business</h3><div class="pr">₹1,499<small> /month</small></div><div class="tx">1,750 successful transactions</div><ul><li>Everything in Growth</li><li>Built for high volume</li><li>Multiple merchant connections</li></ul><a class="btn ghost wide" href="auth.php">Choose Business</a></div>
  </div>
  <div class="topup rv"><h3>⚡ Need more? Buy extra transactions</h3><p>Used up your plan early? Add an exact pack on top of your active plan. It reflects instantly after payment.</p>
    <div class="tp-grid"><div class="tp"><b>25 <small>transactions</small></b><span>₹10</span></div><div class="tp"><b>80 <small>transactions</small></b><span>₹50</span></div></div>
  </div>
</div></section>

<section id="api"><div class="wrap split">
  <div class="rv"><span class="eyebrow">Developers</span><h2>One call to <span class="gt">verify a payment.</span></h2><p>Create an order, show the QR, then ask the API if it is paid. That is the whole integration.</p><a class="btn ghost" href="docs.php">Read documentation →</a></div>
  <div class="code rv"><div class="code-top"><i></i><i></i><i></i><span>verify_order.sh</span></div>
<pre><span class="c"># check an order</span>
<span class="k">curl</span> <span class="s">"https://your-domain/api/verify_order"</span> \
  -d <span class="s">"api_key=zentro_xxx"</span> \
  -d <span class="s">"order_id=ZENTRO2610..."</span>

<span class="c"># response</span>
{ <span class="s">"status"</span>: <span class="s">"success"</span>, <span class="s">"amount"</span>: <span class="s">"499.00"</span> }</pre></div>
</div></section>

<section><div class="wrap">
  <div class="sh rv"><span class="eyebrow">FAQ</span><h2>Quick answers</h2></div>
  <div class="faq">
    <details class="rv"><summary>Why are features locked after signup?</summary><p>New accounts can explore the dashboard. Payment links, API keys and merchants unlock the moment your plan payment is verified.</p></details>
    <details class="rv"><summary>What happens when my 250 transactions finish?</summary><p>New orders pause until you renew your plan or buy an extra pack of 25 or 80 transactions. Your dashboard shows usage live.</p></details>
    <details class="rv"><summary>Do extra transactions expire?</summary><p>They are added to your active plan and carry over if you renew while they are still unused.</p></details>
    <details class="rv"><summary>Is there auto-debit?</summary><p>No. Renewal is always manual, so there are no surprise charges.</p></details>
  </div>
</div></section>

<section style="padding-top:20px"><div class="wrap"><div class="cta rv"><h2>Ready to <span class="gt">launch?</span></h2><p>Create your account and start accepting verified UPI payments today.</p><a class="btn primary" href="auth.php">Create free account →</a></div></div></section>
</main>

<footer><div class="wrap">
  <div class="f-top"><a class="brand" href="#top"><img src="zentro-logo-2026.png?v=20261218" alt="ZENTRO logo" width="34" height="34"><span>ZENTRO</span></a>
    <div class="f-links"><a href="#features">Features</a><a href="#pricing">Pricing</a><a href="docs.php">Docs</a><a href="auth.php">Login</a><a href="https://t.me/ONExZEROXX" target="_blank" rel="noopener">Support ↗</a></div></div>
  <div class="f-bot"><span>© 2026 ZENTRO PAY GATEWAY</span><span>Developed by <a href="https://t.me/ONExZEROXX" target="_blank" rel="noopener">@ONExZEROXX</a> · Not affiliated with FamPay / FamApp</span></div>
</div></footer>

<a class="tg" href="https://t.me/ONExZEROXX" target="_blank" rel="noopener" aria-label="Contact on Telegram"><svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 3 2 11l6 2 2 7 4-5 5 4z"/></svg></a>

<script>
(()=>{
const RM=matchMedia('(prefers-reduced-motion:reduce)').matches;
let go=false;
window.zReady=()=>{if(go)return;go=true;document.body.classList.add('ready')};
setTimeout(()=>window.zReady(),7200);if(!document.getElementById('launchSplash'))window.zReady();
/* starfield */
const cv=document.getElementById('stars'),cx=cv.getContext('2d');let W,H,D,st=[];
function size(){D=Math.min(devicePixelRatio||1,2);W=cv.width=innerWidth*D;H=cv.height=innerHeight*D;cv.style.width=innerWidth+'px';cv.style.height=innerHeight+'px';st=[];const n=Math.round(Math.min(160,innerWidth*innerHeight/9000));for(let i=0;i<n;i++)st.push({x:Math.random(),y:Math.random(),r:(.4+Math.random()*1.2)*D,p:Math.random()*6.28,s:.3+Math.random()})}
size();addEventListener('resize',size);
function loop(t){cx.clearRect(0,0,W,H);for(const s of st){cx.globalAlpha=.25+.55*Math.abs(Math.sin(t/1200*s.s+s.p));cx.fillStyle='#cfe4ff';cx.beginPath();cx.arc(s.x*W,s.y*H,s.r,0,6.283);cx.fill()}if(!RM&&!document.hidden)requestAnimationFrame(loop)}
RM?loop(0):requestAnimationFrame(loop);document.addEventListener('visibilitychange',()=>{if(!document.hidden&&!RM)requestAnimationFrame(loop)});
/* nav */
const nav=document.getElementById('nav'),links=document.getElementById('links'),bg=document.getElementById('burger');
addEventListener('scroll',()=>nav.classList.toggle('scrolled',scrollY>20),{passive:true});
bg.addEventListener('click',()=>{const o=links.classList.toggle('open');bg.setAttribute('aria-expanded',o);bg.textContent=o?'✕':'☰'});
links.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>{links.classList.remove('open');bg.textContent='☰'}));
/* reveal */
const io='IntersectionObserver'in window?new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target)}}),{threshold:.12,rootMargin:'0px 0px -40px 0px'}):null;
document.querySelectorAll('.rv').forEach((el,i)=>{el.style.transitionDelay=(i%3)*70+'ms';io?io.observe(el):el.classList.add('in')});
/* card spotlight */
document.querySelectorAll('.card').forEach(c=>c.addEventListener('pointermove',e=>{const r=c.getBoundingClientRect();c.style.setProperty('--mx',(e.clientX-r.left)+'px')}));
})();
</script>
<script>
/* ZENTRO UI audio cues. Browsers permit audio only after a user gesture. */
let zAudio=null,zAudioReady=false,zLaunchPlayed=false;function zContext(){if(!zAudio)zAudio=new(window.AudioContext||window.webkitAudioContext)();return zAudio}
function zLaunchCue(){if(!zAudioReady||!zAudio||zLaunchPlayed)return;zLaunchPlayed=true;const c=zAudio,now=c.currentTime;const master=c.createGain();master.gain.setValueAtTime(.0001,now);master.gain.exponentialRampToValueAtTime(.18,now+.035);master.gain.exponentialRampToValueAtTime(.0001,now+1.25);master.connect(c.destination);
const bass=c.createOscillator(),bg=c.createGain();bass.type='sine';bass.frequency.setValueAtTime(58,now);bass.frequency.exponentialRampToValueAtTime(32,now+1.05);bg.gain.setValueAtTime(.0001,now);bg.gain.exponentialRampToValueAtTime(.5,now+.04);bg.gain.exponentialRampToValueAtTime(.0001,now+1.1);bass.connect(bg);bg.connect(master);bass.start(now);bass.stop(now+1.12);
const sweep=c.createOscillator(),sg=c.createGain();sweep.type='sawtooth';sweep.frequency.setValueAtTime(110,now);sweep.frequency.exponentialRampToValueAtTime(1480,now+.8);sg.gain.setValueAtTime(.0001,now);sg.gain.exponentialRampToValueAtTime(.12,now+.12);sg.gain.exponentialRampToValueAtTime(.0001,now+.9);sweep.connect(sg);sg.connect(master);sweep.start(now);sweep.stop(now+.94);
[261.63,392,523.25,783.99].forEach((freq,i)=>{const o=c.createOscillator(),g=c.createGain(),t=now+.58+i*.075;o.type='sine';o.frequency.setValueAtTime(freq,t);g.gain.setValueAtTime(.0001,t);g.gain.exponentialRampToValueAtTime(.09,t+.02);g.gain.exponentialRampToValueAtTime(.0001,t+.45);o.connect(g);g.connect(master);o.start(t);o.stop(t+.48)})}
function zUnlock(){try{const c=zContext();c.resume();zAudioReady=true;zLaunchCue()}catch(e){}}
function zTone(kind='click'){if(!zAudioReady||!zAudio)return;const now=zAudio.currentTime;const notes=kind==='success'?[523.25,659.25,783.99,1046.5]:kind==='hover'?[440]:[330,494];notes.forEach((freq,i)=>{const o=zAudio.createOscillator(),g=zAudio.createGain();o.type=kind==='success'?'sine':'triangle';o.frequency.setValueAtTime(freq,now+i*.07);g.gain.setValueAtTime(.0001,now+i*.07);g.gain.exponentialRampToValueAtTime(kind==='success'?.055:.025,now+i*.07+.015);g.gain.exponentialRampToValueAtTime(.0001,now+i*.07+(kind==='success'?.34:.12));o.connect(g);g.connect(zAudio.destination);o.start(now+i*.07);o.stop(now+i*.07+(kind==='success'?.36:.14))})}
/* Try to sync the cue with the curtain; if autoplay is blocked, the first tap unlocks it. */
setTimeout(()=>{try{const c=zContext();c.resume().then(()=>{zAudioReady=true;zLaunchCue()}).catch(()=>{})}catch(e){}},260);document.addEventListener('pointerdown',()=>zUnlock(),{once:true});document.querySelectorAll('.btn,.cta-mini,.tg').forEach(a=>{a.addEventListener('mouseenter',()=>{if(zAudioReady)zTone('hover')});a.addEventListener('click',()=>{zUnlock();zTone('click')})});

</script>
<script>

(()=>{
 const splash=document.getElementById('launchSplash');
 if(!splash)return;
 let finished=false,timer=0,started=false;
 const finish=()=>{
  if(finished)return;finished=true;window.clearTimeout(timer);
  splash.classList.add('splash-exit');window.zReady&&window.zReady();
  window.setTimeout(()=>splash.remove(),680);
 };
 /* Start only once the logo is decoded (no late pop-in). Measure where the rocket hovers so the logo drops exactly out of it. */
 const go=()=>{
  if(started)return;started=true;
  try{
   const rk=splash.querySelector('.sp-rocket'),st=splash.querySelector('.sp-slot');
   if(rk&&st){const r=rk.getBoundingClientRect(),s=st.getBoundingClientRect();
    const drop=(s.top+s.height)-(r.top+r.height*.72)-s.height*.2;
    splash.style.setProperty('--drop',Math.max(120,Math.round(drop))+'px');}
  }catch(e){}
  splash.classList.add('sp-go');timer=window.setTimeout(finish,4700);
 };
 const img=splash.querySelector('.sp-logo img');
 if(img&&img.decode){img.decode().then(go,go)}else if(img&&!img.complete){img.addEventListener('load',go);img.addEventListener('error',go)}else{go()}
 window.setTimeout(go,900);
 const skip=splash.querySelector('.splash-skip');
 if(skip)skip.addEventListener('click',finish);
 document.addEventListener('keydown',e=>{if(e.key==='Escape')finish()},{once:true});
})();

</script>
<script>
/* ZENTRO cosmos v4: scroll progress, parallax, spotlight, constellation line (rAF-throttled, passive) */
(()=>{
const RM=matchMedia('(prefers-reduced-motion:reduce)').matches;
const bar=document.querySelector('.zx-progress i'),cos=document.querySelector('.zx-cosmos'),steps=document.querySelector('.steps');
let tk=false;
function upd(){tk=false;const h=document.documentElement.scrollHeight-innerHeight,y=scrollY;
 if(bar)bar.style.transform='scaleX('+(h>0?Math.min(y/h,1):0)+')';
 if(cos&&!RM)cos.style.setProperty('--sy',y);
 if(steps){const r=steps.getBoundingClientRect(),p=Math.min(Math.max((innerHeight*.78-r.top)/(r.height+innerHeight*.25),0),1);steps.style.setProperty('--p',p.toFixed(3))}}
addEventListener('scroll',()=>{if(!tk){tk=true;requestAnimationFrame(upd)}},{passive:true});
addEventListener('resize',upd);upd();
document.querySelectorAll('.card,.step').forEach(c=>c.addEventListener('pointermove',e=>{const r=c.getBoundingClientRect();c.style.setProperty('--mx',(e.clientX-r.left)+'px');c.style.setProperty('--my',(e.clientY-r.top)+'px')},{passive:true}));
const hx=document.querySelector('.hx');
if(hx&&!RM&&matchMedia('(hover:hover) and (pointer:fine)').matches){let pt=false,px=0,py=0;
 addEventListener('pointermove',e=>{px=(e.clientX/innerWidth-.5)*26;py=(e.clientY/innerHeight-.5)*18;if(!pt){pt=true;requestAnimationFrame(()=>{pt=false;hx.style.setProperty('--tx',px.toFixed(1)+'px');hx.style.setProperty('--ty',py.toFixed(1)+'px')})}},{passive:true})}
})();
</script>


<div class="zsv-modal" id="zsvModal" role="dialog" aria-modal="true" aria-label="Setup video">
  <div class="zsv-box"><button class="zsv-x" type="button" aria-label="Close video" data-zsv-close>✕</button><div class="zsv-frame" id="zsvFrame"></div></div>
</div>

<script>
/* ZENTRO setup video: loads YouTube only on click, stops on close */
(()=>{
const ID="l1m_3R_Cw6U",m=document.getElementById('zsvModal'),f=document.getElementById('zsvFrame');
if(!m||!f)return;
let last=null;
function open(){last=document.activeElement;f.innerHTML='<iframe src="https://www.youtube-nocookie.com/embed/'+ID+'?autoplay=1&rel=0&modestbranding=1&playsinline=1" title="ZENTRO setup video" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>';m.classList.add('open');document.documentElement.style.overflow='hidden';m.querySelector('[data-zsv-close]').focus()}
function close(){m.classList.remove('open');f.innerHTML='';document.documentElement.style.overflow='';if(last&&last.focus)last.focus()}
document.querySelectorAll('[data-zsv-open]').forEach(b=>b.addEventListener('click',open));
m.addEventListener('click',e=>{if(e.target===m||e.target.hasAttribute('data-zsv-close'))close()});
document.addEventListener('keydown',e=>{if(e.key==='Escape'&&m.classList.contains('open'))close()});
})();
</script>
</body>
</html>
