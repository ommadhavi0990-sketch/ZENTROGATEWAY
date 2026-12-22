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
<link rel="icon" type="image/png" href="/zentro-logo-2026.png?v=20261017">
<link rel="preload" as="image" href="/zentro-logo-circle.webp?v=20261017">
<meta name="theme-color" content="#030510">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700;800&family=DM+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@600;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
:root{
  --void:#030510; --deep:#070b22; --panel:rgba(14,20,50,.55); --line:rgba(160,200,255,.14);
  --text:#f3f6ff; --muted:#9aa6c7;
  --cyan:#6ee7ff; --violet:#8b7cff; --pink:#ff5bd6; --lime:#b6ff7a;
  --grad:linear-gradient(120deg,var(--cyan),var(--violet) 55%,var(--pink));
  --display:'Sora','Plus Jakarta Sans',system-ui,sans-serif;
  --body:'DM Sans',system-ui,-apple-system,sans-serif;
  --mono:'JetBrains Mono',ui-monospace,monospace;
  --max:1200px;
}
*{box-sizing:border-box;margin:0;padding:0}
html{overflow-x:clip;scroll-behavior:smooth;-webkit-text-size-adjust:100%}
body{background:var(--void);color:var(--text);font-family:var(--body);line-height:1.6;overflow-x:hidden;-webkit-font-smoothing:antialiased}
a{color:inherit;text-decoration:none}
img{max-width:100%;display:block}
:focus-visible{outline:2px solid var(--cyan);outline-offset:3px;border-radius:8px}
.wrap{width:min(var(--max),100% - 40px);margin-inline:auto}

/* ---------- space backdrop ---------- */
#stars{position:fixed;inset:0;width:100%;height:100%;z-index:0;display:block}
.nebula{position:fixed;inset:0;z-index:0;pointer-events:none;
  background:
   radial-gradient(60vw 50vh at 85% 8%,rgba(139,124,255,.22),transparent 70%),
   radial-gradient(50vw 45vh at 5% 55%,rgba(255,91,214,.12),transparent 70%),
   radial-gradient(55vw 40vh at 60% 100%,rgba(110,231,255,.12),transparent 70%)}
main,header,footer{position:relative;z-index:2}

/* ---------- nav ---------- */
.nav{position:fixed;top:14px;left:0;right:0;z-index:50;display:flex;justify-content:center;padding-inline:14px;transition:transform .4s}
.nav-in{width:min(1120px,100%);display:flex;align-items:center;justify-content:space-between;gap:16px;padding:10px 12px 10px 16px;border:1px solid var(--line);border-radius:999px;
  background:rgba(7,11,34,.55);backdrop-filter:blur(18px) saturate(1.4);-webkit-backdrop-filter:blur(18px) saturate(1.4);transition:background .3s,box-shadow .3s}
