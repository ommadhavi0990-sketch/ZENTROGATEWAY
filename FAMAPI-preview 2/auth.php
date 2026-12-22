<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow, noarchive">
<meta name="theme-color" content="#030510">
<title>Login / Register — ZENTRO PAY GATEWAY</title>
<link rel="icon" type="image/png" href="/zentro-logo-2026.png?v=20261218">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=DM+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
:root{--void:#030510;--line:rgba(160,200,255,.16);--text:#f3f6ff;--muted:#9aa6c7;--cyan:#6ee7ff;--violet:#8b7cff;--pink:#ff5bd6;--lime:#b6ff7a;--bad:#ff7a8a;
  --grad:linear-gradient(120deg,var(--cyan),var(--violet) 55%,var(--pink));
  --display:'Sora',system-ui,sans-serif;--body:'DM Sans',system-ui,-apple-system,sans-serif;--mono:'JetBrains Mono',ui-monospace,monospace}
*{box-sizing:border-box;margin:0;padding:0}
html{-webkit-text-size-adjust:100%}
body{min-height:100vh;min-height:100dvh;background:var(--void);color:var(--text);font-family:var(--body);display:flex;align-items:center;justify-content:center;padding:28px 18px;overflow-x:hidden;-webkit-font-smoothing:antialiased}
a{color:inherit;text-decoration:none}
:focus-visible{outline:2px solid var(--cyan);outline-offset:3px;border-radius:8px}
#stars{position:fixed;inset:0;width:100%;height:100%;z-index:0}
.nebula{position:fixed;inset:0;z-index:0;pointer-events:none;background:radial-gradient(55vw 50vh at 12% 10%,rgba(110,231,255,.16),transparent 70%),radial-gradient(55vw 50vh at 90% 25%,rgba(139,124,255,.24),transparent 70%),radial-gradient(60vw 45vh at 55% 105%,rgba(255,91,214,.16),transparent 70%)}
.back{position:fixed;top:18px;left:20px;z-index:5;display:flex;align-items:center;gap:8px;padding:9px 15px;border:1px solid var(--line);border-radius:999px;background:rgba(7,11,34,.7);font-size:.85rem;color:var(--muted);transition:.25s}
.back:hover{color:#fff;border-color:rgba(255,255,255,.35)}

/* card */
.auth-container{position:relative;z-index:2;width:min(1060px,100%);min-height:640px;display:grid;grid-template-columns:1.05fr .95fr;border:1px solid var(--line);border-radius:32px;overflow:hidden;background:rgba(6,10,32,.82);
  box-shadow:0 50px 140px rgba(0,0,0,.7),0 0 120px rgba(139,124,255,.16);opacity:0;transform:translateY(24px) scale(.985);animation:enter .9s .1s cubic-bezier(.2,.8,.2,1) forwards}
@keyframes enter{to{opacity:1;transform:none}}
/* brand side */
.auth-side{position:relative;padding:44px 46px;display:flex;flex-direction:column;overflow:hidden;background:radial-gradient(90% 60% at 20% 0%,rgba(110,231,255,.18),transparent 60%),radial-gradient(80% 60% at 100% 100%,rgba(255,91,214,.2),transparent 60%),linear-gradient(160deg,#0c2150,#050a24 70%);border-right:1px solid var(--line)}
.auth-side-brand{display:flex;align-items:center;gap:12px;font:700 1rem var(--display);letter-spacing:.02em}
.auth-side-brand img{width:42px;height:42px;border-radius:13px;object-fit:cover;box-shadow:0 0 0 1px var(--line),0 0 26px rgba(139,124,255,.55)}
.auth-side-brand small{display:block;font:500 .66rem var(--body);color:var(--muted);margin-top:-1px}
.orb{position:relative;flex:1;min-height:250px;margin:6px 0}
.planet{position:absolute;left:50%;top:50%;width:150px;aspect-ratio:1;transform:translate(-50%,-50%);border-radius:50%;z-index:2;background:radial-gradient(circle at 32% 28%,rgba(255,255,255,.85),transparent 17%),radial-gradient(circle at 35% 30%,#a8f0ff 0%,#6a7bff 38%,#3a1c8a 70%,#120a3a 100%);box-shadow:inset -18px -20px 40px rgba(5,5,30,.85),0 0 70px rgba(110,231,255,.35);animation:bob 7s ease-in-out infinite}
.planet img{position:absolute;left:50%;top:50%;width:46%;transform:translate(-50%,-50%);border-radius:24%;box-shadow:0 0 28px rgba(255,255,255,.55)}
@keyframes bob{50%{transform:translate(-50%,calc(-50% - 10px))}}
.ring{position:absolute;left:50%;top:50%;border-radius:50%;border:1px solid rgba(160,210,255,.25);transform:translate(-50%,-50%) rotateX(68deg)}
.ring.a{width:250px;height:250px}.ring.b{width:340px;height:340px;border-color:rgba(255,91,214,.22);border-style:dashed}
.ochip{position:absolute;left:0;top:0;will-change:transform;display:flex;align-items:center;gap:7px;padding:7px 12px;border-radius:12px;border:1px solid var(--line);background:rgba(8,12,38,.92);font:500 .72rem var(--mono);white-space:nowrap}
.ochip b{color:var(--lime);font-weight:500}
.auth-side h1{font:800 clamp(2rem,3.4vw,2.9rem)/1.04 var(--display);letter-spacing:-.035em}
.auth-side h1 em{font-style:normal;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.auth-side-copy{margin-top:14px;max-width:390px;color:var(--muted);line-height:1.65}
.auth-side-meta{display:flex;flex-wrap:wrap;gap:8px;margin-top:20px}
.auth-side-meta span{padding:7px 12px;border:1px solid var(--line);border-radius:999px;background:rgba(255,255,255,.04);color:#cfd8f5;font:500 .72rem var(--mono)}
.auth-side-meta span::before{content:'●';color:var(--lime);margin-right:7px;font-size:.6rem}
/* panel */
.auth-panel{padding:44px 52px;display:flex;flex-direction:column;justify-content:center}
.logo{display:none}
.panel-head h2{font:800 1.9rem/1.1 var(--display);letter-spacing:-.03em}
.panel-head p{color:var(--muted);margin:8px 0 24px;font-size:.98rem}
.tabs{position:relative;display:grid;grid-template-columns:1fr 1fr;padding:5px;border:1px solid var(--line);border-radius:16px;background:rgba(255,255,255,.04);margin-bottom:26px}
.tabs::before{content:'';position:absolute;top:5px;bottom:5px;left:5px;width:calc(50% - 5px);border-radius:12px;background:var(--grad);box-shadow:0 8px 26px rgba(139,124,255,.45);transition:transform .45s cubic-bezier(.2,.9,.3,1)}
.tabs[data-active="register"]::before{transform:translateX(100%)}
.tab{position:relative;z-index:1;text-align:center;padding:11px;cursor:pointer;font-weight:600;font-size:.95rem;color:var(--muted);border-radius:12px;transition:color .3s;user-select:none}
.tab.active{color:#050816}
.view{display:none}.view.active{display:block;animation:fadeIn .45s cubic-bezier(.2,.8,.2,1)}
@keyframes fadeIn{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:none}}
.form-group{margin-bottom:18px}
label{display:block;font:500 .74rem var(--mono);color:var(--muted);margin-bottom:8px;letter-spacing:.04em}
.field{position:relative}
.field svg.i{position:absolute;left:15px;top:50%;width:18px;height:18px;transform:translateY(-50%);stroke:var(--muted);fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;transition:stroke .25s;pointer-events:none}
.field:focus-within svg.i{stroke:var(--cyan)}
input{width:100%;background:rgba(4,7,24,.7);border:1px solid var(--line);border-radius:14px;padding:15px 16px 15px 45px;color:var(--text);font:500 .98rem var(--body);outline:none;transition:border-color .25s,box-shadow .25s,background .25s}
input::placeholder{color:#5d6a8f}
input:focus{border-color:var(--cyan);box-shadow:0 0 0 4px rgba(110,231,255,.14);background:rgba(6,10,34,.9)}
.eye{position:absolute;right:8px;top:50%;transform:translateY(-50%);width:38px;height:38px;border:0;background:none;color:var(--muted);cursor:pointer;border-radius:10px;display:grid;place-items:center}
.eye:hover{color:#fff;background:rgba(255,255,255,.06)}.eye svg{width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
#login-pass,#reg-pass{padding-right:50px}
.meter{display:flex;gap:5px;margin-top:10px;align-items:center}
.meter i{flex:1;height:4px;border-radius:4px;background:rgba(255,255,255,.1);transition:background .3s}
.meter span{font:500 .68rem var(--mono);color:var(--muted);min-width:58px;text-align:right}
.btn-full{position:relative;width:100%;margin-top:8px;padding:16px;border:0;border-radius:14px;background:var(--grad);color:#050816;font:700 1rem var(--body);cursor:pointer;overflow:hidden;box-shadow:0 14px 40px rgba(139,124,255,.45),inset 0 1px 0 rgba(255,255,255,.5);transition:transform .25s,box-shadow .3s;display:block;text-align:center}
.btn-full::after{content:'';position:absolute;inset:0;background:linear-gradient(105deg,transparent 30%,rgba(255,255,255,.6) 50%,transparent 70%);transform:translateX(-130%);animation:shine 4s 1.2s infinite;pointer-events:none}
@keyframes shine{0%,40%{transform:translateX(-130%)}70%,100%{transform:translateX(130%)}}
.btn-full:hover{transform:translateY(-2px);box-shadow:0 18px 50px rgba(255,91,214,.5),inset 0 1px 0 rgba(255,255,255,.5)}
.btn-full:disabled{opacity:.75;cursor:wait;transform:none}
.btn-full:disabled::before{content:'';display:inline-block;width:15px;height:15px;margin-right:10px;vertical-align:-2px;border:2px solid rgba(5,8,22,.3);border-top-color:#050816;border-radius:50%;animation:rot .7s linear infinite}
@keyframes rot{to{transform:rotate(360deg)}}
.msg{display:none;margin-top:16px;padding:13px 14px;border-radius:12px;font-size:.88rem;text-align:center;line-height:1.5}
.msg.error{background:rgba(255,122,138,.1);border:1px solid rgba(255,122,138,.35);color:var(--bad);animation:shake .45s}
.msg.success{background:rgba(182,255,122,.1);border:1px solid rgba(182,255,122,.35);color:var(--lime)}
@keyframes shake{20%,60%{transform:translateX(-6px)}40%,80%{transform:translateX(6px)}}
.preview-link{display:inline-flex;align-items:center;gap:8px;margin-top:24px;color:var(--cyan);font:500 .8rem var(--mono);transition:.25s}
.preview-link:hover{color:#fff;gap:12px}
.foot-note{margin-top:14px;color:#6c7aa8;font-size:.78rem}

/* continue with google - glass button */
.or-divider{display:flex;align-items:center;gap:12px;margin:22px 0 16px;color:var(--muted);font:500 .7rem var(--mono);letter-spacing:.14em;text-transform:uppercase}
.or-divider::before,.or-divider::after{content:'';flex:1;height:1px;background:linear-gradient(90deg,transparent,var(--line),transparent)}
.btn-google{position:relative;width:100%;display:flex;align-items:center;justify-content:center;gap:12px;padding:15px 16px;border-radius:14px;cursor:pointer;overflow:hidden;color:#fff;font:600 .98rem var(--body);letter-spacing:.01em;
  border:1px solid rgba(255,255,255,.24);
  background:linear-gradient(135deg,rgba(255,255,255,.18),rgba(255,255,255,.05) 55%,rgba(110,231,255,.08));
  -webkit-backdrop-filter:blur(16px) saturate(160%);backdrop-filter:blur(16px) saturate(160%);
  box-shadow:0 12px 36px rgba(0,0,0,.38),inset 0 1px 0 rgba(255,255,255,.38),inset 0 -1px 0 rgba(255,255,255,.06);
  transition:transform .25s,border-color .25s,box-shadow .25s,background .25s}
.btn-google::before{content:'';position:absolute;inset:0;background:linear-gradient(105deg,transparent 35%,rgba(255,255,255,.28) 50%,transparent 65%);transform:translateX(-130%);transition:transform .8s cubic-bezier(.2,.8,.2,1);pointer-events:none}
.btn-google:hover{transform:translateY(-2px);border-color:rgba(110,231,255,.55);background:linear-gradient(135deg,rgba(255,255,255,.24),rgba(255,255,255,.08) 55%,rgba(139,124,255,.14));box-shadow:0 16px 44px rgba(110,231,255,.22),0 0 0 4px rgba(110,231,255,.08),inset 0 1px 0 rgba(255,255,255,.5)}
.btn-google:hover::before{transform:translateX(130%)}
.btn-google:active{transform:translateY(0) scale(.99)}
.btn-google svg{width:21px;height:21px;flex:none;filter:drop-shadow(0 2px 6px rgba(0,0,0,.35))}
.btn-google:disabled{opacity:.7;cursor:wait;transform:none}
.btn-google.busy span::after{content:'';display:inline-block;width:14px;height:14px;margin-left:10px;vertical-align:-2px;border:2px solid rgba(255,255,255,.3);border-top-color:#fff;border-radius:50%;animation:rot .7s linear infinite}

@media(max-width:860px){
  body{align-items:flex-start;padding:70px 14px 24px}
  .auth-container{grid-template-columns:1fr;min-height:0;border-radius:26px}
  .auth-side{padding:26px 24px 22px;border-right:0;border-bottom:1px solid var(--line)}
  .orb,.auth-side-copy,.auth-side-meta{display:none}
  .auth-side h1{margin-top:18px;font-size:1.9rem}
  .auth-panel{padding:30px 24px 32px}
}
@media(max-width:420px){.auth-panel{padding:26px 18px 28px}.panel-head h2{font-size:1.6rem}.back{top:14px;left:14px}}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{animation-duration:.001s!important;animation-delay:0s!important;transition-duration:.001s!important}.auth-container{opacity:1;transform:none}}
</style>
</head>
<body>
<canvas id="stars" aria-hidden="true"></canvas>
<div class="nebula" aria-hidden="true"></div>
<a class="back" href="/">← Back to home</a>

<div class="auth-container">
  <section class="auth-side">
    <div class="auth-side-brand"><img src="/zentro-logo-2026.png?v=20261218" alt="ZENTRO PAY GATEWAY logo"><span>ZENTRO<small>Space command center</small></span></div>
    <div class="orb" id="orb" aria-hidden="true">
      <div class="ring b"></div><div class="ring a"></div>
      <div class="planet"><img src="/zentro-logo-2026.png?v=20261218" alt=""></div>
      <div class="ochip" data-r="125" data-t="24" data-p="0">₹ 2,400 <b>verified</b></div>
      <div class="ochip" data-r="165" data-t="32" data-p="2.2" data-rev="1">₹ 499 <b>verified</b></div>
      <div class="ochip" data-r="140" data-t="28" data-p="4.3">₹ 1,250 <b>verified</b></div>
    </div>
    <div>
      <h1>Move money.<br><em>Build boldly.</em></h1>
      <p class="auth-side-copy">Your control center for UPI collections, real-time verification and payment flows that feel effortless.</p>
      <div class="auth-side-meta"><span>Live API</span><span>Real-time verify</span><span>Zero friction</span></div>
    </div>
  </section>

  <div class="auth-panel">
    <div class="logo zentro-auth-logo"><img class="zentro-site-logo" src="/zentro-logo-2026.png?v=20261218" alt="ZENTRO PAY GATEWAY logo"><span>ZENTRO <b>PAY GATEWAY</b></span></div>
    <div class="panel-head"><h2 id="headTitle">Welcome back</h2><p id="headSub">Log in to open your dashboard and API keys.</p></div>

    <div class="tabs" data-active="login">
      <div class="tab active" onclick="switchTab('login')">Login</div>
      <div class="tab" onclick="switchTab('register')">Register</div>
    </div>

    <div id="login-view" class="view active">
      <form onsubmit="handleAuth(event, 'login')">
        <div class="form-group">
          <label for="login-user">Username</label>
          <div class="field"><svg class="i" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/></svg>
          <input type="text" id="login-user" placeholder="your username" autocomplete="username" required></div>
        </div>
        <div class="form-group">
          <label for="login-pass">Password</label>
          <div class="field"><svg class="i" viewBox="0 0 24 24"><rect x="4" y="10" width="16" height="11" rx="3"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
          <input type="password" id="login-pass" placeholder="your password" autocomplete="current-password" required>
          <button type="button" class="eye" data-for="login-pass" aria-label="Show password"><svg viewBox="0 0 24 24"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg></button></div>
        </div>
        <button type="submit" class="btn-full" id="login-btn">Login to Dashboard</button>
      </form>
        <div class="or-divider">or</div>
        <button type="button" class="btn-google" data-google="1"><svg viewBox="0 0 48 48" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg><span>Continue with Google</span></button>

    </div>

    <div id="register-view" class="view">
      <form onsubmit="handleAuth(event, 'register')">
        <div class="form-group">
          <label for="reg-user">Username</label>
          <div class="field"><svg class="i" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/></svg>
          <input type="text" id="reg-user" placeholder="pick a username" autocomplete="username" required></div>
        </div>
        <div class="form-group">
          <label for="reg-email">Email</label>
          <div class="field"><svg class="i" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7 8 6 8-6"/></svg>
          <input type="email" id="reg-email" placeholder="you@example.com" autocomplete="email" required></div>
        </div>
        <div class="form-group">
          <label for="reg-pass">Password</label>
          <div class="field"><svg class="i" viewBox="0 0 24 24"><rect x="4" y="10" width="16" height="11" rx="3"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
          <input type="password" id="reg-pass" placeholder="at least 6 characters" autocomplete="new-password" required minlength="6">
          <button type="button" class="eye" data-for="reg-pass" aria-label="Show password"><svg viewBox="0 0 24 24"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg></button></div>
          <div class="meter" aria-hidden="true"><i></i><i></i><i></i><i></i><span id="mtxt"></span></div>
        </div>
        <button type="submit" class="btn-full" id="reg-btn">Create Account</button>
      </form>
        <div class="or-divider">or</div>
        <button type="button" class="btn-google" data-google="1"><svg viewBox="0 0 48 48" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg><span>Continue with Google</span></button>

    </div>

    <div id="msgBox" class="msg"></div>
    <a class="preview-link" href="dashboard.php?preview=1">Preview Dashboard — no login needed ↗</a>
  </div>
</div>

<script>
    function zentroPostLoginPath(role) {
        // Admins also land on the normal dashboard; the admin panel opens only via /admin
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
        document.querySelector('.tabs').dataset.active = tab;
        document.getElementById('headTitle').textContent = tab === 'login' ? 'Welcome back' : 'Create your account';
        document.getElementById('headSub').textContent = tab === 'login' ? 'Log in to open your dashboard and API keys.' : 'Get your API key and start collecting UPI payments.';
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

    /* ---------- Continue with Google (Firebase) ---------- */
    (function () {
        const FIREBASE_CONFIG = {
            apiKey: "AIzaSyDFuCYRAnT7mVKGNYxqnmj3ysRK0nTPao0",
            authDomain: "zentro-8c117.firebaseapp.com",
            projectId: "zentro-8c117",
            appId: "1:864847354729:web:426abd17c21d54a8537bf8"
        };
        const FB_VER = '10.14.1';
        const msgBox = document.getElementById('msgBox');
        const gButtons = document.querySelectorAll('.btn-google');
        function showMsg(kind, text) { msgBox.className = 'msg ' + kind; msgBox.textContent = text; msgBox.style.display = 'block'; }
        function setBusy(on) { gButtons.forEach(b => { b.disabled = on; b.classList.toggle('busy', on); }); }
        function loadScript(src) {
            return new Promise((resolve, reject) => {
                const s = document.createElement('script');
                s.src = src; s.onload = resolve; s.onerror = () => reject(new Error('load-failed'));
                document.head.appendChild(s);
            });
        }
        let fbReady = null;
        function loadFirebase() {
            if (!fbReady) {
                fbReady = (async () => {
                    await loadScript('https://www.gstatic.com/firebasejs/' + FB_VER + '/firebase-app-compat.js');
                    await loadScript('https://www.gstatic.com/firebasejs/' + FB_VER + '/firebase-auth-compat.js');
                    if (!firebase.apps.length) firebase.initializeApp(FIREBASE_CONFIG);
                    return firebase.auth();
                })();
                fbReady.catch(() => { fbReady = null; });
            }
            return fbReady;
        }

        function friendly(err) {
            const c = err && err.code || '';
            if (c === 'auth/popup-closed-by-user' || c === 'auth/cancelled-popup-request') return 'Google sign-in was cancelled.';
            if (c === 'auth/unauthorized-domain') return 'This website is not authorized in Firebase yet. Add zentrogateway-xa17.onrender.com in Firebase > Authentication > Settings > Authorized domains.';
            if (c === 'auth/operation-not-allowed') return 'Google sign-in is not enabled in Firebase (Authentication > Sign-in method > Google).';
            if (c === 'auth/network-request-failed') return 'Network error. Please check your internet and try again.';
            if (err && err.message === 'load-failed') return 'Could not load Google sign-in. Please check your internet and try again.';
            return 'Google sign-in failed. Please try again.';
        }

        async function finishGoogle(user, auth) {
            setBusy(true);
            showMsg('success', 'Signing you in with Google...');
            try {
                const idToken = await user.getIdToken(true);
                const res = await fetch('/google-login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ firebase_token: idToken })
                });
                const text = await res.text();
                let r;
                try { r = text ? JSON.parse(text) : {}; }
                catch (e) { throw new Error('Server returned an unexpected response (HTTP ' + res.status + ').'); }
                try { await auth.signOut(); } catch (e) {}
                if (r.success) {
                    localStorage.setItem('fampay_token', r.token);
                    localStorage.setItem('fampay_role', r.user.role);
                    window.location.href = zentroPostLoginPath(r.user.role);
                    return;
                }
                showMsg('error', r.message || 'Google sign-in failed. Please try again.');
            } catch (err) {
                showMsg('error', err instanceof TypeError ? 'Network error. Could not reach the backend.' : (err.message || 'Google sign-in failed.'));
            }
            setBusy(false);
        }

        async function startGoogle() {
            setBusy(true);
            try {
                const auth = await loadFirebase();
                const provider = new firebase.auth.GoogleAuthProvider();
                provider.setCustomParameters({ prompt: 'select_account' });
                try {
                    const cred = await auth.signInWithPopup(provider);
                    await finishGoogle(cred.user, auth);
                } catch (err) {
                    const c = err && err.code || '';
                    if (c === 'auth/popup-blocked' || c === 'auth/operation-not-supported-in-this-environment') {
                        sessionStorage.setItem('zentro_g_redirect', '1');
                        await auth.signInWithRedirect(provider);
                        return;
                    }
                    throw err;
                }
            } catch (err) {
                showMsg('error', friendly(err));
                setBusy(false);
            }
        }
        gButtons.forEach(b => b.addEventListener('click', startGoogle));

        // Returning from the redirect fallback (only used when a popup is blocked)
        if (sessionStorage.getItem('zentro_g_redirect')) {
            sessionStorage.removeItem('zentro_g_redirect');
            setBusy(true);
            loadFirebase().then(auth => auth.getRedirectResult().then(res => {
                if (res && res.user) finishGoogle(res.user, auth); else setBusy(false);
            })).catch(err => { showMsg('error', friendly(err)); setBusy(false); });
        }
    })();

    /* ---------- UI polish (visual only) ---------- */
    // show / hide password
    document.querySelectorAll('.eye').forEach(b => b.addEventListener('click', () => {
        const i = document.getElementById(b.dataset.for), show = i.type === 'password';
        i.type = show ? 'text' : 'password';
        b.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        b.style.color = show ? 'var(--cyan)' : '';
    }));
    // password strength meter
    const rp = document.getElementById('reg-pass'), bars = document.querySelectorAll('.meter i'), mt = document.getElementById('mtxt');
    rp.addEventListener('input', () => {
        const v = rp.value; let sc = 0;
        if (v.length >= 6) sc++; if (v.length >= 10) sc++; if (/[A-Z]/.test(v) && /[a-z]/.test(v)) sc++; if (/\d/.test(v) && /[^A-Za-z0-9]/.test(v)) sc++;
        if (!v) sc = 0;
        const cols = ['#ff7a8a', '#ffb86b', '#6ee7ff', '#b6ff7a'], names = ['Weak', 'Okay', 'Good', 'Strong'];
        bars.forEach((b, k) => b.style.background = k < sc ? cols[sc - 1] : '');
        mt.textContent = sc ? names[sc - 1] : '';
        mt.style.color = sc ? cols[sc - 1] : '';
    });

    // starfield
    (() => {
        const RM = matchMedia('(prefers-reduced-motion:reduce)').matches;
        const cv = document.getElementById('stars'), cx = cv.getContext('2d');
        let W, H, D, S = [], sh = [], mx = 0, my = 0, tx = 0, ty = 0;
        function size() { D = Math.min(devicePixelRatio || 1, 2); W = cv.width = innerWidth * D; H = cv.height = innerHeight * D; cv.style.width = innerWidth + 'px'; cv.style.height = innerHeight + 'px';
            const n = Math.round(Math.min(220, innerWidth * innerHeight / 7000)); S = [];
            for (let i = 0; i < n; i++) { const z = Math.random(); S.push({ x: Math.random(), y: Math.random(), z: .2 + z * .8, r: (.4 + Math.random() * 1.2) * (.5 + z), p: Math.random() * 6.28, c: ['#fff', '#bfe9ff', '#d6ccff', '#ffd1f3'][i % 4] }) } }
        size(); addEventListener('resize', size);
        addEventListener('pointermove', e => { mx = e.clientX / innerWidth - .5; my = e.clientY / innerHeight - .5 }, { passive: true });
        (function loop(now = 0) {
            tx += (mx - tx) * .05; ty += (my - ty) * .05; cx.clearRect(0, 0, W, H);
            for (const s of S) { const x = s.x * W - tx * 50 * s.z * D, y = s.y * H - ty * 50 * s.z * D; cx.globalAlpha = (.55 + .45 * Math.sin(now / 900 * s.z + s.p)) * (.4 + s.z * .6); cx.fillStyle = s.c; cx.beginPath(); cx.arc(x, y, s.r * D, 0, 6.283); cx.fill() }
            if (!RM && Math.random() < .005 && sh.length < 2) sh.push({ x: Math.random() * W * .8, y: Math.random() * H * .4, l: 0, v: (9 + Math.random() * 7) * D });
            for (let i = sh.length - 1; i >= 0; i--) { const s = sh[i]; s.l += s.v; const a = Math.max(0, 1 - s.l / (420 * D)), ex = s.x + s.l * .85, ey = s.y + s.l * .5;
                const g = cx.createLinearGradient(ex, ey, ex - 140 * D, ey - 82 * D); g.addColorStop(0, 'rgba(255,255,255,' + a + ')'); g.addColorStop(1, 'rgba(110,231,255,0)');
                cx.globalAlpha = 1; cx.strokeStyle = g; cx.lineWidth = 2 * D; cx.beginPath(); cx.moveTo(ex, ey); cx.lineTo(ex - 140 * D, ey - 82 * D); cx.stroke(); if (a <= 0) sh.splice(i, 1) }
            cx.globalAlpha = 1; if (!RM) requestAnimationFrame(loop);
        })();

        // orbiting chips on the brand side
        const orb = document.getElementById('orb'), chips = [...document.querySelectorAll('.ochip')].map(el => ({ el, r: +el.dataset.r, T: +el.dataset.t * 1000, p: +el.dataset.p, d: el.dataset.rev ? -1 : 1 }));
        function orbit(now) {
            const w = orb.clientWidth, h = orb.clientHeight;
            if (w) for (const c of chips) { const a = c.p + c.d * (RM ? 0 : now) / c.T * 6.283, x = Math.cos(a), y = Math.sin(a), rx = Math.min(c.r, w / 2 - 50), ry = rx * .36, dp = (y + 1) / 2;
                c.el.style.transform = `translate(${w / 2 + x * rx}px,${h / 2 + y * ry}px) translate(-50%,-50%) scale(${.82 + .26 * dp})`;
                c.el.style.zIndex = y > 0 ? 3 : 1; c.el.style.opacity = y > 0 ? 1 : .55 + .3 * dp }
            if (!RM) requestAnimationFrame(orbit);
        }
        requestAnimationFrame(orbit);
    })();
</script>
</body>
</html>
