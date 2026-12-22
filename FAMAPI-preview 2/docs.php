<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZENTRO Payment API Documentation &amp; Integration Guide</title>
    <meta name="description" content="Explore ZENTRO payment API documentation, UPI collection endpoints, payment verification, authentication, and integration examples for developers.">
    <meta name="keywords" content="payment API documentation, UPI API integration, payment verification endpoint, UPI collection API, developer payment gateway docs, ZENTRO API reference">
    <meta property="og:type" content="article">
    <meta property="og:site_name" content="ZENTRO PAY GATEWAY">
    <meta property="og:url" content="https://zentrogateway-xa17.onrender.com/docs">
    <meta property="og:title" content="ZENTRO Payment API Documentation &amp; Integration Guide">
    <meta property="og:description" content="Explore ZENTRO payment API documentation, UPI collection endpoints, payment verification, authentication, and integration examples.">
    <link rel="canonical" href="https://zentrogateway-xa17.onrender.com/docs">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="ZENTRO Payment API Documentation &amp; Integration Guide">
    <meta name="twitter:description" content="Explore ZENTRO payment API documentation, UPI collection endpoints, payment verification, authentication, and integration examples.">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800;900&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet"/>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --black: #000000;
            --dark: #0a0a0a;
            --card: #111111;
            --yellow: #f5a623;
            --yellow2: #facc15;
            --white: #ffffff;
            --muted: #9a9a9a;
            --border: rgba(255,255,255,0.08);
            --green: #22c55e;
            --blue: #3b82f6;
            --red: #ef4444;
        }
        html { scroll-behavior: smooth; }
        body {
            background: var(--black);
            color: var(--white);
            font-family: 'Outfit', sans-serif;
            display: flex;
            min-height: 100vh;
        }
        /* Sidebar */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: var(--dark);
            border-right: 1px solid var(--border);
            padding: 24px 0;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            flex-shrink: 0;
        }
        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 20px 24px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 16px;
        }
        .logo-icon { font-size: 1.5rem; }
        .logo-text { font-size: 1.2rem; font-weight: 700; color: var(--yellow); }
        .sidebar-section {
            padding: 8px 20px 4px;
            font-size: 0.7rem;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 12px;
        }
        .sidebar a {
            display: block;
            padding: 8px 20px;
            color: #ccc;
            text-decoration: none;
            font-size: 0.88rem;
            border-radius: 6px;
            margin: 2px 8px;
            transition: all 0.2s;
        }
        .sidebar a:hover { background: rgba(245,166,35,0.1); color: var(--yellow); }
        .sidebar a.active { background: rgba(245,166,35,0.15); color: var(--yellow); font-weight: 600; }
        /* Main content */
        .main {
            flex: 1;
            padding: 40px 48px;
            max-width: 860px;
        }
        h1 { font-size: 2.2rem; font-weight: 800; color: var(--white); margin-bottom: 8px; }
        h2 { font-size: 1.4rem; font-weight: 700; color: var(--white); margin: 40px 0 14px; padding-top: 20px; border-top: 1px solid var(--border); }
        h3 { font-size: 1.05rem; font-weight: 600; color: #ddd; margin: 24px 0 10px; }
        p { color: var(--muted); line-height: 1.7; margin-bottom: 14px; font-size: 0.95rem; }
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 100px;
            font-size: 0.75rem;
            font-weight: 700;
            font-family: 'Space Mono', monospace;
            margin-right: 8px;
        }
        .badge-get { background: rgba(34,197,94,0.15); color: var(--green); border: 1px solid rgba(34,197,94,0.3); }
        .badge-post { background: rgba(245,166,35,0.15); color: var(--yellow); border: 1px solid rgba(245,166,35,0.3); }
        .badge-delete { background: rgba(239,68,68,0.15); color: var(--red); border: 1px solid rgba(239,68,68,0.3); }
        .endpoint-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px 24px;
            margin-bottom: 20px;
        }
        .endpoint-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }
        .endpoint-url {
            font-family: 'Space Mono', monospace;
            font-size: 0.88rem;
            color: var(--white);
        }
        .endpoint-desc { color: var(--muted); font-size: 0.88rem; margin-bottom: 14px; }
        pre {
            background: #0d0d0d;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 16px;
            overflow-x: auto;
            font-family: 'Space Mono', monospace;
            font-size: 0.8rem;
            color: #a8ff78;
            margin: 10px 0;
        }
        .param-table { width: 100%; border-collapse: collapse; margin: 10px 0; font-size: 0.875rem; }
        .param-table th { text-align: left; padding: 8px 12px; color: var(--muted); font-weight: 600; border-bottom: 1px solid var(--border); font-size: 0.78rem; text-transform: uppercase; }
        .param-table td { padding: 8px 12px; border-bottom: 1px solid rgba(255,255,255,0.04); color: #ccc; vertical-align: top; }
        .param-table td code { font-family: 'Space Mono', monospace; background: rgba(255,255,255,0.07); padding: 2px 6px; border-radius: 4px; font-size: 0.8rem; color: var(--yellow2); }
        .required { color: var(--red); font-size: 0.75rem; font-weight: 600; }
        .optional { color: var(--muted); font-size: 0.75rem; }
        .alert {
            border-left: 3px solid var(--yellow);
            background: rgba(245,166,35,0.08);
            padding: 12px 16px;
            border-radius: 0 8px 8px 0;
            margin: 16px 0;
            font-size: 0.875rem;
            color: #ffd88a;
        }
        .hero-badge {
            display: inline-block;
            background: rgba(245,166,35,0.15);
            border: 1px solid rgba(245,166,35,0.3);
            color: var(--yellow);
            padding: 4px 14px;
            border-radius: 100px;
            font-size: 0.78rem;
            font-weight: 600;
            margin-bottom: 16px;
        }
        .base-url-box {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
        }
        .base-url-label { font-size: 0.75rem; color: var(--muted); font-weight: 600; text-transform: uppercase; }
        .base-url-value { font-family: 'Space Mono', monospace; font-size: 0.9rem; color: var(--yellow2); }
        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main { padding: 24px 20px; }
        }
    /* ZENTRO premium docs skin — visual styles only. */
    :root{--black:#090716;--dark:#120d2b;--card:#17102f;--yellow:#a855f7;--yellow2:#ff3cac;--white:#fbfaff;--muted:#aaa5c4;--border:rgba(255,255,255,.14);--green:#00d9ff;--blue:#a855f7}
    body{background:radial-gradient(circle at 84% 8%,rgba(168,85,247,.22),transparent 28%),radial-gradient(circle at 18% 80%,rgba(255,60,172,.14),transparent 30%),var(--black)}.sidebar{background:rgba(12,8,28,.9);border-right-color:rgba(168,85,247,.22);backdrop-filter:blur(18px)}.logo-text{color:#d8c7ff}.sidebar a:hover{background:rgba(168,85,247,.15);color:#00d9ff}.sidebar a.active{background:linear-gradient(90deg,rgba(168,85,247,.24),rgba(255,60,172,.08));color:#d8c7ff}.main{max-width:980px}h1{letter-spacing:-.06em;text-shadow:0 0 26px rgba(168,85,247,.22)}h2{border-top-color:rgba(168,85,247,.22)}.endpoint-card,.base-url-box{background:linear-gradient(145deg,rgba(28,18,57,.86),rgba(14,10,31,.86));border-color:rgba(168,85,247,.18);box-shadow:0 16px 40px rgba(0,0,0,.18)}.endpoint-card:hover{border-color:rgba(0,217,255,.38)}pre{background:#0a071b;border-color:rgba(0,217,255,.24);color:#d5b8ff}.hero-badge{background:rgba(168,85,247,.16);border-color:rgba(168,85,247,.42);color:#d7c5ff}.alert{border-left-color:#ff3cac;background:rgba(255,60,172,.1);color:#ffc2e3}.base-url-value{color:#00d9ff}
        /* Balanced neon docs presentation — content and endpoints unchanged. */
        body{background:radial-gradient(circle at 86% 8%,rgba(168,85,247,.22),transparent 28%),radial-gradient(circle at 18% 78%,rgba(0,217,255,.12),transparent 30%),radial-gradient(circle at 70% 90%,rgba(255,60,172,.12),transparent 28%),#090716}.sidebar{background:linear-gradient(180deg,rgba(15,9,35,.96),rgba(8,7,21,.97));border-right-color:rgba(215,193,255,.18)}.logo-text{background:linear-gradient(100deg,#c084fc,#ff3cac 58%,#00d9ff);-webkit-background-clip:text;background-clip:text;color:transparent}.sidebar a:hover{background:rgba(0,217,255,.08);color:#9defff}.sidebar a.active{background:linear-gradient(90deg,rgba(168,85,247,.24),rgba(255,60,172,.08));color:#fff}.main{max-width:980px}.endpoint-card,.base-url-box{background:linear-gradient(145deg,rgba(30,20,63,.88),rgba(12,9,29,.92));border-color:rgba(215,193,255,.17);box-shadow:0 18px 48px rgba(0,0,0,.2)}.endpoint-card:hover{border-color:rgba(0,217,255,.36);box-shadow:0 18px 48px rgba(0,217,255,.08)}.badge-post{background:rgba(255,60,172,.14);color:#ff9dce;border-color:rgba(255,60,172,.35)}.badge-get{background:rgba(0,217,255,.1);color:#9defff;border-color:rgba(0,217,255,.3)}.badge-delete{background:rgba(255,60,172,.1);color:#ff86c7;border-color:rgba(255,60,172,.28)}pre{background:linear-gradient(145deg,#0c0820,#12102c);border-color:rgba(0,217,255,.25);color:#d7c5ff;box-shadow:inset 0 0 30px rgba(168,85,247,.08)}.param-table th{color:#9defff}.param-table td code{color:#ff86c7;background:rgba(255,60,172,.09)}.alert{border-left-color:#ff3cac;background:rgba(255,60,172,.08);color:#ffd0e8}.hero-badge{background:rgba(168,85,247,.13);border-color:rgba(168,85,247,.35);color:#d7c5ff}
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


<style id="full-space-docs-theme">
body{background:radial-gradient(ellipse at 80% 6%,rgba(83,91,255,.3),transparent 31%),radial-gradient(ellipse at 12% 82%,rgba(110,231,255,.14),transparent 30%),#020511!important;color:#eaf5ff!important}.sidebar{background:linear-gradient(180deg,rgba(5,14,35,.98),rgba(2,6,20,.98))!important;border-right-color:rgba(110,231,255,.2)!important}.logo-text{background:linear-gradient(100deg,#fff,#6ee7ff 48%,#ff91e2)!important;-webkit-background-clip:text!important;background-clip:text!important}.sidebar a{color:#9bb2ce!important}.sidebar a:hover,.sidebar a.active{background:rgba(110,231,255,.09)!important;color:#6ee7ff!important}.main{color:#eaf5ff!important}.main h1{color:#f3f8ff!important;text-shadow:0 0 30px rgba(110,231,255,.18)!important}.main h2{border-top-color:rgba(110,231,255,.22)!important;color:#dff0ff!important}.endpoint-card,.base-url-box{background:linear-gradient(145deg,rgba(13,31,68,.9),rgba(4,10,28,.95))!important;border-color:rgba(168,213,255,.2)!important;box-shadow:0 18px 58px rgba(0,0,0,.3)!important}.endpoint-card:hover{border-color:rgba(110,231,255,.45)!important}.endpoint-card h3,.endpoint-card p{color:#eaf5ff!important}.endpoint-card small,.param-table td{color:#9db2ce!important}pre{background:rgba(3,10,28,.9)!important;border-color:rgba(110,231,255,.22)!important;color:#cfe8ff!important}.param-table th{color:#6ee7ff!important}.base-url-value{color:#6ee7ff!important}.hero-badge{background:rgba(110,231,255,.08)!important;border-color:rgba(110,231,255,.32)!important;color:#6ee7ff!important}.alert{background:rgba(255,91,214,.09)!important;border-left-color:#ff5bd6!important;color:#ffd5f3!important}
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
<link rel="icon" type="image/png" href="/zentro-logo-2026.png?v=20261218">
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

<!-- Sidebar -->
<nav class="sidebar">
    <div class="sidebar-logo">
        <img class="logo-icon zentro-site-logo" src="/zentro-logo-2026.png?v=20261218" alt="ZENTRO PAY GATEWAY logo">
        <span class="logo-text">ZENTRO Docs</span>
    </div>
    <div class="sidebar-section">Getting Started</div>
    <a href="#introduction" class="active">Introduction</a>
    <a href="#authentication">Authentication</a>
    <a href="#base-url">Base URL</a>
    <div class="sidebar-section">Auth Endpoints</div>
    <a href="#register">Register</a>
    <a href="#login">Login</a>
    <div class="sidebar-section">User Endpoints</div>
    <a href="#stats">Stats</a>
    <a href="#orders">Orders</a>
    <a href="#keys-generate">Generate API Key</a>
    <a href="#keys-delete">Delete API Key</a>
    <div class="sidebar-section">Payment Links</div>
    <a href="#links-create">Create Link</a>
    <a href="#links-list">List Links</a>
    <a href="#links-delete">Delete Link</a>
    <div class="sidebar-section">Payment Endpoints</div>
    <a href="#generate-qr">Generate QR</a>
    <a href="#verify-order">Verify Order</a>
    <div class="sidebar-section">Admin Endpoints</div>
    <a href="#admin-users">List Users</a>
    <a href="#admin-update">Update User</a>
</nav>

<!-- Main Content -->
<div class="main">
    <div class="hero-badge">📖 API Reference v1.0</div>
    <h1 id="introduction">ZENTRO PAY GATEWAY Documentation</h1>
    <p>Welcome to the ZENTRO PAY GATEWAY developer documentation. ZENTRO provides one provider-neutral API key for PhonePe, Google Pay, Paytm, and bank SMS verification. Generate QR codes, create payment links, and get real-time payment status.</p>

    <div class="alert">
        ⚠️ All API requests require a valid JWT Bearer token (except register/login). Get your token via <code>/api/auth/login</code>.
    </div>

    <h2 id="base-url">Base URL</h2>
    <div class="base-url-box">
        <div>
            <div class="base-url-label">Base URL</div>
            <div class="base-url-value">https://py.freepanel.in/api/{endpoint}</div>
        </div>
    </div>

    <h2 id="authentication">Authentication</h2>
    <p>After login, include your JWT token in the <code>Authorization</code> header for all protected endpoints:</p>
    <pre>Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...</pre>

    <!-- AUTH ENDPOINTS -->
    <h2>Auth Endpoints</h2>

    <div class="endpoint-card" id="register">
        <div class="endpoint-title">
            <span class="badge badge-post">POST</span>
            <span class="endpoint-url">/api/auth/register</span>
        </div>
        <p class="endpoint-desc">Create a new user account.</p>
        <h3>Request Body</h3>
        <pre>{
  "username": "myuser",
  "email": "me@example.com",
  "password": "strongpassword"
}</pre>
        <h3>Response</h3>
        <pre>{
  "success": true,
  "message": "Registered successfully"
}</pre>
    </div>

    <div class="endpoint-card" id="login">
        <div class="endpoint-title">
            <span class="badge badge-post">POST</span>
            <span class="endpoint-url">/api/auth/login</span>
        </div>
        <p class="endpoint-desc">Login and receive a JWT token.</p>
        <h3>Request Body</h3>
        <pre>{
  "username": "myuser",
  "password": "strongpassword"
}</pre>
        <h3>Response</h3>
        <pre>{
  "success": true,
  "token": "eyJhbGci...",
  "user": { "id": 1, "username": "myuser", "role": "user" }
}</pre>
    </div>

    <!-- USER ENDPOINTS -->
    <h2>User Endpoints</h2>

    <div class="endpoint-card" id="stats">
        <div class="endpoint-title">
            <span class="badge badge-get">GET</span>
            <span class="endpoint-url">/api/user/stats</span>
        </div>
        <p class="endpoint-desc">Get your payment statistics and API key info. <span class="required">🔐 Auth required</span></p>
        <h3>Response</h3>
        <pre>{
  "success": true,
  "api_key": { "api_key": "zentro_...", "status": "active", "expires_at": "..." },
  "stats": {
    "all_time": { "count": 12, "revenue": 1500.00 },
    "today": { "count": 2, "revenue": 200.00 }
  }
}</pre>
    </div>

    <div class="endpoint-card" id="orders">
        <div class="endpoint-title">
            <span class="badge badge-get">GET</span>
            <span class="endpoint-url">/api/user/orders</span>
        </div>
        <p class="endpoint-desc">Get your last 50 orders. <span class="required">🔐 Auth required</span></p>
    </div>

    <div class="endpoint-card" id="keys-generate">
        <div class="endpoint-title">
            <span class="badge badge-post">POST</span>
            <span class="endpoint-url">/api/user/keys/generate</span>
        </div>
        <p class="endpoint-desc">Generate one ZENTRO API key for connected UPI/SMS providers. <span class="required">🔐 Auth required</span></p>
        <h3>Request Body</h3>
        <pre>{
  "merchant_upi": "merchant@upi"
}</pre>
        <div class="alert">💡 Connect the merchant UPI and SMS-forwarder settings from the Connect Merchants section. Gmail fields are only for legacy accounts and are not required for PhonePe, Google Pay, Paytm, or bank SMS verification.</div>
        <h3>Response</h3>
        <pre>{
  "success": true,
  "message": "Key generated successfully",
  "api_key": "zentro_abc123..."
}</pre>
    </div>

    <div class="endpoint-card" id="keys-delete">
        <div class="endpoint-title">
            <span class="badge badge-delete">POST</span>
            <span class="endpoint-url">/api/user/keys/delete</span>
        </div>
        <p class="endpoint-desc">Delete your current API key and credentials. <span class="required">🔐 Auth required</span></p>
    </div>

    <!-- PAYMENT LINKS -->
    <h2>Payment Links</h2>

    <div class="endpoint-card" id="links-create">
        <div class="endpoint-title">
            <span class="badge badge-post">POST</span>
            <span class="endpoint-url">/api/payment-links/create</span>
        </div>
        <p class="endpoint-desc">Create a shareable payment link. <span class="required">🔐 Auth required</span></p>
        <h3>Parameters</h3>
        <table class="param-table">
            <tr><th>Field</th><th>Type</th><th>Required</th><th>Description</th></tr>
            <tr><td><code>amount</code></td><td>number</td><td><span class="required">Required</span></td><td>Amount in INR</td></tr>
            <tr><td><code>slug</code></td><td>string</td><td><span class="optional">Optional</span></td><td>Custom URL slug (auto-generated if not set)</td></tr>
            <tr><td><code>expiry</code></td><td>string</td><td><span class="optional">Optional</span></td><td>1_min, 5_mins, 30_mins, 1_hour, 2_hours, 1_day, 3_days</td></tr>
        </table>
        <h3>Response</h3>
        <pre>{
  "success": true,
  "message": "Link created successfully",
  "slug": "myslug"
}</pre>
        <p>Payment URL: <code>https://py.freepanel.in/pay/{slug}</code></p>
    </div>

    <div class="endpoint-card" id="links-list">
        <div class="endpoint-title">
            <span class="badge badge-get">GET</span>
            <span class="endpoint-url">/api/payment-links/list</span>
        </div>
        <p class="endpoint-desc">List all your payment links. <span class="required">🔐 Auth required</span></p>
    </div>

    <div class="endpoint-card" id="links-delete">
        <div class="endpoint-title">
            <span class="badge badge-post">POST</span>
            <span class="endpoint-url">/api/payment-links/delete</span>
        </div>
        <p class="endpoint-desc">Delete a payment link by ID. <span class="required">🔐 Auth required</span></p>
        <h3>Request Body</h3>
        <pre>{ "id": 5 }</pre>
    </div>

    <!-- PAYMENT ENDPOINTS -->
    <h2>Payment Endpoints</h2>

    <div class="endpoint-card" id="generate-qr">
        <div class="endpoint-title">
            <span class="badge badge-get">GET</span>
            <span class="endpoint-url">/api/qr</span>
        </div>
        <p class="endpoint-desc">Generate a UPI QR code payment session directly using your API key.</p>
        <h3>Query Parameters</h3>
        <table class="param-table">
            <tr><th>Param</th><th>Type</th><th>Required</th><th>Description</th></tr>
            <tr><td><code>api_key</code></td><td>string</td><td><span class="required">Required</span></td><td>Your ZENTRO API key</td></tr>
            <tr><td><code>upi</code></td><td>string</td><td><span class="required">Required</span></td><td>Your UPI ID</td></tr>
            <tr><td><code>amount</code></td><td>number</td><td><span class="required">Required</span></td><td>Amount in INR</td></tr>
        </table>
        <h3>Example Request</h3>
        <pre>GET /api/qr?api_key=zentro_abc&upi=merchant@upi&amount=99</pre>
        <h3>Response</h3>
        <pre>{
  "status": "success",
  "data": {
    "order_id": "ZENTRO20240101120000AA",
    "qr_url": "https://quickchart.io/qr?...",
    "upi_id": "merchant@upi",
    "amount": "99",
    "expires_at_ist": "01-01-2024 12:10:00"
  }
}</pre>
    </div>

    <div class="endpoint-card" id="verify-order">
        <div class="endpoint-title">
            <span class="badge badge-get">GET</span>
            <span class="endpoint-url">/api/verify_order</span>
        </div>
        <p class="endpoint-desc">Check if a payment order has been paid. Poll this every few seconds after showing QR.</p>
        <h3>Query Parameters</h3>
        <table class="param-table">
            <tr><th>Param</th><th>Required</th><th>Description</th></tr>
            <tr><td><code>order_id</code></td><td><span class="required">Required</span></td><td>The order_id from QR generation</td></tr>
            <tr><td><code>slug</code></td><td><span class="optional">Optional</span></td><td>For payment link orders</td></tr>
        </table>
        <h3>Pending Response</h3>
        <pre>{ "status": "pending", "message": "Waiting for payment..." }</pre>
        <h3>Success Response</h3>
        <pre>{
  "status": "success",
  "data": {
    "order_id": "ZENTRO...",
    "transaction_id": "TXN123",
    "amount": 99,
    "utr": "UTR12345",
    "sender_name": "Rahul Kumar",
    "payment_time_ist": "29-07-2024 13:45:00"
  }
}</pre>
    </div>

    <!-- ADMIN ENDPOINTS -->
    <h2>Admin Endpoints</h2>

    <div class="endpoint-card" id="admin-users">
        <div class="endpoint-title">
            <span class="badge badge-get">GET</span>
            <span class="endpoint-url">/api/admin/users</span>
        </div>
        <p class="endpoint-desc">List all users and their API key status. <span class="required">🔐 Admin only</span></p>
    </div>

    <div class="endpoint-card" id="admin-update">
        <div class="endpoint-title">
            <span class="badge badge-post">POST</span>
            <span class="endpoint-url">/api/admin/user/update</span>
        </div>
        <p class="endpoint-desc">Update a user's API key status or extend their subscription. <span class="required">🔐 Admin only</span></p>
        <h3>Request Body</h3>
        <pre>{
  "user_id": 3,
  "status": "active",
  "add_days": 30
}</pre>
    </div>
</div>

<script>
    // Highlight active sidebar link on scroll
    const links = document.querySelectorAll('.sidebar a');
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                links.forEach(l => l.classList.remove('active'));
                const active = document.querySelector(`.sidebar a[href="#${entry.target.id}"]`);
                if (active) active.classList.add('active');
            }
        });
    }, { threshold: 0.6 });
    document.querySelectorAll('[id]').forEach(el => observer.observe(el));
</script>
</body>
</html>