.nav.scrolled .nav-in{background:rgba(5,8,26,.82);box-shadow:0 10px 40px rgba(0,0,0,.45)}
.brand{display:flex;align-items:center;gap:11px;font:700 1.02rem var(--display);letter-spacing:.02em}
.brand img{width:34px;height:34px;border-radius:10px;object-fit:cover;box-shadow:0 0 0 1px var(--line),0 0 22px rgba(139,124,255,.5)}
.brand small{display:block;font:500 .62rem var(--body);color:var(--muted);letter-spacing:.03em;margin-top:-2px}
.links{display:flex;align-items:center;gap:6px}
.links a{padding:8px 14px;border-radius:999px;color:var(--muted);font-size:.92rem;font-weight:500;transition:.25s}
.links a:hover{color:#fff;background:rgba(255,255,255,.07)}
.links .cta-mini{background:var(--grad);color:#050816;font-weight:700;margin-left:6px;box-shadow:0 6px 24px rgba(139,124,255,.45)}
.links .cta-mini:hover{color:#050816;background:var(--grad);transform:translateY(-1px)}
.burger{display:none;width:42px;height:42px;border-radius:50%;border:1px solid var(--line);background:rgba(255,255,255,.05);color:#fff;cursor:pointer;font-size:1.1rem}

/* ---------- buttons ---------- */
.btn{white-space:nowrap;--mx:0px;--my:0px;display:inline-flex;align-items:center;gap:10px;padding:15px 26px;border-radius:999px;font:600 .98rem var(--body);border:1px solid var(--line);
  transition:transform .25s ease,box-shadow .3s,background .3s;transform:translate(var(--mx),var(--my));position:relative;overflow:hidden;cursor:pointer}
.btn.primary{background:var(--grad);color:#050816;border:0;box-shadow:0 12px 40px rgba(139,124,255,.5),inset 0 1px 0 rgba(255,255,255,.5)}
.btn.primary::after{content:'';position:absolute;inset:0;background:linear-gradient(105deg,transparent 30%,rgba(255,255,255,.65) 50%,transparent 70%);transform:translateX(-130%);animation:shine 3.8s 3s infinite}
@keyframes shine{0%,40%{transform:translateX(-130%)}70%,100%{transform:translateX(130%)}}
.btn.ghost{background:rgba(255,255,255,.04);color:#fff;backdrop-filter:blur(8px)}
.btn.ghost:hover{background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.3)}
.btn.primary:hover{box-shadow:0 16px 54px rgba(255,91,214,.55),inset 0 1px 0 rgba(255,255,255,.5)}

/* ---------- hero ---------- */
.hero{min-height:100svh;display:grid;align-items:center;padding:120px 0 70px}
.hero-grid{display:grid;grid-template-columns:1.05fr .95fr;gap:40px;align-items:center}
.status{display:inline-flex;align-items:center;gap:10px;padding:7px 14px 7px 10px;border:1px solid var(--line);border-radius:999px;background:var(--panel);font-size:.82rem;color:var(--muted);backdrop-filter:blur(8px)}
.status i{width:8px;height:8px;border-radius:50%;background:var(--lime);box-shadow:0 0 0 0 rgba(182,255,122,.7);animation:ping 2s infinite}
@keyframes ping{70%{box-shadow:0 0 0 10px rgba(182,255,122,0)}100%{box-shadow:0 0 0 0 rgba(182,255,122,0)}}
h1{font:800 clamp(2.5rem,6.2vw,5.2rem)/1.02 var(--display);letter-spacing:-.035em;margin:22px 0 22px}
h1 .g{background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent;background-size:200% 100%;animation:gshift 7s linear infinite}
@keyframes gshift{to{background-position:200% 0}}
h1 .line{display:block;overflow:hidden;padding-bottom:.08em}
h1 .line>span{display:inline-block;transform:translateY(110%)}
.ready h1 .line>span{animation:rise .95s cubic-bezier(.2,.8,.2,1) forwards}
.ready h1 .line:nth-child(2)>span{animation-delay:.18s}
@keyframes rise{to{transform:none}}
.lead{max-width:520px;color:var(--muted);font-size:1.1rem}
.fade-in{opacity:0;transform:translateY(16px)}
.ready .fade-in{animation:fin .9s .45s cubic-bezier(.2,.8,.2,1) forwards}.ready .fade-in.d2{animation-delay:.65s}.ready .fade-in.d3{animation-delay:.85s}
@keyframes fin{to{opacity:1;transform:none}}
.actions{display:flex;flex-wrap:wrap;gap:14px;margin:32px 0 34px}
.trust{display:flex;flex-wrap:wrap;gap:10px 26px;color:var(--muted);font-size:.86rem}
.trust span{display:flex;align-items:center;gap:8px}
.trust b{color:var(--cyan)}

/* hero scene: phone running a live payment */
.scene{position:relative;aspect-ratio:1/1.02;width:min(100%,540px);margin-inline:auto;perspective:1400px;opacity:0}
.ready .scene{animation:fin 1.2s .5s forwards}
.tilt{position:absolute;inset:0;transform-style:preserve-3d;transition:transform .25s ease-out}
.ring{position:absolute;left:50%;top:50%;border-radius:50%;border:1px solid rgba(160,210,255,.22);transform:translate(-50%,-50%) rotateX(68deg);z-index:0}
.ring.r1{width:78%;height:78%}.ring.r2{width:98%;height:98%;border-color:rgba(255,91,214,.2)}.ring.r3{width:120%;height:120%;border-style:dashed;border-color:rgba(139,124,255,.18)}
.halo{z-index:0;position:absolute;left:50%;top:50%;width:100%;aspect-ratio:1;transform:translate(-50%,-50%);border-radius:50%;background:radial-gradient(circle,rgba(110,231,255,.22),rgba(139,124,255,.16) 40%,transparent 68%)}
@keyframes breathe{50%{opacity:.7;transform:translate(-50%,-50%) scale(1.08)}}
.moon{position:absolute;width:15%;aspect-ratio:1;left:84%;top:4%;border-radius:50%;z-index:0;background:radial-gradient(circle at 30% 30%,#ffd6f6,#ff5bd6 45%,#4a0f55);box-shadow:0 0 40px rgba(255,91,214,.55);animation:bob 7s ease-in-out infinite}
@keyframes bob{50%{transform:translateY(-16px)}}
.phone{container-type:inline-size;position:absolute;left:50%;top:50%;width:47%;aspect-ratio:9/18.6;z-index:2;transform:translate(-50%,-50%);animation:phoneFloat 7s ease-in-out infinite}
.pframe{position:absolute;inset:0;border-radius:15cqw;padding:3.2cqw;background:linear-gradient(145deg,#2d3768,#0a0e26 42%,#1c2550);box-shadow:0 60px 110px rgba(0,0,0,.7),inset 0 0 0 1px rgba(255,255,255,.14),0 0 90px rgba(110,231,255,.2)}
@keyframes phoneFloat{50%{transform:translate(-50%,calc(-50% - 12px))}}
.screen{position:relative;width:100%;height:100%;border-radius:12cqw;overflow:hidden;background:radial-gradient(120% 70% at 50% 0%,#1b2c78,#080c28 62%)}
.screen::before{content:'';position:absolute;top:2.6cqw;left:50%;width:26cqw;height:6.4cqw;border-radius:9cqw;background:#02040d;transform:translateX(-50%);z-index:5}
.st{position:absolute;inset:0;padding:15cqw 8cqw 7cqw;display:flex;flex-direction:column;align-items:center;text-align:center;opacity:0;transform:scale(.94);transition:opacity .5s,transform .5s;pointer-events:none}
.st.on{opacity:1;transform:none}
.mrow{display:flex;align-items:center;gap:3cqw;align-self:stretch;font:600 4.4cqw var(--display);color:#dfe8ff}
.mrow img{width:9cqw;height:9cqw;border-radius:50%}
.mrow small{margin-left:auto;font:500 3.2cqw var(--mono);color:var(--lime)}
.lbl{margin-top:6cqw;font:500 3.5cqw var(--body);color:var(--muted)}
.pamt{font:800 12cqw var(--display);letter-spacing:-.04em;margin:1cqw 0 5cqw}
.pqr{position:relative;width:58cqw;padding:3cqw;background:#fff;border-radius:5cqw;box-shadow:0 0 12cqw rgba(110,231,255,.35)}
.phone .qr{width:100%;margin:0;padding:0;box-shadow:none;border-radius:0;background:transparent;gap:1.1cqw}
.pqr .scan{left:2cqw;right:2cqw}
.cap{margin-top:5cqw;font:500 3.6cqw var(--body);color:var(--muted)}
.spin{width:24cqw;height:24cqw;border-radius:50%;margin-top:18cqw;border:1.2cqw solid rgba(110,231,255,.18);border-top-color:var(--cyan);animation:rot 0.9s linear infinite}
@keyframes rot{to{transform:rotate(360deg)}}
.st h4{font:700 6cqw var(--display);margin-top:7cqw}.st p{font:500 3.6cqw var(--body);color:var(--muted);margin-top:2cqw}
.okc{position:relative;width:30cqw;height:30cqw;border-radius:50%;margin-top:14cqw;display:grid;place-items:center;background:radial-gradient(circle,rgba(182,255,122,.3),rgba(182,255,122,.06));border:.8cqw solid var(--lime);box-shadow:0 0 12cqw rgba(182,255,122,.5)}
.okc svg{width:15cqw;height:15cqw;stroke:var(--lime);stroke-width:3;fill:none;stroke-linecap:round;stroke-linejoin:round;stroke-dasharray:40;stroke-dashoffset:40}
.st.on .okc svg{animation:draw .7s .25s ease-out forwards}
@keyframes draw{to{stroke-dashoffset:0}}
.st.on .okc{animation:okpop .7s cubic-bezier(.2,1.4,.4,1)}
@keyframes okpop{from{transform:scale(.3);opacity:0}}
.burst i{position:absolute;left:50%;top:50%;width:1.8cqw;height:1.8cqw;margin:-.9cqw;border-radius:50%;background:var(--c);opacity:0}
.st.on .burst i{animation:pop .95s .15s ease-out forwards}
@keyframes pop{0%{opacity:1;transform:rotate(var(--a)) translateY(0)}100%{opacity:0;transform:rotate(var(--a)) translateY(-26cqw)}}
.vmeta{margin-top:6cqw;padding:2.6cqw 4cqw;border-radius:3cqw;background:rgba(255,255,255,.06);font:500 3.2cqw var(--mono);color:var(--lime)}
.glass{position:absolute;z-index:4;border:1px solid var(--line);border-radius:20px;background:rgba(10,15,42,.9);box-shadow:0 24px 60px rgba(0,0,0,.5)}
.dash{left:-7%;bottom:9%;width:44%;padding:15px 16px;transform:translateZ(60px);animation:bob 8s ease-in-out infinite}
.dash small{display:block;font:500 .62rem var(--mono);color:var(--muted);letter-spacing:.08em}
.dash b{display:block;font:800 1.45rem var(--display);letter-spacing:-.03em;margin:3px 0 1px}
.dash em{font:500 .7rem var(--mono);color:var(--lime);font-style:normal}
.dash svg{display:block;width:100%;height:42px;margin-top:8px}
.toast{right:-6%;top:15%;display:flex;align-items:center;gap:10px;padding:11px 15px 11px 11px;transform:translateX(30px) scale(.9);opacity:0;transition:.5s cubic-bezier(.2,1.2,.4,1)}
.toast.show{transform:none;opacity:1}
.toast .ic{width:34px;height:34px;border-radius:11px;background:rgba(182,255,122,.16);display:grid;place-items:center;color:var(--lime);font-weight:800}
.toast div b{display:block;font:700 .84rem var(--display)}.toast div span{font:500 .68rem var(--mono);color:var(--muted)}
.chip{position:absolute;left:0;top:0;will-change:transform;display:flex;align-items:center;gap:8px;padding:8px 13px;border-radius:14px;border:1px solid var(--line);background:rgba(10,14,40,.9);font:500 .78rem var(--mono);white-space:nowrap;box-shadow:0 10px 30px rgba(0,0,0,.4)}
.chip img{width:22px;height:22px;padding:3px;background:#fff;border-radius:7px}
.chip b{color:var(--lime);font-weight:500}
.chip.up{border-color:rgba(182,255,122,.35)}
/* horizon planet + cursor glow + scroll rocket */
.hero{position:relative;overflow:hidden}
.hero-grid{position:relative;z-index:2}
.horizon{position:absolute;left:50%;bottom:calc(150px - 150vw);width:150vw;aspect-ratio:1;transform:translateX(-50%);border-radius:50%;z-index:1;pointer-events:none;
  background:radial-gradient(circle at 50% 0%,rgba(110,231,255,.22),transparent 20%),radial-gradient(closest-side,#050a26 72%,#02040f);
  box-shadow:0 -1px 0 rgba(190,235,255,.95),0 -10px 46px rgba(110,231,255,.5),0 -50px 150px rgba(139,124,255,.42)}
.cglow{position:fixed;left:0;top:0;width:520px;height:520px;border-radius:50%;pointer-events:none;z-index:1;background:radial-gradient(circle,rgba(139,124,255,.13),transparent 62%);transform:translate(var(--cx,-999px),var(--cy,-999px)) translate(-50%,-50%)}
.prog{position:fixed;top:0;left:0;right:0;height:3px;z-index:60;pointer-events:none}
.prog i{display:block;height:100%;width:0;background:var(--grad);box-shadow:0 0 14px var(--violet)}
.prog svg{position:absolute;top:-7px;left:0;width:17px;height:17px;transform:translateX(-50%) rotate(90deg);filter:drop-shadow(0 0 6px var(--cyan))}
.tg{position:fixed;right:18px;bottom:18px;z-index:55;width:52px;height:52px;border-radius:50%;display:grid;place-items:center;background:var(--grad);box-shadow:0 10px 34px rgba(139,124,255,.55);transition:transform .25s}
.tg:hover{transform:translateY(-3px) scale(1.06)}

/* ---------- marquee ---------- */
.rail{padding:26px 0;border-block:1px solid var(--line);background:rgba(5,8,26,.5);backdrop-filter:blur(6px);overflow:hidden}
.rail p{text-align:center;color:var(--muted);font-size:.85rem;margin-bottom:16px}
.track{display:flex;gap:56px;width:max-content;animation:marq 28s linear infinite}
.track:hover{animation-play-state:paused}
.track span{display:flex;align-items:center;gap:12px;color:#cfd8f5;font:600 1.05rem var(--display);opacity:.75}
.track img{width:36px;height:36px;padding:5px;background:#fff;border-radius:11px}
@keyframes marq{to{transform:translateX(-50%)}}

/* ---------- sections ---------- */
section{padding:120px 0}
.head{max-width:760px;margin-bottom:56px}
h2{font:800 clamp(2rem,4.4vw,3.6rem)/1.06 var(--display);letter-spacing:-.03em}
h2 em{font-style:normal;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.head p{color:var(--muted);font-size:1.1rem;margin-top:18px;max-width:560px}
.kick{display:inline-block;color:var(--cyan);font:500 .85rem var(--mono);margin-bottom:16px}

/* bento */
.bento{display:grid;grid-template-columns:repeat(6,1fr);gap:18px}
.tile{position:relative;padding:30px;border-radius:26px;border:1px solid var(--line);background:var(--panel);backdrop-filter:blur(10px);overflow:hidden;isolation:isolate;transition:transform .4s,border-color .4s}
.tile::before{content:'';position:absolute;inset:0;z-index:-1;opacity:0;transition:opacity .4s;
  background:radial-gradient(420px circle at var(--x,50%) var(--y,50%),rgba(139,124,255,.22),transparent 60%)}
.tile:hover{border-color:rgba(139,124,255,.45);transform:translateY(-4px)}
.tile:hover::before{opacity:1}
.tile h3{font:700 1.35rem var(--display);letter-spacing:-.02em;margin-bottom:10px}
.tile p{color:var(--muted);max-width:420px}
.t1{grid-column:span 4;min-height:340px}.t2{grid-column:span 2}.t3{grid-column:span 2}.t4{grid-column:span 4}
/* tile visuals */
.spark{position:absolute;right:0;bottom:0;width:62%;height:56%;opacity:.95}
.spark path.ln{stroke-dasharray:1200;stroke-dashoffset:1200;transition:stroke-dashoffset 2.4s cubic-bezier(.3,.7,.2,1)}
.in .spark path.ln{stroke-dashoffset:0}
.spark path.fl{opacity:0;transition:opacity 1.4s 1.2s}.in .spark path.fl{opacity:1}
.big{font:800 2.6rem var(--display);letter-spacing:-.03em;margin-top:22px}
.big small{display:block;font:500 .8rem var(--mono);color:var(--lime);letter-spacing:0;margin-top:2px}
.pills{display:flex;flex-direction:column;gap:10px;margin-top:26px}
.pill{display:flex;align-items:center;justify-content:space-between;padding:11px 14px;border-radius:14px;background:rgba(255,255,255,.04);border:1px solid var(--line);font:500 .8rem var(--mono);transform:translateX(30px);opacity:0;transition:.6s}
.in .pill{transform:none;opacity:1}.in .pill:nth-child(2){transition-delay:.15s}.in .pill:nth-child(3){transition-delay:.3s}
.pill b{color:var(--lime);font-weight:500}.pill b.w{color:#ffd166}
.qr{display:grid;grid-template-columns:repeat(9,1fr);gap:3px;width:140px;margin-top:22px;padding:10px;background:#fff;border-radius:14px;box-shadow:0 0 50px rgba(110,231,255,.3)}
.qr i{aspect-ratio:1;background:#0a0f2a;border-radius:2px}.qr i.o{background:transparent}
.scan{position:absolute;left:10px;right:10px;height:2px;background:linear-gradient(90deg,transparent,#ff5bd6,transparent);box-shadow:0 0 14px #ff5bd6;animation:scan 2.6s ease-in-out infinite;top:0}
@keyframes scan{0%,100%{top:8%}50%{top:92%}}
.qrbox{position:relative;width:140px}
.qrbox .qr{margin-top:0}
.feat{display:grid;grid-template-columns:1fr 1fr;gap:10px 22px;margin-top:22px;list-style:none}
.feat li{color:#cfd8f5;font-size:.95rem;display:flex;gap:10px;align-items:center}
.feat li::before{content:'';width:7px;height:7px;border-radius:50%;background:var(--cyan);box-shadow:0 0 12px var(--cyan);flex:none}

/* flow (real sequence -> numbered) */
.flow{position:relative;display:grid;grid-template-columns:repeat(4,1fr);gap:22px}
.flow::before{content:'';position:absolute;left:8%;right:8%;top:30px;height:2px;background:rgba(160,200,255,.14)}
.flow::after{content:'';position:absolute;left:8%;top:30px;height:2px;width:0;background:var(--grad);box-shadow:0 0 16px var(--violet);transition:width 2.4s .2s cubic-bezier(.4,.1,.2,1)}
.flow.in::after{width:84%}
.step{position:relative;text-align:center;padding-top:0}
.node{width:62px;height:62px;margin:0 auto 20px;border-radius:50%;display:grid;place-items:center;font:700 1.1rem var(--display);background:var(--deep);border:1px solid var(--line);position:relative;z-index:1;transition:.5s}
.flow.in .node{border-color:var(--cyan);box-shadow:0 0 30px rgba(110,231,255,.45);color:var(--cyan)}
.flow.in .step:nth-child(1) .node{transition-delay:.3s}.flow.in .step:nth-child(2) .node{transition-delay:.9s}.flow.in .step:nth-child(3) .node{transition-delay:1.5s}.flow.in .step:nth-child(4) .node{transition-delay:2.1s;border-color:var(--lime);color:var(--lime);box-shadow:0 0 34px rgba(182,255,122,.5)}
.step h3{font:700 1.1rem var(--display);margin-bottom:6px}.step p{color:var(--muted);font-size:.93rem;max-width:240px;margin-inline:auto}

/* code */
.codeGrid{display:grid;grid-template-columns:.9fr 1.1fr;gap:56px;align-items:center}
.code{border-radius:22px;border:1px solid var(--line);background:rgba(4,7,24,.85);overflow:hidden;box-shadow:0 40px 90px rgba(0,0,0,.55),0 0 80px rgba(139,124,255,.12)}
.code-top{display:flex;align-items:center;gap:8px;padding:12px 16px;border-bottom:1px solid var(--line);background:rgba(255,255,255,.03)}
.code-top i{width:11px;height:11px;border-radius:50%;background:#ff5f57}.code-top i:nth-child(2){background:#febc2e}.code-top i:nth-child(3){background:#28c840}
.tabs{margin-left:auto;display:flex;gap:4px}
.tabs button{font:500 .76rem var(--mono);color:var(--muted);background:none;border:0;padding:6px 11px;border-radius:8px;cursor:pointer}
.tabs button[aria-selected=true]{background:rgba(139,124,255,.22);color:#fff}
pre{padding:22px 24px;font:400 .86rem/1.75 var(--mono);color:#cfd8f5;overflow-x:auto;min-height:230px}
.k{color:#ff7ad9}.s{color:#b6ff7a}.f{color:#6ee7ff}.c{color:#6c7aa8}
.resp{border-top:1px dashed var(--line);padding:16px 24px;font:400 .82rem/1.7 var(--mono);color:var(--muted);min-height:92px}
.resp b{color:var(--lime);font-weight:500}
.caret{display:inline-block;width:8px;height:1em;background:var(--cyan);vertical-align:-2px;animation:blink 1s steps(1) infinite}
@keyframes blink{50%{opacity:0}}

/* stats */
.stats{display:grid;grid-template-columns:repeat(4,1fr);border:1px solid var(--line);border-radius:26px;background:var(--panel);backdrop-filter:blur(10px);overflow:hidden}
.stat{padding:34px 28px;border-right:1px solid var(--line)}.stat:last-child{border:0}
.stat strong{display:block;font:800 clamp(1.9rem,3.4vw,2.9rem) var(--display);letter-spacing:-.03em;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.stat span{color:var(--muted);font-size:.92rem}

/* cta */
.cta{position:relative;text-align:center;padding:90px 30px;border-radius:36px;border:1px solid var(--line);overflow:hidden;isolation:isolate;background:rgba(8,12,36,.6)}
.cta::before{content:'';position:absolute;inset:-40%;z-index:-1;background:conic-gradient(from 0deg,transparent,rgba(110,231,255,.25),transparent 30%,rgba(255,91,214,.25),transparent 60%,rgba(139,124,255,.3),transparent);animation:spinbg 14s linear infinite;filter:blur(40px)}
@keyframes spinbg{to{transform:rotate(360deg)}}
.cta h2{max-width:760px;margin:0 auto 18px}.cta p{color:var(--muted);max-width:520px;margin:0 auto 34px;font-size:1.1rem}
.cta .actions{justify-content:center;margin:0}
.rocket{position:absolute;right:9%;bottom:-20px;font-size:3rem;animation:launch 6s ease-in infinite;opacity:0}
@keyframes launch{0%{transform:translate(0,0) rotate(0);opacity:0}10%{opacity:1}100%{transform:translate(120px,-460px) rotate(18deg);opacity:0}}

/* footer */
footer{border-top:1px solid var(--line);padding:44px 0 36px;background:rgba(3,5,16,.7)}
.f-top{display:flex;flex-wrap:wrap;justify-content:space-between;gap:26px;align-items:center}
.f-links{display:flex;flex-wrap:wrap;gap:22px;color:var(--muted);font-size:.93rem}.f-links a:hover{color:#fff}
.f-bot{margin-top:28px;display:flex;flex-wrap:wrap;justify-content:space-between;gap:10px;color:var(--muted);font-size:.82rem}
.f-bot a{color:var(--cyan)}

/* reveal (only used on a few blocks) */
.rv{opacity:0;transform:translateY(26px);transition:opacity .9s,transform .9s cubic-bezier(.2,.8,.2,1)}
.rv.in{opacity:1;transform:none}

/* ---------- responsive ---------- */
@media(max-width:980px){
  .hero-grid{grid-template-columns:1fr;gap:20px}.scene{width:min(100%,460px)}
  .bento{grid-template-columns:1fr 1fr}.t1,.t4{grid-column:span 2}.t2,.t3{grid-column:span 1}
  .flow{grid-template-columns:1fr 1fr;row-gap:44px}.flow::before,.flow::after{display:none}
  .codeGrid{grid-template-columns:1fr;gap:34px}.stats{grid-template-columns:1fr 1fr}.stat:nth-child(2){border-right:0}.stat:nth-child(-n+2){border-bottom:1px solid var(--line)}
}
@media(max-width:720px){
  .links{position:absolute;top:calc(100% + 10px);left:14px;right:14px;flex-direction:column;align-items:stretch;padding:12px;border:1px solid var(--line);border-radius:22px;background:rgba(5,8,26,.95);backdrop-filter:blur(20px);display:none}
  .links.open{display:flex}.links a{padding:13px 16px}.links .cta-mini{margin:4px 0 0;text-align:center}
  .burger{display:block}.nav-in{position:relative}
  section{padding:80px 0}.hero{padding-top:110px}
  .bento{grid-template-columns:1fr}.t1,.t2,.t3,.t4{grid-column:auto}.feat{grid-template-columns:1fr}
  .chip{font-size:.66rem;padding:6px 9px}.receipt{bottom:-6%}
  .actions .btn{flex:1;justify-content:center;padding:14px 16px;font-size:.92rem}.spark{opacity:.55}
}
@media(max-width:480px){.flow{grid-template-columns:1fr}.stats{grid-template-columns:1fr}.stat{border-right:0;border-bottom:1px solid var(--line)}.stat:last-child{border:0}.brand small{display:none}}
@media(prefers-reduced-motion:reduce){
  *,*::before,*::after{animation-duration:.001s!important;animation-delay:0s!important;animation-iteration-count:1!important;transition-duration:.001s!important}
  .veil{display:none}h1 .line>span,.fade-in,.scene,.rv{opacity:1!important;transform:none!important}
}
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
      <div class="sp-stage"><span class="sp-halo" aria-hidden="true"></span><span class="sp-ring" aria-hidden="true"></span><div class="sp-logo"><img src="/zentro-logo-circle.webp?v=20261017" width="296" height="296" decoding="async" fetchpriority="high" alt="ZENTRO PAY GATEWAY logo"><span class="sp-shine" aria-hidden="true"></span></div></div>
    </div>
    <div class="sp-brand">ZENTRO PAY GATEWAY<span>FAST · SECURE · GLOBAL</span></div>
    <div class="sp-bar" aria-hidden="true"><i></i></div>
  </div>
  <button class="splash-skip" type="button" aria-label="Skip intro">Skip intro</button>
</div>

<div class="prog" aria-hidden="true"><i id="progBar"></i><svg id="progRocket" viewBox="0 0 64 112"><path d="M14 64 2 90v11l12-10Z M50 64l12 26v11L50 91Z" fill="#ff5bd6"/><path d="M32 2C44 16 50 36 50 62v24H14V62C14 36 20 16 32 2Z" fill="#fff"/><path d="M32 2c5.6 6 9.6 13 11.6 20H20.4C22.4 15 26.4 8 32 2Z" fill="#6ee7ff"/><circle cx="32" cy="44" r="8" fill="#1a2f7a" stroke="#6ee7ff" stroke-width="2"/></svg></div>
<div class="cglow" id="cglow" aria-hidden="true"></div>
<canvas id="stars" aria-hidden="true"></canvas>
<div class="nebula" aria-hidden="true"></div>

<header class="nav" id="nav">
  <div class="nav-in">
    <a href="#top" class="brand"><img src="zentro-logo-2026.png" alt="ZENTRO logo"><span>ZENTRO<small>Orbital payment infrastructure</small></span></a>
    <nav class="links" id="links" aria-label="Main">
      <a href="#platform">Platform</a><a href="#flow">How it works</a><a href="docs.php">Docs</a><a href="auth.php">Login</a>
      <a href="auth.php" class="cta-mini">Get API key</a>
    </nav>
    <button class="burger" id="burger" aria-label="Open menu" aria-expanded="false">☰</button>
  </div>
</header>

<main>
<!-- HERO -->
<section class="hero" style="padding-bottom:70px">
  <div class="wrap hero-grid">
    <div>
      <div class="status fade-in"><i></i>All systems operational · verifying payments live</div>
      <h1>
        <span class="line"><span>Collect UPI payments</span></span>
        <span class="line"><span class="g">at the speed of light.</span></span>
      </h1>
      <p class="lead fade-in d2">Dynamic QR codes, your own UPI ID, and automatic receipt detection. Your customer pays, ZENTRO confirms, and your app gets the answer in about a second.</p>
      <div class="actions fade-in d3">
        <a class="btn primary magnetic" href="auth.php">Start building <span>↗</span></a>
        <a class="btn ghost magnetic" href="docs.php">Read the docs</a>
      </div>
      <div class="trust fade-in d3"><span><b>●</b> 99.9% uptime</span><span><b>●</b> Real-time verification</span><span><b>●</b> PHP, Python, Node.js</span></div>
    </div>

    <div class="scene" id="scene" aria-hidden="true">
      <div class="tilt" id="tilt">
        <div class="ring r3"></div><div class="ring r2"></div><div class="ring r1"></div><div class="halo"></div><div class="moon"></div>
        <div class="phone"><div class="pframe"><div class="screen">
          <div class="st st0 on" data-s="0">
            <div class="mrow"><img src="zentro-logo-circle.webp" alt="">Pixel Store<small>● SECURE</small></div>
            <div class="lbl">Amount to pay</div><div class="pamt" id="pamt">₹ 2,400</div>
            <div class="pqr"><div class="qr"></div><div class="scan"></div></div>
            <div class="cap">Scan with any UPI app</div>
          </div>
          <div class="st st1" data-s="1"><div class="spin"></div><h4>Payment detected</h4><p>Matching your receipt…</p></div>
          <div class="st st2" data-s="2"><div class="okc"><div class="burst"><i style="--a:0deg;--c:#b6ff7a"></i><i style="--a:45deg;--c:#6ee7ff"></i><i style="--a:90deg;--c:#ff5bd6"></i><i style="--a:135deg;--c:#b6ff7a"></i><i style="--a:180deg;--c:#8b7cff"></i><i style="--a:225deg;--c:#6ee7ff"></i><i style="--a:270deg;--c:#ff5bd6"></i><i style="--a:315deg;--c:#b6ff7a"></i></div><svg viewBox="0 0 24 24"><path d="m6 12.5 4 4 8-9"/></svg></div>
            <h4>Payment verified</h4><p id="vamt">₹ 2,400 received</p><div class="vmeta" id="vmeta">znt_8f42k · 1.2s</div></div>
        </div></div></div>
        <div class="glass dash"><small>TOTAL COLLECTIONS</small><b id="dtot">₹ 8,42,680</b><em>+18.4% this month</em>
          <svg viewBox="0 0 200 42" preserveAspectRatio="none"><defs><linearGradient id="dg" x1="0" x2="1"><stop stop-color="#6ee7ff"/><stop offset="1" stop-color="#ff5bd6"/></linearGradient></defs><path d="M0 34C20 32 26 20 48 24s30-18 50-8 28-6 50-14 36 6 52-4" fill="none" stroke="url(#dg)" stroke-width="2.5" stroke-linecap="round"/></svg></div>
        <div class="glass toast" id="toast"><div class="ic">✓</div><div><b id="tamt">₹ 2,400 received</b><span id="tid">znt_8f42k · verified</span></div></div>
        <div class="chip up" data-r=".5" data-t="26" data-p="0"><img src="assets/phonepe.svg" alt="">₹ 499 <b>✓</b></div>
        <div class="chip" data-r=".6" data-t="34" data-p="2.1" data-rev="1"><img src="assets/googlepay.svg" alt="">₹ 1,250 <b>✓</b></div>
        <div class="chip up" data-r=".68" data-t="42" data-p="3.9"><img src="assets/paytm.svg" alt="">₹ 89 <b>✓</b></div>
        <div class="chip" data-r=".55" data-t="30" data-p="5.0" data-rev="1"><img src="assets/fampay.svg" alt="">₹ 3,000 <b>✓</b></div>
      </div>
    </div>
  </div>
  <div class="horizon" aria-hidden="true"></div>
</section>

<!-- RAIL -->
<div class="rail">
  <p>Customers pay with the UPI apps they already use</p>
  <div class="track" id="track">
    <span><img src="assets/phonepe.svg" alt="">PhonePe</span><span><img src="assets/googlepay.svg" alt="">Google Pay</span><span><img src="assets/paytm.svg" alt="">Paytm</span><span><img src="assets/fampay.svg" alt="">FamPay</span>
    <span><img src="assets/phonepe.svg" alt="">PhonePe</span><span><img src="assets/googlepay.svg" alt="">Google Pay</span><span><img src="assets/paytm.svg" alt="">Paytm</span><span><img src="assets/fampay.svg" alt="">FamPay</span>
    <span><img src="assets/phonepe.svg" alt="">PhonePe</span><span><img src="assets/googlepay.svg" alt="">Google Pay</span><span><img src="assets/paytm.svg" alt="">Paytm</span><span><img src="assets/fampay.svg" alt="">FamPay</span>
    <span><img src="assets/phonepe.svg" alt="">PhonePe</span><span><img src="assets/googlepay.svg" alt="">Google Pay</span><span><img src="assets/paytm.svg" alt="">Paytm</span><span><img src="assets/fampay.svg" alt="">FamPay</span>
  </div>
</div>

<!-- PLATFORM -->
<section id="platform">
  <div class="wrap">
    <div class="head rv"><span class="kick">The platform</span><h2>One orbit for <em>every payment.</em></h2><p>Launch, verify and understand your collections from one calm mission control.</p></div>
    <div class="bento">
      <article class="tile t1 rv" data-spot>
        <h3>See every rupee move</h3><p>A live dashboard that tracks each collection as it happens, so you never have to ask “did it go through?”</p>
        <div class="big" id="count" data-to="842680">₹ 0<small>+18.4% this month</small></div>
        <svg class="spark" viewBox="0 0 500 220" preserveAspectRatio="none"><defs><linearGradient id="gf" x1="0" x2="0" y1="0" y2="1"><stop stop-color="#8b7cff" stop-opacity=".4"/><stop offset="1" stop-color="#8b7cff" stop-opacity="0"/></linearGradient><linearGradient id="gl" x1="0" x2="1"><stop stop-color="#6ee7ff"/><stop offset="1" stop-color="#ff5bd6"/></linearGradient></defs>
          <path class="fl" d="M0 190C60 180 70 140 130 150s80-70 140-40 70-10 110-60 70 20 120-24v194H0Z" fill="url(#gf)"/>
          <path class="ln" d="M0 190C60 180 70 140 130 150s80-70 140-40 70-10 110-60 70 20 120-24" fill="none" stroke="url(#gl)" stroke-width="3.5" stroke-linecap="round"/></svg>
      </article>
      <article class="tile t2 rv" data-spot>
        <h3>Verify in real time</h3><p>Receipts are detected automatically and returned as a clear status.</p>
        <div class="pills"><div class="pill">znt_8f42k <b>verified</b></div><div class="pill">znt_2ka91 <b>verified</b></div><div class="pill">znt_77pq0 <b class="w">pending</b></div></div>
      </article>
      <article class="tile t3 rv" data-spot>
        <h3>Dynamic QR codes</h3><p>A fresh QR for every order, tied to your own UPI ID.</p>
        <div class="qrbox" style="margin-top:22px"><div class="qr" id="qr"></div><div class="scan"></div></div>
      </article>
      <article class="tile t4 rv" data-spot>
        <h3>Built for builders</h3><p>Ship payment flows into apps, bots and websites with a clean API and docs that include real examples.</p>
        <ul class="feat"><li>Custom UPI ID per product</li><li>Instant status response</li><li>Automatic receipt detection</li><li>Telegram support that replies</li></ul>
      </article>
    </div>
  </div>
</section>

<!-- FLOW -->
<section id="flow" style="padding-top:40px">
  <div class="wrap">
    <div class="head rv"><span class="kick">How it works</span><h2>From QR to confirmed, <em>in four steps.</em></h2></div>
    <div class="flow rv" id="flowEl">
      <div class="step"><div class="node">1</div><h3>Create an order</h3><p>Send the amount and order ID to the ZENTRO API.</p></div>
      <div class="step"><div class="node">2</div><h3>Show the QR</h3><p>Display the dynamic QR on your page, app or bot.</p></div>
      <div class="step"><div class="node">3</div><h3>Customer pays</h3><p>They scan with any UPI app and pay in seconds.</p></div>
      <div class="step"><div class="node">✓</div><h3>You get verified</h3><p>The receipt is detected and your app receives the status.</p></div>
    </div>
  </div>
</section>

<!-- CODE -->
<section id="api">
  <div class="wrap codeGrid">
    <div class="rv">
      <span class="kick">UPI collection API</span>
      <h2>Less gravity.<br><em>More momentum.</em></h2>
      <p style="color:var(--muted);font-size:1.1rem;margin:18px 0 28px;max-width:470px">One call to verify a payment. Stop chasing screenshots and let your product keep moving.</p>
      <a class="btn ghost magnetic" href="docs.php">Read documentation <span>→</span></a>
    </div>
    <div class="code rv">
      <div class="code-top"><i></i><i></i><i></i>
        <div class="tabs" role="tablist"><button role="tab" aria-selected="true" data-l="node">Node.js</button><button role="tab" aria-selected="false" data-l="php">PHP</button><button role="tab" aria-selected="false" data-l="py">Python</button></div></div>
      <pre id="code"></pre>
      <div class="resp" id="resp"></div>
    </div>
  </div>
</section>

<!-- STATS -->
<section style="padding-top:20px;padding-bottom:70px">
  <div class="wrap">
    <div class="stats rv">
      <div class="stat"><strong data-to="99.9" data-d="1" data-s="%">0</strong><span>Uptime</span></div>
      <div class="stat"><strong data-to="1.2" data-d="1" data-s="s">0</strong><span>Typical verify time</span></div>
      <div class="stat"><strong data-to="98.8" data-d="1" data-s="%">0</strong><span>Success rate</span></div>
      <div class="stat"><strong data-to="2481" data-s="+">0</strong><span>Payments verified</span></div>
    </div>
  </div>
</section>

<!-- CTA -->
<section style="padding-top:30px">
  <div class="wrap">
    <div class="cta rv">
      <span class="rocket" aria-hidden="true">🚀</span>
      <h2>Ready to take your payments <em>into orbit?</em></h2>
      <p>Create your account, get an API key and collect your first payment today.</p>
      <div class="actions"><a class="btn primary magnetic" href="auth.php">Create your account <span>↗</span></a><a class="btn ghost magnetic" href="https://t.me/ONExZEROXX" target="_blank" rel="noopener">Talk to support</a></div>
    </div>
  </div>
</section>
</main>

<footer>
  <div class="wrap">
    <div class="f-top">
      <a class="brand" href="#top"><img src="zentro-logo-2026.png" alt="ZENTRO logo"><span>ZENTRO<small>Automate collections. Ship with confidence.</small></span></a>
      <div class="f-links"><a href="#platform">Platform</a><a href="docs.php">Docs</a><a href="auth.php">Login</a><a href="https://t.me/ONExZEROXX" target="_blank" rel="noopener">Support ↗</a></div>
    </div>
    <div class="f-bot"><span>© 2026 ZENTRO PAY GATEWAY</span><span>Developed by <a href="https://t.me/ONExZEROXX" target="_blank" rel="noopener">@ONExZEROXX</a> · Not affiliated with FamPay / FamApp</span></div>
  </div>
</footer>

<a class="tg" href="https://t.me/ONExZEROXX" target="_blank" rel="noopener" aria-label="Contact @ONExZEROXX on Telegram"><svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8"><path d="M21 4 3.7 10.7c-.8.3-.8 1.3 0 1.6l4.5 1.7 1.7 5.1c.2.7 1.1.8 1.5.2l2.4-3.5 4.5 3.4c.6.5 1.5.1 1.7-.7L22 5.2c.2-.8-.3-1.5-1-1.2Z"/><path d="m8.4 14 8.8-7-6.1 8.8"/></svg></a>
<script>
(()=>{
const RM=matchMedia('(prefers-reduced-motion:reduce)').matches;
/* ---------- starfield with warp intro ---------- */
const cv=document.getElementById('stars'),cx=cv.getContext('2d');
let W,H,DPR,stars=[],shoots=[],mx=0,my=0,tx=0,ty=0,t0=performance.now(),vis=true,go=false,trail=[];
window.zReady=()=>{if(go)return;go=true;t0=performance.now();document.body.classList.add('ready')};
setTimeout(()=>window.zReady(),7200);if(!document.getElementById('launchSplash'))window.zReady();
function size(){DPR=Math.min(devicePixelRatio||1,2);W=cv.width=innerWidth*DPR;H=cv.height=innerHeight*DPR;cv.style.width=innerWidth+'px';cv.style.height=innerHeight+'px'}
function make(){const n=Math.round(Math.min(260,innerWidth*innerHeight/6500));stars=[];
  for(let i=0;i<n;i++){const z=Math.random();stars.push({x:(Math.random()-.5)*2,y:(Math.random()-.5)*2,z:.15+z*.85,r:(.4+Math.random()*1.3)*(.5+z),p:Math.random()*6.28,c:['#fff','#bfe9ff','#d6ccff','#ffd1f3'][i%4]})}}
size();make();addEventListener('resize',()=>{size();make()});
const cg=document.getElementById('cglow'),fine=matchMedia('(pointer:fine)').matches;
addEventListener('pointermove',e=>{mx=(e.clientX/innerWidth-.5);my=(e.clientY/innerHeight-.5);if(fine&&!RM){cg.style.setProperty('--cx',e.clientX+'px');cg.style.setProperty('--cy',e.clientY+'px');trail.push({x:e.clientX*DPR,y:e.clientY*DPR,l:1})}},{passive:true});
document.addEventListener('visibilitychange',()=>{vis=!document.hidden;if(vis)loop()});
function warp(t){ // 0..1 intro progress, speed decays
  if(!go)return 0;const p=Math.min(1,t/2000);return RM?0:Math.pow(1-p,3)}
function loop(now=performance.now()){
  if(!vis)return;const t=now-t0,w=warp(t);
  tx+=(mx-tx)*.05;ty+=(my-ty)*.05;
  cx.clearRect(0,0,W,H);const cxm=W/2,cym=H/2;
  for(const s of stars){
    const px=cxm+(s.x*cxm)+tx*-60*s.z*DPR,py=cym+(s.y*cym)+ty*-60*s.z*DPR;
    const tw=.55+.45*Math.sin(now/900*s.z+s.p);
    if(w>.02){ // warp streaks radiate from centre
      const dx=(px-cxm),dy=(py-cym),len=w*(60+260*s.z)*DPR,d=Math.hypot(dx,dy)||1;
      cx.strokeStyle=s.c;cx.globalAlpha=Math.min(1,.4+w);cx.lineWidth=s.r*DPR;cx.beginPath();
      cx.moveTo(px,py);cx.lineTo(px+dx/d*len,py+dy/d*len);cx.stroke();
    }
    cx.globalAlpha=tw*(.4+s.z*.6)*(1-w*.6);cx.fillStyle=s.c;cx.beginPath();cx.arc(px,py,s.r*DPR,0,6.283);cx.fill();
    if(!RM){s.y+=.00004*s.z+w*.004*s.z;if(s.y>1.05)s.y=-1.05}
  }
  // shooting stars
  if(!RM&&go&&t>1500&&Math.random()<.006&&shoots.length<2)shoots.push({x:Math.random()*W*.8,y:Math.random()*H*.4,l:0,v:(9+Math.random()*7)*DPR});
  for(let i=shoots.length-1;i>=0;i--){const s=shoots[i];s.l+=s.v;const a=Math.max(0,1-s.l/(420*DPR));
    const g=cx.createLinearGradient(s.x+s.l*.85,s.y+s.l*.5,s.x+s.l*.85-140*DPR,s.y+s.l*.5-82*DPR);
    g.addColorStop(0,'rgba(255,255,255,'+a+')');g.addColorStop(1,'rgba(110,231,255,0)');
    cx.globalAlpha=1;cx.strokeStyle=g;cx.lineWidth=2*DPR;cx.beginPath();cx.moveTo(s.x+s.l*.85,s.y+s.l*.5);cx.lineTo(s.x+s.l*.85-140*DPR,s.y+s.l*.5-82*DPR);cx.stroke();
    if(a<=0)shoots.splice(i,1)}
  for(let i=trail.length-1;i>=0;i--){const q=trail[i];q.l-=.035;if(q.l<=0){trail.splice(i,1);continue}
    cx.globalAlpha=q.l*.8;const g=cx.createRadialGradient(q.x,q.y,0,q.x,q.y,14*DPR*q.l);g.addColorStop(0,'rgba(190,240,255,1)');g.addColorStop(.4,'rgba(139,124,255,.5)');g.addColorStop(1,'rgba(139,124,255,0)');cx.fillStyle=g;cx.beginPath();cx.arc(q.x,q.y,14*DPR*q.l,0,6.283);cx.fill()}
  cx.globalAlpha=1;
  if(!RM||t<100)requestAnimationFrame(loop);
}
loop();

/* ---------- scroll rocket ---------- */
const pb=document.getElementById('progBar'),pr=document.getElementById('progRocket');
function prog(){const m=document.documentElement.scrollHeight-innerHeight,p=m>0?scrollY/m:0;pb.style.width=(p*100)+'%';pr.style.left=(p*100)+'%'}
addEventListener('scroll',prog,{passive:true});prog();
/* ---------- nav ---------- */
const nav=document.getElementById('nav');addEventListener('scroll',()=>nav.classList.toggle('scrolled',scrollY>30),{passive:true});
const burger=document.getElementById('burger'),links=document.getElementById('links');
burger.onclick=()=>{const o=links.classList.toggle('open');burger.setAttribute('aria-expanded',o);burger.textContent=o?'✕':'☰'};
links.addEventListener('click',e=>{if(e.target.tagName==='A'){links.classList.remove('open');burger.textContent='☰'}});

/* ---------- 3D tilt on hero scene ---------- */
const tilt=document.getElementById('tilt'),scene=document.getElementById('scene');
if(!RM&&matchMedia('(pointer:fine)').matches){addEventListener('pointermove',e=>{const r=scene.getBoundingClientRect();
  const x=(e.clientX-(r.left+r.width/2))/innerWidth,y=(e.clientY-(r.top+r.height/2))/innerHeight;
  tilt.style.transform=`rotateY(${x*18}deg) rotateX(${-y*14}deg)`},{passive:true})}

/* ---------- magnetic buttons ---------- */
if(!RM&&matchMedia('(pointer:fine)').matches)document.querySelectorAll('.magnetic').forEach(b=>{
  b.addEventListener('pointermove',e=>{const r=b.getBoundingClientRect();b.style.setProperty('--mx',((e.clientX-r.left-r.width/2)*.18)+'px');b.style.setProperty('--my',((e.clientY-r.top-r.height/2)*.28)+'px')});
  b.addEventListener('pointerleave',()=>{b.style.setProperty('--mx','0px');b.style.setProperty('--my','0px')})});

/* ---------- spotlight on tiles ---------- */
document.querySelectorAll('[data-spot]').forEach(t=>t.addEventListener('pointermove',e=>{const r=t.getBoundingClientRect();t.style.setProperty('--x',(e.clientX-r.left)+'px');t.style.setProperty('--y',(e.clientY-r.top)+'px')}));


/* ---------- orbiting chips (ellipse + depth) ---------- */
const chips=[...document.querySelectorAll('.chip')].map(el=>({el,r:+el.dataset.r,T:+el.dataset.t*1000,p:+el.dataset.p,d:el.dataset.rev?-1:1}));
function orbit(now){const w=scene.clientWidth,h=scene.clientHeight;
  for(const c of chips){const a=c.p+c.d*(RM?0:now)/c.T*6.283,x=Math.cos(a),y=Math.sin(a),rx=c.r*w,ry=rx*.36,depth=(y+1)/2;
    const sc=.8+.28*depth;c.el.style.transform=`translate(${w/2+x*rx}px,${h/2+y*ry-h*.02}px) translate(-50%,-50%) scale(${sc})`;
    c.el.style.zIndex=y>0?3:0;c.el.style.opacity=y>0?1:.55+.3*depth}
  if(!RM)requestAnimationFrame(orbit)}
requestAnimationFrame(orbit);

/* ---------- phone demo: scan -> detect -> verified ---------- */
const amts=[2400,499,1250,89,3000,750,5200],ids=['znt_8f42k','znt_2ka91','znt_c31xz','znt_77pq0','znt_9dd4e','znt_k0m2a'];
const fmt=n=>'₹ '+n.toLocaleString('en-IN');
const sts=[...document.querySelectorAll('.st')],toast=document.getElementById('toast');let pi=0,tot=842680;
const setS=i=>sts.forEach((el,k)=>el.classList.toggle('on',k===i));
function cycle(){const a=amts[pi%amts.length],id=ids[pi%ids.length];
  document.getElementById('pamt').textContent=fmt(a);document.getElementById('vamt').textContent=fmt(a)+' received';
  const sec=(0.8+Math.random()*1.1).toFixed(1);document.getElementById('vmeta').textContent=id+' · '+sec+'s';
  setS(0);
  setTimeout(()=>setS(1),3200);
  setTimeout(()=>{setS(2);tot+=a;document.getElementById('dtot').textContent=fmt(tot);
    document.getElementById('tamt').textContent=fmt(a)+' received';document.getElementById('tid').textContent=id+' · verified';
    toast.classList.add('show');setTimeout(()=>toast.classList.remove('show'),2600)},4500);
  pi++}
if(RM){setS(2)}else{setTimeout(()=>{cycle();setInterval(cycle,8200)},900)}

/* ---------- QR pattern ---------- */
const N=13;
const finder=(r,c)=>{const f=(a,b)=>{const y=r-a,x=c-b;if(y<0||x<0||y>6||x>6)return null;return y==0||y==6||x==0||x==6||(y>=2&&y<=4&&x>=2&&x<=4)};
  return f(0,0)??f(0,N-7)??f(N-7,0)};
let qh='';for(let r=0;r<N;r++)for(let c=0;c<N;c++){let on=finder(r,c);
  if(on===null){const inSep=(r<8&&c<8)||(r<8&&c>N-9)||(r>N-9&&c<8);on=inSep?false:((Math.sin(r*12.9898+c*78.233)*43758.5453)%1+1)%1>.5}
  qh+='<i class="'+(on?'':'o')+'"></i>'}
document.querySelectorAll('.qr').forEach(q=>{q.style.gridTemplateColumns='repeat('+N+',1fr)';q.style.gap='2px';q.innerHTML=qh});

/* ---------- counters ---------- */
function count(el){const to=+el.dataset.to,d=+(el.dataset.d||0),s=el.dataset.s||'',pre=el.id==='count'?'₹ ':'';const dur=1800,st=performance.now();
  const f=n=>pre+(d?n.toFixed(d):Math.round(n).toLocaleString('en-IN'))+s;
  const small=el.querySelector('small');
  (function tick(now){const p=Math.min(1,(now-st)/dur),e=1-Math.pow(1-p,4);const txt=f(to*e);
    if(small){el.firstChild.nodeValue=txt}else el.textContent=txt;if(p<1)requestAnimationFrame(tick)})(st)}

/* ---------- reveal on scroll ---------- */
const io=new IntersectionObserver(es=>es.forEach(e=>{if(!e.isIntersecting)return;e.target.classList.add('in');
  e.target.querySelectorAll('[data-to]').forEach(count);if(e.target.dataset.to)count(e.target);io.unobserve(e.target)}),{threshold:.2,rootMargin:'0px 0px -6% 0px'});
document.querySelectorAll('.rv').forEach(el=>io.observe(el));

/* ---------- code tabs + typed response ---------- */
const code={
node:`<span class="k">const</span> payment = <span class="k">await</span> zentro.payments.<span class="f">verify</span>({
  order_id: <span class="s">'znt_8f42k'</span>,
  amount: <span class="s">2400</span>,
});

<span class="k">if</span> (payment.status === <span class="s">'verified'</span>) {
  <span class="k">return</span> <span class="s">'Payment received.'</span>;
}`,
php:`<span class="c">// verify a payment</span>
$res = <span class="f">zentro_verify</span>([
  <span class="s">'order_id'</span> => <span class="s">'znt_8f42k'</span>,
  <span class="s">'amount'</span>   => <span class="s">2400</span>,
]);

<span class="k">if</span> ($res[<span class="s">'status'</span>] === <span class="s">'verified'</span>) {
  <span class="k">echo</span> <span class="s">'Payment received.'</span>;
}`,
py:`payment = zentro.payments.<span class="f">verify</span>(
    order_id=<span class="s">"znt_8f42k"</span>,
    amount=<span class="s">2400</span>,
)

<span class="k">if</span> payment[<span class="s">"status"</span>] == <span class="s">"verified"</span>:
    <span class="k">print</span>(<span class="s">"Payment received."</span>)`};
const pre=document.getElementById('code'),resp=document.getElementById('resp');let typing=0;
function show(l){pre.innerHTML=code[l];const plain='{\n  "status": "verified",\n  "amount": 2400,\n  "verified_in": "1.2s"\n}';const fin='{\n  "status": "<b>verified</b>",\n  "amount": 2400,\n  "verified_in": "1.2s"\n}';const id=++typing;
  const box=h=>'<pre style="padding:0;min-height:0;font-size:inherit;color:inherit;overflow:visible">'+h+'</pre>';resp.innerHTML='';
  if(RM){resp.innerHTML=box(fin);return}
  let i=0;(function step(){if(id!==typing)return;i+=2;
    if(i<plain.length){resp.innerHTML=box(plain.slice(0,i)+'<span class="caret"></span>');setTimeout(step,28)}else resp.innerHTML=box(fin)})()}
document.querySelectorAll('.tabs button').forEach(b=>b.onclick=()=>{document.querySelectorAll('.tabs button').forEach(x=>x.setAttribute('aria-selected',x===b));show(b.dataset.l)});
new IntersectionObserver((es,o)=>{if(es[0].isIntersecting){show('node');o.disconnect()}},{threshold:.4}).observe(document.querySelector('.code'));
pre.innerHTML=code.node;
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
</body>
</html>
