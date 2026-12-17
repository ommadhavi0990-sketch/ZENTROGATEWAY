<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <title>Login / Register — ZENTRO PAY GATEWAY</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800;900&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet"/>
    <style>
        :root {
            --black: #090716; --dark: #120d2b; --card: #17102f;
            --yellow: #a855f7; --yellow2: #ff3cac; --white: #fbfaff; --muted: #aaa5c4;
            --border: rgba(255, 255, 255, 0.1);
            --glow: rgba(168, 85, 247, 0.22);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: radial-gradient(circle at 25% 15%, rgba(168,85,247,.25), transparent 32%), radial-gradient(circle at 82% 78%, rgba(255,60,172,.18), transparent 30%), var(--black); color: var(--white); font-family: 'Outfit', sans-serif;
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
        }
        body::before {
            content: ''; position: fixed; inset: 0;
            background: radial-gradient(circle at 50% 0%, rgba(0, 217, 255, 0.14), transparent 50%);
            z-index: 0; pointer-events: none;
        }

        .auth-container {
            width: 100%; max-width: 400px; padding: 40px; background: linear-gradient(145deg, rgba(29,19,60,.94), rgba(14,11,34,.94));
            border: 1px solid var(--border); border-radius: 20px; backdrop-filter: blur(16px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.5); position: relative; z-index: 1;
        }
        .logo { font-family: 'Space Mono', monospace; font-size: 1.5rem; color: var(--white); text-align: center; margin-bottom: 30px; letter-spacing: 2px; font-weight: bold; text-shadow: 0 0 24px rgba(168,85,247,.45); }
        .logo span { color: var(--yellow); }
        
        .tabs { display: flex; gap: 10px; margin-bottom: 24px; border-bottom: 1px solid var(--border); padding-bottom: 10px; }
        .tab { flex: 1; text-align: center; padding: 10px; cursor: pointer; color: var(--muted); transition: all 0.3s; font-weight: 600; }
        .tab.active { color: var(--yellow); border-bottom: 2px solid var(--yellow); }

        .form-group { margin-bottom: 20px; }
        label { display: block; font-family: 'Space Mono', monospace; font-size: 0.8rem; color: var(--muted); margin-bottom: 8px; }
        input {
            width: 100%; background: rgba(0,0,0,0.3); border: 1px solid var(--border); border-radius: 10px;
            padding: 14px; color: var(--white); font-size: 0.95rem; outline: none; transition: all 0.3s;
        }
        input:focus { border-color: var(--yellow); box-shadow: 0 0 0 3px var(--glow); }

        .btn-full {
            width: 100%; padding: 16px; border-radius: 10px; border: none;
            background: linear-gradient(135deg, var(--yellow), var(--yellow2)); color: #000;
            font-weight: 800; font-family: 'Outfit', sans-serif; font-size: 1rem; cursor: pointer;
            box-shadow: 0 4px 15px var(--glow); transition: all 0.3s; margin-top: 10px;
        }
        .btn-full:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(245, 166, 35, 0.3); }
        .btn-full:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }
        .preview-link { display:block; margin-top:18px; text-align:center; color:#00d9ff; font:600 .78rem 'Space Mono',monospace; text-decoration:none; opacity:.9; transition:.25s; }
        .preview-link:hover { color:#ff8fcb; text-shadow:0 0 16px rgba(255,60,172,.5); }

        .msg { font-size: 0.85rem; margin-top: 16px; padding: 12px; border-radius: 8px; display: none; text-align: center; }
        .msg.error { background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); color: #f87171; }
        .msg.success { background: rgba(245, 166, 35, 0.1); border: 1px solid rgba(245, 166, 35, 0.3); color: var(--yellow); }

        .view { display: none; }
        .view.active { display: block; animation: fadeIn 0.3s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        /* Wide ZENTRO login composition — visual-only layer. */
        body { padding: 32px; overflow-x:hidden; }
        .auth-container { max-width: 1040px; min-height: 610px; padding: 0; display:grid; grid-template-columns: 1.04fr .96fr; gap:0; overflow:hidden; border-radius:28px; background:linear-gradient(135deg,rgba(25,15,54,.96),rgba(10,8,27,.97)); border:1px solid rgba(168,85,247,.35); box-shadow:0 30px 90px rgba(0,0,0,.58),0 0 80px rgba(168,85,247,.12); }
        .auth-side { grid-column:1; grid-row:1 / 8; position:relative; min-height:610px; padding:54px; display:flex; flex-direction:column; justify-content:space-between; overflow:hidden; background:radial-gradient(circle at 20% 25%,rgba(168,85,247,.32),transparent 35%),radial-gradient(circle at 84% 82%,rgba(0,217,255,.2),transparent 32%),linear-gradient(145deg,#201044,#0d0a25 75%); border-right:1px solid rgba(255,255,255,.1); }
        .auth-side::before,.auth-side::after { content:''; position:absolute; border:1px solid rgba(255,60,172,.28); border-radius:50%; pointer-events:none; }
        .auth-side::before { width:360px;height:360px;right:-120px;top:82px;box-shadow:0 0 65px rgba(255,60,172,.15); }
        .auth-side::after { width:220px;height:220px;right:-48px;top:152px;border-color:rgba(0,217,255,.32); }
        .auth-side-brand { position:relative; z-index:1; font:700 .75rem 'Space Mono', monospace; color:#bca5ff; letter-spacing:.16em; text-transform:uppercase; }
        .auth-side h1 { position:relative; z-index:1; max-width:420px; margin-top:auto; font-size:clamp(2.8rem,5vw,5rem); line-height:.94; letter-spacing:-.08em; color:#fff; }
        .auth-side h1 em { font-style:normal; background:linear-gradient(100deg,#a855f7,#ff3cac 58%,#00d9ff); -webkit-background-clip:text; background-clip:text; color:transparent; }
        .auth-side-copy { position:relative; z-index:1; max-width:380px; margin-top:22px; color:#aaa5c4; line-height:1.7; font-size:1rem; }
        .auth-side-meta { position:relative; z-index:1; display:flex; gap:12px; flex-wrap:wrap; margin-top:28px; }
        .auth-side-meta span { padding:9px 12px; border:1px solid rgba(255,255,255,.13); border-radius:999px; color:#d8d2ed; font:600 .62rem 'Space Mono', monospace; background:rgba(255,255,255,.04); }
        .auth-panel { grid-column:2; padding:54px 58px; display:flex; flex-direction:column; justify-content:center; }
        .logo { text-align:left; margin-bottom:36px; font-size:1.3rem; }
        .tabs { margin-bottom:30px; }
        input { padding:16px 17px; border-radius:13px; background:rgba(6,4,20,.6); }
        .btn-full { padding:17px; border-radius:13px; background:linear-gradient(100deg,#a855f7,#ff3cac 60%,#00d9ff); color:#fff; box-shadow:0 10px 30px rgba(168,85,247,.28); }
        .btn-full:hover { box-shadow:0 14px 38px rgba(255,60,172,.35); }
        .preview-link { margin-top:22px; text-align:left; }
        @media(max-width:760px){ body{padding:16px;align-items:flex-start}.auth-container{display:block;max-width:520px;min-height:auto;margin:18px auto}.auth-side{min-height:300px;padding:32px;border-right:0;border-bottom:1px solid rgba(255,255,255,.1)}.auth-side h1{font-size:3.2rem;margin-top:70px}.auth-side-copy{font-size:.9rem}.auth-panel{padding:32px}.logo{text-align:left}}
    </style>

<style id="zentro-logo-overrides">
.zentro-site-logo{display:block;object-fit:contain;object-position:center;background:#090716;border-radius:12px;box-shadow:0 0 22px rgba(255,60,172,.28),0 0 10px rgba(0,217,255,.18)}
.logo-box.zentro-site-logo{width:34px!important;height:34px!important;padding:3px!important;border-radius:10px}
.auth-side-brand{display:flex!important;align-items:center;gap:10px}.auth-side-brand .zentro-site-logo{width:42px;height:42px;padding:2px;border-radius:12px}
.zentro-auth-logo{display:flex!important;align-items:center;gap:11px}.zentro-auth-logo .zentro-site-logo{width:42px;height:42px;padding:2px;border-radius:12px}.zentro-auth-logo b{color:#ff86c7}
.sidebar-logo .zentro-site-logo{width:38px;height:38px;padding:2px;border-radius:11px}.sidebar-logo{display:flex;align-items:center;justify-content:center}
.logo-icon.zentro-site-logo{width:36px;height:36px;padding:2px;font-size:0!important;border-radius:10px}
.brand-logo.zentro-site-logo{width:38px;height:38px;padding:2px;border-radius:12px}
.qr-center-logo{object-fit:cover!important;object-position:center!important;padding:0!important;border:4px solid #fff!important;border-radius:13px!important;background:#090716!important;display:block!important;box-shadow:0 0 0 2px rgba(8,5,25,.28),0 8px 24px rgba(168,85,247,.48)!important}
.qr-center-logo::after{content:none!important}
.sound-enable-btn{margin-left:auto;border:1px solid rgba(0,217,255,.34);background:rgba(0,217,255,.08);color:#9defff;border-radius:999px;padding:6px 9px;font:600 .6rem 'DM Mono', monospace;cursor:pointer}
.sound-enable-btn:hover{background:rgba(255,60,172,.14);border-color:rgba(255,60,172,.45);color:#ffd0e8}
</style>


<style id="full-space-auth-theme">
:root{--black:#020511;--dark:#07122b;--card:#0a1734;--yellow:#6ee7ff;--yellow2:#ff5bd6;--white:#f2f8ff;--muted:#9db2ce;--glow:rgba(110,231,255,.18)}
body{min-height:100vh;background:radial-gradient(ellipse at 15% 14%,rgba(110,231,255,.2),transparent 26%),radial-gradient(ellipse at 84% 24%,rgba(139,124,255,.3),transparent 32%),radial-gradient(ellipse at 55% 100%,rgba(255,91,214,.16),transparent 34%),#020511!important;color:var(--white)!important;overflow-x:hidden}
body:before{content:'';position:fixed;inset:0;pointer-events:none;background-image:radial-gradient(circle,rgba(255,255,255,.9) 0 1px,transparent 1.5px),radial-gradient(circle,rgba(110,231,255,.65) 0 1px,transparent 1.5px);background-size:103px 127px,173px 191px;background-position:13px 22px,71px 43px;opacity:.42;z-index:-1}
.auth-container{background:linear-gradient(135deg,rgba(9,23,53,.94),rgba(3,8,25,.98))!important;border:1px solid rgba(110,231,255,.3)!important;box-shadow:0 35px 120px rgba(0,0,0,.65),0 0 100px rgba(83,91,255,.18)!important;border-radius:30px!important}
.auth-side{background:radial-gradient(circle at 20% 24%,rgba(110,231,255,.2),transparent 32%),radial-gradient(circle at 82% 78%,rgba(255,91,214,.18),transparent 30%),linear-gradient(145deg,#0d2853,#050b22 74%)!important;border-right-color:rgba(168,213,255,.18)!important}
.auth-side:before{border-color:rgba(110,231,255,.32)!important;box-shadow:0 0 75px rgba(110,231,255,.16)!important}.auth-side:after{border-color:rgba(255,91,214,.36)!important}.auth-side-brand{color:#6ee7ff!important}.auth-side h1 em{background:linear-gradient(100deg,#6ee7ff,#8b7cff 48%,#ff5bd6)!important;-webkit-background-clip:text!important;background-clip:text!important}.auth-side-copy{color:#b5cbe3!important}.auth-side-meta span{border-color:rgba(168,213,255,.22)!important;color:#d4e8ff!important;background:rgba(110,231,255,.06)!important}
.auth-panel{background:rgba(3,8,23,.25)!important}.logo{color:#eef8ff!important}.logo b{color:#6ee7ff!important}.tabs{border-color:rgba(168,213,255,.2)!important;background:rgba(110,231,255,.05)!important}.tab{color:#8fa8c6!important}.tab.active{background:linear-gradient(100deg,#6ee7ff,#8b7cff 58%,#ff5bd6)!important;color:#020511!important;box-shadow:0 8px 25px rgba(110,231,255,.18)!important}.form-group label{color:#a9bfda!important}input{background:rgba(3,10,28,.78)!important;border-color:rgba(168,213,255,.22)!important;color:#f2f8ff!important}input:focus{border-color:#6ee7ff!important;box-shadow:0 0 0 3px rgba(110,231,255,.15),0 0 26px rgba(110,231,255,.1)!important}.btn-full{background:linear-gradient(100deg,#6ee7ff,#8b7cff 58%,#ff5bd6)!important;color:#020511!important;box-shadow:0 12px 32px rgba(110,231,255,.2)!important}.message.success{background:rgba(59,214,157,.1)!important;border-color:rgba(59,214,157,.35)!important;color:#72f5c2!important}.preview-link{color:#6ee7ff!important}
</style>

<style id="real-space-objects">
.space-decor{position:fixed;inset:0;z-index:0;pointer-events:none;overflow:hidden;isolation:isolate}.space-decor>*{pointer-events:none}.space-decor:before{content:'';position:absolute;inset:0;background-image:radial-gradient(circle,rgba(255,255,255,.9) 0 1px,transparent 1.5px),radial-gradient(circle,rgba(110,231,255,.75) 0 1px,transparent 1.5px),radial-gradient(circle,rgba(255,145,226,.55) 0 1px,transparent 1.5px);background-size:131px 149px,211px 191px,307px 283px;background-position:17px 23px,83px 57px,41px 121px;opacity:.5;animation:spaceDrift 26s linear infinite}.space-decor:after{content:'';position:absolute;inset:0;background:radial-gradient(ellipse at 50% 46%,transparent 0 38%,rgba(0,5,18,.32) 78%,rgba(0,2,10,.72));z-index:1}.starfield{position:absolute;display:block;width:2px;height:2px;border-radius:50%;background:#fff;box-shadow:0 0 8px #fff,48px 86px 0 1px #6ee7ff,117px 35px 0 0 #fff,192px 149px 0 1px #ff91e2,268px 71px 0 0 #fff,333px 187px 0 1px #6ee7ff,419px 21px 0 0 #fff,501px 132px 0 1px #b9b0ff,588px 86px 0 0 #fff,677px 177px 0 1px #6ee7ff,751px 42px 0 0 #fff,832px 202px 0 1px #ff91e2,921px 111px 0 0 #fff,1012px 27px 0 1px #6ee7ff,1115px 167px 0 0 #fff,1212px 92px 0 1px #b9b0ff}.starfield-a{left:7%;top:12%;animation:twinkle 3.5s ease-in-out infinite}.starfield-b{left:48%;top:20%;transform:scale(.7);animation:twinkle 4.8s 1s ease-in-out infinite}.starfield-c{left:22%;top:74%;transform:scale(.55);animation:twinkle 5.4s 2s ease-in-out infinite}.shooting-star{position:absolute;width:120px;height:1px;background:linear-gradient(90deg,transparent,#6ee7ff,#fff,transparent);box-shadow:0 0 8px #6ee7ff;transform:rotate(-28deg);opacity:0}.shooting-star-a{top:20%;left:8%;animation:shoot 11s 2s ease-out infinite}.shooting-star-b{top:63%;left:72%;animation:shoot 14s 7s ease-out infinite;background:linear-gradient(90deg,transparent,#ff91e2,#fff,transparent)}
.space-planet{position:absolute;border-radius:50%;z-index:0;filter:saturate(1.12);box-shadow:inset -28px -22px 45px rgba(0,0,0,.45),inset 15px 10px 30px rgba(255,255,255,.16),0 0 45px rgba(110,231,255,.18)}.planet-a{width:92px;height:92px;right:5%;top:16%;background:radial-gradient(circle at 31% 28%,#d9ffff 0 4%,#5fc9df 17%,#3769a9 43%,#1a1747 76%);animation:floatPlanet 8s ease-in-out infinite}.planet-b{width:46px;height:46px;left:5%;top:57%;background:radial-gradient(circle at 33% 28%,#ffd1f3,#d75cae 25%,#563b9b 70%,#171536);box-shadow:inset -14px -10px 22px rgba(0,0,0,.5),0 0 30px rgba(255,91,214,.3);animation:floatPlanet 10s 2s ease-in-out infinite}.planet-ring{position:absolute;inset:30% -30%;border:1px solid rgba(110,231,255,.65);border-radius:50%;transform:rotate(-22deg);box-shadow:0 0 12px rgba(110,231,255,.3)}.planet-b .planet-ring{border-color:rgba(255,145,226,.55);inset:34% -42%}.planet-glow{position:absolute;inset:-30%;border-radius:50%;background:radial-gradient(circle,rgba(110,231,255,.22),transparent 68%);z-index:-1}.space-moon{position:absolute;width:26px;height:26px;right:18%;bottom:22%;border-radius:50%;background:radial-gradient(circle at 30% 26%,#eef7ff,#a6b5d4 32%,#536283 70%,#1a2240);box-shadow:0 0 20px rgba(173,215,255,.35);animation:moonFloat 9s ease-in-out infinite}.crater{position:absolute;border-radius:50%;background:rgba(40,55,91,.35)}.crater-a{width:6px;height:4px;left:7px;top:8px}.crater-b{width:4px;height:3px;left:15px;top:16px}.crater-c{width:3px;height:3px;left:7px;top:18px}
.space-orbit{position:absolute;border:1px solid rgba(110,231,255,.18);border-radius:50%;z-index:0}.orbit-a{width:360px;height:130px;right:-80px;top:26%;transform:rotate(-22deg);animation:orbitSpin 20s linear infinite}.orbit-b{width:250px;height:90px;left:-95px;bottom:20%;transform:rotate(28deg);border-color:rgba(255,91,214,.2);animation:orbitSpin 26s linear infinite reverse}.orbit-satellite{position:absolute;right:8%;top:-7px;color:#6ee7ff;font-size:10px;text-shadow:0 0 12px #6ee7ff;background:#08172f;padding:3px;border:1px solid #6ee7ff;transform:rotate(22deg)}.satellite-b{left:12%;right:auto;top:auto;bottom:-7px;color:#ff91e2;border-color:#ff91e2;background:#261133}
.space-constellation{position:absolute;left:10%;top:27%;width:140px;height:110px;opacity:.55}.space-constellation:before,.space-constellation:after{content:'';position:absolute;height:1px;background:linear-gradient(90deg,transparent,rgba(110,231,255,.65),transparent);transform-origin:left center}.space-constellation:before{width:155px;left:10px;top:45px;transform:rotate(-18deg)}.space-constellation:after{width:125px;left:37px;top:64px;transform:rotate(37deg)}.space-constellation b{position:absolute;width:5px;height:5px;border-radius:50%;background:#dffbff;box-shadow:0 0 10px #6ee7ff}.space-constellation b:nth-child(1){left:8px;top:48px}.space-constellation b:nth-child(2){left:51px;top:35px}.space-constellation b:nth-child(3){left:91px;top:57px}.space-constellation b:nth-child(4){left:35px;top:84px}.space-constellation b:nth-child(5){left:116px;top:81px}
.space-craft{position:absolute;right:32%;top:11%;width:36px;height:18px;border:1px solid rgba(213,239,255,.78);border-radius:52% 48% 42% 44%;background:linear-gradient(135deg,#d6f7ff,#6b8fd0 50%,#293069);box-shadow:0 0 20px rgba(110,231,255,.55);transform:rotate(-14deg);animation:craftCruise 17s ease-in-out infinite}.craft-window{position:absolute;width:8px;height:8px;border-radius:50%;left:13px;top:3px;background:#ff91e2;box-shadow:0 0 9px #ff91e2}.craft-wing{position:absolute;width:14px;height:5px;top:11px;background:#6ee7ff;border:1px solid #b9f5ff}.wing-left{left:-9px;transform:skewY(22deg)}.wing-right{right:-9px;transform:skewY(-22deg)}.craft-trail{position:absolute;right:34px;top:8px;width:40px;height:2px;background:linear-gradient(90deg,transparent,#ff91e2,#6ee7ff);filter:blur(1px)}
@keyframes twinkle{0%,100%{opacity:.25;transform:scale(.7)}50%{opacity:1;transform:scale(1.5)}}@keyframes spaceDrift{to{background-position:81px 73px,3px 129px,99px 37px}}@keyframes shoot{0%,75%{opacity:0;transform:translate(0,0) rotate(-28deg)}80%{opacity:1}100%{opacity:0;transform:translate(360px,190px) rotate(-28deg)}}@keyframes floatPlanet{0%,100%{transform:translateY(0) rotate(0)}50%{transform:translateY(-16px) rotate(8deg)}}@keyframes moonFloat{0%,100%{transform:translate(0,0)}50%{transform:translate(-12px,-14px)}}@keyframes orbitSpin{to{transform:rotate(338deg) rotate(-22deg)}}@keyframes craftCruise{0%{transform:translate(0,0) rotate(-14deg)}45%{transform:translate(-110px,80px) rotate(-4deg)}100%{transform:translate(0,0) rotate(-14deg)}}
body>*:not(.space-decor){position:relative;z-index:2}.space-decor{z-index:1}.space-decor .space-orbit,.space-decor .space-planet,.space-decor .space-moon,.space-decor .space-craft,.space-decor .space-constellation{z-index:1}@media(max-width:700px){.planet-a{right:-20px;top:12%;transform:scale(.7)}.planet-b{left:-12px;top:63%;transform:scale(.75)}.space-craft{right:24%;top:9%;transform:scale(.72)}.orbit-a{right:-170px}.orbit-b{left:-170px}.space-constellation{left:4%;top:31%;transform:scale(.72)}}@media(prefers-reduced-motion:reduce){.space-decor *,.space-decor:before{animation:none!important}}
</style>
<link rel="icon" type="image/png" href="/zentro-logo-2026.png?v=20261017">
</head>
<body><div class="space-decor" aria-hidden="true">
  <i class="starfield starfield-a"></i><i class="starfield starfield-b"></i><i class="starfield starfield-c"></i>
  <i class="shooting-star shooting-star-a"></i><i class="shooting-star shooting-star-b"></i>
  <div class="space-planet planet-a"><span class="planet-ring"></span><span class="planet-glow"></span></div>
  <div class="space-planet planet-b"><span class="planet-ring"></span></div>
  <div class="space-moon"><span class="crater crater-a"></span><span class="crater crater-b"></span><span class="crater crater-c"></span></div>
  <div class="space-orbit orbit-a"><span class="orbit-satellite">◆</span></div>
  <div class="space-orbit orbit-b"><span class="orbit-satellite satellite-b">●</span></div>
  <div class="space-constellation"><b></b><b></b><b></b><b></b><b></b></div>
  <div class="space-craft"><span class="craft-window"></span><span class="craft-wing wing-left"></span><span class="craft-wing wing-right"></span><span class="craft-trail"></span></div>
</div>

<div class="auth-container">
    <section class="auth-side"><div class="auth-side-brand"><img class="zentro-site-logo" src="/zentro-logo-2026.png?v=20261017" alt="ZENTRO PAY GATEWAY logo"><span>ZENTRO / SPACE COMMAND</span></div><div><h1>Move money.<br><em>Build boldly.</em></h1><p class="auth-side-copy">Your control center for UPI collections, real-time verification, and payment flows that feel effortless.</p><div class="auth-side-meta"><span>LIVE API</span><span>REAL-TIME VERIFY</span><span>0% FRICTION</span></div></div></section>
    <div class="auth-panel">
    <div class="logo zentro-auth-logo"><img class="zentro-site-logo" src="/zentro-logo-2026.png?v=20261017" alt="ZENTRO PAY GATEWAY logo"><span>ZENTRO <b>PAY GATEWAY</b></span></div>
    
    <div class="tabs">
        <div class="tab active" onclick="switchTab('login')">Login</div>
        <div class="tab" onclick="switchTab('register')">Register</div>
    </div>

    <div id="login-view" class="view active">
        <form onsubmit="handleAuth(event, 'login')">
            <div class="form-group">
                <label>Username</label>
                <input type="text" id="login-user" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" id="login-pass" required>
            </div>
            <button type="submit" class="btn-full" id="login-btn">Login to Dashboard</button>
        </form>
    </div>

    <div id="register-view" class="view">
        <form onsubmit="handleAuth(event, 'register')">
            <div class="form-group">
                <label>Username</label>
                <input type="text" id="reg-user" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" id="reg-email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" id="reg-pass" required minlength="6">
            </div>
            <button type="submit" class="btn-full" id="reg-btn">Create Account</button>
        </form>
    </div>

    <div id="msgBox" class="msg"></div>
    <a class="preview-link" href="dashboard.php?preview=1">Preview Dashboard — no login needed ↗</a>
    </div>
</div>

<script>
    function zentroPostLoginPath(role) {
        if (role === 'admin') return '/admin';
        const requested = new URLSearchParams(window.location.search).get('return_to');
        return requested === '/dashboard.php?tab=plans' ? requested : '/dashboard';
    }

    // Redirect if already logged in
    if (localStorage.getItem('fampay_token')) {
        const role = localStorage.getItem('fampay_role');
        window.location.href = zentroPostLoginPath(role);
    }

    function switchTab(tab) {
        document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.view').forEach(v => v.classList.remove('active'));
        
        if(tab === 'login') {
            document.querySelectorAll('.tab')[0].classList.add('active');
            document.getElementById('login-view').classList.add('active');
        } else {
            document.querySelectorAll('.tab')[1].classList.add('active');
            document.getElementById('register-view').classList.add('active');
        }
        document.getElementById('msgBox').style.display = 'none';
    }

    async function handleAuth(e, type) {
        e.preventDefault();
        const msgBox = document.getElementById('msgBox');
        msgBox.style.display = 'none';
        msgBox.className = 'msg';
        
        const btn = document.getElementById(type === 'login' ? 'login-btn' : 'reg-btn');
        btn.disabled = true;
        btn.innerText = 'Please wait...';

        const data = type === 'login' ? {
            username: document.getElementById('login-user').value,
            password: document.getElementById('login-pass').value
        } : {
            username: document.getElementById('reg-user').value,
            email: document.getElementById('reg-email').value,
            password: document.getElementById('reg-pass').value
        };

        try {
            const res = await fetch(`/api/auth/${type}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            const responseText = await res.text();
            let result;
            try {
                result = responseText ? JSON.parse(responseText) : {};
            } catch (parseError) {
                throw new Error(`Backend returned a non-JSON response (HTTP ${res.status}). Check server configuration and error logs.`);
            }

            if (result.success) {
                if (type === 'login') {
                    localStorage.setItem('fampay_token', result.token);
                    localStorage.setItem('fampay_role', result.user.role);
                    window.location.href = zentroPostLoginPath(result.user.role);
                } else {
                    msgBox.classList.add('success');
                    msgBox.innerText = 'Account created! Please login.';
                    msgBox.style.display = 'block';
                    setTimeout(() => switchTab('login'), 2000);
                }
            } else {
                msgBox.classList.add('error');
                msgBox.replaceChildren(document.createTextNode(result.message || 'An error occurred'));
                if (result.banned) {
                    const dmButton = document.createElement('a');
                    dmButton.href = 'https://t.me/ONExZEROXX';
                    dmButton.target = '_blank';
                    dmButton.rel = 'noopener noreferrer';
                    dmButton.className = 'btn-full';
                    dmButton.style.cssText = 'display:block;text-align:center;text-decoration:none;margin-top:12px';
                    dmButton.textContent = 'DM Owner @ONExZEROXX';
                    msgBox.appendChild(document.createElement('br'));
                    msgBox.appendChild(dmButton);
                }
                msgBox.style.display = 'block';
            }
        } catch (err) {
            msgBox.classList.add('error');
            msgBox.innerText = err instanceof TypeError
                ? 'Network error. Could not reach the backend.'
                : (err.message || 'Backend error. Please check server configuration and logs.');
            msgBox.style.display = 'block';
        }

        btn.disabled = false;
        btn.innerText = type === 'login' ? 'Login to Dashboard' : 'Create Account';
    }
</script>
</body>
</html>
