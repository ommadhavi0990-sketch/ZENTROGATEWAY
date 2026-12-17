<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <title>Dashboard — ZENTRO PAY GATEWAY</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet"/>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root {
            --black: #000000;
            --dark:  #0a0a0a;
            --card:  #141414;
            --card-hover: #1a1a1a;
            --yellow: #f5a623;
            --yellow2: #facc15;
            --white: #ffffff;
            --muted: #9a9a9a;
            --border: rgba(255,255,255,0.1);
            --glow: 0 0 20px rgba(245,166,35,0.2);
            --glow-strong: 0 0 30px rgba(245,166,35,0.4);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Outfit', sans-serif; }
        
        body { 
            background: var(--black); 
            color: var(--white); 
            display: flex; 
            height: 100vh; 
            overflow: hidden; 
            background-image: 
                radial-gradient(circle at 15% 50%, rgba(245, 166, 35, 0.03), transparent 25%),
                radial-gradient(circle at 85% 30%, rgba(245, 166, 35, 0.04), transparent 25%);
        }

        /* Animations */
        @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes pulseGlow { 0% { box-shadow: var(--glow); } 50% { box-shadow: var(--glow-strong); } 100% { box-shadow: var(--glow); } }
        @keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-5px); } 100% { transform: translateY(0px); } }

        /* Sidebar */
        .sidebar { 
            width: 280px; 
            background: rgba(10, 10, 10, 0.8); 
            backdrop-filter: blur(20px);
            border-right: 1px solid var(--border);
            display: flex; 
            flex-direction: column; 
            height: 100vh; 
            flex-shrink: 0; 
            transition: 0.3s; 
            z-index: 100;
        }
        
        .sidebar-header { padding: 30px 24px; display: flex; align-items: center; gap: 14px; }
        .sidebar-logo { 
            width: 42px; height: 42px; 
            border-radius: 12px; 
            display: flex; align-items: center; justify-content: center; 
            box-shadow: var(--glow);
            animation: float 4s ease-in-out infinite;
            overflow: hidden;
        }
        .sidebar-logo img {
            width: 100%; height: 100%; object-fit: cover;
        }
        .sidebar-title { font-weight: 800; font-size: 1.3rem; color: var(--white); line-height: 1.1; letter-spacing: -0.5px; }
        .sidebar-subtitle { font-size: 0.7rem; color: var(--yellow); text-transform: uppercase; letter-spacing: 2px; font-weight: 700; }

        .nav-section { margin-top: 15px; }
        .nav-section-title { font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; padding: 0 24px; margin-bottom: 12px; color: #555; }
        
        .nav-link { 
            display: flex; align-items: center; gap: 14px; 
            padding: 12px 24px; 
            color: var(--muted); 
            text-decoration: none; 
            font-weight: 600; font-size: 0.95rem; 
            cursor: pointer; 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            border-right: 3px solid transparent;
        }
        
        .nav-link::before {
            content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 0%;
            background: linear-gradient(90deg, rgba(245,166,35,0.1), transparent);
            transition: width 0.3s; z-index: -1;
        }
        
        .nav-link:hover { color: var(--white); transform: translateX(5px); }
        .nav-link:hover::before { width: 100%; }
        
        .nav-link.active { 
            color: var(--yellow); 
            border-right-color: var(--yellow);
            background: linear-gradient(90deg, rgba(245,166,35,0.05), transparent);
        }
        .nav-link svg { width: 20px; height: 20px; transition: 0.3s; }
        .nav-link.active svg { filter: drop-shadow(0 0 5px rgba(245,166,35,0.5)); }

        .sidebar-footer { margin-top: auto; padding: 24px; border-top: 1px solid var(--border); background: rgba(0,0,0,0.2); }
        .user-profile { display: flex; align-items: center; gap: 14px; margin-bottom: 20px; }
        .user-avatar { width: 44px; height: 44px; border-radius: 12px; background: var(--card); object-fit: cover; border: 1px solid var(--border); }
        .user-name { font-weight: 700; font-size: 0.95rem; color: var(--white); }
        .user-email { font-size: 0.75rem; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; }
        
        .logout-btn { 
            display: flex; align-items: center; gap: 10px; 
            color: #ef4444; background: rgba(239, 68, 68, 0.1); 
            border: 1px solid rgba(239, 68, 68, 0.2);
            padding: 10px 15px; border-radius: 8px;
            font-weight: 600; font-size: 0.9rem; 
            cursor: pointer; transition: 0.3s; 
            width: 100%; justify-content: center;
        }
        .logout-btn:hover { background: rgba(239, 68, 68, 0.2); box-shadow: 0 0 15px rgba(239, 68, 68, 0.3); transform: translateY(-2px); }

        /* Main Content */
        .main-content { flex: 1; overflow-y: auto; padding: 40px 60px; scroll-behavior: smooth; }
        .main-content::-webkit-scrollbar { width: 8px; }
        .main-content::-webkit-scrollbar-track { background: var(--black); }
        .main-content::-webkit-scrollbar-thumb { background: #333; border-radius: 4px; }
        
        .page-header { margin-bottom: 40px; animation: fadeIn 0.5s ease; }
        .page-title { font-size: 2.2rem; font-weight: 800; color: var(--white); display: flex; align-items: center; gap: 12px; letter-spacing: -0.5px; }
        .page-subtitle { color: var(--muted); font-size: 1rem; margin-top: 8px; }

        /* Cards & UI Elements */
        .card { 
            background: rgba(20, 20, 20, 0.6); 
            backdrop-filter: blur(10px);
            border: 1px solid var(--border); 
            border-radius: 20px; 
            padding: 30px; 
            margin-bottom: 30px; 
            transition: 0.3s;
            animation: fadeIn 0.6s ease backwards;
        }
        .card:hover { border-color: rgba(255,255,255,0.2); transform: translateY(-2px); box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; border-bottom: 1px solid var(--border); padding-bottom: 15px; }
        .card-title { font-weight: 700; font-size: 1.2rem; display: flex; align-items: center; gap: 10px; color: var(--white); }
        .card-title svg { color: var(--yellow); }
        
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-bottom: 30px; }
        .stat-card { 
            background: linear-gradient(145deg, var(--card), var(--dark)); 
            border: 1px solid var(--border); 
            border-radius: 20px; 
            padding: 24px; 
            display: flex; flex-direction: column; 
            transition: 0.3s;
            position: relative;
            overflow: hidden;
            animation: fadeIn 0.5s ease backwards;
        }
        .stat-card::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 2px;
            background: linear-gradient(90deg, transparent, var(--yellow), transparent);
            opacity: 0; transition: 0.3s;
        }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.4); border-color: rgba(245,166,35,0.3); }
        .stat-card:hover::before { opacity: 1; }
        
        .stat-title { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: var(--muted); letter-spacing: 1px; display: flex; justify-content: space-between; align-items: center; }
        .stat-val { font-size: 2.5rem; font-weight: 900; color: var(--white); margin-top: 15px; letter-spacing: -1px; }
        
        .stat-card.primary { 
            background: linear-gradient(135deg, rgba(245, 166, 35, 0.15), rgba(245, 166, 35, 0.05)); 
            border: 1px solid rgba(245, 166, 35, 0.3);
            box-shadow: var(--glow);
        }
        .stat-card.primary .stat-val { color: var(--yellow); text-shadow: 0 0 20px rgba(245,166,35,0.4); }

        .btn { 
            display: inline-flex; align-items: center; justify-content: center; gap: 8px; 
            padding: 12px 24px; border-radius: 12px; 
            font-weight: 700; font-size: 0.95rem; 
            cursor: pointer; border: none; 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
            font-family: 'Outfit', sans-serif; 
        }
        .btn-primary { 
            background: var(--yellow); color: var(--black); 
            box-shadow: 0 4px 15px rgba(245, 166, 35, 0.3);
        }
        .btn-primary:hover { 
            background: var(--yellow2); transform: translateY(-2px) scale(1.02); 
            box-shadow: 0 8px 25px rgba(245, 166, 35, 0.5); 
        }
        .btn-outline { background: transparent; border: 1px solid var(--border); color: var(--white); }
        .btn-outline:hover { background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.3); }
        
        .btn-danger { background: rgba(239, 68, 68, 0.1); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.2); }
        .btn-danger:hover { background: rgba(239, 68, 68, 0.2); box-shadow: 0 0 15px rgba(239, 68, 68, 0.2); }

        .input-group { display: flex; gap: 15px; align-items: center; }
        .input-field { 
            flex: 1; padding: 14px 20px; 
            border: 1px solid var(--border); border-radius: 12px; 
            font-size: 1rem; font-family: 'Outfit', sans-serif; 
            outline: none; transition: 0.3s; 
            background: rgba(0,0,0,0.5); color: var(--white); 
        }
        .input-field:focus { 
            border-color: var(--yellow); 
            box-shadow: 0 0 0 3px rgba(245, 166, 35, 0.15); 
            background: rgba(20,20,20,0.8); 
        }
        
        /* Autofill fix */
        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus, 
        input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 30px #1a1a1a inset !important;
            -webkit-text-fill-color: white !important;
            transition: background-color 5000s ease-in-out 0s;
        }

        .form-label { display: block; font-size: 0.85rem; font-weight: 600; color: var(--muted); margin-bottom: 8px; letter-spacing: 0.5px; text-transform: uppercase; }
        .form-group { margin-bottom: 24px; }

        /* Tables */
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 18px 15px; text-align: left; border-bottom: 1px solid var(--border); }
        th { font-size: 0.75rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 1px; }
        td { font-size: 1rem; font-weight: 500; }
        tr { transition: 0.2s; }
        tr:hover td { background: rgba(255,255,255,0.02); }
        tr:last-child td { border-bottom: none; }
        
        /* Status Badges */
        .badge { padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
        .badge-success { background: rgba(52, 211, 153, 0.15); color: #34d399; border: 1px solid rgba(52, 211, 153, 0.3); }
        .badge-warning { background: rgba(245, 166, 35, 0.15); color: var(--yellow); border: 1px solid rgba(245, 166, 35, 0.3); }
        .badge-danger { background: rgba(239, 68, 68, 0.15); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.3); }

        .badge-warning { background: rgba(245, 166, 35, 0.15); color: var(--yellow); border: 1px solid rgba(245, 166, 35, 0.3); }
        .badge-danger { background: rgba(239, 68, 68, 0.15); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.3); }

        /* Code Block */
        .code-block { 
            background: #050505; border: 1px solid var(--border); 
            border-radius: 12px; padding: 25px; 
            font-family: 'Space Mono', monospace; font-size: 0.9rem; 
            color: #e2e8f0; overflow-x: auto; position: relative; margin-bottom: 20px; 
            box-shadow: inset 0 2px 10px rgba(0,0,0,0.5);
        }
        .code-label { position: absolute; top: 12px; left: 25px; font-size: 0.7rem; color: #555; font-weight: 800; font-family: 'Outfit', sans-serif; letter-spacing: 1px; }
        .code-content { margin-top: 15px; line-height: 1.6; }

        /* Tab Content */
        .tab-content { display: none; }
        .tab-content.active { display: block; }

        /* Loader */
        .loader {
            width: 48px; height: 48px;
            border: 5px solid var(--border);
            border-bottom-color: var(--yellow);
            border-radius: 50%;
            display: inline-block;
            box-sizing: border-box;
            animation: rotation 1s linear infinite;
        }
        @keyframes rotation { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        
        .chart-container { position: relative; height: 350px; width: 100%; }

        /* Toast Notification */
        .toast {
            position: fixed; top: 20px; right: 20px; z-index: 1000;
            background: rgba(20, 20, 20, 0.95); backdrop-filter: blur(10px);
            border-left: 4px solid var(--yellow); border-radius: 8px;
            padding: 16px 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            display: flex; align-items: center; gap: 12px;
            transform: translateX(120%); opacity: 0;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }
        .toast.show { transform: translateX(0); opacity: 1; }
        .toast.error { border-left-color: #ef4444; }
        .toast-icon { font-size: 1.2rem; }
        .toast-msg { color: var(--white); font-weight: 600; font-size: 0.95rem; }

        /* Mobile Header */
        .mobile-header {
            display: none;
            padding: 15px 24px;
            background: rgba(10, 10, 10, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            align-items: center;
            justify-content: space-between;
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 99;
        }
        .mobile-menu-btn {
            background: none; border: none; color: var(--white);
            cursor: pointer; display: flex; align-items: center; justify-content: center;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body { flex-direction: column; }
            .sidebar { 
                position: fixed; top: 0; bottom: 0; left: -100%; 
                width: 280px; 
            }
            .sidebar.show { left: 0; }
            .mobile-header { display: flex; }
            .main-content { margin-top: 60px; padding: 20px; }
            .grid-3 { grid-template-columns: 1fr; gap: 15px; }
            .card { padding: 20px; margin-bottom: 20px; }
            .page-title { font-size: 1.5rem; }
            
            .input-group { flex-direction: column; align-items: stretch; }
            .input-group .btn { width: 100%; }
            
            table th, table td { padding: 12px 10px; font-size: 0.85rem; }
            .badge { padding: 4px 8px; font-size: 0.65rem; }
            
            /* Sidebar overlay */
            .sidebar-overlay {
                display: none;
                position: fixed; top: 0; left: 0; right: 0; bottom: 0;
                background: rgba(0,0,0,0.7); z-index: 98;
                backdrop-filter: blur(5px);
            }
            .sidebar-overlay.show { display: block; }
        }

    /* ZENTRO premium UI skin — visual styles only; logic and QR-related flows are untouched. */
    :root{--black:#090716;--dark:#120d2b;--card:#17102f;--card-hover:#241545;--yellow:#a855f7;--yellow2:#ff3cac;--white:#fbfaff;--muted:#aaa5c4;--border:rgba(255,255,255,.14);--glow:0 0 24px rgba(168,85,247,.24);--glow-strong:0 0 34px rgba(255,60,172,.4)}
    body{background:radial-gradient(circle at 15% 20%,rgba(168,85,247,.19),transparent 28%),radial-gradient(circle at 82% 18%,rgba(0,217,255,.13),transparent 24%),radial-gradient(circle at 55% 90%,rgba(255,60,172,.12),transparent 30%),var(--black)}
    .sidebar{background:rgba(12,8,28,.86);border-right-color:rgba(168,85,247,.22)}
    .sidebar-title{letter-spacing:-.04em;text-shadow:0 0 22px rgba(168,85,247,.35)}.sidebar-subtitle{color:#00d9ff}
    .nav-link::before{background:linear-gradient(90deg,rgba(168,85,247,.22),transparent)}.nav-link.active{color:#d7c5ff;border-right-color:#ff3cac;background:linear-gradient(90deg,rgba(168,85,247,.2),transparent)}.nav-link.active svg{filter:drop-shadow(0 0 7px rgba(255,60,172,.7))}
    .main-content{background:linear-gradient(180deg,rgba(22,13,48,.18),transparent)}.card,.stat-card{background:linear-gradient(145deg,rgba(28,18,57,.82),rgba(14,10,31,.8));border-color:rgba(168,85,247,.16);box-shadow:0 18px 50px rgba(0,0,0,.2)}.card:hover,.stat-card:hover{border-color:rgba(0,217,255,.45);box-shadow:0 18px 45px rgba(0,217,255,.1)}.card-title svg{color:#00d9ff}.stat-card.primary{background:linear-gradient(135deg,rgba(168,85,247,.25),rgba(255,60,172,.1));border-color:rgba(255,60,172,.35)}.stat-card.primary .stat-val{color:#ffb5dc;text-shadow:0 0 22px rgba(255,60,172,.55)}.stat-card::before{background:linear-gradient(90deg,transparent,#00d9ff,transparent)}
    .btn-primary{background:linear-gradient(135deg,#a855f7,#ff3cac);color:#fff;box-shadow:0 8px 24px rgba(168,85,247,.3)}.btn-primary:hover{background:linear-gradient(135deg,#c084fc,#ff6ac4);box-shadow:0 12px 32px rgba(255,60,172,.4)}.btn-outline:hover{border-color:#00d9ff;color:#9defff;background:rgba(0,217,255,.08)}.input-field{background:rgba(8,5,23,.66);border-color:rgba(168,85,247,.22)}.input-field:focus{border-color:#00d9ff;box-shadow:0 0 0 3px rgba(0,217,255,.13)}
    table tr:hover td{background:rgba(168,85,247,.08)}th{color:#9defff}.badge-warning{background:rgba(255,60,172,.14);color:#ff9dce;border-color:rgba(255,60,172,.35)}.code-block{background:#0a071b;border-color:rgba(0,217,255,.25)}
    .preview-banner{position:fixed;top:14px;left:50%;transform:translateX(-50%);z-index:1200;display:flex;align-items:center;gap:12px;padding:9px 14px;border:1px solid rgba(0,217,255,.35);border-radius:999px;background:rgba(13,9,32,.9);backdrop-filter:blur(16px);box-shadow:0 8px 28px rgba(0,0,0,.35);font-size:.72rem;color:#d9d4f1}.preview-banner span{color:#00d9ff;font:700 .62rem 'Space Mono', monospace;letter-spacing:.1em}.preview-banner b{font-weight:500;color:#aaa5c4}.preview-banner a{color:#ff86c7;font-weight:700;text-decoration:none}.preview-mode .main-content{padding-top:72px}
    /* Balanced neon v2 — presentation only. */
    body{background:radial-gradient(circle at 10% 15%,rgba(168,85,247,.22),transparent 27%),radial-gradient(circle at 87% 22%,rgba(0,217,255,.15),transparent 25%),radial-gradient(circle at 70% 86%,rgba(255,60,172,.16),transparent 30%),#090716}.sidebar{background:linear-gradient(180deg,rgba(15,9,35,.94),rgba(8,7,21,.96));border-right-color:rgba(215,193,255,.18)}.sidebar-logo{box-shadow:0 0 30px rgba(255,60,172,.22)}.sidebar-title{background:linear-gradient(100deg,#fff,#d7c5ff 46%,#ff86c7);-webkit-background-clip:text;background-clip:text;color:transparent}.nav-link{color:#a9a2c2}.nav-link:hover{color:#9defff;background:linear-gradient(90deg,rgba(0,217,255,.11),transparent)}.nav-link.active{color:#fff;border-right-color:#00d9ff;background:linear-gradient(90deg,rgba(168,85,247,.25),rgba(255,60,172,.08));box-shadow:inset 0 0 24px rgba(168,85,247,.08)}.nav-link.active svg{color:#ff86c7;filter:drop-shadow(0 0 8px rgba(255,60,172,.75))}.main-content{background:linear-gradient(180deg,rgba(16,10,38,.22),transparent)}.page-title{letter-spacing:-.06em}.card,.stat-card{background:linear-gradient(145deg,rgba(30,20,63,.86),rgba(12,9,29,.9));border-color:rgba(215,193,255,.16);box-shadow:0 20px 55px rgba(0,0,0,.24),inset 0 1px rgba(255,255,255,.035)}.card::after,.stat-card::after{background:linear-gradient(90deg,transparent,#ff3cac,#00d9ff,transparent)}.card:hover,.stat-card:hover{border-color:rgba(0,217,255,.42);box-shadow:0 20px 60px rgba(0,217,255,.1),0 20px 55px rgba(0,0,0,.25)}.stat-card:nth-child(2){border-color:rgba(0,217,255,.22)}.stat-card:nth-child(3){border-color:rgba(255,60,172,.24)}.stat-card:nth-child(4){border-color:rgba(168,85,247,.28)}.stat-card.primary{background:linear-gradient(135deg,rgba(168,85,247,.3),rgba(255,60,172,.14),rgba(0,217,255,.08));border-color:rgba(255,60,172,.42)}.stat-card.primary .stat-val{color:#ffb5dc}.btn-primary{background:linear-gradient(105deg,#a855f7,#ff3cac 55%,#00d9ff);box-shadow:0 10px 28px rgba(168,85,247,.28)}.btn-primary:hover{box-shadow:0 14px 38px rgba(255,60,172,.38);filter:saturate(1.16)}.btn-outline{border-color:rgba(215,193,255,.22)}.btn-outline:hover{border-color:#00d9ff;color:#9defff;background:rgba(0,217,255,.08)}.input-field{background:rgba(7,5,22,.7);border-color:rgba(215,193,255,.2)}.input-field:focus{border-color:#ff3cac;box-shadow:0 0 0 3px rgba(255,60,172,.12),0 0 22px rgba(255,60,172,.12)}.chart-container{filter:drop-shadow(0 0 18px rgba(168,85,247,.12))}table tr:hover td{background:linear-gradient(90deg,rgba(168,85,247,.11),rgba(0,217,255,.05))}th{color:#9defff}.badge-success{background:rgba(0,217,255,.1)!important;color:#9defff!important;border-color:rgba(0,217,255,.3)!important}.badge-warning{background:rgba(255,60,172,.14);color:#ff9dce;border-color:rgba(255,60,172,.35)}.code-block{background:linear-gradient(145deg,#0c0820,#12102c);border-color:rgba(0,217,255,.26);box-shadow:inset 0 0 32px rgba(168,85,247,.08)}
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
    <style id="light-content-area-v1">
        /* Right-side content refresh only. Sidebar styles and markup remain unchanged. */
        .main-content{background:#f6f8fc;color:#172033;padding:42px 56px 56px;position:relative;isolation:isolate;overflow-x:hidden}
        .main-content:before{content:'';position:fixed;inset:0 0 0 280px;z-index:0;background:radial-gradient(circle at 14% 18%,rgba(124,92,255,.22) 0 44px,transparent 46px),radial-gradient(circle at 84% 18%,rgba(0,194,255,.18) 0 68px,transparent 70px),radial-gradient(circle at 72% 76%,rgba(255,78,171,.16) 0 52px,transparent 54px),radial-gradient(circle at 24% 84%,rgba(255,190,70,.16) 0 32px,transparent 34px);filter:blur(1px);pointer-events:none;animation:dashboardBubbles 18s ease-in-out infinite alternate}
        .main-content:after{content:'';position:fixed;inset:0 0 0 280px;z-index:0;background:radial-gradient(circle at 42% 48%,rgba(93,214,166,.13) 0 24px,transparent 26px),radial-gradient(circle at 92% 58%,rgba(124,92,255,.14) 0 30px,transparent 32px),radial-gradient(circle at 58% 6%,rgba(255,108,137,.12) 0 20px,transparent 22px);pointer-events:none;animation:dashboardBubbles 24s ease-in-out infinite alternate-reverse}
        .main-content> *{position:relative;z-index:1}
        @keyframes dashboardBubbles{0%{transform:translate3d(-10px,-6px,0) scale(1)}50%{transform:translate3d(12px,9px,0) scale(1.04)}100%{transform:translate3d(-4px,15px,0) scale(.98)}}
        .main-content::-webkit-scrollbar-track{background:#eef2f7}.main-content::-webkit-scrollbar-thumb{background:#cbd5e1}
        .main-content .page-header{margin-bottom:32px}.main-content .page-title{color:#111827;font-size:2.25rem;letter-spacing:-.055em}.main-content .page-subtitle{color:#64748b;font-size:.98rem}
        .main-content .card{background:#fff;border:1px solid #e5eaf2;border-radius:18px;box-shadow:0 10px 30px rgba(30,41,59,.06);backdrop-filter:none;color:#172033}.main-content .card:hover{border-color:#cbd5e1;box-shadow:0 18px 38px rgba(30,41,59,.1);transform:translateY(-2px)}
        .main-content .card-header{border-bottom-color:#edf0f5}.main-content .card-title{color:#172033}.main-content .card-title svg{color:#6d4aff}
        .main-content .stat-card{background:#fff;border:1px solid #e5eaf2;border-radius:17px;box-shadow:0 8px 22px rgba(30,41,59,.055);color:#172033}.main-content .stat-card:hover{border-color:#c4b5fd;box-shadow:0 16px 34px rgba(99,76,190,.12)}.main-content .stat-card:before{background:linear-gradient(90deg,transparent,#7657e8,transparent)}.main-content .stat-title{color:#64748b}.main-content .stat-val{color:#111827}.main-content .stat-card.primary{background:linear-gradient(145deg,#fff,#faf8ff);border-color:#d8ccff;box-shadow:0 10px 26px rgba(118,87,232,.11)}.main-content .stat-card.primary .stat-val{color:#6941d8;text-shadow:none}
        .main-content .btn{border-color:#dbe2ec;background:#fff;color:#344054;box-shadow:0 3px 8px rgba(30,41,59,.05)}.main-content .btn:hover{background:#f8f7ff;border-color:#a78bfa;color:#5b3cc4;box-shadow:0 8px 18px rgba(99,76,190,.12)}.main-content .btn-primary{background:linear-gradient(135deg,#7048e8,#8b5cf6);border-color:#7048e8;color:#fff;box-shadow:0 8px 18px rgba(112,72,232,.22)}.main-content .btn-primary:hover{background:linear-gradient(135deg,#5b35d1,#7744ef);color:#fff}.main-content .btn-danger{background:#fff5f5;border-color:#fecaca;color:#dc2626}
        .main-content .input-field,.main-content input,.main-content select,.main-content textarea{background:#fff;border:1px solid #dbe2ec;color:#172033;border-radius:10px}.main-content .input-field:focus,.main-content input:focus,.main-content select:focus,.main-content textarea:focus{border-color:#8b5cf6;box-shadow:0 0 0 3px rgba(139,92,246,.12);outline:none}.main-content .form-label{color:#344054}.main-content .muted,.main-content small{color:#64748b}
        .main-content table{color:#344054}.main-content th{background:#f8fafc;color:#64748b;border-bottom-color:#e5eaf2}.main-content td{border-bottom-color:#edf0f5;color:#344054}.main-content #recent-transactions-tbody td:first-child{color:#344054!important;font-weight:700;letter-spacing:-.01em}.main-content #recent-transactions-tbody td:first-child,.main-content #history-tbody td:first-child{white-space:nowrap;min-width:170px}.main-content tr:hover td{background:#fafbff}.main-content code,.main-content .code-block{background:#f8fafc;color:#334155;border-color:#e2e8f0}.main-content .badge-success{background:#ecfdf5;border-color:#a7f3d0;color:#047857}.main-content .badge-danger{background:#fff1f2;border-color:#fecdd3;color:#be123c}
        .main-content .chart-container,.main-content canvas{background:#fff}.main-content .quota-bar{background:#eef2f7}.main-content .quota-fill{background:linear-gradient(90deg,#7657e8,#a78bfa)}
        .main-content .pl-create-form{grid-template-columns:minmax(220px,1.35fr) minmax(145px,.9fr) minmax(210px,1.7fr) minmax(135px,.8fr) auto;gap:14px;width:100%}.main-content .pl-create-form>div{min-width:0;width:100%}.main-content .pl-create-form .input-field{display:block;width:100%;min-width:0;height:50px;padding-left:15px;padding-right:15px}.main-content .pl-create-form #pl-expiry{padding-right:38px}.main-content .pl-create-form #btn-create-pl{width:132px;min-width:132px;height:50px;margin:0;justify-self:end}.main-content .pl-create-form .input-field::placeholder{color:#98a2b3;opacity:1}
        @media(max-width:1180px){.main-content .pl-create-form{grid-template-columns:minmax(200px,1.2fr) minmax(135px,.8fr) minmax(190px,1.5fr) minmax(125px,.8fr)}.main-content .pl-create-form #btn-create-pl{grid-column:1 / -1;width:100%;justify-self:stretch}}
        @media(max-width:900px){.main-content{padding:32px 26px 44px}.main-content:before{inset:0}.main-content .grid-3{grid-template-columns:repeat(2,1fr)}.main-content .pl-create-form{grid-template-columns:1fr 1fr}.main-content .pl-create-form>div:nth-child(3){grid-column:1 / -1}.main-content .pl-create-form #btn-create-pl{grid-column:1 / -1}}
        @media(max-width:620px){.main-content .pl-create-form{grid-template-columns:1fr}.main-content .pl-create-form>div:nth-child(3),.main-content .pl-create-form #btn-create-pl{grid-column:auto}.main-content .pl-create-form #btn-create-pl{width:100%;min-width:0}}

        @media(max-width:620px){.main-content{padding:24px 16px 36px}.main-content .page-title{font-size:1.8rem}.main-content .grid-3{grid-template-columns:1fr}.main-content .card{padding:22px}}
        .sms-install-card{background:linear-gradient(135deg,#111827,#182338)!important;border-color:#c7d2fe!important;color:#172033}.sms-install-card .card-header{border-bottom-color:rgba(255,255,255,.16)!important}.sms-install-card .card-title,.sms-install-card h3{color:#fff!important}.sms-install-card .sms-lead{color:#dbeafe!important;line-height:1.65;margin:0 0 18px}.sms-install-card .sms-download{display:inline-flex;align-items:center;gap:10px;background:linear-gradient(135deg,#7c3aed,#2563eb);color:#fff;border:0;box-shadow:0 10px 22px rgba(37,99,235,.28)}.sms-install-card .sms-download:hover{color:#fff;background:linear-gradient(135deg,#6d28d9,#1d4ed8);transform:translateY(-2px)}.sms-install-card .sms-note{font-size:.76rem;color:#cbd5e1;margin-top:9px}.sms-steps{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-top:20px}.sms-step{padding:15px;border:1px solid rgba(255,255,255,.14);border-radius:13px;background:rgba(255,255,255,.07);min-height:144px}.sms-step b{display:block;color:#fff;font-size:.88rem;margin:8px 0 7px}.sms-step p{color:#cbd5e1;font-size:.76rem;line-height:1.55;margin:0}.sms-step-no{display:grid;place-items:center;width:27px;height:27px;border-radius:9px;background:#a78bfa;color:#1e1b4b;font-weight:900;font-size:.74rem}.sms-config{margin-top:18px;padding:16px;border:1px solid rgba(167,139,250,.4);border-radius:13px;background:rgba(15,23,42,.72)}.sms-config-title{color:#c4b5fd;font-size:.7rem;font-weight:800;letter-spacing:.1em;text-transform:uppercase;margin-bottom:10px}.sms-config-row{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:9px 0;border-bottom:1px solid rgba(255,255,255,.1);color:#cbd5e1;font-size:.82rem}.sms-config-row:last-child{border-bottom:0;padding-bottom:0}.sms-config-row code{color:#fff;background:rgba(255,255,255,.1);padding:6px 8px;border-radius:7px;word-break:break-all}.sms-config-row button{flex:0 0 auto;padding:6px 9px!important;font-size:.7rem!important;background:rgba(255,255,255,.1)!important;color:#fff!important;border-color:rgba(255,255,255,.2)!important}.sms-warning{margin-top:15px;color:#fde68a;font-size:.78rem;line-height:1.55}@media(max-width:900px){.sms-steps{grid-template-columns:repeat(2,1fr)}}@media(max-width:620px){.sms-steps{grid-template-columns:1fr}.sms-config-row{align-items:flex-start;flex-direction:column}.sms-config-row button{width:100%}}
        .sms-version-badge{background:linear-gradient(135deg,rgba(167,139,250,.2),rgba(34,211,238,.14))!important;color:#e9d5ff!important;border-color:rgba(196,181,253,.38)!important;letter-spacing:.06em}.sms-download-row{display:flex;align-items:center;gap:16px;flex-wrap:wrap;margin:4px 0 12px}.sms-install-cta{padding:13px 20px!important;border-radius:12px!important;font-weight:900!important;letter-spacing:.01em;white-space:nowrap}.sms-install-cta span{font-size:1.25rem;line-height:1}.sms-download-row .sms-note{flex:1 1 300px;line-height:1.55}.sms-download-row .sms-note b{color:#fff}.sms-download-row .sms-note b:last-child{color:#a7f3d0}@media(max-width:620px){.sms-download-row{align-items:stretch;flex-direction:column}.sms-install-cta{width:100%;justify-content:center;white-space:normal}.sms-download-row .sms-note{flex:auto}}
        /* Final layout guardrails: keep the overview balanced at common desktop widths. */
        @media(min-width:1101px){.main-content .grid-3{grid-template-columns:repeat(4,minmax(0,1fr));gap:18px}.main-content .stat-card{min-width:0}.main-content .stat-val{font-size:clamp(1.9rem,2.6vw,2.5rem)}}
        @media(min-width:769px) and (max-width:1100px){.main-content .grid-3{grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}}
        @media(max-width:768px){.preview-banner{left:16px;right:16px;width:auto;transform:none;justify-content:center;gap:8px;font-size:.63rem}.preview-banner b{display:none}.preview-mode .main-content{padding-top:64px}}
    </style>
    <style id="subscription-premium-theme">
        #tab-plans .subscription-page-header{display:flex;align-items:flex-end;justify-content:space-between;gap:22px;margin-bottom:24px}
        #tab-plans .subscription-eyebrow{display:flex;align-items:center;gap:9px;color:#a78bfa;font-size:.69rem;font-weight:900;letter-spacing:.16em;text-transform:uppercase;margin-bottom:10px}
        #tab-plans .subscription-eyebrow i{width:7px;height:7px;border-radius:50%;background:#c4b5fd;box-shadow:0 0 14px #a78bfa}
        #tab-plans .page-title{display:block;color:#111827;font-size:clamp(1.9rem,3vw,2.55rem);letter-spacing:-.045em}
        #tab-plans .page-subtitle{color:#667085;max-width:690px;line-height:1.6;margin-top:7px}
        #tab-plans .subscription-billing-pill{display:flex;align-items:center;gap:11px;flex:0 0 auto;padding:11px 15px;border-radius:15px;background:linear-gradient(135deg,#17152a,#111827);border:1px solid rgba(167,139,250,.28);box-shadow:0 10px 24px rgba(31,25,62,.12);color:#fff}
        #tab-plans .subscription-billing-icon{display:grid;place-items:center;width:34px;height:34px;border-radius:11px;background:rgba(167,139,250,.16);color:#c4b5fd;font-size:1.15rem}
        #tab-plans .subscription-billing-pill strong{display:block;font-size:.77rem;letter-spacing:.01em}
        #tab-plans .subscription-billing-pill small{display:block;color:#aab3c5;font-size:.67rem;margin-top:2px}
        .main-content #tab-plans .subscription-overview.card{position:relative;isolation:isolate;overflow:hidden;margin-bottom:28px;padding:26px 29px!important;border:1px solid rgba(167,139,250,.28)!important;border-radius:23px!important;background:linear-gradient(115deg,#111827 0%,#15172a 53%,#211732 100%)!important;color:#f8fafc!important;box-shadow:0 20px 48px rgba(15,23,42,.18)!important}
        #tab-plans .subscription-overview:before{content:'';position:absolute;z-index:-1;right:-70px;top:-130px;width:320px;height:320px;border-radius:50%;background:radial-gradient(circle,rgba(168,85,247,.26),transparent 68%);pointer-events:none}
        #tab-plans .subscription-overview-top{display:flex;justify-content:space-between;align-items:flex-start;gap:24px;position:relative}
        #tab-plans .subscription-section-kicker{color:#aeb8cb;font-size:.66rem;font-weight:800;letter-spacing:.15em;text-transform:uppercase}
        #tab-plans #subscription-plan{color:#fff!important;font-size:1.55rem!important;letter-spacing:-.025em}
        #tab-plans #subscription-state-copy{color:#bac3d3!important;max-width:560px;line-height:1.55}
        #tab-plans .subscription-status-pill{display:inline-flex;align-items:center;gap:7px;padding:7px 10px;border:1px solid rgba(52,211,153,.25);border-radius:999px;background:rgba(16,185,129,.1);color:#a7f3d0;font-size:.65rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;white-space:nowrap}
        #tab-plans .subscription-status-pill i{width:6px;height:6px;border-radius:50%;background:#34d399;box-shadow:0 0 10px #34d399}
        #tab-plans .subscription-usage-label{color:#b8c0d1!important;font-size:.68rem!important;letter-spacing:.12em}
        #tab-plans #subscription-used{color:#fff!important;font-size:1.55rem!important}
        #tab-plans .subscription-overview .subscription-progress-track{height:8px;background:rgba(255,255,255,.11);border-radius:99px;margin-top:20px;overflow:hidden}
        #tab-plans .subscription-overview #subscription-progress{height:100%;width:0;background:linear-gradient(90deg,#a78bfa,#f4c76b);border-radius:99px;transition:width .35s ease}
        #tab-plans #quota-remaining{color:#f6d58b!important}
        #tab-plans #subscription-expiry{color:#aab3c5!important}
        #tab-plans #quota-low-warning{padding:10px 12px;border-radius:10px;background:rgba(239,68,68,.11);border:1px solid rgba(248,113,113,.24)}
        #plans-grid{grid-template-columns:repeat(3,minmax(0,1fr))!important;align-items:stretch;gap:18px!important;margin-bottom:25px}
        .main-content #plans-grid .plan-card{position:relative;isolation:isolate;display:flex;flex-direction:column;min-height:365px;overflow:hidden;text-align:left!important;padding:25px!important;border:1px solid #e5e7ef!important;border-radius:22px!important;background:linear-gradient(155deg,#fff 0%,#fbfaff 70%,#f4f2ff 100%)!important;color:#172033!important;box-shadow:0 13px 34px rgba(32,28,70,.07)!important;transition:transform .25s ease,box-shadow .25s ease,border-color .25s ease}
        #plans-grid .plan-card:before{content:'';position:absolute;z-index:-1;right:-70px;top:-95px;width:190px;height:190px;border-radius:50%;background:radial-gradient(circle,rgba(167,139,250,.15),transparent 68%);pointer-events:none}
        #plans-grid .plan-card:hover{transform:translateY(-5px)!important;border-color:rgba(124,92,255,.36)!important;box-shadow:0 20px 42px rgba(45,37,92,.13)!important}
        .main-content #plans-grid .plan-card.featured{border-color:rgba(124,92,255,.48)!important;background:linear-gradient(150deg,#18152c 0%,#201a36 58%,#28203d 100%)!important;box-shadow:0 20px 48px rgba(61,44,132,.2)!important;transform:translateY(-5px)}
        #plans-grid .plan-card.featured:before{background:radial-gradient(circle,rgba(245,166,35,.23),transparent 68%)}
        #plans-grid .plan-card.featured:hover{transform:translateY(-9px)!important;box-shadow:0 26px 55px rgba(61,44,132,.27)!important}
        .plan-card-top{display:flex;justify-content:space-between;align-items:center;gap:10px;min-height:29px}
        .plan-card-name{font-size:1.08rem;font-weight:800;letter-spacing:-.02em;color:#20243a}
        .plan-card.featured .plan-card-name{color:#fff}
        .plan-card-badge{padding:6px 9px;border-radius:999px;background:rgba(124,92,255,.1);color:#6846db;font-size:.59rem;font-weight:900;letter-spacing:.08em;white-space:nowrap}
        .plan-card.featured .plan-card-badge{background:rgba(245,166,35,.15);color:#f7d58c}
        .plan-card-price{margin-top:23px;color:#241a49;font-size:2.6rem;font-weight:900;line-height:1;letter-spacing:-.06em}
        .plan-card.featured .plan-card-price{color:#fff}
        .plan-card-price span{font-size:.76rem;font-weight:600;letter-spacing:0;color:#737b90}
        .plan-card.featured .plan-card-price span{color:#c2bdd0}
        .plan-card-billing-note{margin-top:7px;color:#7a8295;font-size:.72rem}
        .plan-card.featured .plan-card-billing-note{color:#c3bdcf}
        .plan-card-divider{height:1px;margin:19px 0;background:rgba(112,116,145,.15)}
        .plan-card.featured .plan-card-divider{background:rgba(255,255,255,.13)}
        .plan-card-quota{display:flex;align-items:baseline;gap:7px;color:#33334c}
        .plan-card-quota strong{font-size:1.55rem;font-weight:900;letter-spacing:-.04em}
        .plan-card-quota span{color:#777e91;font-size:.72rem}
        .plan-card.featured .plan-card-quota{color:#fff}
        .plan-card.featured .plan-card-quota span{color:#c3bdcf}
        .plan-card-perks{list-style:none;display:grid;gap:10px;margin:17px 0 22px;padding:0}
        .plan-card-perks li{display:flex;align-items:center;gap:9px;color:#697287;font-size:.75rem}
        .plan-card-perks li i{display:grid;place-items:center;width:17px;height:17px;border-radius:50%;background:rgba(16,185,129,.1);color:#0d9c68;font-size:.65rem;font-style:normal;font-weight:900}
        .plan-card.featured .plan-card-perks li{color:#d2cddd}
        .plan-card.featured .plan-card-perks li i{background:rgba(52,211,153,.13);color:#6ee7b7}
        .plan-card-cta{margin-top:auto}
        #plans-grid .plan-select-button{width:100%;min-height:47px;border-radius:13px!important;background:linear-gradient(135deg,#7355e8,#916cf2)!important;color:#fff!important;font-weight:800!important;box-shadow:0 8px 18px rgba(115,85,232,.19)}
        #plans-grid .plan-card.featured .plan-select-button{background:linear-gradient(135deg,#f6c76b,#e5a93e)!important;color:#241a2e!important;box-shadow:0 9px 22px rgba(245,166,35,.22)}
        #plans-grid .plan-select-button:hover:not(:disabled){transform:translateY(-2px);filter:brightness(1.04)}
        #plans-grid .plan-select-button:disabled{background:#eef0f5!important;color:#8b91a0!important;box-shadow:none;cursor:not-allowed}
        #plans-grid .plan-card.featured .plan-select-button:disabled{background:rgba(255,255,255,.12)!important;color:#d2cddd!important}
        .main-content #tab-plans .subscription-how.card,.main-content #tab-plans .subscription-qr-panel.card{padding:23px!important;border-radius:20px!important}
        #tab-plans .subscription-how{background:linear-gradient(135deg,#111827,#19172d)!important;border:1px solid rgba(167,139,250,.22)!important;color:#fff!important;box-shadow:0 16px 40px rgba(15,23,42,.12)!important}
        #tab-plans .subscription-how-title{font-size:1rem;font-weight:800;color:#fff}
        #tab-plans .subscription-how-subtitle{font-size:.76rem;color:#aab3c5;margin-top:5px}
        #tab-plans .subscription-flow-steps{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:11px;margin-top:18px}
        #tab-plans .subscription-flow-step{min-height:110px;padding:13px;border:1px solid rgba(255,255,255,.1);border-radius:14px;background:rgba(255,255,255,.045)}
        #tab-plans .subscription-flow-no{color:#c4b5fd;font-size:.65rem;font-weight:900;letter-spacing:.1em}
        #tab-plans .subscription-flow-step strong{display:block;color:#fff;font-size:.77rem;margin-top:8px}
        #tab-plans .subscription-flow-step p{color:#aab3c5;font-size:.68rem;line-height:1.5;margin:5px 0 0}
        #tab-plans .subscription-flow-note{margin-top:15px;color:#ddd6fe;font-size:.68rem;line-height:1.5}
        #tab-plans .subscription-qr-panel{background:linear-gradient(145deg,#111827,#18152b)!important;border:1px solid rgba(245,166,35,.3)!important;color:#fff!important;box-shadow:0 16px 40px rgba(15,23,42,.12)!important}
        #tab-plans #plan-payment-preview-title{color:#fff!important}
        #tab-plans .subscription-qr-placeholder{border:1px dashed rgba(245,166,35,.6);background:radial-gradient(circle at 50% 35%,rgba(167,139,250,.19),transparent 70%),rgba(255,255,255,.035);color:#f6d58b}
        #tab-plans .subscription-qr-copy{color:#b7c0d0!important}
        @media(max-width:900px){#tab-plans .subscription-page-header{align-items:flex-start;flex-direction:column}#plans-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}.plan-card.featured{transform:none!important}#tab-plans .subscription-flow-steps{grid-template-columns:repeat(2,minmax(0,1fr))}}
        @media(max-width:620px){#tab-plans .subscription-billing-pill{width:100%}#tab-plans .subscription-overview.card{padding:21px!important}#tab-plans .subscription-overview-top{flex-direction:column;gap:17px}#tab-plans .subscription-usage-block{text-align:left!important}#plans-grid{grid-template-columns:1fr!important}.main-content #plans-grid .plan-card{min-height:0}.plan-card.featured{transform:none!important}#tab-plans .subscription-flow-steps{grid-template-columns:1fr}#tab-plans .subscription-flow-step{min-height:0}}
    </style>

<style id="full-space-dashboard-theme">
body{background:radial-gradient(ellipse at 84% 8%,rgba(83,91,255,.28),transparent 30%),radial-gradient(ellipse at 12% 80%,rgba(110,231,255,.14),transparent 28%),#020511!important}.sidebar{background:linear-gradient(180deg,rgba(5,14,35,.98),rgba(2,6,20,.98))!important;border-right-color:rgba(110,231,255,.2)!important}.sidebar-logo{box-shadow:0 0 35px rgba(110,231,255,.22)!important}.sidebar-title{background:linear-gradient(100deg,#fff,#6ee7ff 46%,#ff91e2)!important;-webkit-background-clip:text!important;background-clip:text!important}.nav-link{color:#9bb2ce!important}.nav-link:hover{color:#6ee7ff!important;background:linear-gradient(90deg,rgba(110,231,255,.1),transparent)!important}.nav-link.active{color:#fff!important;border-right-color:#6ee7ff!important;background:linear-gradient(90deg,rgba(83,91,255,.28),rgba(255,91,214,.08))!important}.main-content{background:radial-gradient(ellipse at 70% 0%,rgba(83,91,255,.14),transparent 33%),linear-gradient(180deg,rgba(4,10,27,.72),rgba(2,5,17,.95))!important;color:#eaf5ff!important}.main-content:before{background-image:radial-gradient(circle,rgba(255,255,255,.7) 0 1px,transparent 1.5px),radial-gradient(circle,rgba(110,231,255,.45) 0 1px,transparent 1.5px)!important;background-size:127px 151px,181px 211px!important;opacity:.22!important;filter:none!important}.main-content .page-title{color:#f2f8ff!important}.main-content .page-subtitle{color:#9db2ce!important}.main-content .card,.main-content .stat-card{background:linear-gradient(145deg,rgba(13,31,68,.9),rgba(4,10,28,.94))!important;border-color:rgba(168,213,255,.2)!important;box-shadow:0 20px 58px rgba(0,0,0,.28),inset 0 1px rgba(255,255,255,.04)!important;color:#eaf5ff!important}.main-content .card-title,.main-content .stat-val{color:#eff7ff!important}.main-content .stat-title,.main-content .muted,.main-content small{color:#91a9c6!important}.main-content .stat-card.primary{background:linear-gradient(145deg,rgba(30,55,104,.9),rgba(9,21,51,.96))!important;border-color:rgba(110,231,255,.38)!important}.main-content .stat-card.primary .stat-val{color:#6ee7ff!important}.main-content .btn{background:rgba(110,231,255,.06)!important;border-color:rgba(168,213,255,.23)!important;color:#cce8ff!important}.main-content .btn-primary{background:linear-gradient(100deg,#6ee7ff,#8b7cff 58%,#ff5bd6)!important;color:#020511!important}.main-content .input-field,.main-content input,.main-content select,.main-content textarea{background:rgba(3,10,28,.78)!important;border-color:rgba(168,213,255,.22)!important;color:#eaf5ff!important}.main-content table{color:#cce0f4!important}.main-content th{background:rgba(110,231,255,.06)!important;color:#6ee7ff!important;border-color:rgba(168,213,255,.18)!important}.main-content td{color:#cce0f4!important;border-color:rgba(168,213,255,.12)!important}.main-content tr:hover td{background:rgba(110,231,255,.06)!important}.main-content code,.main-content .code-block{background:rgba(3,10,28,.8)!important;color:#c9ddf6!important;border-color:rgba(110,231,255,.2)!important}.badge-success{background:rgba(59,214,157,.1)!important;color:#72f5c2!important;border-color:rgba(59,214,157,.3)!important}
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
<style id="dashboard-space-layout-fixes">
/* Final space-theme consistency + viewport/overflow fixes. */
html{width:100%;min-height:100%;overflow:hidden}
body{width:100%;max-width:100vw;height:100vh;height:100dvh;min-width:0;overflow:hidden}
.sidebar{flex:0 0 280px;min-width:0}
.main-content{flex:1 1 0%;width:0;max-width:100%;min-width:0;min-height:0;height:100vh;height:100dvh;overflow-x:hidden;scrollbar-gutter:stable;scrollbar-color:rgba(110,231,255,.48) rgba(3,8,25,.9);scrollbar-width:thin}
.main-content::-webkit-scrollbar{width:9px}
.main-content::-webkit-scrollbar-track{background:rgba(3,8,25,.92)!important;border-left:1px solid rgba(110,231,255,.12)}
.main-content::-webkit-scrollbar-thumb{background:linear-gradient(180deg,rgba(110,231,255,.58),rgba(139,124,255,.55))!important;border:2px solid rgba(3,8,25,.92);border-radius:999px}
.main-content::-webkit-scrollbar-thumb:hover{background:linear-gradient(180deg,#6ee7ff,#b49aff)!important}
.main-content:before,.main-content:after{inset:0 0 0 280px!important}
.main-content .chart-container{width:100%;max-width:100%;min-width:0;background:transparent!important;filter:drop-shadow(0 0 20px rgba(110,231,255,.1))}
.main-content canvas,.main-content .chart-container canvas{display:block;max-width:100%;background:transparent!important}
.main-content .quota-bar{background:rgba(168,213,255,.13)!important}
.main-content .quota-fill{background:linear-gradient(90deg,#6ee7ff,#8b7cff 58%,#ff5bd6)!important}
.main-content .card,.main-content .stat-card{background:linear-gradient(145deg,rgba(13,31,68,.92),rgba(4,10,28,.96))!important;border-color:rgba(168,213,255,.2)!important;color:#eaf5ff!important}
.main-content .card-title,.main-content .stat-val{color:#eff7ff!important}
.main-content .stat-title,.main-content .muted,.main-content small{color:#91a9c6!important}
.main-content .btn:not(.btn-primary):not(.btn-danger){background:rgba(110,231,255,.06)!important;border-color:rgba(168,213,255,.23)!important;color:#cce8ff!important}
.main-content .input-field,.main-content input,.main-content select,.main-content textarea{background:rgba(3,10,28,.84)!important;border-color:rgba(168,213,255,.22)!important;color:#eaf5ff!important}
.main-content input::placeholder,.main-content textarea::placeholder{color:#8298b5!important}
.main-content table{background:transparent!important;color:#cce0f4!important}
.main-content th{background:rgba(110,231,255,.06)!important;color:#6ee7ff!important;border-color:rgba(168,213,255,.18)!important}
.main-content td{color:#cce0f4!important;border-color:rgba(168,213,255,.12)!important}
.main-content tr:hover td{background:rgba(110,231,255,.06)!important}
.main-content code,.main-content .code-block{background:rgba(3,10,28,.8)!important;color:#c9ddf6!important;border-color:rgba(110,231,255,.2)!important}
#tab-plans .subscription-overview.card,#tab-plans .subscription-how.card,#tab-plans .subscription-qr-panel.card{background:linear-gradient(145deg,rgba(13,31,68,.94),rgba(4,10,28,.98))!important;border-color:rgba(110,231,255,.22)!important;color:#eaf5ff!important}
#tab-plans .subscription-section-kicker,#tab-plans .subscription-how-subtitle,#tab-plans .subscription-flow-step p,#tab-plans .subscription-billing-pill small{color:#91a9c6!important}
#tab-plans .subscription-flow-step{background:rgba(3,10,28,.62)!important;border-color:rgba(168,213,255,.16)!important;color:#eaf5ff!important}
#tab-plans .subscription-flow-step strong,#tab-plans .subscription-how-title{color:#eff7ff!important}
#tab-plans .subscription-qr-placeholder{background:rgba(3,10,28,.72)!important;border-color:rgba(110,231,255,.25)!important;color:#cce8ff!important}
#plans-grid .plan-card{background:linear-gradient(150deg,rgba(13,31,68,.96),rgba(5,11,31,.98))!important;border-color:rgba(168,213,255,.22)!important;color:#eaf5ff!important;box-shadow:0 20px 48px rgba(0,0,0,.3)!important}
#plans-grid .plan-card.featured{background:linear-gradient(150deg,rgba(27,31,82,.98),rgba(33,18,65,.98) 58%,rgba(8,20,45,.99))!important;border-color:rgba(110,231,255,.48)!important;box-shadow:0 20px 52px rgba(41,73,160,.24)!important}
#plans-grid .plan-card .plan-card-name,#plans-grid .plan-card .plan-card-price,#plans-grid .plan-card .plan-card-quota{color:#eff7ff!important}
#plans-grid .plan-card .plan-card-price span,#plans-grid .plan-card .plan-card-billing-note,#plans-grid .plan-card .plan-card-quota span,#plans-grid .plan-card .plan-card-perks li{color:#a8bad3!important}
#plans-grid .plan-card .plan-card-divider{background:rgba(168,213,255,.16)!important}
#plans-grid .plan-card .plan-card-badge{background:rgba(110,231,255,.1)!important;color:#9defff!important}
#plans-grid .plan-card .plan-select-button{background:linear-gradient(105deg,#6ee7ff,#8b7cff 58%,#ff5bd6)!important;color:#050916!important;border:0!important}
@media(max-width:768px){
 body{height:100vh;height:100dvh}
 .sidebar{flex:initial}
 .main-content{flex:1 1 auto;width:100%;max-width:100%;height:calc(100vh - 60px);height:calc(100dvh - 60px);margin-top:60px;min-height:0;padding:24px 16px 36px}
 .main-content:before,.main-content:after{inset:0!important}
 .main-content .chart-container{height:clamp(240px,48vh,350px)}
}
@media(prefers-reduced-motion:reduce){.main-content,.main-content *{scroll-behavior:auto!important;animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important}}

</style>
<style id="dashboard-toast-and-fullwidth-final">
/* Final root-cause fix: the decorative layering rule had turned the fixed toast into a full-height flex column. */
body>*:not(.space-decor):not(.toast):not(.mobile-header):not(.sidebar):not(.sidebar-overlay){position:relative;z-index:2}
.sidebar{position:relative;z-index:100;flex:0 0 280px}
.mobile-header{position:fixed;z-index:99}
.sidebar-overlay{position:fixed;z-index:98}
body>#toast{position:fixed!important;top:20px!important;right:20px!important;bottom:auto!important;left:auto!important;z-index:1400!important;display:flex!important;align-items:center!important;gap:11px!important;width:max-content!important;max-width:min(360px,calc(100vw - 32px))!important;height:auto!important;min-height:0!important;flex:0 0 auto!important;align-self:flex-start!important;padding:14px 18px!important;border:1px solid rgba(110,231,255,.3)!important;border-left:3px solid #6ee7ff!important;border-radius:15px!important;background:linear-gradient(140deg,rgba(10,26,59,.98),rgba(3,8,25,.98))!important;box-shadow:0 18px 50px rgba(0,0,0,.55),0 0 32px rgba(83,91,255,.16)!important;backdrop-filter:blur(18px)!important;transform:translateX(calc(100% + 24px))!important;opacity:0!important;transition:transform .32s ease,opacity .32s ease!important}
body>#toast.show{transform:translateX(0)!important;opacity:1!important}
body>#toast.error{border-left-color:#ff718d!important}
body>#toast .toast-icon{font-size:1.05rem!important}
body>#toast .toast-msg{color:#eaf5ff!important;font-size:.88rem!important;line-height:1.4!important}
.main-content{flex:1 1 0%;width:0;max-width:100%;min-width:0;min-height:0;height:100vh;height:100dvh;overflow-x:hidden;scrollbar-gutter:stable}
.main-content>.tab-content.active{width:100%;max-width:none;min-width:0}
.main-content .card,.main-content .grid-3{width:100%;max-width:none}
.main-content .pl-create-form{width:100%!important;min-width:0!important;grid-template-columns:minmax(160px,1.2fr) minmax(115px,.8fr) minmax(160px,1.35fr) minmax(120px,.85fr) minmax(132px,auto)!important;gap:12px!important}
.main-content .pl-create-form>div{width:100%!important;min-width:0!important}
.main-content .pl-create-form>div .input-field{width:100%!important;min-width:0!important}
.main-content .pl-create-form #btn-create-pl{width:auto!important;min-width:132px!important;justify-self:stretch!important}
@media(max-width:1180px){
 .main-content .pl-create-form{grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:12px!important}
 .main-content .pl-create-form>div:nth-child(3),.main-content .pl-create-form #btn-create-pl{grid-column:1/-1!important}
 .main-content .pl-create-form #btn-create-pl{width:100%!important;min-width:0!important}
}
@media(max-width:768px){
 .sidebar{position:fixed;top:0;bottom:0;left:-100%;width:280px;z-index:100;flex:initial}
 .sidebar.show{left:0}
 .mobile-header{position:fixed;top:0;left:0;right:0;z-index:99}
 .sidebar-overlay{position:fixed;inset:0;z-index:98}
 .main-content{flex:1 1 auto;width:100%;max-width:100%;height:calc(100vh - 60px);height:calc(100dvh - 60px);margin-top:60px;min-height:0}
 body>#toast{top:72px!important;right:12px!important;max-width:calc(100vw - 24px)!important}
}
@media(max-width:620px){
 .main-content .pl-create-form{grid-template-columns:minmax(0,1fr)!important}
 .main-content .pl-create-form>div:nth-child(3),.main-content .pl-create-form #btn-create-pl{grid-column:auto!important}
}

</style>
<style id="mobile-dashboard-flow-fix">
/* Keep fixed mobile chrome out of the body flex flow. The earlier space-layering
   selector has higher specificity than the original .mobile-header/.sidebar rules. */
@media(max-width:768px){
 body>.mobile-header{position:fixed!important;top:0!important;left:0!important;right:0!important;z-index:99!important;flex:none!important}
 body>.sidebar{position:fixed!important;top:0!important;bottom:0!important;left:-100%!important;width:min(280px,85vw)!important;height:100vh!important;height:100dvh!important;z-index:100!important;flex:none!important}
 body>.sidebar.show{left:0!important}
 body>.sidebar-overlay{position:fixed!important;inset:0!important;z-index:98!important;flex:none!important}
 body>.preview-banner{position:fixed!important;top:14px!important;left:50%!important;right:auto!important;z-index:1200!important;flex:none!important}
 body>.main-content{position:relative!important;flex:1 1 auto!important;width:100%!important;max-width:100%!important;height:calc(100vh - 60px)!important;height:calc(100dvh - 60px)!important;margin-top:60px!important;min-height:0!important}
}
</style>
<link rel="icon" type="image/png" href="/zentro-logo-2026.png?v=20261017">
<style id="quota-plans-space-theme-final">
/* Quota plans: final scoped space palette; visual-only, paid plan logic unchanged. */
#tab-plans{color:#eaf5ff}
#tab-plans .subscription-eyebrow{color:#6ee7ff;text-shadow:0 0 18px rgba(110,231,255,.25)}
#tab-plans .subscription-eyebrow i{background:#6ee7ff;box-shadow:0 0 14px #6ee7ff}
#tab-plans .page-title{color:#f2f8ff!important;text-shadow:0 0 30px rgba(110,231,255,.13)}
#tab-plans .page-subtitle{color:#a8bdd7!important}
#tab-plans .subscription-billing-pill{background:linear-gradient(135deg,rgba(11,28,62,.96),rgba(27,18,59,.96));border-color:rgba(110,231,255,.3);box-shadow:0 12px 30px rgba(0,0,0,.25),0 0 25px rgba(110,231,255,.07)}
#tab-plans .subscription-billing-icon{background:rgba(110,231,255,.12);color:#6ee7ff}
#tab-plans .subscription-billing-pill small{color:#a8bdd7}
.main-content #tab-plans .subscription-overview.card{background:radial-gradient(ellipse at 92% 4%,rgba(91,91,255,.24),transparent 38%),linear-gradient(125deg,rgba(8,22,52,.98),rgba(12,16,44,.98) 55%,rgba(32,16,59,.97))!important;border-color:rgba(110,231,255,.27)!important;box-shadow:0 22px 58px rgba(0,0,0,.36),inset 0 1px rgba(255,255,255,.07)!important}
#tab-plans .subscription-overview:before{background:radial-gradient(circle,rgba(110,231,255,.2),rgba(139,124,255,.12) 35%,transparent 70%)}
#tab-plans .subscription-section-kicker{color:#89a9cf}
#tab-plans .subscription-status-pill{border-color:rgba(110,231,255,.28);background:rgba(110,231,255,.08);color:#9ff2ff}
#tab-plans .subscription-status-pill i{background:#6ee7ff;box-shadow:0 0 10px #6ee7ff}
#tab-plans .subscription-usage-label{color:#a8bdd7!important}
#tab-plans .subscription-overview .subscription-progress-track{background:rgba(175,207,255,.13)}
#tab-plans .subscription-overview #subscription-progress{background:linear-gradient(90deg,#6ee7ff,#8b7cff 55%,#ff5bd6)}
#tab-plans #quota-remaining{color:#8cecff!important}
#tab-plans #subscription-expiry{color:#95aac7!important}
#tab-plans #quota-low-warning{background:rgba(255,91,125,.09);border-color:rgba(255,120,153,.25);color:#ffd0dc}
#plans-grid{gap:18px!important}
.main-content #plans-grid .plan-card{background:radial-gradient(circle at 100% 0%,rgba(69,102,208,.2),transparent 42%),linear-gradient(150deg,rgba(12,29,65,.98),rgba(5,12,32,.99) 68%,rgba(20,13,48,.99))!important;border:1px solid rgba(133,183,255,.24)!important;color:#edf6ff!important;box-shadow:0 20px 50px rgba(0,0,0,.34),inset 0 1px rgba(255,255,255,.06)!important}
#plans-grid .plan-card:before{background:radial-gradient(circle,rgba(110,231,255,.2),rgba(139,124,255,.08) 42%,transparent 70%)}
#plans-grid .plan-card:hover{border-color:rgba(110,231,255,.48)!important;box-shadow:0 24px 55px rgba(0,0,0,.42),0 0 28px rgba(110,231,255,.1)!important}
.main-content #plans-grid .plan-card.featured{background:radial-gradient(circle at 100% 0%,rgba(255,91,214,.18),transparent 40%),linear-gradient(150deg,rgba(24,24,70,.99),rgba(19,17,57,.99) 58%,rgba(38,16,66,.99))!important;border-color:rgba(139,124,255,.62)!important;box-shadow:0 24px 58px rgba(0,0,0,.4),0 0 32px rgba(139,124,255,.13)!important}
#plans-grid .plan-card.featured:before{background:radial-gradient(circle,rgba(255,91,214,.23),rgba(110,231,255,.08) 40%,transparent 70%)}
.plan-card-name{color:#eaf5ff!important}
.plan-card-badge{background:rgba(110,231,255,.1)!important;color:#91edff!important;border:1px solid rgba(110,231,255,.2)}
.plan-card.featured .plan-card-badge{background:rgba(255,91,214,.12)!important;color:#ffc4ee!important;border-color:rgba(255,91,214,.27)}
.plan-card-price{color:#8cecff!important;text-shadow:0 0 24px rgba(110,231,255,.18)}
.plan-card.featured .plan-card-price{color:#c8c0ff!important}
.plan-card-price span{color:#9aacc8!important}
.plan-card-billing-note{color:#9aacc8!important}
.plan-card-divider{background:rgba(161,196,255,.16)!important}
.plan-card-quota{color:#eff7ff!important}
.plan-card-quota strong{color:#fff}
.plan-card-quota span{color:#9aacc8!important}
.plan-card-perks li,.plan-card.featured .plan-card-perks li{color:#b7c9e1!important}
.plan-card-perks li i,.plan-card.featured .plan-card-perks li i{background:rgba(110,231,255,.1)!important;color:#6ee7ff!important}
#plans-grid .plan-select-button{background:linear-gradient(105deg,#6ee7ff,#8b7cff 57%,#ff5bd6)!important;color:#050a1b!important;box-shadow:0 10px 25px rgba(91,133,255,.22)!important}
#plans-grid .plan-card.featured .plan-select-button{background:linear-gradient(105deg,#ff91e2,#b68cff 55%,#6ee7ff)!important;color:#08091b!important;box-shadow:0 10px 25px rgba(255,91,214,.2)!important}
#plans-grid .plan-select-button:disabled,#plans-grid .plan-card.featured .plan-select-button:disabled{background:rgba(155,179,214,.12)!important;color:#8ea3c0!important;border-color:rgba(155,179,214,.18)!important;box-shadow:none!important}
.main-content #tab-plans .subscription-how.card{background:radial-gradient(ellipse at 92% 0%,rgba(110,231,255,.1),transparent 40%),linear-gradient(140deg,rgba(8,22,52,.97),rgba(12,14,40,.98))!important;border-color:rgba(110,231,255,.2)!important;color:#eff7ff!important}
#tab-plans .subscription-how-title{color:#eaf7ff}
#tab-plans .subscription-how-subtitle,#tab-plans .subscription-flow-step p{color:#9fb5d1}
#tab-plans .subscription-flow-step{background:rgba(110,231,255,.035);border-color:rgba(168,213,255,.14)}
#tab-plans .subscription-flow-no{color:#6ee7ff}
#tab-plans .subscription-flow-step strong{color:#eef7ff}
#tab-plans .subscription-flow-note{color:#b6c9e2}
.main-content #tab-plans .subscription-qr-panel.card{background:radial-gradient(ellipse at 50% 0%,rgba(139,124,255,.18),transparent 55%),linear-gradient(145deg,rgba(9,21,50,.98),rgba(15,13,43,.98))!important;border-color:rgba(139,124,255,.34)!important;color:#eff7ff!important}
#tab-plans #plan-payment-preview-title{color:#f2f8ff!important}
#tab-plans .subscription-qr-placeholder{border-color:rgba(110,231,255,.5);background:radial-gradient(circle at 50% 35%,rgba(110,231,255,.13),transparent 70%),rgba(110,231,255,.035);color:#91edff}
#tab-plans .subscription-qr-copy{color:#a8bdd7!important}
#tab-plans .subscription-page-header,#tab-plans .subscription-overview,#tab-plans #plans-grid,#tab-plans .subscription-how,#tab-plans .subscription-qr-panel{position:relative;z-index:1}
@media(max-width:620px){#tab-plans .subscription-overview.card{padding:19px!important}.main-content #plans-grid .plan-card{padding:22px!important;min-height:0}.plan-card-price{font-size:2.35rem}.plan-card-perks{gap:9px}}
</style>

<style id="merchant-responsive-layout-fix">
/* Merchant setup form: preserve desktop density, then progressively stack without overflow. */
#tab-connect-merchants,
#tab-connect-merchants > .card,
#tab-connect-merchants .merchant-form-grid,
#tab-connect-merchants .merchant-form-grid > * { min-width:0; }
#tab-connect-merchants .merchant-form-grid {
  display:grid;
  grid-template-columns:repeat(3,minmax(0,1fr));
  gap:14px;
  align-items:end;
  width:100%;
}
#tab-connect-merchants .merchant-form-grid-secondary { margin-top:14px; }
#tab-connect-merchants .merchant-form-grid .form-group { min-width:0; width:100%; }
#tab-connect-merchants .merchant-form-grid .input-field {
  display:block;
  width:100%;
  max-width:100%;
  min-width:0;
  box-sizing:border-box;
}
#tab-connect-merchants .card-header { gap:12px; flex-wrap:wrap; }
#tab-connect-merchants .card-title { min-width:0; line-height:1.25; overflow-wrap:anywhere; }
#tab-connect-merchants .card-header > .badge { max-width:100%; white-space:normal; }
#tab-connect-merchants .merchant-webhook-row {
  display:grid;
  grid-template-columns:minmax(0,1fr) auto;
  gap:10px;
  align-items:stretch;
  width:100%;
  min-width:0;
}
#tab-connect-merchants .merchant-webhook-input {
  min-width:0;
  width:100%;
  min-height:62px;
  resize:none;
  overflow-wrap:anywhere;
  word-break:break-all;
  white-space:pre-wrap;
  line-height:1.45;
  font-size:.82rem;
}
#tab-connect-merchants .merchant-webhook-row .btn { min-width:0; white-space:normal; }
/* The content pane can be narrow even on a laptop because the dashboard has a sidebar. */
#tab-connect-merchants { container-type:inline-size; container-name:merchant-form-area; }
@container merchant-form-area (max-width:700px) {
  #tab-connect-merchants .merchant-form-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
  #tab-connect-merchants .merchant-form-grid-primary > :last-child { grid-column:1/-1; }
}
@container merchant-form-area (max-width:430px) {
  #tab-connect-merchants .merchant-form-grid { grid-template-columns:minmax(0,1fr); }
  #tab-connect-merchants .merchant-form-grid-primary > :last-child { grid-column:auto; }
  #tab-connect-merchants .merchant-webhook-row { grid-template-columns:minmax(0,1fr); }
}
@media (max-width:900px) {
  #tab-connect-merchants .merchant-form-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
  #tab-connect-merchants .merchant-form-grid-primary > :last-child { grid-column:1/-1; }
}
@media (max-width:620px) {
  #tab-connect-merchants > .card { padding:clamp(16px,4vw,22px)!important; }
  #tab-connect-merchants .merchant-form-grid { grid-template-columns:minmax(0,1fr); gap:12px; }
  #tab-connect-merchants .merchant-form-grid-primary > :last-child { grid-column:auto; }
  #tab-connect-merchants .merchant-form-grid .form-group { margin:0; }
  #tab-connect-merchants .merchant-form-grid .input-field { min-height:50px; }
  #tab-connect-merchants .merchant-form-grid-primary > :last-child .btn { width:100%!important; }
  #tab-connect-merchants .merchant-webhook-row { grid-template-columns:minmax(0,1fr); }
  #tab-connect-merchants .merchant-webhook-input { font-size:.78rem; }
  #tab-connect-merchants .merchant-webhook-row .btn { width:100%; min-height:48px; }
}
</style>


<style id="dashboard-mobile-everywhere-fix">
/* Keep table data readable in narrow panes; desktop tables stay unchanged. */
.main-content { container-type:inline-size; container-name:dashboard-main; }
@container dashboard-main (max-width:850px) {
  #tab-dashboard table,
  #tab-transaction-history table,
  #tab-payment-links #links-table,
  #tab-connect-merchants #merchant-connections-list table {
    display:block;
    width:100%!important;
    min-width:0!important;
    max-width:100%;
    table-layout:fixed;
    border-collapse:separate;
    border-spacing:0;
  }
  #tab-dashboard table thead,
  #tab-transaction-history table thead,
  #tab-payment-links #links-table thead,
  #tab-connect-merchants #merchant-connections-list table thead {
    position:absolute;
    width:1px;
    height:1px;
    padding:0;
    margin:-1px;
    overflow:hidden;
    clip:rect(0,0,0,0);
    white-space:nowrap;
    border:0;
  }
  #tab-dashboard table tbody,
  #tab-transaction-history table tbody,
  #tab-payment-links #links-table tbody,
  #tab-connect-merchants #merchant-connections-list table tbody { display:block; width:100%; }
  #tab-dashboard table tbody tr,
  #tab-transaction-history table tbody tr,
  #tab-payment-links #links-table tbody tr,
  #tab-connect-merchants #merchant-connections-list table tbody tr {
    display:block;
    width:100%;
    margin:0 0 10px;
    overflow:hidden;
    border:1px solid #e5eaf2;
    border-radius:12px;
    background:#fff;
    box-shadow:0 4px 12px rgba(30,41,59,.05);
  }
  #tab-dashboard table tbody td,
  #tab-transaction-history table tbody td,
  #tab-payment-links #links-table tbody td,
  #tab-connect-merchants #merchant-connections-list table tbody td {
    display:grid;
    grid-template-columns:minmax(88px,34%) minmax(0,1fr);
    align-items:start;
    gap:9px;
    width:100%;
    min-width:0!important;
    padding:9px 10px!important;
    border-bottom:1px solid #edf0f5;
    text-align:left!important;
    white-space:normal!important;
    overflow-wrap:anywhere;
    word-break:break-word;
    line-height:1.45;
  }
  #tab-dashboard table tbody td::before,
  #tab-transaction-history table tbody td::before,
  #tab-payment-links #links-table tbody td::before,
  #tab-connect-merchants #merchant-connections-list table tbody td::before {
    content:attr(data-label);
    color:#64748b;
    font-size:.67rem;
    font-weight:800;
    letter-spacing:.025em;
    line-height:1.35;
    text-transform:uppercase;
    overflow-wrap:anywhere;
  }
  #tab-dashboard table tbody td[colspan],
  #tab-transaction-history table tbody td[colspan],
  #tab-payment-links #links-table tbody td[colspan],
  #tab-connect-merchants #merchant-connections-list table tbody td[colspan] {
    display:block;
    text-align:center!important;
  }
  #tab-dashboard table tbody td[colspan]::before,
  #tab-transaction-history table tbody td[colspan]::before,
  #tab-payment-links #links-table tbody td[colspan]::before,
  #tab-connect-merchants #merchant-connections-list table tbody td[colspan]::before { content:none; }
  #tab-dashboard table tbody tr:last-child td:last-child,
  #tab-transaction-history table tbody tr:last-child td:last-child,
  #tab-payment-links #links-table tbody tr:last-child td:last-child,
  #tab-connect-merchants #merchant-connections-list table tbody tr:last-child td:last-child { border-bottom:0; }
  #tab-dashboard #recent-transactions-tbody td:first-child,
  #tab-transaction-history #history-tbody td:first-child { min-width:0!important; white-space:normal!important; }
  #tab-connect-merchants #merchant-connections-list td:last-child button { margin:2px!important; }
}
@media (max-width:620px) {
  .main-content .card,.main-content .grid-3,.main-content .chart-container,
  .main-content .page-header,.main-content .page-title,.main-content .page-subtitle { min-width:0; max-width:100%; }
  .main-content .page-header { flex-wrap:wrap; }
  .main-content pre,.main-content .code-block { max-width:100%; overflow-x:auto; overflow-wrap:anywhere; }
  .main-content input,.main-content select,.main-content textarea,.main-content button { max-width:100%; }
}
</style>


<style id="space-theme-surface-audit-fix">
/* Consistent deep-space surfaces across every dashboard tab. */
.main-content .card,.main-content .stat-card {
  background:linear-gradient(145deg,rgba(13,31,68,.94),rgba(4,10,28,.98))!important;
  border-color:rgba(110,231,255,.2)!important;
  color:#eaf5ff!important;
  box-shadow:0 20px 58px rgba(0,0,0,.32),inset 0 1px rgba(255,255,255,.035)!important;
}
.main-content .card-title,.main-content .stat-val { color:#eff7ff!important; }
.main-content .stat-title,.main-content .muted,.main-content small { color:#91a9c6!important; }
.main-content .btn:not(.btn-primary):not(.btn-danger) {
  background:rgba(110,231,255,.06)!important;
  border-color:rgba(168,213,255,.23)!important;
  color:#cce8ff!important;
}
.main-content .btn-danger,.main-content .badge-danger {
  background:rgba(255,91,110,.12)!important;
  border-color:rgba(255,115,135,.32)!important;
  color:#ffb0bd!important;
}
.main-content .badge-warning { background:rgba(255,91,214,.12)!important;border-color:rgba(255,91,214,.28)!important;color:#ffb6e5!important; }
.main-content .input-field,.main-content input,.main-content select,.main-content textarea {
  background:rgba(3,10,28,.86)!important;border-color:rgba(168,213,255,.22)!important;color:#eaf5ff!important;
}
.main-content input::placeholder,.main-content textarea::placeholder { color:#8298b5!important; }
.main-content table { background:transparent!important;color:#cce0f4!important; }
.main-content th { background:rgba(110,231,255,.06)!important;color:#6ee7ff!important;border-color:rgba(168,213,255,.18)!important; }
.main-content td { background:transparent!important;color:#cce0f4!important;border-color:rgba(168,213,255,.12)!important; }
.main-content tr:hover td { background:rgba(110,231,255,.06)!important; }
.main-content code,.main-content .code-block { background:rgba(3,10,28,.8)!important;color:#c9ddf6!important;border-color:rgba(110,231,255,.2)!important; }
.main-content .chart-container,.main-content canvas { background:transparent!important; }
.main-content .quota-bar { background:rgba(168,213,255,.13)!important; }
.main-content .quota-fill { background:linear-gradient(90deg,#6ee7ff,#8b7cff 58%,#ff5bd6)!important; }
#plans-grid .plan-card:not(.featured) {
  background:linear-gradient(145deg,rgba(13,31,68,.96),rgba(4,10,28,.99))!important;
  border-color:rgba(110,231,255,.2)!important;color:#eaf5ff!important;
  box-shadow:0 18px 46px rgba(0,0,0,.34)!important;
}
#plans-grid .plan-card:not(.featured) .plan-card-name,
#plans-grid .plan-card:not(.featured) .plan-card-quota,
#plans-grid .plan-card:not(.featured) .plan-card-price { color:#eff7ff!important; }
#plans-grid .plan-card:not(.featured) .plan-card-price { color:#6ee7ff!important; }
#plans-grid .plan-card:not(.featured) .plan-card-price span,
#plans-grid .plan-card:not(.featured) .plan-card-billing-note,
#plans-grid .plan-card:not(.featured) .plan-card-quota span,
#plans-grid .plan-card:not(.featured) .plan-card-perks li { color:#a9bdd7!important; }
#plans-grid .plan-card:not(.featured) .plan-card-badge { background:rgba(139,124,255,.16)!important;color:#c8bfff!important; }
#plans-grid .plan-card:not(.featured) .plan-card-divider { background:rgba(110,231,255,.16)!important; }
#tab-plans .subscription-page-header .page-title { color:#f2f8ff!important; }
#tab-plans .subscription-page-header .page-subtitle { color:#9db2ce!important; }
#tab-dashboard table tbody tr,#tab-transaction-history table tbody tr,
#tab-payment-links #links-table tbody tr,#tab-connect-merchants #merchant-connections-list table tbody tr {
  background:linear-gradient(145deg,rgba(13,31,68,.96),rgba(4,10,28,.99))!important;
  border-color:rgba(110,231,255,.2)!important;
  box-shadow:0 10px 28px rgba(0,0,0,.28),inset 0 1px rgba(255,255,255,.025)!important;
}
#tab-dashboard table tbody td::before,#tab-transaction-history table tbody td::before,
#tab-payment-links #links-table tbody td::before,#tab-connect-merchants #merchant-connections-list table tbody td::before {
  color:#91a9c6!important;
}
</style>

<style id="zentro-premium-v3">
/* ZENTRO premium dashboard layer v3 - glass, gradients, locks, fully responsive */
:root{--zp-cyan:#6ee7ff;--zp-vio:#8b7cff;--zp-pink:#ff5bd6;--zp-gold:#f5c04a;--zp-glass:rgba(14,20,50,.62);--zp-line:rgba(160,200,255,.16);--zp-grad:linear-gradient(120deg,#6ee7ff,#8b7cff 55%,#ff5bd6)}
html{-webkit-text-size-adjust:100%}
body{font-family:'Outfit','Plus Jakarta Sans',system-ui,sans-serif;background:#030510;background-image:radial-gradient(60vw 50vh at 85% 5%,rgba(139,124,255,.22),transparent 70%),radial-gradient(50vw 45vh at 0% 60%,rgba(255,91,214,.12),transparent 70%),radial-gradient(55vw 40vh at 60% 100%,rgba(110,231,255,.12),transparent 70%)}
.sidebar{background:linear-gradient(180deg,rgba(9,14,40,.92),rgba(4,7,22,.96))!important;border-right:1px solid var(--zp-line)!important;backdrop-filter:blur(22px);-webkit-backdrop-filter:blur(22px)}
.sidebar-title{background:var(--zp-grad);-webkit-background-clip:text;background-clip:text;color:transparent!important;font-weight:800;letter-spacing:.04em}
.nav-section-title{letter-spacing:.18em;font-size:.68rem;opacity:.7}
.nav-link{position:relative;border-radius:14px!important;transition:transform .2s,background .2s,box-shadow .2s;cursor:pointer}
.nav-link:hover{transform:translateX(3px);background:rgba(139,124,255,.14)!important}
.nav-link.active{background:linear-gradient(120deg,rgba(110,231,255,.2),rgba(139,124,255,.28))!important;color:#fff!important;box-shadow:inset 0 0 0 1px rgba(139,124,255,.45),0 10px 30px rgba(80,70,220,.25)!important}
.nav-link .lock-chip{margin-left:auto;font-size:.7rem;padding:2px 8px;border-radius:999px;background:rgba(245,192,74,.14);color:var(--zp-gold);border:1px solid rgba(245,192,74,.35);display:none;white-space:nowrap}
body.zp-locked .nav-link[data-zp-lock] .lock-chip{display:inline-block}
body.zp-locked .nav-link[data-zp-lock]{opacity:.78}
.card,.stat-card,.plan-card{background:var(--zp-glass)!important;border:1px solid var(--zp-line)!important;border-radius:22px!important;backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);box-shadow:0 18px 50px rgba(0,0,0,.35)!important;transition:transform .25s,box-shadow .25s,border-color .25s}
.stat-card:hover,.plan-card:hover{transform:translateY(-4px);border-color:rgba(139,124,255,.5)!important;box-shadow:0 24px 60px rgba(70,60,200,.3)!important}
.stat-card.primary,.plan-card.featured{background:linear-gradient(145deg,rgba(110,231,255,.14),rgba(139,124,255,.2) 55%,rgba(255,91,214,.14))!important;border-color:rgba(139,124,255,.5)!important}
.page-title{font-weight:800;letter-spacing:-.01em}
.page-subtitle{color:#9aa6c7}
.btn-primary,.plan-select-button,.zp-btn{background:var(--zp-grad)!important;color:#05071a!important;border:0!important;font-weight:800!important;border-radius:14px!important;box-shadow:0 12px 30px rgba(110,100,255,.4)!important;transition:transform .2s,filter .2s}
.btn-primary:hover,.plan-select-button:hover,.zp-btn:hover{transform:translateY(-2px);filter:brightness(1.08)}
.plan-select-button[disabled]{opacity:.55;filter:grayscale(.4);box-shadow:none!important;transform:none}
.btn-outline{border-radius:14px!important;border:1px solid var(--zp-line)!important}
.input-field,input,select,textarea{border-radius:12px!important}
.input-field:focus,input:focus,select:focus,textarea:focus{outline:none;border-color:var(--zp-cyan)!important;box-shadow:0 0 0 3px rgba(110,231,255,.18)!important}
table{border-collapse:separate;border-spacing:0 6px}
.table-wrap,.table-responsive,.card>div[style*="overflow"]{-webkit-overflow-scrolling:touch}
/* subscription banner for locked users */
#zp-lock-banner{display:none;margin:0 0 20px;padding:18px 20px;border-radius:20px;border:1px solid rgba(245,192,74,.4);background:linear-gradient(120deg,rgba(245,192,74,.14),rgba(139,124,255,.16));align-items:center;gap:16px;flex-wrap:wrap;justify-content:space-between}
body.zp-locked #zp-lock-banner{display:flex}
#zp-lock-banner b{font-size:1.02rem}#zp-lock-banner span{display:block;color:#c3cada;font-size:.85rem;margin-top:3px}
/* locked overlay modal */
#zp-modal{position:fixed;inset:0;z-index:99990;display:none;align-items:center;justify-content:center;padding:18px;background:rgba(2,4,14,.72);backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px)}
#zp-modal.show{display:flex;animation:zpFade .25s ease}
.zp-box{width:min(440px,100%);text-align:center;padding:30px 24px;border-radius:26px;background:linear-gradient(160deg,#10163a,#070a22);border:1px solid rgba(139,124,255,.5);box-shadow:0 30px 80px rgba(0,0,0,.6),0 0 60px rgba(110,100,255,.25);animation:zpPop .35s cubic-bezier(.2,1.2,.4,1)}
.zp-ico{width:74px;height:74px;margin:0 auto 14px;border-radius:50%;display:grid;place-items:center;font-size:2rem;background:var(--zp-grad);box-shadow:0 0 40px rgba(139,124,255,.55)}
.zp-box h3{font-size:1.35rem;font-weight:800;margin-bottom:8px}.zp-box p{color:#aab4d4;font-size:.92rem;line-height:1.6;margin-bottom:20px}
.zp-actions{display:flex;gap:10px;justify-content:center;flex-wrap:wrap}
.zp-actions button{padding:13px 22px;border-radius:14px;font:800 .92rem 'Outfit',sans-serif;cursor:pointer;min-height:46px}
.zp-actions .zp-ghost{background:transparent;border:1px solid var(--zp-line);color:#c8d3f5}
@keyframes zpFade{from{opacity:0}to{opacity:1}}@keyframes zpPop{from{opacity:0;transform:scale(.85) translateY(20px)}to{opacity:1;transform:none}}
/* top-up packs */
.zp-topups{margin-top:26px}
.zp-sec-title{font-size:1.15rem;font-weight:800;margin-bottom:4px}.zp-sec-sub{color:#9aa6c7;font-size:.85rem;margin-bottom:16px}
.zp-topup-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
.zp-topup{padding:22px;border-radius:22px;border:1px solid var(--zp-line);background:var(--zp-glass);position:relative;overflow:hidden}
.zp-topup.best{border-color:rgba(245,192,74,.55);background:linear-gradient(145deg,rgba(245,192,74,.12),rgba(139,124,255,.16))}
.zp-topup .tag{position:absolute;top:14px;right:14px;font-size:.66rem;font-weight:800;letter-spacing:.1em;padding:4px 10px;border-radius:999px;background:var(--zp-gold);color:#241a00}
.zp-topup .n{font-size:2.3rem;font-weight:800;line-height:1}.zp-topup .n small{font-size:.9rem;color:#9aa6c7;font-weight:600;margin-left:6px}
.zp-topup .pr{font-size:1.15rem;font-weight:800;margin:8px 0 4px;background:var(--zp-grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.zp-topup .per{color:#8f9bbf;font-size:.78rem;margin-bottom:16px}
.zp-topup button{width:100%;padding:13px;cursor:pointer;font-family:inherit;font-size:.92rem}
.zp-topup button[disabled]{cursor:not-allowed}
.zp-note{margin-top:12px;font-size:.78rem;color:#8f9bbf}
/* ---------- responsive: laptop / tablet / mobile ---------- */
.main-content{max-width:100%}
img,svg,canvas{max-width:100%}
@media(max-width:1100px) and (min-width:769px){.sidebar{width:230px!important}.main-content{margin-left:230px!important;padding:24px!important}.grid-3{grid-template-columns:repeat(2,minmax(0,1fr))!important}}
@media(max-width:768px){
 .grid-3,.grid-2,.zp-topup-grid{grid-template-columns:1fr!important}
 .main-content{padding:84px 14px 28px!important}
 .page-title{font-size:1.45rem!important}
 .card,.stat-card,.plan-card{border-radius:18px!important}
 .btn,.btn-primary,.btn-outline,.input-field{min-height:46px}
 .page-header{flex-direction:column;align-items:flex-start!important;gap:12px}
 #zp-lock-banner .zp-btn{width:100%;padding:13px}
}
@media(max-width:420px){.zp-topup .n{font-size:2rem}.zp-box{padding:24px 18px}}
@media(prefers-reduced-motion:reduce){*{animation-duration:.01ms!important;transition-duration:.01ms!important}}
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

.zsv-bar{position:relative;display:flex;align-items:center;gap:14px;width:100%;margin:0 0 18px;padding:10px 16px 10px 10px;border-radius:20px;border:1px solid var(--zp-line,rgba(160,200,255,.16));background:linear-gradient(110deg,rgba(110,231,255,.10),rgba(139,124,255,.16) 55%,rgba(255,91,214,.10)),rgba(14,20,50,.7);color:#fff;text-align:left;font-family:inherit;cursor:pointer;overflow:hidden;transition:transform .25s,border-color .25s,box-shadow .25s}
.zsv-bar:hover{transform:translateY(-2px);border-color:rgba(139,124,255,.6);box-shadow:0 14px 40px rgba(80,70,230,.35)}
.zsv-bar:before{content:'';position:absolute;top:0;bottom:0;left:0;width:35%;background:linear-gradient(100deg,transparent,rgba(255,255,255,.12),transparent);transform:translateX(-140%) skewX(-18deg);animation:zsvsheen 6s 2s ease-in-out infinite;pointer-events:none}
@keyframes zsvsheen{0%,55%{transform:translateX(-140%) skewX(-18deg)}100%{transform:translateX(480%) skewX(-18deg)}}
.zsv-th{position:relative;flex:none;width:112px;aspect-ratio:16/9;border-radius:12px;overflow:hidden;background:radial-gradient(circle at 30% 20%,#2a2f8a,#070b27 75%)}
.zsv-th img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.zsv-th:after{content:'';position:absolute;inset:0;background:rgba(3,5,16,.35)}
.zsv-pl{position:absolute;left:50%;top:50%;z-index:2;width:34px;height:34px;margin:-17px 0 0 -17px;border-radius:50%;display:grid;place-items:center;background:linear-gradient(120deg,#6ee7ff,#8b7cff 55%,#ff5bd6);box-shadow:0 6px 20px rgba(110,100,255,.6)}
.zsv-pl:before{content:'';margin-left:3px;border-left:11px solid #05071a;border-top:7px solid transparent;border-bottom:7px solid transparent}
.zsv-tx{flex:1;min-width:0}
.zsv-tx b{display:block;font-size:1rem;font-weight:700;line-height:1.25}
.zsv-tx span{display:block;font-size:.82rem;color:#aab4d6;line-height:1.35;margin-top:2px}
.zsv-go{flex:none;padding:8px 16px;border-radius:999px;font-size:.84rem;font-weight:700;color:#05071a;background:linear-gradient(120deg,#6ee7ff,#8b7cff 55%,#ff5bd6)}
@media(max-width:560px){.zsv-bar{gap:11px;padding:8px 12px 8px 8px;border-radius:18px}.zsv-th{width:84px}.zsv-go{display:none}.zsv-tx b{font-size:.92rem}.zsv-tx span{font-size:.76rem}}
@media(prefers-reduced-motion:reduce){.zsv-bar:before{animation:none}}
</style>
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

    <!-- MOBILE HEADER -->
    <div class="mobile-header">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div class="sidebar-logo" style="width: 32px; height: 32px; animation: none;"><img class="zentro-site-logo" src="/zentro-logo-2026.png?v=20261017" alt="ZENTRO PAY GATEWAY logo"></div>
            <div style="font-weight: 800; font-size: 1.1rem; color: var(--white);">ZENTRO PAY GATEWAY</div>
        </div>
        <button class="mobile-menu-btn" onclick="toggleSidebar()">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
        </button>
    </div>
    
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- SIDEBAR -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo"><img class="zentro-site-logo" src="/zentro-logo-2026.png?v=20261017" alt="ZENTRO PAY GATEWAY logo"></div>
            <div>
                <div class="sidebar-title">ZENTRO PAY GATEWAY</div>
            </div>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Main Menu</div>
            <a class="nav-link active" onclick="switchTab('dashboard')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9"></rect><rect x="14" y="3" width="7" height="5"></rect><rect x="14" y="12" width="7" height="9"></rect><rect x="3" y="16" width="7" height="5"></rect></svg>
                Dashboard
            </a>
            <a class="nav-link" onclick="switchTab('payment-links')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>
                Payment Links
            </a>
            <a class="nav-link" onclick="switchTab('transaction-history')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h10"></path><circle cx="18" cy="18" r="3"></circle></svg>
                Transaction History
            </a>
            <a class="nav-link" onclick="switchTab('plans')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 10a4 4 0 0 1 4-4h12a4 4 0 0 1 4 4v8a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4v-8zm8 6a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm7-3a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"></path></svg>
                Subscription Plans
            </a>
            <a class="nav-link" onclick="switchTab('api-keys')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"></path></svg>
                API Keys
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Settings & More</div>
            <a class="nav-link" onclick="switchTab('integrations')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3v3a2 2 0 0 1-2 2H3m18 0h-3a2 2 0 0 1-2-2V3m0 18v-3a2 2 0 0 1 2-2h3M3 16h3a2 2 0 0 1 2 2v3"></path></svg>
                Integrations
            </a>
            <a class="nav-link" onclick="switchTab('connect-merchants')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 12h8m-4-4v8"></path><circle cx="12" cy="12" r="9"></circle></svg>
                Connect Merchants
            </a>
            <a class="nav-link" onclick="switchTab('profile')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                Profile Setup
            </a>
            <a class="nav-link" onclick="switchTab('docs')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                Documentation
            </a>
        </div>

        <div class="sidebar-footer">
            <div class="user-profile">
                <img src="" id="sidebar-avatar" class="user-avatar" alt="Avatar">
                <div>
                    <div class="user-name" id="sidebar-name">Loading...</div>
                    <div class="user-email" id="sidebar-email">...</div>
                </div>
            </div>
            <button class="logout-btn" onclick="logout()">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                Sign Out
            </button>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        
        <!-- DASHBOARD TAB -->
        <div id="tab-dashboard" class="tab-content active">
            <div class="page-header">
                <div class="page-title">Welcome back, <span id="welcome-name" style="color:var(--yellow); margin-left: 5px;">User</span> <span style="font-size: 1.5rem; animation: float 2s infinite;">👋</span></div>
                <div class="page-subtitle">Here is your real-time ZENTRO payment activity overview.</div>
            </div>

            <button class="zsv-bar" type="button" data-zsv-open aria-label="Play setup video">
                <span class="zsv-th"><img src="https://i.ytimg.com/vi/l1m_3R_Cw6U/hqdefault.jpg" alt="" loading="lazy" decoding="async" onerror="this.remove()"><span class="zsv-pl"></span></span>
                <span class="zsv-tx"><b>Setup video</b><span>Watch how to connect your gateway in a few minutes</span></span>
                <span class="zsv-go">Watch</span>
            </button>

            <div class="grid-3">
                <div class="stat-card" style="animation-delay: 0.1s;">
                    <div class="stat-title">Total Requests <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--white)" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg></div>
                    <div class="stat-val" id="dash-requests">0</div>
                </div>
                <div class="stat-card" style="animation-delay: 0.2s;">
                    <div class="stat-title">Successful TXNs <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#34d399" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg></div>
                    <div class="stat-val" id="dash-success">0</div>
                </div>
                <div class="stat-card primary" style="animation-delay: 0.3s;">
                    <div class="stat-title">Total Revenue <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--yellow)" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg></div>
                    <div class="stat-val" id="dash-revenue">₹0.00</div>
                </div>
                <div class="stat-card primary" style="animation-delay: 0.35s; cursor: pointer;" onclick="switchTab('plans')">
                    <div class="stat-header">
                        <div class="stat-title">Monthly Successful TXNs</div>
                        <div class="stat-icon" style="color:var(--yellow); background:rgba(245, 166, 35, 0.15)">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 10a4 4 0 0 1 4-4h12a4 4 0 0 1 4 4v8a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4v-8zm8 6a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm7-3a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"></path></svg>
                        </div>
                    </div>
                    <div class="stat-value" id="dashboard-quota" style="color:var(--yellow)">0 TXNs</div>
                    <div class="stat-desc" style="display:flex; justify-content:space-between; align-items:center;">
                        <span id="dashboard-quota-caption">Successful payments remaining</span>
                        <span style="font-size:0.75rem; color:var(--yellow); font-weight:bold;">Buy Plan →</span>
                    </div>
                </div>
            </div>

            <div class="card" style="animation-delay: 0.4s;">
                <div class="card-header">
                    <div class="card-title">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                        Revenue Activity
                    </div>
                    <div class="badge badge-warning">Last 7 Days</div>
                </div>
                <div class="chart-container">
                    <canvas id="activityChart"></canvas>
                </div>
            </div>

            <!-- Recent Transactions Table -->
            <div class="card" style="animation-delay: 0.5s; padding: 0; overflow: hidden;">
                <div class="card-header" style="padding: 24px; margin-bottom: 0;">
                    <div>
                        <div class="card-title">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg> 
                            Recent Transactions
                        </div>
                        <div style="font-size: 0.9rem; color: var(--muted); margin-top: 5px;">Your last 10 orders</div>
                    </div>
                    <button class="btn btn-outline" style="padding: 8px 16px; font-size: 0.85rem;" onclick="switchTab('payment-links')">→ View All</button>
                </div>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date & Time</th>
                                <th>UTR</th>
                            </tr>
                        </thead>
                        <tbody id="recent-transactions-tbody">
                            <tr><td colspan="5" style="text-align: center; color: var(--muted); padding: 30px;">Loading transactions...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TRANSACTION HISTORY TAB -->
        <div id="tab-transaction-history" class="tab-content">
            <div class="page-header"><div class="page-title">Transaction History</div><div class="page-subtitle">See exactly whether each payment was verified by email or an external merchant SMS webhook.</div></div>
            <div class="grid-3" style="margin-bottom:20px;">
                <div class="stat-card"><div class="stat-title">All Transactions</div><div class="stat-val" id="history-total">0</div></div>
                <div class="stat-card"><div class="stat-title">Email Verified</div><div class="stat-val" id="history-fampay" style="color:#a78bfa">0</div></div>
                <div class="stat-card"><div class="stat-title">SMS Verified</div><div class="stat-val" id="history-sms" style="color:#34d399">0</div></div>
            </div>
            <div class="card" style="padding:0;overflow:hidden;">
                <div class="card-header" style="padding:24px;margin-bottom:0;flex-wrap:wrap;gap:12px;"><div><div class="card-title">Source-separated payment records</div><div style="font-size:.86rem;color:var(--muted);margin-top:5px;">A green SMS badge means the webhook matched amount and UTR; an Email badge means email verification.</div></div><div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;"><div style="display:flex;gap:6px;align-items:center;"><input id="history-order-search" class="input-field" type="search" placeholder="Search Order ID..." aria-label="Search Order ID" oninput="setHistorySearch(this.value)" style="width:220px;height:42px;padding:0 12px;font-family:'Space Mono',monospace;font-size:.78rem;"><button class="btn btn-outline" type="button" onclick="clearHistorySearch()" style="height:42px;padding:0 12px;">Clear</button></div><button class="btn btn-primary" id="history-filter-all" onclick="setHistoryFilter('all')">All</button><button class="btn btn-outline" id="history-filter-fampay" onclick="setHistoryFilter('fampay')">Email</button><button class="btn btn-outline" id="history-filter-sms" onclick="setHistoryFilter('sms')">SMS Webhook</button></div></div>
                <div style="overflow-x:auto;"><table><thead><tr><th>Order ID</th><th>Amount</th><th>Status</th><th>Verification Source</th><th>UPI / Merchant</th><th>UTR / RRN</th><th>Payment Date &amp; Time</th></tr></thead><tbody id="history-tbody"><tr><td colspan="7" style="text-align:center;color:var(--muted);padding:30px;">Loading transaction history...</td></tr></tbody></table></div>
            </div>
        </div>

        <!-- PAYMENT LINKS TAB -->
        <div id="tab-payment-links" class="tab-content">
            <div class="page-header">
                <div class="page-title">Payment Links</div>
                <div class="page-subtitle">Create smart, shareable checkout URLs for your customers.</div>
            </div>

            <!-- Generate Payment Link -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--yellow)" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>
                        Generate Payment Link
                    </div>
                </div>
                <p style="font-size:0.95rem; color:var(--muted); margin-bottom: 25px;">Create a custom checkout link to send to your customers manually.</p>
                <div class="pl-create-form" style="display: grid; align-items: center;">
                    <div style="flex: 1.4; min-width: 190px;"><select id="pl-merchant" class="input-field"><option value="">Select connected UPI</option></select></div>
                    <div style="flex: 1; min-width: 150px;">
                        <input type="number" id="pl-amount" class="input-field" placeholder="Amount (₹)" min="1" step="0.01">
                    </div>
                    <div style="flex: 2; min-width: 200px;">
                        <input type="text" id="pl-slug" class="input-field" placeholder="Custom URL Slug (optional)">
                    </div>
                    <div style="flex: 1; min-width: 150px;">
                        <select id="pl-expiry" class="input-field" style="appearance: none; -webkit-appearance: none; background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%2216%22%20height%3D%2216%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22%23a0a0a0%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpolyline%20points%3D%226%209%2012%2015%2018%209%22%3E%3C%2Fpolyline%3E%3C%2Fsvg%3E'); background-repeat: no-repeat; background-position: right 15px center;">
                            <option value="1_min" style="background:#141414;">1 Min</option>
                            <option value="5_mins" style="background:#141414;">5 Mins</option>
                            <option value="30_mins" style="background:#141414;">30 Mins</option>
                            <option value="1_hour" style="background:#141414;">1 Hour</option>
                            <option value="2_hours" style="background:#141414;">2 Hours</option>
                            <option value="1_day" style="background:#141414;" selected>1 Day</option>
                            <option value="3_days" style="background:#141414;">3 Days</option>
                        </select>
                    </div>
                    <button class="btn btn-primary" onclick="createPaymentLink()" id="btn-create-pl" style="white-space: nowrap; height: 50px;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg> Generate
                    </button>
                </div>
            </div>

            <!-- Active Links Table -->
            <div class="card" style="padding: 0; overflow: hidden;">
                <div class="card-header" style="padding: 24px; margin-bottom: 0;">
                    <div>
                        <div class="card-title">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"></line><line x1="8" y1="12" x2="21" y2="12"></line><line x1="8" y1="18" x2="21" y2="18"></line><line x1="3" y1="6" x2="3.01" y2="6"></line><line x1="3" y1="12" x2="3.01" y2="12"></line><line x1="3" y1="18" x2="3.01" y2="18"></line></svg>
                            My Payment Links
                        </div>
                        <div style="font-size: 0.9rem; color: var(--muted); margin-top: 5px;">Manage your active and expired payment links.</div>
                    </div>
                </div>
                
                <div style="overflow-x: auto;">
                    <table id="links-table">
                        <thead>
                            <tr>
                                <th>Link (Slug)</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Created On</th>
                                <th style="text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td colspan="5" style="text-align: center; color: var(--muted); padding: 40px;"><span class="loader"></span></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- WALLET & FEES TAB -->
        <div id="tab-plans" class="tab-content">
            <div class="page-header subscription-page-header">
                <div>
                    <div class="subscription-eyebrow"><i></i> ZENTRO SUBSCRIPTIONS</div>
                    <div class="page-title">Monthly plans</div>
                    <div class="page-subtitle">Pick the transaction capacity that fits your business. Your plan starts only after payment is verified.</div>
                </div>
                <div class="subscription-billing-pill"><span class="subscription-billing-icon">↻</span><span><strong>Manual monthly renewal</strong><small>No auto-debit or surprise charge</small></span></div>
            </div>

            <div class="card subscription-overview">
                <div class="subscription-overview-top">
                    <div>
                        <div class="subscription-section-kicker">YOUR SUBSCRIPTION</div>
                        <div id="subscription-plan" style="font-size:1.35rem;font-weight:850;margin-top:7px;">No active plan</div>
                        <div id="subscription-state-copy" style="font-size:0.82rem;margin-top:5px;">Choose a monthly plan to enable new payment orders.</div>
                    </div>
                    <div class="subscription-usage-block" style="text-align:right;">
                        <div class="subscription-status-pill"><i></i> Usage tracked live</div>
                        <div class="subscription-usage-label" style="font-weight:800;text-transform:uppercase;margin-top:13px;">Successful this month</div>
                        <div id="subscription-used" style="font-size:1.35rem;font-weight:850;margin-top:5px;">0 / 0</div>
                    </div>
                </div>
                <div class="subscription-progress-track"><div id="subscription-progress"></div></div>
                <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-top:11px;">
                    <div style="font-size:0.8rem;color:#c3cada;"><span id="quota-remaining" style="font-weight:800;">0</span> successful transactions remaining</div>
                    <div id="subscription-expiry" style="font-size:0.8rem;">No subscription period</div>
                </div>
                <div id="quota-low-warning" style="display:none; font-size:0.8rem; color:#f87171; margin-top:12px; font-weight:600;">Low quota — only a few successful transactions remain.</div>
            </div>

            <div class="grid-3" id="plans-grid">
                <!-- Plans will be loaded here via JS -->
                <div style="color:var(--muted); padding:20px;">Loading plans...</div>
            </div>
            <div class="zp-topups" id="zp-topups">
                <div class="zp-sec-title">⚡ Buy Transactions</div>
                <div class="zp-sec-sub">Plan ke transactions khatam ho gaye? Extra pack lo — exact utne hi transactions turant add ho jayenge.</div>
                <div class="zp-topup-grid" id="zp-topup-grid"></div>
                <div class="zp-note">Extra transactions sirf active monthly plan par add hote hain. Payment verify hote hi count badh jata hai.</div>
            </div>
            <div class="card subscription-how">
                <div class="subscription-how-title">How plan activation works</div>
                <div class="subscription-how-subtitle">A transparent, verified flow from checkout to your monthly quota.</div>
                <div class="subscription-flow-steps">
                    <div class="subscription-flow-step"><span class="subscription-flow-no">STEP 01</span><strong>Choose a plan</strong><p>The checkout shows the selected plan and exact price.</p></div>
                    <div class="subscription-flow-step"><span class="subscription-flow-no">STEP 02</span><strong>Scan and pay</strong><p>Pay the displayed amount using your UPI app.</p></div>
                    <div class="subscription-flow-step"><span class="subscription-flow-no">STEP 03</span><strong>Payment verified</strong><p>The paired SMS receiver reports the bank credit for matching.</p></div>
                    <div class="subscription-flow-step"><span class="subscription-flow-no">STEP 04</span><strong>Plan goes live</strong><p>Once verified, your one-month term and quota activate.</p></div>
                </div>
                <div class="subscription-flow-note">Only verified successful payments use quota. Renewal is manual; no automatic debit is made.</div>
            </div>
            <div class="card subscription-qr-panel" id="plan-payment-preview" style="display:none;margin-top:22px;text-align:center;">
                <div style="font-size:1.05rem;font-weight:800;" id="plan-payment-preview-title">Plan payment</div>
                <div class="subscription-qr-placeholder" style="width:176px;height:176px;margin:18px auto;border-radius:16px;display:grid;place-items:center;font-weight:800;letter-spacing:.08em;">QR SETUP<br>PENDING</div>
                <div class="subscription-qr-copy" style="font-size:.84rem;max-width:560px;margin:0 auto;line-height:1.6;">Demo preview only. In the live checkout, the plan-specific UPI QR appears after the admin payment UPI and SMS verification receiver are configured. This preview will not initiate a payment.</div>
            </div>
        </div>

        <!-- API KEYS TAB -->
        <div id="tab-api-keys" class="tab-content">
            <div class="page-header">
                <div class="page-title">Developer API</div>
                <div class="page-subtitle">Your secret keys for system-to-system authentication.</div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--yellow)" stroke-width="2"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"></path></svg>
                        Authentication Key
                    </div>
                </div>
                
                <div id="api-key-view" style="display:none;">
                    <div class="input-group">
                        <input type="text" id="api-key-display" class="input-field" style="font-family:'Space Mono', monospace; font-size: 1rem; color:var(--yellow); font-weight: bold;" readonly>
                        <button class="btn btn-outline" onclick="copyToClipboard('api-key-display')">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg> Copy
                        </button>
                        <button class="btn btn-danger" onclick="deleteKey()">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg> Revoke
                        </button>
                    </div>
                    <div style="font-size: 0.85rem; color: var(--muted); margin-top: 15px; display:flex; align-items:center; gap: 10px;">
                        Status: <span class="badge badge-success">Active API</span> 
                        <span style="opacity:0.5;">|</span>
                        Valid until: <span id="api-expiry" style="color:var(--white);"></span>
                    </div>
                </div>
                
                <div id="no-key-view" style="text-align: center; padding: 30px 0;">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--danger)" stroke-width="1.5" style="margin-bottom:15px;"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                    <p style="color: var(--white); font-size: 1.1rem; font-weight: 600; margin-bottom: 20px;">No API Key Found</p>
                    <p style="color: var(--muted); font-size: 0.95rem; margin-bottom: 25px;">Generate a ZENTRO API key and connect at least one PhonePe, GPay, Paytm, or bank SMS merchant.</p>
                    <button class="btn btn-primary" onclick="switchTab('integrations')">Setup Integration Now</button>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                        Implementation Snippets
                    </div>
                </div>
                
                <div class="code-block">
                    <div class="code-label">cURL — BASH</div>
                    <div class="code-content">
curl -X GET "https://YOUR-ZENTRO-DOMAIN/api/qr?api_key=<span id="curl-key" style="color:var(--yellow);">YOUR_KEY</span>&upi=merchant@upi&amount=100"
                    </div>
                </div>
                
                <div class="code-block">
                    <div class="code-label">PHP — FILE_GET_CONTENTS</div>
                    <div class="code-content">
&lt;?php
$api_key = "<span id="php-key" style="color:var(--yellow);">YOUR_KEY</span>";
$url = "https://YOUR-ZENTRO-DOMAIN/api/qr?api_key=" . $api_key . "&upi=merchant@upi&amount=10";
$response = file_get_contents($url);
echo $response;
?&gt;
                    </div>
                </div>
            </div>
        </div>

        <!-- INTEGRATIONS TAB -->
        <div id="tab-integrations" class="tab-content">
            <div class="page-header">
                <div class="page-title">ZENTRO API Integration</div>
                <div class="page-subtitle">Generate one provider-neutral API key for PhonePe, GPay, Paytm, and bank SMS connections.</div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--yellow)" stroke-width="2"><path d="M12 2l8 4v6c0 5-3.4 9.4-8 10-4.6-.6-8-5-8-10V6l8-4z"></path><path d="M9 12l2 2 4-4"></path></svg>
                        Unified ZENTRO API Key
                    </div>
                    <span class="badge badge-danger" id="integration-status">Disconnected</span>
                </div>
                <div style="max-width: 550px;">
                    <p style="color:var(--muted);line-height:1.6;margin-bottom:18px;">This single key works with your active PhonePe, GPay, Paytm, and bank SMS merchant connections. Turn providers on or off from Connect Merchants.</p>
                    <div class="form-group">
                        <label class="form-label">Default connected UPI ID <span style="color:var(--muted);font-weight:400;">(optional)</span></label>
                        <input type="text" id="merchant-upi" class="input-field" placeholder="merchant@upi">
                        <div style="font-size: 0.8rem; color: var(--muted); margin-top: 8px;">Use a connected UPI ID for direct QR generation. You can also pass the UPI ID per order.</div>
                    </div>
                    <button class="btn btn-primary" style="width: 100%; padding: 15px;" onclick="generateKey()" id="btn-connect">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg> Generate ZENTRO Key
                    </button>
                </div>
            </div>
        </div>

        <!-- CONNECT MERCHANTS TAB -->
        <div id="tab-connect-merchants" class="tab-content">
            <div class="page-header">
                <div class="page-title">Connect Merchants</div>
                <div class="page-subtitle">Add a PhonePe, GPay, Paytm, or bank-receiving merchant to the receiver layer.</div>
            </div>
            <div class="card" style="background:linear-gradient(135deg,rgba(8,53,42,.96),rgba(18,35,35,.96));border-color:rgba(52,211,153,.25);">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;"><div><div class="eyebrow" style="color:#a3e635;">ROUTING & CONTROLS</div><div style="font-size:1.65rem;font-weight:900;margin-top:6px;">Gateway Settings</div><div style="color:var(--muted);margin-top:6px;">Manage connected payment gateways and routing behavior.</div></div><label style="display:flex;align-items:center;gap:10px;font-weight:800;color:var(--white);">Smart Routing <input id="smart-routing-toggle" type="checkbox" checked style="width:42px;height:22px;accent-color:#38bdf8;" onchange="toggleSmartRouting(this.checked)"></label></div>
            </div>
            <div class="card">
                <div class="card-header"><div class="card-title"><span style="color:var(--yellow);">＋</span> Add New Merchant</div><span class="badge badge-warning">Manual Connect</span></div>
                <div class="merchant-form-grid merchant-form-grid-primary">
                    <div class="form-group"><label class="form-label">Platform / Gateway</label><select id="merchant-provider" class="input-field"><option value="phonepe">PhonePe</option><option value="gpay">Google Pay</option><option value="paytm">Paytm</option><option value="bank">Bank Alert</option></select></div>
                    <div class="form-group"><label class="form-label">Registered Mobile Number</label><input id="merchant-mobile" class="input-field" placeholder="10-digit mobile number"></div>
                    <div><button class="btn btn-primary" style="width:100%;padding:14px;" onclick="connectMerchant()" id="btn-connect-merchant">Save merchant profile</button></div>
                </div>
                <div class="merchant-form-grid merchant-form-grid-secondary">
                    <div class="form-group"><label class="form-label">Merchant / Gateway Profile</label><input id="merchant-name" class="input-field" placeholder="PhonePe Main Account"></div>
                    <div class="form-group"><label class="form-label">UPI Identity</label><input id="merchant-connection-upi" class="input-field" placeholder="merchant@upi"></div>
                    <div class="form-group"><label class="form-label">Sender ID / SMS Filter</label><input id="merchant-sender" class="input-field" placeholder="*-stable-ending"><div style="font-size:.76rem;color:var(--muted);margin-top:5px;">Use the exact sender, or <code>*-suffix</code> if only its prefix rotates (example: <code>*-INDUSB-S</code>).</div></div>
                </div>
                <div class="form-group merchant-webhook-group" style="margin-top:14px;"><label class="form-label" for="merchant-webhook">Webhook endpoint · used by the manual app setup</label><div class="input-group merchant-webhook-row"><textarea id="merchant-webhook" class="input-field merchant-webhook-input" rows="2" readonly>https://zero-x-fam-api.vuna.in/receiver/webhook</textarea><button class="btn btn-primary" type="button" title="Copy full webhook URL" onclick="copyMerchantWebhook()">Copy full URL</button></div></div>
                <div id="merchant-connection-result" style="display:none;margin-top:18px;padding:16px;border-radius:12px;background:rgba(52,211,153,.1);border:1px solid rgba(52,211,153,.25);color:#34d399;"></div>
            </div>
            <div class="card"><div class="card-header"><div class="card-title"><span style="color:#34d399;">✓</span> Connected Accounts</div><span class="badge badge-success" id="merchant-connection-status">0 Profiles Active</span></div><div id="merchant-connections-list" style="overflow-x:auto;"></div></div>
            <div class="card" style="background:linear-gradient(135deg,rgba(88,28,135,.30),rgba(8,53,72,.42));border-color:rgba(0,217,255,.28);">
                <div class="card-header"><div class="card-title"><span style="color:#00d9ff;">✦</span> ZENTRO Pay Connect</div><span class="badge badge-success">AI HANDOFF</span></div>
                <p style="color:var(--muted);line-height:1.65;max-width:760px;">Select a connected merchant and generate one complete, ready-to-copy prompt for another AI. It includes the correct gateway domain, QR endpoint, verification flow, webhook explanation, merchant profile and secure environment-variable instructions.</p>
                <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin-top:16px;"><select id="zentro-prompt-merchant" class="input-field" style="max-width:420px;"><option value="">Select connected merchant</option></select><button class="btn btn-primary" onclick="generateZentroAiPrompt()">Generate AI Integration Prompt</button></div>
                <div id="zentro-prompt-result" style="display:none;margin-top:18px;"><div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:8px;"><b style="color:#9defff;">Prompt ready — send this to your website AI</b><div><button class="btn btn-outline" style="padding:8px 12px;" onclick="copyZentroAiPrompt()">Copy prompt</button><button class="btn btn-outline" style="padding:8px 12px;margin-left:7px;" onclick="downloadZentroAiPrompt()">Download .txt</button></div></div><textarea id="zentro-ai-prompt" class="input-field" style="width:100%;min-height:360px;resize:vertical;font-family:'Space Mono',monospace;font-size:.78rem;line-height:1.55;color:#d7c5ff;" readonly></textarea><div style="color:var(--muted);font-size:.75rem;margin-top:8px;">Security note: API key, private device token and database secrets are intentionally not included. Add the API key to the target website's server environment variables.</div></div>
            </div>
            <div class="card sms-install-card"><div class="card-header"><div class="card-title"><span style="color:#c4b5fd;">▣</span> Install SMS Receiver App</div><span class="badge sms-version-badge">ANDROID · v1.2.0 · PREMIUM</span></div><p class="sms-lead">Registered merchant ke Android phone par app install karo. Merchant profile save karne ke baad manual device key banao aur app mein enter karo.</p><div class="sms-download-row"><a class="btn sms-download sms-install-cta" href="/zentro-sms-receiver.apk" download="zentro-sms-receiver-v1.2.0.apk" type="application/vnd.android.package-archive" aria-label="Download ZENTRO SMS Receiver Android APK"><span aria-hidden="true">⇩</span> Download &amp; Install APK</a><div class="sms-note"><b>Android install:</b> tap to download, open the downloaded APK and confirm Install. If prompted, allow your browser to install unknown apps. After installation, Android shows an <b>Open</b> button. Website security does not allow silent installation.</div></div><div class="sms-steps"><div class="sms-step"><span class="sms-step-no">01</span><b>Gateway profile</b><p>Provider, UPI ID, registered mobile aur sender filter save karo. Prefix rotate hota ho to <code>*-suffix</code> use karo.</p></div><div class="sms-step"><span class="sms-step-no">02</span><b>Create device key</b><p>Connected Accounts mein <b>Manual setup</b> dabao. Private key copy karke safe rakho.</p></div><div class="sms-step"><span class="sms-step-no">03</span><b>Enter details</b><p>App mein <b>Connect Gateway Manually</b> dabakar sender filter aur device key paste karo. Webhook aur payment filter app khud set karega.</p></div><div class="sms-step"><span class="sms-step-no">04</span><b>Allow & review</b><p>SMS permission allow karo, saved rule verify karo, phir forwarding check karo. Autostart enable aur battery restriction remove karo.</p></div></div><div class="sms-config"><div class="sms-config-title">App mein yeh values use karo</div><div class="sms-config-row"><span>Webhook URL</span><code id="sms-webhook-value">https://zero-x-fam-api.vuna.in/receiver/webhook</code><button class="btn btn-primary" title="Copy full webhook URL" onclick="copySmsValue('https://zero-x-fam-api.vuna.in/receiver/webhook')">Copy full URL</button></div><div class="sms-config-row"><span>Sender filter</span><code id="sms-sender-value">Exact sender or *-stable-suffix</code><button class="btn btn-outline" onclick="copySmsValue('Exact sender or *-stable-suffix')">Copy</button></div><div class="sms-config-row"><span>Request body</span><code>{&quot;from&quot;:&quot;%from%&quot;,&quot;rawSms&quot;:&quot;%text%&quot;}</code><button class="btn btn-outline" onclick="copySmsValue('{&quot;from&quot;:&quot;%from%&quot;,&quot;rawSms&quot;:&quot;%text%&quot;}')">Copy</button></div></div><div class="sms-warning">Security: each manual device key is private, shown only once, and can be revoked under Devices. Use an exact sender or a stable suffix pattern; avoid broad wildcards. Only payment-like messages passing the built-in filter are forwarded. Android asks separately for SMS permission.</div></div><div class="card"><div class="card-header"><div class="card-title"><span style="color:var(--yellow);">▣</span> Setup Instructions</div></div><div class="code-block"><div class="code-label">SMS FORWARDER CHECKLIST</div><div class="code-content">1. Save provider, UPI ID, registered mobile, and sender filter in Gateway.<br>2. Click <b>Manual setup</b> for that merchant and copy the private device key.<br>3. In the Android app, tap <b>Connect Gateway Manually</b>; enter sender filter and device key. URL and payment filter are prefilled.<br>4. Allow SMS permission and review the saved rule before relying on it.<br>5. Enable phone autostart and remove battery restrictions if forwarding pauses.<br><br><span style="color:var(--yellow);">Duplicate UTRs are rejected before an order can be marked successful.</span></div></div></div>
        </div>

        <!-- PROFILE TAB -->
        <div id="tab-profile" class="tab-content">
            <div class="page-header">
                <div class="page-title">Personalize</div>
                <div class="page-subtitle">Customize your brand identity and account security.</div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--yellow)" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                        Brand Avatar
                    </div>
                </div>
                
                <div style="display: flex; gap: 30px; align-items: center; flex-wrap: wrap;">
                    <div style="position: relative;">
                        <img src="" id="profile-avatar-preview" style="width: 100px; height: 100px; border-radius: 20px; object-fit: cover; border: 2px solid var(--border); background: var(--dark); box-shadow: var(--glow);">
                        <div style="position: absolute; bottom: -5px; right: -5px; background: var(--yellow); color: black; border-radius: 50%; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; font-weight: bold; border: 2px solid var(--black);">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                        </div>
                    </div>
                    <div style="flex: 1; min-width: 250px;">
                        <label class="form-label">Avatar Image URL (HTTPS)</label>
                        <input type="text" id="avatar-url-input" class="input-field" placeholder="https://imgur.com/my-logo.png" style="margin-bottom: 15px; width: 100%;">
                        <button class="btn btn-outline" onclick="saveAvatar()">Apply Avatar</button>
                    </div>
                </div>
            </div>

            <div class="card" style="max-width: 500px;">
                <div class="card-header">
                    <div class="card-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        Security
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">New Password</label>
                    <input type="password" id="new-pwd" class="input-field" placeholder="••••••••">
                </div>
                <div class="form-group">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" id="confirm-pwd" class="input-field" placeholder="••••••••">
                </div>
                <button class="btn btn-primary" onclick="savePassword()">Update Password</button>
            </div>
        </div>

        <!-- DOCS TAB -->
        <div id="tab-docs" class="tab-content">
            <div class="page-header">
                <div class="page-title">Developer Docs</div>
                <div class="page-subtitle">Integrate ZENTRO SMS-provider verification into your app.</div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="card-title"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--yellow)" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg> 1. Generate QR Code API</div>
                </div>
                <p style="color:var(--muted); margin-bottom: 15px;">Create a dynamic UPI QR Code attached to an order session.</p>
                
                <table style="margin-bottom: 25px;">
                    <thead><tr><th>Endpoint</th><th>Method</th></tr></thead>
                    <tbody><tr><td style="color:var(--white); font-family:monospace;">/api/qr</td><td><span class="badge badge-success">GET</span></td></tr></tbody>
                </table>
                
                <h4 style="margin-bottom:10px;">Query Parameters</h4>
                <table style="margin-bottom: 25px;">
                    <thead><tr><th>Param</th><th>Type</th><th>Description</th></tr></thead>
                    <tbody>
                        <tr><td><code>api_key</code></td><td>String (Req)</td><td>Your secret API key.</td></tr>
                        <tr><td><code>upi</code></td><td>String (Req)</td><td>Your connected receiver UPI ID (e.g. merchant@upi).</td></tr>
                        <tr><td><code>amount</code></td><td>Number (Req)</td><td>Amount in INR (0 for open amount).</td></tr>
                        <tr><td><code>redirect_url</code></td><td>String (Opt)</td><td>URL to redirect the user to after a successful payment.</td></tr>
                    </tbody>
                </table>
                
                <div class="code-block">
                    <div class="code-label">Example Response</div>
                    <div class="code-content">
{
  "status": "success",
  "data": {
    "order_id": "ZENTRO2026...",
    "qr_url": "https://quickchart.io/qr?text=upi://...",
    "amount": "100"
  }
}
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="card-title"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--yellow)" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg> 2. Verify Payment API</div>
                </div>
                <p style="color:var(--muted); margin-bottom: 15px;">Check if the user has successfully paid for a generated order.</p>
                
                <table style="margin-bottom: 25px;">
                    <thead><tr><th>Endpoint</th><th>Method</th></tr></thead>
                    <tbody><tr><td style="color:var(--white); font-family:monospace;">/verify_order</td><td><span class="badge badge-success">GET</span></td></tr></tbody>
                </table>
                
                <h4 style="margin-bottom:10px;">Query Parameters</h4>
                <table style="margin-bottom: 25px;">
                    <thead><tr><th>Param</th><th>Type</th><th>Description</th></tr></thead>
                    <tbody>
                        <tr><td><code>api_key</code></td><td>String (Req)</td><td>Your secret API key.</td></tr>
                        <tr><td><code>order_id</code></td><td>String (Req)</td><td>The Order ID received from step 1.</td></tr>
                    </tbody>
                </table>
                
                <div class="code-block">
                    <div class="code-label">Example Response (Success)</div>
                    <div class="code-content">
{
  "status": "success",
  "data": {
    "order_id": "ZENTRO2026...",
    "transaction_id": "FMP12345ABC",
    "amount": 100.0,
    "utr": "123456789012"
  }
}
                    </div>
                </div>
            </div>
        </div>

    </div>
    



    <div id="sms-pair-modal" style="display:none;position:fixed;inset:0;z-index:1300;background:rgba(2,6,23,.78);backdrop-filter:blur(8px);align-items:center;justify-content:center;padding:18px;" onclick="if(event.target===this)closeSmsPairModal()">
        <div style="width:min(520px,100%);max-height:90vh;overflow:auto;background:#10101a;border:1px solid rgba(167,139,250,.32);border-radius:22px;padding:22px;box-shadow:0 24px 80px rgba(0,0,0,.55);">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:14px;"><div><div id="sms-pair-modal-title" style="font-size:1.25rem;font-weight:900;">Pair an Android phone</div><div id="sms-pair-modal-message" style="margin-top:6px;color:var(--muted);font-size:.88rem;"></div></div><button class="btn btn-outline" onclick="closeSmsPairModal()" aria-label="Close">✕</button></div>
            <div id="sms-pair-modal-content" style="margin-top:18px;text-align:center;"></div>
        </div>
    </div>

    <!-- TOAST -->
    <div id="toast" class="toast">
        <div id="toast-icon" class="toast-icon">✅</div>
        <div id="toast-msg" class="toast-msg">Success!</div>
    </div>

<script>
    // ---- ZENTRO SERVER CLOCK SYNC -------------------------------------------------
    // The server saves times as plain wall-clock text in ITS OWN timezone (could be UTC or IST).
    // Instead of guessing, we ask the server for its real clock once, work out its exact offset,
    // convert every saved time to the true moment, and show it in the VIEWER'S own timezone
    // (India -> IST, UK -> GMT/BST, US -> their zone ... all exact).
    let ZT_PHP_MIN = 330, ZT_SQL_MIN = 330; // fallback = India until the server answers
    const timeSync = (async () => {
        try {
            const r = await fetch('/api/server-time', { cache: 'no-store' });
            const d = await r.json();
            if (!d || !d.success) return;
            const off = (wall, epoch) => {
                const m = String(wall).match(/^(\d{4})-(\d{2})-(\d{2}) (\d{2}):(\d{2}):(\d{2})/);
                if (!m || !epoch) return null;
                const asUtc = Date.UTC(+m[1], +m[2] - 1, +m[3], +m[4], +m[5], +m[6]) / 1000;
                return Math.round((asUtc - Number(epoch)) / 60 / 15) * 15; // minutes ahead of UTC
            };
            const p = off(d.php_wall, d.epoch), q = off(d.mysql_wall, d.mysql_epoch);
            if (p !== null) ZT_PHP_MIN = p;
            if (q !== null) ZT_SQL_MIN = q;
        } catch (e) { /* keep fallback */ }
    })();
        const previewMode = new URLSearchParams(window.location.search).get('preview') === '1';
    const token = localStorage.getItem('fampay_token');
    const requestedTab = new URLSearchParams(window.location.search).get('tab');
    if (!token && !previewMode) {
        const returnTo = requestedTab === 'plans' ? '?return_to=' + encodeURIComponent('/dashboard.php?tab=plans') : '';
        window.location.href = '/auth' + returnTo;
    }
    const headers = previewMode ? {} : {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${token}`
    };

    let currentApiKey = '';
    let currentHost = window.location.origin;
    let historyFilter = 'all';
    let historySearch = '';
    let currentSubscription = null;
    let availablePlans = [];

    function logout() {
        localStorage.removeItem('fampay_token');
        localStorage.removeItem('fampay_role');
        const returnTo = new URLSearchParams(window.location.search).get('tab') === 'plans'
            ? '?return_to=' + encodeURIComponent('/dashboard.php?tab=plans') : '';
        window.location.href = '/auth' + returnTo;
    }

    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
        document.getElementById('sidebarOverlay').classList.toggle('show');
    }

    function switchTab(tabId) {
        document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
        document.querySelectorAll('.nav-link').forEach(el => el.classList.remove('active'));
        
        const targetTab = document.getElementById('tab-' + tabId);
        targetTab.classList.add('active');
        
        const activeLink = Array.from(document.querySelectorAll('.nav-link')).find(el => el.getAttribute('onclick').includes(tabId));
        if (activeLink) activeLink.classList.add('active');
        
        // Close sidebar on mobile after clicking a tab
        if (window.innerWidth <= 768) {
            document.getElementById('sidebar').classList.remove('show');
            document.getElementById('sidebarOverlay').classList.remove('show');
        }
        
        // Add animation class
        targetTab.style.animation = 'none';
        targetTab.offsetHeight; // trigger reflow
        targetTab.style.animation = 'fadeIn 0.5s ease backwards';

        if (tabId === 'payment-links') {
            const merchantSelect = document.getElementById('pl-merchant');
            loadMerchantOptions(merchantSelect?.value || '');
        }

        document.querySelector(`.nav-link[onclick="switchTab('${tabId}')"]`).classList.add('active');
    }

    function loadPreviewDashboard() {
        document.title = 'Dashboard Preview — ZENTRO PAY GATEWAY';
        document.body.classList.add('preview-mode');
        const banner = document.createElement('div');
        banner.className = 'preview-banner';
        banner.innerHTML = '<span>PREVIEW MODE</span><b>Visual demo only — no real data or actions are being sent.</b><a href="auth.php">Back to login</a>';
        document.body.prepend(banner);
        const set = (id, value) => { const el = document.getElementById(id); if (el) el.innerText = value; };
        set('welcome-name','ZEROX'); set('sidebar-name','ZEROX'); set('sidebar-email','preview@zentro.dev');
        set('dash-revenue','₹8,42,680'); set('dash-requests','2,481'); set('dash-success','98.8%');
        set('dash-wallet','₹24,800'); set('dash-wallet-fee','Preview balance');
        currentSubscription = {status:'active', plan_name:'Starter', current_plan_id:1, monthly_limit:250, quota_total:250, quota_used:23, quota_remaining:227, expires_at:'2026-11-13 10:25:00'};
        renderSubscriptionQuota(currentSubscription);
        const avatar = document.getElementById('sidebar-avatar'); if (avatar) avatar.src = '/zentro-logo-2026.png?v=20261017';
        const key = document.getElementById('api-key-view'); if (key) key.style.display = 'block';
        const noKey = document.getElementById('no-key-view'); if (noKey) noKey.style.display = 'none';
        const display = document.getElementById('api-key-display'); if (display) display.value = 'znt_preview_demo_key';
        switchTab('dashboard');
        loadChart();
        loadRecentOrders();
        loadPlans();
    }

    function renderSubscriptionQuota(subscription) {
        currentSubscription = subscription || {status:'none', quota_total:0, quota_used:0, quota_remaining:0};
        const s = currentSubscription;
        const status = s.status || 'none';
        const remaining = Math.max(0, Number(s.quota_remaining) || 0);
        const total = Math.max(0, Number(s.quota_total) || 0);
        const used = Math.max(0, Number(s.quota_used) || 0);
        const set = (id, value) => { const el = document.getElementById(id); if (el) el.innerText = value; };
        set('subscription-plan', s.plan_name || (status === 'admin' ? 'Admin access' : 'No active plan'));
        set('subscription-used', status === 'admin' ? 'Unlimited' : `${used} / ${total}`);
        set('quota-remaining', status === 'admin' ? 'Unlimited' : String(remaining));
        set('dashboard-quota', status === 'admin' ? 'Admin access' : (total > 0 ? `${remaining} / ${total} TXNs` : `${remaining} TXNs`));
        const progress = document.getElementById('subscription-progress');
        if (progress) progress.style.width = status === 'admin' ? '100%' : `${total ? Math.min(100, used / total * 100) : 0}%`;
        const expiry = s.expires_at ? formatISTDate(s.expires_at) : '';
        let copy = 'Choose a monthly plan to enable new payment orders.';
        let expiryText = 'No subscription period';
        if (status === 'admin') { copy = 'Admin account — transaction quota is not metered.'; expiryText = 'No monthly expiry'; }
        else if (status === 'active') {
            const monthly = Number(s.monthly_limit) || total;
            copy = remaining > 0
                ? `Active • ${monthly.toLocaleString('en-IN')} successful transactions/month${Number(s.quota_bonus) ? ` + ${Number(s.quota_bonus)} carried-over quota` : ''}. You can renew after quota is used or the plan expires.`
                : 'Monthly successful-transaction limit reached. Choose a plan to start a fresh paid month now.';
            expiryText = `Expires ${expiry}`;
        } else if (status === 'expired') {
            copy = 'Plan expired. New payment orders are paused; existing pending orders can still finish verification.';
            expiryText = expiry ? `Expired ${expiry}` : 'Plan expired';
        } else if (status === 'legacy') {
            copy = 'Legacy quota is preserved. Choose a monthly plan to add a dated subscription.';
            expiryText = 'Legacy quota has no monthly expiry';
        }
        set('subscription-state-copy', copy);
        set('subscription-expiry', expiryText);
        const warning = document.getElementById('quota-low-warning');
        if (warning) warning.style.display = status === 'active' && remaining > 0 && remaining <= Math.max(10, Math.ceil(total * .1)) ? 'block' : 'none';
        const caption = document.getElementById('dashboard-quota-caption');
        if (caption) caption.innerText = status === 'active' ? 'Successful transactions remaining this month' : (status === 'admin' ? 'Unmetered account' : 'Successful transactions remaining');
    }

    async function loadDashboard() {
        await timeSync;
        try {
            const res = await fetch('/api/user/stats', { headers });
            if (res.status === 401) logout();
            const data = await res.json();
            
            if (data.success) {
                try {
                    const payload = JSON.parse(atob(token.split('.')[1]));
                    document.getElementById('welcome-name').innerText = payload.username;
                    document.getElementById('sidebar-name').innerText = payload.username;
                    document.getElementById('sidebar-email').innerText = payload.email || 'Admin User';
                } catch(e){}

                // Animate Numbers
                animateValue('dash-revenue', 0, data.stats.all_time.revenue, 1500, true);
                animateValue('dash-requests', 0, data.stats.all_time.count, 1000, false);
                animateValue('dash-success', 0, data.stats.all_time.count, 1000, false);
                renderSubscriptionQuota(data.subscription || {status:'legacy', quota_remaining:data.quota || 0});

                if (data.wallet) {
                    const bal = parseFloat(data.wallet.balance) || 0;
                    const fee = parseFloat(data.wallet.fee_per_txn) || 2.00;
                    
                    animateValue('dash-wallet', 0, bal, 1200, true);
                    const feeTxt = document.getElementById('dash-wallet-fee');
                    if (feeTxt) feeTxt.innerText = `Fee: ₹${fee.toFixed(2)} / txn`;
                    const cardBal = document.getElementById('wallet-card-balance');
                    if (cardBal) cardBal.innerText = `₹${bal.toFixed(2)}`;
                    const cardFee = document.getElementById('wallet-card-fee');
                    if (cardFee) cardFee.innerText = `₹${fee.toFixed(2)}`;
                    
                    const warn = document.getElementById('wallet-low-warning');
                    if (warn) warn.style.display = bal < 10 ? 'block' : 'none';
                }

                if (data.api_key) {
                    currentApiKey = data.api_key.api_key;
                    document.getElementById('api-key-view').style.display = 'block';
                    document.getElementById('no-key-view').style.display = 'none';
                    document.getElementById('api-key-display').value = currentApiKey;
                    document.getElementById('api-expiry').innerText = formatISTDate(data.api_key.expires_at);
                    
                    document.getElementById('curl-key').innerText = currentApiKey;
                    document.getElementById('php-key').innerText = currentApiKey;
                    
                    document.getElementById('integration-status').className = 'badge badge-success';
                    document.getElementById('integration-status').innerHTML = 'Connected & Active';
                }
            }
            
            loadChart();
            loadRecentOrders();
            loadPaymentLinks();
            loadPlans();
        } catch (err) { console.error(err); }
    }

    async function loadPlans() {
        const grid = document.getElementById('plans-grid');
        if (!grid) return;
        if (previewMode) {
            availablePlans = [
                {id:1,name:'Starter',price:499,quota:250},
                {id:2,name:'Growth',price:999,quota:750},
                {id:3,name:'Business',price:1499,quota:1750}
            ];
            renderPlanCards();
            return;
        }
        try {
            const res = await fetch('/api/plans', { headers });
            const data = await res.json();
            if (data.success && data.plans) {
                availablePlans = data.plans;
                renderPlanCards();
            }
        } catch(err){ console.error(err); }
    }

    function renderPlanCards() {
        const grid = document.getElementById('plans-grid');
        if (!grid) return;
        if (!availablePlans.length) {
            grid.innerHTML = `<div style="color:var(--muted);padding:20px;">No monthly plans are configured yet.</div>`;
            return;
        }
        const active = currentSubscription && currentSubscription.status === 'active';
        const activeWithQuota = active && Number(currentSubscription.quota_remaining) > 0;
        const escape = value => String(value ?? '').replace(/[&<>"']/g, ch => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[ch]));
        grid.innerHTML = availablePlans.map(p => {
            const current = active && Number(currentSubscription.current_plan_id) === Number(p.id);
            const featured = String(p.plan_code || '').toLowerCase() === 'growth_monthly' || String(p.name || '').toLowerCase() === 'growth';
            const disabled = activeWithQuota && !previewMode;
            const actionLabel = previewMode ? 'View payment QR preview' : (active ? 'Renew now' : 'Choose plan');
            const btn = disabled
                ? `<button class="btn plan-select-button" type="button" disabled>${current ? 'Current plan' : 'Available after quota/expiry'}</button>`
                : `<button class="btn plan-select-button" type="button" onclick="buyPlan(${Number(p.id)})">${actionLabel} · ₹${Number(p.price).toLocaleString('en-IN')}/month</button>`;
            return `<div class="card plan-card${featured ? ' featured' : ''}">
                <div class="plan-card-top"><div class="plan-card-name">${escape(p.name)}</div>${current || featured ? `<div class="plan-card-badge">${current ? 'CURRENT PLAN' : 'MOST POPULAR'}</div>` : ''}</div>
                <div class="plan-card-price">₹${Number(p.price).toLocaleString('en-IN')} <span>/ month</span></div>
                <div class="plan-card-billing-note">Billed monthly · manual renewal</div>
                <div class="plan-card-divider"></div>
                <div class="plan-card-quota"><strong>${Number(p.quota).toLocaleString('en-IN')}</strong><span>successful transactions</span></div>
                <ul class="plan-card-perks"><li><i>✓</i> Only verified payments count</li><li><i>✓</i> Monthly usage tracked in dashboard</li></ul>
                <div class="plan-card-cta">${btn}</div>
            </div>`;
        }).join('');
    }
    
    async function buyPlan(planId) {
        const plan = availablePlans.find(p => Number(p.id) === Number(planId));
        if (!plan) return;
        if (previewMode) {
            const box = document.getElementById('plan-payment-preview');
            const title = document.getElementById('plan-payment-preview-title');
            if (title) title.innerText = `${plan.name} · ₹${Number(plan.price).toLocaleString('en-IN')} / month · ${Number(plan.quota).toLocaleString('en-IN')} successful transactions`;
            if (box) { box.style.display = 'block'; box.scrollIntoView({behavior:'smooth',block:'center'}); }
            return;
        }
        if (currentSubscription && currentSubscription.status === 'active' && Number(currentSubscription.quota_remaining) > 0) {
            showToast('Your current plan still has quota available. You can renew after it is used or expires.', 'error');
            return;
        }
        if (!confirm(`Continue to payment for ${plan.name}? ₹${Number(plan.price).toLocaleString('en-IN')} for ${Number(plan.quota).toLocaleString('en-IN')} successful transactions for one month. Payment QR appears on the next page.`)) return;
        try {
            const res = await fetch('/api/plans/purchase', {
                method: 'POST',
                headers,
                body: JSON.stringify({ plan_id: planId })
            });
            const data = await res.json();
            if (data.success && data.payment_url) {
                window.location.href = data.payment_url;
            } else {
                showToast(data.message || "Failed to initiate purchase.", "error");
            }
        } catch(err) {
            showToast("Error communicating with server.", "error");
        }
    }

    function animateValue(id, start, end, duration, isCurrency) {
        const obj = document.getElementById(id);
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            // Ease out cubic
            const easeProgress = 1 - Math.pow(1 - progress, 3);
            const current = Math.floor(easeProgress * (end - start) + start);
            obj.innerHTML = isCurrency ? `₹${current.toLocaleString()}` : current.toLocaleString();
            if (progress < 1) {
                window.requestAnimationFrame(step);
            } else {
                obj.innerHTML = isCurrency ? `₹${Number(end).toLocaleString()}` : Number(end).toLocaleString();
            }
        };
        window.requestAnimationFrame(step);
    }

    async function loadChart() {
        try {
            const data = previewMode
                ? { success: true, data: [
                    { date: '2026-10-06', revenue: 42000 }, { date: '2026-10-07', revenue: 68500 },
                    { date: '2026-10-08', revenue: 52000 }, { date: '2026-10-09', revenue: 91000 },
                    { date: '2026-10-10', revenue: 74800 }, { date: '2026-10-11', revenue: 112500 },
                    { date: '2026-10-12', revenue: 84200 }
                ] }
                : await fetch('/api/user/chart-data', { headers }).then(res => res.json());
            if (data.success) {
                const ctx = document.getElementById('activityChart').getContext('2d');
                const rawPoints = Array.isArray(data.data) ? data.data.map(d => {
                    const key = String(d.date || '').slice(0, 10);
                    const date = new Date(`${key}T00:00:00`);
                    return { key, date, value: Number(d.revenue) || 0 };
                }).filter(p => p.key && !Number.isNaN(p.date.getTime())) : [];
                rawPoints.sort((a, b) => a.date - b.date);
                const pointMap = new Map(rawPoints.map(p => [p.key, p.value]));
                let chartStart = rawPoints.length ? new Date(rawPoints[0].date) : new Date();
                let chartEnd = rawPoints.length ? new Date(rawPoints[rawPoints.length - 1].date) : new Date();
                if (!rawPoints.length || ((chartEnd - chartStart) / 86400000) < 6) {
                    const center = rawPoints.length ? new Date(rawPoints[0].date) : new Date();
                    chartStart = new Date(center); chartStart.setDate(chartStart.getDate() - 3);
                    chartEnd = new Date(chartStart); chartEnd.setDate(chartEnd.getDate() + 6);
                }
                const labels = [], values = [];
                for (let cursor = new Date(chartStart); cursor <= chartEnd; cursor.setDate(cursor.getDate() + 1)) {
                    const key = [cursor.getFullYear(), String(cursor.getMonth() + 1).padStart(2, '0'), String(cursor.getDate()).padStart(2, '0')].join('-');
                    labels.push(cursor.toLocaleDateString('en-US', { month: 'short', day: 'numeric' }));
                    values.push(pointMap.get(key) || 0);
                }
                const peakRevenue = values.length ? Math.max(...values) : 0;
                const chartYMax = peakRevenue > 0 ? Math.max(1, peakRevenue * 1.35) : 1;
                const chartStep = peakRevenue > 0 && peakRevenue <= 5 ? 0.25 : undefined;
                
                // Gradient for chart line
                let gradient = ctx.createLinearGradient(0, 0, 0, 400);
                gradient.addColorStop(0, 'rgba(110, 231, 255, 0.28)');
                gradient.addColorStop(0.55, 'rgba(139, 124, 255, 0.13)');
                gradient.addColorStop(1, 'rgba(118, 87, 232, 0.0)');
                
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels.length ? labels : ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                        datasets: [{
                            label: 'Revenue (₹)',
                            data: values.length ? values : [0,0,0,0,0,0,0],
                            spanGaps: false,
                            borderColor: '#8b7cff',
                            backgroundColor: gradient,
                            borderWidth: 3,
                            tension: 0.42,
                            cubicInterpolationMode: 'monotone',
                            fill: true,
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#8b7cff',
                            pointBorderWidth: 2,
                            pointRadius: 0,
                            pointHoverRadius: 6,
                            pointHitRadius: 18
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { 
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: 'rgba(17,24,39,0.94)',
                                titleColor: '#c4b5fd',
                                bodyColor: '#ffffff',
                                bodyFont: { family: 'Outfit', size: 14, weight: '600' },
                                padding: 14,
                                cornerRadius: 12,
                                displayColors: false,
                                callbacks: { label: context => ` Revenue: ₹${Number(context.parsed.y || 0).toLocaleString('en-IN', { minimumFractionDigits: 2 })}` },
                                borderColor: 'rgba(118,87,232,0.45)',
                                borderWidth: 1
                            }
                        },
                        scales: {
                            y: { 
                                beginAtZero: true,
                                max: chartYMax,
                                grid: { color: 'rgba(168,213,255,0.15)', drawBorder: false },
                                ticks: { color: '#91a9c6', padding: 10, stepSize: chartStep, font: { family: 'Space Mono', size: 11 }, callback: value => `₹${Number(value).toLocaleString('en-IN', { maximumFractionDigits: 2 })}` }
                            },
                            x: { 
                                grid: { display: false },
                                ticks: { color: '#91a9c6', padding: 10, maxTicksLimit: 7, font: { family: 'Outfit', size: 11 } }
                            }
                        },
                        animation: {
                            duration: 1600, easing: 'easeOutCubic'
                        }
                    }
                });
            }
        } catch (err) { console.error(err); }
    }
    
    function historySourceLabel(source) {
        if (source === 'fampay_email') return { label: 'Email Verification', color: '#a78bfa' };
        if (source === 'phonepe_sms_webhook') return { label: 'PhonePe SMS Webhook', color: '#34d399' };
        if (source === 'gpay_sms_webhook') return { label: 'GPay SMS Webhook', color: '#34d399' };
        if (source === 'paytm_sms_webhook') return { label: 'Paytm SMS Webhook', color: '#34d399' };
        if (source === 'bank_sms_webhook') return { label: 'Bank SMS Webhook', color: '#34d399' };
        return { label: 'Legacy / source not recorded', color: '#fbbf24' };
    }
    function setHistoryFilter(filter) { historyFilter = filter; ['all','fampay','sms'].forEach(id => { const el = document.getElementById('history-filter-' + id); if (el) el.className = id === filter ? 'btn btn-primary' : 'btn btn-outline'; }); loadTransactionHistory(); }
    function setHistorySearch(value) { historySearch = String(value || '').trim().toLowerCase(); loadTransactionHistory(); }
    function clearHistorySearch() { const input = document.getElementById('history-order-search'); if (input) input.value = ''; setHistorySearch(''); }
    async function loadTransactionHistory() {
        await timeSync;
        const tbody = document.getElementById('history-tbody'); if (!tbody || previewMode) return;
        try {
            const historyUrl = '/api/user/transaction-history' + (historySearch ? '?search=' + encodeURIComponent(historySearch) : ''); const res = await fetch(historyUrl, { headers }); const data = await res.json();
            const all = Array.isArray(data.transactions) ? data.transactions : [];
            const fampayCount = all.filter(o => o.verification_source === 'fampay_email').length;
            const smsCount = all.filter(o => (o.verification_source || '').includes('sms_webhook')).length;
            document.getElementById('history-total').textContent = all.length; document.getElementById('history-fampay').textContent = fampayCount; document.getElementById('history-sms').textContent = smsCount;
            const rows = all.filter(o => { const sourceMatch = historyFilter === 'all' || (historyFilter === 'fampay' && o.verification_source === 'fampay_email') || (historyFilter === 'sms' && (o.verification_source || '').includes('sms_webhook')); const orderId = String(o.order_id || o.orderId || o.order || o.id || '').toLowerCase(); const utr = String(o.utr || '').toLowerCase(); return sourceMatch && (!historySearch || orderId.includes(historySearch) || utr.includes(historySearch)); });
            if (!rows.length) { tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;color:var(--muted);padding:30px;">No transactions match this filter/search.</td></tr>'; return; }
            tbody.innerHTML = rows.map(o => { const src = historySourceLabel(o.verification_source); const status = o.status === 'success' ? '<span class="badge badge-success">Success</span>' : `<span class="badge badge-warning">${escapeHtml(o.status || 'pending')}</span>`; const paidAtRaw = o.payment_time || o.verification_at; const paid = paidAtRaw ? istCell(paidAtRaw) : null; const made = o.created_at ? istCell(o.created_at) : null;
            const paidHtml = (paid && paid.date) ? `<div style="white-space:nowrap;color:var(--white);font-weight:800;font-size:1rem;letter-spacing:.01em;">${escapeHtml(paid.time)}</div><div style="white-space:nowrap;font-size:.8rem;margin-top:2px;color:var(--white);opacity:.92;"><b>${escapeHtml(paid.weekday)}</b>, ${escapeHtml(paid.date)}</div>` : '<div style="color:var(--white);font-weight:600;">Not verified</div>';
            const madeHtml = (made && made.date) ? `<div style="font-size:.72rem;opacity:.7;margin-top:5px;white-space:nowrap;">Order placed: ${paid && paid.date === made.date ? '' : escapeHtml(made.weekdayShort + ', ' + made.shortDate + ' · ')}${escapeHtml(made.time)}</div>` : ''; const displayOrderId = o.order_id || o.orderId || o.order || o.id || '—'; return `<tr><td style="font-family:'Space Mono',monospace;color:#344054;font-weight:700;">${escapeHtml(displayOrderId)}</td><td style="font-weight:700;color:var(--yellow);">₹${parseFloat(o.amount || 0).toFixed(2)}</td><td>${status}</td><td><span class="badge" style="color:${src.color};border-color:${src.color};">${src.label}</span></td><td style="font-family:'Space Mono',monospace;font-size:.82rem;">${escapeHtml(o.upi_id || '—')}</td><td style="font-family:'Space Mono',monospace;">${escapeHtml(o.utr || '—')}</td><td style="color:var(--muted);font-size:.82rem;line-height:1.4;">${paidHtml}${madeHtml}</td></tr>`; }).join('');
        } catch (err) { tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;color:#fca5a5;padding:30px;">Could not load transaction history.</td></tr>'; }
    }

    async function loadRecentOrders() {
        await timeSync;
        try {
            const data = previewMode
                ? { success: true, data: [
                    { order_id: 'ZNT-8F42A1', amount: 2499, status: 'success', created_at: '2026-10-12T18:42:00', utr: 'UTR884201' },
                    { order_id: 'ZNT-8F41D7', amount: 1299, status: 'pending', created_at: '2026-10-12T16:18:00', utr: '' },
                    { order_id: 'ZNT-8F3B90', amount: 4999, status: 'success', created_at: '2026-10-11T20:06:00', utr: 'UTR883990' }
                ] }
                : await fetch('/api/user/recent-orders', { headers }).then(res => res.json());
            const tbody = document.getElementById('recent-transactions-tbody');
            tbody.innerHTML = '';
            
            if (data.success && data.data.length > 0) {
                data.data.forEach((o, index) => {
                    const row = document.createElement('tr');
                    
                    let statusBadge = `<span class="badge badge-warning"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:4px;vertical-align:-2px;"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg> Pending</span>`;
                    if (o.status === 'success') {
                        statusBadge = `<span class="badge badge-success"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:4px;vertical-align:-2px;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg> Success</span>`;
                    }
                    
                    // Success -> real payment (SMS) time; otherwise order creation time. Always IST.
                    const shownTime = (o.status === 'success' && (o.payment_time || o.verification_at)) ? (o.payment_time || o.verification_at) : o.created_at;
                    const dateStr = shownTime ? formatIST(shownTime) : "N/A";

                    const displayOrderId = o.order_id || o.orderId || o.order || o.id || '—';
                    row.innerHTML = `
                        <td style="font-family: 'Space Mono', monospace; color:#344054!important; font-weight:700;">${escapeHtml(displayOrderId)}</td>
                        <td style="font-weight: 700; color: var(--yellow);">₹${parseFloat(o.amount).toFixed(2)}</td>
                        <td>${statusBadge}</td>
                        <td style="color: var(--muted); font-size: 0.85rem;">${dateStr}</td>
                        <td style="color: var(--muted); font-family: 'Space Mono', monospace;">${o.utr ? o.utr : '—'}</td>
                    `;
                    tbody.appendChild(row);
                });
            } else {
                tbody.innerHTML = '<tr><td colspan="5" style="text-align: center; color: var(--muted); padding: 30px;">No recent transactions.</td></tr>';
            }
        } catch (err) { console.error(err); }
    }

    async function loadPaymentLinks() {
        await timeSync;
        try {
            const res = await fetch('/api/payment-links/list', { headers });
            const data = await res.json();
            const tbody = document.querySelector('#links-table tbody');
            tbody.innerHTML = '';
            
            if (data.success && data.links && data.links.length > 0) {
                data.links.forEach((l, index) => {
                    const linkUrl = `${currentHost}/pay/${l.slug}`;
                    const row = document.createElement('tr');
                    
                    let isExpired = false;
                    if(l.expires_at) {
                        const expDate = parseServerTime(l.expires_at);
                        if(expDate && expDate < new Date()) isExpired = true;
                    }
                    
                    let statusBadge;
                    if (l.status === 'paid') {
                        statusBadge = `<span class="badge" style="color:#60a5fa; border:1px solid rgba(96,165,250,0.3); background:rgba(96,165,250,0.12);">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:4px;vertical-align:-2px;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg> Paid</span>`;
                    } else if (isExpired) {
                        statusBadge = `<span class="badge" style="color:#f87171; border:1px solid rgba(248,113,113,0.3); background:rgba(248,113,113,0.1);">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:4px;vertical-align:-2px;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg> Expired</span>`;
                    } else if (l.status === 'active') {
                        statusBadge = `<span class="badge badge-success">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:4px;vertical-align:-2px;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg> Active</span>`;
                    } else {
                        statusBadge = `<span class="badge" style="color:var(--muted); border:1px solid var(--border); background:rgba(255,255,255,0.05);">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:4px;vertical-align:-2px;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line></svg> Inactive</span>`;
                    }
                    
                    const dateStr = l.created_at ? formatIST(l.created_at) : "N/A";

                    row.innerHTML = `
                        <td>
                            <div style="font-weight: 700; color: var(--white); font-size: 1rem; margin-bottom:4px;">${l.slug}</div>
                            <div style="color: var(--muted); font-size: 0.75rem; font-family:'Space Mono', monospace;">/pay/${l.slug}</div>
                        </td>
                        <td style="font-weight: 700; color: var(--yellow); font-size: 1rem;">₹${parseFloat(l.amount).toFixed(2)}</td>
                        <td>${statusBadge}</td>
                        <td style="color: var(--muted); font-size: 0.8rem; line-height: 1.4;">${dateStr}</td>
                        <td style="text-align: right;">
                            <button class="btn btn-outline" style="padding: 6px 12px; font-size:0.8rem; margin-right:5px;" onclick="copyText('${linkUrl}')"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:4px;vertical-align:-2px;"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg> Copy</button>
                            <button class="btn btn-danger" style="padding: 6px 12px; font-size:0.8rem;" onclick="deletePaymentLink(${l.id})"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:4px;vertical-align:-2px;"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg> Delete</button>
                        </td>
                    `;
                    tbody.appendChild(row);
                });
            } else {
                tbody.innerHTML = '<tr><td colspan="5" style="text-align: center; color: var(--muted); padding: 30px;">No payment links created yet.</td></tr>';
            }
        } catch (err) { console.error(err); }
    }

    async function loadMerchantOptions(preferredUpi = '') {
        const select = document.getElementById('pl-merchant');
        if (!select) return [];
        const previousUpi = String(preferredUpi || select.value || '');
        if (previewMode) {
            select.innerHTML = '<option value="">Select connected UPI</option><option value="phonepe@demo">PhonePe · phonepe@demo</option><option value="gpay@demo">GPay · gpay@demo</option>';
            select.value = ['phonepe@demo', 'gpay@demo'].includes(previousUpi) ? previousUpi : 'phonepe@demo';
            return [];
        }
        select.disabled = true;
        select.innerHTML = '<option value="">Loading connected UPIs…</option>';
        try {
            const res = await fetch('/api/user/merchant-connections/list', { headers });
            const raw = await res.text();
            let data;
            try { data = raw ? JSON.parse(raw) : null; } catch (_) { throw new Error(`Invalid merchant-list response (${res.status})`); }
            if (!res.ok || !data?.success) throw new Error(data?.message || `Could not load connected UPIs (${res.status})`);
            const connections = (Array.isArray(data.connections) ? data.connections : [])
                .filter(m => m.status === 'active' && String(m.upi_id || '').includes('@'))
                .sort((a, b) => Number(b.is_primary == 1) - Number(a.is_primary == 1));
            window.__zentroMerchants = Array.isArray(data.connections) ? data.connections : [];
            select.innerHTML = '';
            if (!connections.length) {
                select.innerHTML = '<option value="">No active UPI — add one in Connect Merchants</option>';
                select.disabled = true;
                return [];
            }
            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = 'Select connected UPI';
            select.appendChild(placeholder);
            connections.forEach(m => {
                const option = document.createElement('option');
                option.value = String(m.upi_id).trim();
                option.textContent = `${String(m.provider || 'UPI').toUpperCase()} · ${String(m.upi_id).trim()}`;
                select.appendChild(option);
            });
            const preferredIsActive = connections.some(m => String(m.upi_id).trim().toLowerCase() === previousUpi.toLowerCase());
            const primary = connections.find(m => Number(m.is_primary) === 1) || connections[0];
            select.value = preferredIsActive ? previousUpi : String(primary.upi_id).trim();
            select.disabled = localStorage.getItem('zentro_smart_routing') === '0';
            return connections;
        } catch (err) {
            console.error('Merchant list unavailable', err);
            select.innerHTML = '<option value="">Could not load UPIs — reopen Payment Links</option>';
            select.disabled = true;
            return [];
        }
    }

    async function createPaymentLink() {
        const btn = document.getElementById('btn-create-pl');
        const amount = document.getElementById('pl-amount').value;
        const slug = document.getElementById('pl-slug').value;
        const expiry = document.getElementById('pl-expiry').value;
        const smartRoutingEnabled = localStorage.getItem('zentro_smart_routing') !== '0';
        const merchant_upi = smartRoutingEnabled ? (document.getElementById('pl-merchant')?.value || '') : '';
        
        if (!amount) return showToast("Amount is required", "error");
        
        const originalText = btn.innerHTML;
        btn.innerHTML = "<svg width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' class='loader'><line x1='12' y1='2' x2='12' y2='6'></line><line x1='12' y1='18' x2='12' y2='22'></line><line x1='4.93' y1='4.93' x2='7.76' y2='7.76'></line><line x1='16.24' y1='16.24' x2='19.07' y2='19.07'></line><line x1='2' y1='12' x2='6' y2='12'></line><line x1='18' y1='12' x2='22' y2='12'></line><line x1='4.93' y1='19.07' x2='7.76' y2='16.24'></line><line x1='16.24' y1='7.76' x2='19.07' y2='4.93'></line></svg> Generating...";
        
        try {
            const res = await fetch('/api/payment-links/create', {
                method: 'POST', headers,
                body: JSON.stringify({ amount, slug, expiry, merchant_upi })
            });
            const data = await res.json();
            if (data.success) {
                document.getElementById('pl-amount').value = '';
                document.getElementById('pl-slug').value = '';
                showToast("Payment link generated!");
                loadPaymentLinks();
            } else {
                showToast(data.message, "error");
            }
        } catch (err) {
            showToast(err.message || "Failed to create link", "error");
        } finally {
            btn.innerHTML = originalText;
        }
    }

    async function toggleMerchantConnection(id, enabled) {
        try {
            const res = await fetch('/api/user/merchant-connections/toggle', { method: 'POST', headers, body: JSON.stringify({ id, enabled }) });
            const data = await res.json();
            if (!data.success) throw new Error(data.message || 'Could not update merchant');
            showToast(enabled ? 'Merchant turned ON' : 'Merchant turned OFF', 'success');
            await loadMerchantConnections(); await loadMerchantOptions();
        } catch (err) { showToast(err.message || 'Could not update merchant', 'error'); }
    }

    async function deletePaymentLink(id) {
        if(!confirm("Are you sure you want to delete this link?")) return;
        try {
            await fetch('/api/payment-links/delete', { method: 'POST', headers, body: JSON.stringify({ id }) });
            loadPaymentLinks();
        } catch(err){}
    }

        function copyMerchantWebhook(){ navigator.clipboard?.writeText(document.getElementById('merchant-webhook').value); showToast('Webhook URL copied', 'success'); }
        const zentroWebhookUrl = 'https://zero-x-fam-api.vuna.in/receiver/webhook';
        function copySmsValue(value){ const text = value; navigator.clipboard?.writeText(text); showToast('Copied to clipboard', 'success'); }
        function initSmsReceiverCard(){ const el = document.getElementById('sms-webhook-value'); if (el) el.textContent = zentroWebhookUrl; const field = document.getElementById('merchant-webhook'); if (field) field.value = zentroWebhookUrl; }

    let pairingConnectionId = null;
    function openSmsPairModal(title, message) {
        document.getElementById('sms-pair-modal-title').textContent = title;
        document.getElementById('sms-pair-modal-message').textContent = message;
        document.getElementById('sms-pair-modal-content').innerHTML = '';
        document.getElementById('sms-pair-modal').style.display = 'flex';
    }
    function closeSmsPairModal() {
        document.getElementById('sms-pair-modal').style.display = 'none';
    }
    async function manualMerchantSetup(id) {
        if (previewMode) return showToast('Manual device keys are available on the signed-in dashboard.', 'error');
        pairingConnectionId = Number(id);
        openSmsPairModal('Manual Android setup', 'This key only authenticates the SMS Receiver app to this merchant profile. It is not needed for payment links and is not a UPI PIN, bank password, or OTP.');
        const content = document.getElementById('sms-pair-modal-content');
        content.innerHTML = '<div style="padding:20px;color:var(--muted);">Creating device key…</div>';
        try {
            const res = await fetch('/api/user/merchant-connections/manual-credentials', { method:'POST', headers, body:JSON.stringify({id:pairingConnectionId, device_name:'Manual Android setup'}) });
            const data = await res.json();
            if (!res.ok || !data.success) throw new Error(data.message || 'Could not create device key');
            content.innerHTML = `<div style="text-align:left;color:var(--muted);line-height:1.55;">For security, this key is shown only now. Copy it into the Android app's <b>Connect Gateway Manually</b> screen. Do not share screenshots of the key.</div>
                <label style="display:block;text-align:left;margin-top:16px;color:var(--white);font-weight:800;">Sender filter</label>
                <div style="display:flex;gap:8px;margin-top:6px;"><input id="manual-sender-value" class="input-field" readonly value="${escapeHtml(data.sender_filter || '')}"><button class="btn btn-outline" onclick="copyText(document.getElementById('manual-sender-value').value)">Copy</button></div>
                <label style="display:block;text-align:left;margin-top:12px;color:var(--white);font-weight:800;">Webhook URL</label>
                <div style="display:flex;gap:8px;margin-top:6px;"><input id="manual-webhook-value" class="input-field" readonly value="${escapeHtml(data.webhook_url || zentroWebhookUrl)}"><button class="btn btn-outline" onclick="copyText(document.getElementById('manual-webhook-value').value)">Copy</button></div>
                <label style="display:block;text-align:left;margin-top:12px;color:var(--white);font-weight:800;">Private device key · ${escapeHtml(data.merchant_name || '')}</label>
                <textarea id="manual-device-key-value" class="input-field" readonly rows="3" style="margin-top:6px;font-family:monospace;word-break:break-all;">${escapeHtml(data.device_token || '')}</textarea>
                <button class="btn btn-primary" style="width:100%;margin-top:8px;" onclick="copyText(document.getElementById('manual-device-key-value').value)">Copy device key</button>
                <div style="margin-top:14px;padding:12px;border-radius:12px;background:rgba(251,191,36,.08);color:#fcd34d;font-size:.8rem;">If the key is lost, generate another one and revoke the old device under <b>Devices</b>.</div>`;
        } catch (err) {
            content.innerHTML = `<div style="padding:20px;color:#fca5a5;">${escapeHtml(err.message || 'Could not create device key')}</div>`;
        }
    }
    async function showMerchantDevices(id) {
        await timeSync;
        if (previewMode) return showToast('Device management is available on a signed-in dashboard.', 'error');
        pairingConnectionId = Number(id);
        openSmsPairModal('Connected devices', 'Only active device keys for this merchant can submit SMS alerts.');
        const content = document.getElementById('sms-pair-modal-content');
        content.innerHTML = '<div style="padding:20px;color:var(--muted);">Loading devices…</div>';
        try {
            const res = await fetch('/api/user/merchant-connections/devices/list', {method:'POST',headers,body:JSON.stringify({id:pairingConnectionId})});
            const data = await res.json();
            if (!res.ok || !data.success) throw new Error(data.message || 'Could not load paired phones');
            if (!data.devices.length) { content.innerHTML = '<div style="padding:20px;color:var(--muted);">No manual device keys created yet.</div>'; return; }
            content.innerHTML = data.devices.map(d => `<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;padding:12px;border-top:1px solid var(--border);"><div><b>${escapeHtml(d.device_name)}</b><div style="font-size:.78rem;color:var(--muted);margin-top:4px;">Created ${escapeHtml(d.created_at ? formatIST(d.created_at) : '')} · Last seen ${escapeHtml(d.last_seen_at ? formatIST(d.last_seen_at) : 'never')}</div><div style="font-size:.76rem;color:${d.revoked_at ? '#fca5a5' : '#34d399'};">${d.revoked_at ? 'Revoked' : 'Active'}</div></div>${d.revoked_at ? '' : `<button class="btn btn-danger" onclick="revokeSmsDevice(${Number(d.id)})">Revoke</button>`}</div>`).join('');
        } catch (err) { content.innerHTML = `<div style="padding:20px;color:#fca5a5;">${escapeHtml(err.message || 'Could not load paired phones')}</div>`; }
    }
    async function revokeSmsDevice(deviceId) {
        if (!confirm('Revoke this device key? The app will stop forwarding SMS for this merchant.')) return;
        try {
            const res = await fetch('/api/user/merchant-connections/devices/revoke', {method:'POST',headers,body:JSON.stringify({device_id:Number(deviceId)})});
            const data = await res.json();
            if (!res.ok || !data.success) throw new Error(data.message || 'Could not revoke phone');
            showToast('Device key revoked', 'success');
            await showMerchantDevices(pairingConnectionId);
        } catch (err) { showToast(err.message || 'Could not revoke phone', 'error'); }
    }

    function providerIcon(provider) {
        const icons = { phonepe: '▣', gpay: 'G', paytm: 'P', bank: '₹' };
        return icons[String(provider || '').toLowerCase()] || '↔';
    }

    function merchantWebhookLabel(m) {
        if (m.last_webhook_status === 'verified') return 'Payment verified from SMS ' + escapeHtml(m.last_webhook_at || 'recently');
        if (m.last_webhook_status === 'received') return 'Webhook received ' + escapeHtml(m.last_webhook_at || 'recently');
        if (m.last_webhook_status === 'duplicate') return 'Duplicate UTR rejected';
        if (m.last_webhook_status === 'ambiguous') return 'Multiple matching orders';
        if (m.last_webhook_status === 'unmatched') return 'No matching pending order';
        return 'Waiting for SMS webhook';
    }

    function renderConnectedAccounts(connections) {
        if (!connections.length) return '<div style="color:var(--muted);font-size:.9rem;padding:24px;text-align:center;">No connected merchants yet.</div>';
        const rows = connections.map(m => {
            const active = m.status === 'active';
            const provider = String(m.provider || '').toLowerCase();
            const webhookColor = ['received','verified'].includes(m.last_webhook_status) ? '#34d399' : (['duplicate','ambiguous','unmatched'].includes(m.last_webhook_status) ? '#fbbf24' : 'var(--muted)');
            return `<tr style="border-top:1px solid var(--border);">
                <td style="padding:14px 10px;"><div style="display:flex;align-items:center;gap:10px;"><span style="display:grid;place-items:center;width:34px;height:34px;border-radius:10px;background:${provider === 'phonepe' ? '#2563eb' : provider === 'paytm' ? '#06b6d4' : '#334155'};color:#fff;font-weight:900;">${providerIcon(provider)}</span><div><b>${escapeHtml(m.merchant_name)}</b><div style="color:var(--muted);font-size:.76rem;margin-top:3px;">${escapeHtml((m.provider || '').toUpperCase())}</div></div></div></td>
                <td style="padding:14px 10px;font-family:'Space Mono', monospace;font-size:.82rem;">${escapeHtml(m.upi_id)}<div style="color:#60a5fa;font-family:inherit;font-size:.7rem;margin-top:4px;">${escapeHtml(m.registered_mobile)}</div></td>
                <td style="padding:14px 10px;color:var(--muted);font-size:.82rem;">Unlimited<div style="color:var(--muted);font-size:.72rem;margin-top:4px;">Vol: ₹1.00</div></td>
                <td style="padding:14px 10px;"><button class="btn btn-outline" style="padding:5px 9px;font-size:.72rem;" onclick="toggleMerchantConnection(${m.id}, ${active ? 'false' : 'true'})">${active ? '● Active' : '○ Paused'}</button><div style="color:${webhookColor};font-size:.7rem;margin-top:5px;max-width:150px;">${merchantWebhookLabel(m)}</div></td>
                <td style="padding:14px 10px;font-size:.78rem;">${m.is_primary == 1 ? '<span class="badge badge-success">Primary</span>' : (active ? `<button class="btn btn-outline" style="padding:4px 8px;font-size:.7rem;" onclick="setPrimaryMerchant(${m.id})">Set Primary</button>` : '<span style="color:var(--muted);">Disabled in Route</span>')}</td>
                <td style="padding:14px 10px;white-space:nowrap;">${active ? `<button class="btn btn-primary" style="padding:6px 9px;margin-right:4px;" onclick="manualMerchantSetup(${m.id})">Manual setup</button>` : ''}<button class="btn btn-outline" style="padding:6px 9px;margin-right:4px;" onclick="selectZentroPromptMerchant(${m.id})">✦ Pay Connect</button>${['unmatched','received','ambiguous'].includes(m.last_webhook_status) ? `<button class="btn btn-outline" style="padding:6px 9px;margin-right:4px;" onclick="recheckLastMerchantSms(${m.id})">Recheck last SMS</button>` : ''}<button class="btn btn-outline" style="padding:6px 9px;margin-right:4px;" onclick="showMerchantDevices(${m.id})">Devices</button><button class="btn btn-outline" style="padding:6px 9px;margin-right:4px;" title="View details" onclick="viewMerchantConnection(${m.id})">◉</button><button class="btn btn-danger" style="padding:6px 9px;" title="Delete" onclick="deleteMerchantConnection(${m.id})">⌫</button></td>
            </tr>`;
        }).join('');
        return `<table style="width:100%;min-width:900px;border-collapse:collapse;"><thead><tr style="color:var(--muted);font-size:.72rem;text-transform:uppercase;letter-spacing:.08em;text-align:left;"><th style="padding:10px;">Gateway Profile</th><th style="padding:10px;">UPI Identity</th><th style="padding:10px;">Limit & Volume</th><th style="padding:10px;">Status</th><th style="padding:10px;">Primary / Route</th><th style="padding:10px;text-align:right;">Actions</th></tr></thead><tbody>${rows}</tbody></table>`;
    }

    function toggleSmartRouting(enabled) { localStorage.setItem('zentro_smart_routing', enabled ? '1' : '0'); const select = document.getElementById('pl-merchant'); if (select) select.disabled = !enabled; showToast(enabled ? 'Smart Routing enabled' : 'Smart Routing disabled', 'success'); }
    function initSmartRouting() { const enabled = localStorage.getItem('zentro_smart_routing') !== '0'; const toggle = document.getElementById('smart-routing-toggle'); const select = document.getElementById('pl-merchant'); if (toggle) toggle.checked = enabled; if (select) select.disabled = !enabled; }
    async function setPrimaryMerchant(id) { try { const res = await fetch('/api/user/merchant-connections/set-primary', { method: 'POST', headers, body: JSON.stringify({ id }) }); const data = await res.json(); if (!data.success) throw new Error(data.message || 'Could not set primary'); showToast('Primary route updated', 'success'); await loadMerchantConnections(); await loadMerchantOptions(document.getElementById('pl-merchant')?.value || ''); } catch (err) { showToast(err.message || 'Could not set primary', 'error'); } }
    async function deleteMerchantConnection(id) { if (!confirm('Delete this merchant connection?')) return; try { const res = await fetch('/api/user/merchant-connections/delete', { method: 'POST', headers, body: JSON.stringify({ id }) }); const data = await res.json(); if (!data.success) throw new Error(data.message || 'Could not delete merchant'); showToast('Merchant deleted', 'success'); await loadMerchantConnections(); await loadMerchantOptions(); } catch (err) { showToast(err.message || 'Could not delete merchant', 'error'); } }
    async function recheckLastMerchantSms(id) { try { const res = await fetch('/api/user/merchant-connections/recheck-last-sms', { method: 'POST', headers, body: JSON.stringify({ id }) }); const raw = await res.text(); let data; try { data = raw ? JSON.parse(raw) : {}; } catch (_) { throw new Error(`Invalid backend response (${res.status})`); } if (!res.ok || !data.success) throw new Error(data.message || `SMS recheck failed (${res.status})`); showToast(`Payment verified · ${data.order_id} · ₹${Number(data.amount).toFixed(2)}`, 'success'); await loadMerchantConnections(); setTimeout(() => window.location.reload(), 900); } catch (err) { showToast(err.message || 'Could not recheck SMS', 'error'); } }
    function viewMerchantConnection(id) { const m = window.__zentroMerchants?.find(x => Number(x.id) === Number(id)); if (!m) return; showToast(`${m.provider.toUpperCase()} · ${m.upi_id} · ${m.sender_filter}`, 'success'); }

    function populateZentroPromptMerchants(connections) {
        const select = document.getElementById('zentro-prompt-merchant');
        if (!select) return;
        select.innerHTML = '<option value="">Select connected merchant</option>' + connections.map(m => `<option value="${Number(m.id)}">${escapeHtml(m.merchant_name || 'Merchant')} · ${escapeHtml(m.upi_id || '')}</option>`).join('');
    }

    function selectZentroPromptMerchant(id) {
        const select = document.getElementById('zentro-prompt-merchant');
        if (select) select.value = String(id);
        document.getElementById('zentro-prompt-result')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        showToast('Merchant selected for ZENTRO Pay Connect', 'success');
    }

    function generateZentroAiPrompt() {
        const id = Number(document.getElementById('zentro-prompt-merchant')?.value || 0);
        const merchant = (window.__zentroMerchants || []).find(m => Number(m.id) === id);
        if (!merchant) return showToast('Select a connected merchant first', 'error');
        const base = 'https://zero-x-fam-api.vuna.in';
        const provider = String(merchant.provider || 'upi').toUpperCase();
        const webhook = merchant.webhook_url || zentroWebhookUrl;
        const prompt = `I need to integrate ZENTRO Pay into my website checkout.\n\nCONNECTED MERCHANT PROFILE\n- Merchant profile: ${merchant.merchant_name || 'ZENTRO Merchant'}\n- Provider: ${provider}\n- Merchant UPI ID: ${merchant.upi_id || ''}\n- Registered mobile: ${merchant.registered_mobile || ''}\n- SMS sender filter: ${merchant.sender_filter || ''}\n- Merchant status: ${merchant.status || 'active'}\n\nGATEWAY DETAILS\n- Gateway base URL: ${base}\n- SMS Forwarder webhook: ${webhook}\n- QR/order endpoint: GET ${base}/api/qr\n- Verification endpoint: GET ${base}/api/verify_order\n- Payment page format: ${base}/pay/{slug}\n\nIMPORTANT ARCHITECTURE\nThe SMS Forwarder Android app already reads the merchant payment SMS and sends it to the gateway webhook. Do not create another SMS webhook inside my website. The website only creates a payment order, displays the QR, and verifies the order status.\n\nREQUIRED FLOW\n1. Create a local pending order in my website database.\n2. From the backend only, call ${base}/api/qr with query parameters api_key, upi=${merchant.upi_id || 'MERCHANT_UPI'}, amount, and optional redirect_url.\n3. Save the returned data.order_id and the actual returned data.amount. The gateway may add paise to avoid duplicate pending amounts, so always use the returned amount.\n4. Display data.qr_url to the customer with a 10-minute expiry timer.\n5. Poll ${base}/api/verify_order?order_id=GATEWAY_ORDER_ID every 4 seconds through my own backend proxy.\n6. Keep the local order pending while the gateway returns status=pending.\n7. Only when status=success, verify the gateway order_id and returned amount, then mark my local order as paid and fulfill the product/service exactly once.\n8. Save transaction_id, utr, sender_name and payment_time_ist. Make fulfillment idempotent to prevent duplicate credits.\n9. Stop polling and mark the order expired/failed when the gateway returns an error or expires.\n\nSECURITY REQUIREMENTS\n- Never expose the ZENTRO API key in frontend code, HTML, browser storage, logs or URLs visible to customers.\n- Read it from the server environment variable ZENTRO_API_KEY.\n- Never expose device tokens, database credentials or JWT secrets.\n- Never trust a redirect, query parameter, QR display or frontend button as payment proof.\n- Add backend timeout, error handling, rate limiting, CSRF protection and duplicate-payment protection.\n- Use a server-side database transaction for successful fulfillment.\n\nENVIRONMENT VARIABLES\nZENTRO_GATEWAY_BASE_URL=${base}\nZENTRO_API_KEY=configure_this_only_on_the_server\nZENTRO_MERCHANT_UPI=${merchant.upi_id || ''}\n\nBuild this integration for my existing website stack, preserve the current UI, and first inspect the existing checkout/order schema before writing code. Do not hardcode secrets. Return the exact files changed and setup steps.`;
        const output = document.getElementById('zentro-ai-prompt');
        const result = document.getElementById('zentro-prompt-result');
        if (output) output.value = prompt;
        if (result) { result.style.display = 'block'; result.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
        showToast('AI integration prompt generated', 'success');
    }

    function copyZentroAiPrompt() {
        const text = document.getElementById('zentro-ai-prompt')?.value || '';
        if (!text) return showToast('Generate a prompt first', 'error');
        navigator.clipboard?.writeText(text).then(() => showToast('Prompt copied to clipboard', 'success'));
    }

    function downloadZentroAiPrompt() {
        const text = document.getElementById('zentro-ai-prompt')?.value || '';
        if (!text) return showToast('Generate a prompt first', 'error');
        const blob = new Blob([text], { type: 'text/plain;charset=utf-8' });
        const link = document.createElement('a'); link.href = URL.createObjectURL(blob); link.download = 'zentro-pay-connect-integration-prompt.txt'; link.click(); URL.revokeObjectURL(link.href);
    }

    async function loadMerchantConnections() {
        const list = document.getElementById('merchant-connections-list');
        if (!list || previewMode) return;
        try {
            const res = await fetch('/api/user/merchant-connections/list', { headers });
            const raw = await res.text();
            const data = raw ? JSON.parse(raw) : { success: false, message: 'Empty merchant list response' };
            if (!res.ok || !data.success) throw new Error(data.message || 'Could not load merchants');
            const connections = Array.isArray(data.connections) ? data.connections : [];
            window.__zentroMerchants = connections;
            const activeCount = connections.filter(m => m.status === 'active').length;
            document.getElementById('merchant-connection-status').className = activeCount ? 'badge badge-success' : 'badge badge-danger';
            document.getElementById('merchant-connection-status').textContent = activeCount ? `${activeCount} Profiles Active` : 'No Active Profiles';
            list.innerHTML = renderConnectedAccounts(connections);
            populateZentroPromptMerchants(connections);
        } catch (err) { list.innerHTML = `<div style="color:#fca5a5;font-size:.9rem;">Could not load connected accounts: ${escapeHtml(err.message || 'API request failed')}</div>`; }
    }


    // ---- ZENTRO IST TIME HELPERS ------------------------------------------
    // (Offsets are detected live from the server clock, see ZENTRO SERVER CLOCK SYNC.) Server sends wall-clock strings with no zone ("2026-10-17 11:05:32" or
    // "17-10-2026 11:05:32"). They are ALWAYS Indian Standard Time (UTC+05:30).
    // Never feed them to new Date(str): the browser would assume the viewer's
    // own zone and show a different time. We parse them as IST explicitly and
    // always print in the viewer's own timezone, so every country sees its own exact local time.
    function parseServerTime(value) {
        if (value === null || value === undefined || value === '') return null;
        if (value instanceof Date) return isNaN(value) ? null : value;
        if (typeof value === 'number') return new Date(value < 1e12 ? value * 1000 : value);
        const s = String(value).trim();
        if (/\d{4}-\d{2}-\d{2}[T ]\d{2}:\d{2}(:\d{2}(\.\d+)?)?\s*(Z|[+-]\d{2}:?\d{2})$/i.test(s)) {
            const d = new Date(s.replace(' ', 'T')); return isNaN(d) ? null : d;
        }
        let y, mo, d, h = 0, mi = 0, se = 0, m, isDMY = false;
        if ((m = s.match(/^(\d{4})-(\d{2})-(\d{2})(?:[T ](\d{2}):(\d{2})(?::(\d{2}))?)?/))) {
            y = +m[1]; mo = +m[2]; d = +m[3]; h = +(m[4] || 0); mi = +(m[5] || 0); se = +(m[6] || 0);
        } else if ((m = s.match(/^(\d{2})-(\d{2})-(\d{4})(?:[T ](\d{2}):(\d{2})(?::(\d{2}))?)?/))) {
            isDMY = true; d = +m[1]; mo = +m[2]; y = +m[3]; h = +(m[4] || 0); mi = +(m[5] || 0); se = +(m[6] || 0);
        } else return null;
        const offMin = isDMY ? ZT_PHP_MIN : ZT_SQL_MIN; // dd-mm-yyyy is written by PHP, yyyy-mm-dd by MySQL
        return new Date(Date.UTC(y, mo - 1, d, h, mi, se) - offMin * 60000);
    }
    // Clear Indian-time display: "Sat, 17 Oct 2026 · 11:05 AM" (weekday, date, month, hour, minute; no seconds, no suffix).
    function istParts(d) {
        const f = o => new Intl.DateTimeFormat('en-IN', o).format(d);
        const time = f({ hour: 'numeric', minute: '2-digit', hour12: true }).replace(/\bam\b/i, 'AM').replace(/\bpm\b/i, 'PM');
        return { weekday: f({ weekday: 'long' }), weekdayShort: f({ weekday: 'short' }), day: f({ day: 'numeric' }), month: f({ month: 'short' }), year: f({ year: 'numeric' }), time };
    }
    function formatIST(value) {
        const d = parseServerTime(value);
        if (!d) return value ? String(value) : '—';
        const p = istParts(d);
        return `${p.weekdayShort}, ${p.day} ${p.month} ${p.year} · ${p.time}`;
    }
    function istCell(value) {
        const d = parseServerTime(value);
        if (!d) return value ? String(value) : '—';
        const p = istParts(d);
        return { weekday: p.weekday, weekdayShort: p.weekdayShort, date: `${p.day} ${p.month} ${p.year}`, shortDate: `${p.day} ${p.month}`, time: p.time };
    }
    function formatISTDate(value) {
        const d = parseServerTime(value);
        if (!d) return value ? String(value) : '—';
        return new Intl.DateTimeFormat('en-IN', { day: 'numeric', month: 'short', year: 'numeric' }).format(d);
    }

    function escapeHtml(value) { return String(value ?? '').replace(/[&<>"']/g, ch => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[ch])); }

    async function connectMerchant() {
        const btn = document.getElementById('btn-connect-merchant');
        const payload = { merchant_name: document.getElementById('merchant-name').value.trim(), provider: document.getElementById('merchant-provider').value, upi_id: document.getElementById('merchant-connection-upi').value.trim(), registered_mobile: document.getElementById('merchant-mobile').value.replace(/\D+/g, ''), sender_filter: document.getElementById('merchant-sender').value.trim() };
        const required = [
            ['merchant-name', payload.merchant_name, 'Merchant profile name'],
            ['merchant-connection-upi', payload.upi_id, 'UPI ID'],
            ['merchant-mobile', payload.registered_mobile, 'Registered mobile number'],
            ['merchant-sender', payload.sender_filter, 'Bank SMS sender filter']
        ];
        const missing = required.find(([, value]) => !value);
        if (missing) { const field = document.getElementById(missing[0]); field.focus(); field.style.borderColor = '#f87171'; return showToast(`${missing[2]} is required`, 'error'); }
        if (!payload.upi_id.includes('@')) { const field = document.getElementById('merchant-connection-upi'); field.focus(); field.style.borderColor = '#f87171'; return showToast('Enter a valid UPI ID, including @', 'error'); }
        if (payload.registered_mobile.length < 10 || payload.registered_mobile.length > 15) { const field = document.getElementById('merchant-mobile'); field.focus(); field.style.borderColor = '#f87171'; return showToast('Enter a valid mobile number (10–15 digits)', 'error'); }
        required.forEach(([id]) => { document.getElementById(id).style.borderColor = ''; });
        btn.disabled = true; btn.innerHTML = "<span class='loader' style='width:16px;height:16px;border-width:2px;'></span> Saving profile...";
        try {
            if (previewMode) {
                document.getElementById('merchant-connection-status').className = 'badge badge-success'; document.getElementById('merchant-connection-status').textContent = 'Preview Connected';
                document.getElementById('merchant-connection-result').style.display = 'block'; document.getElementById('merchant-connection-result').innerHTML = '<b>Preview profile saved.</b><br>In the live dashboard, use Manual setup to create a device key for the Android app.'; showToast('Preview profile saved', 'success');
            } else {
                const res = await fetch('/api/user/merchant-connections/save', { method: 'POST', headers, body: JSON.stringify(payload) });
                const raw = await res.text();
                let data;
                try { data = raw ? JSON.parse(raw) : null; } catch (parseError) { throw new Error(`Gateway returned an invalid response (${res.status}). Check the API route and server error log.`); }
                if (!res.ok || !data) throw new Error(data?.message || `Connection failed (${res.status})`);
                if (!data.success) throw new Error(data.message || 'Connection failed');
                document.getElementById('merchant-connection-status').className = 'badge badge-success'; document.getElementById('merchant-connection-status').textContent = 'Profile saved · pair phone';
                document.getElementById('merchant-webhook').value = zentroWebhookUrl; document.getElementById('merchant-connection-result').style.display = 'block'; document.getElementById('merchant-connection-result').innerHTML = '<b>Profile saved. SMS receiver is not paired yet.</b><br>Use <b>Manual setup</b> in Connected Accounts, then enter its sender suffix and device key in the Android app.'; showToast('Merchant profile saved; UPI added to Payment Links', 'success');
                await loadMerchantConnections();
                await loadMerchantOptions(payload.upi_id);
            }
        } catch (err) { showToast(err.message || 'Connection failed', 'error'); }
        btn.disabled = false; btn.textContent = 'Save merchant profile';
    }

    async function generateKey() {
        const btn = document.getElementById('btn-connect');
        const merchant_upi = document.getElementById('merchant-upi').value.trim();
        
        btn.innerHTML = "<span class='loader' style='width:16px;height:16px;border-width:2px;'></span> Connecting..."; btn.disabled = true;
        try {
            const res = await fetch('/api/user/keys/generate', {
                method: 'POST', headers,
                body: JSON.stringify({ merchant_upi })
            });
            const data = await res.json();
            if (data.success) {
                showToast("Connected Successfully! Reloading...", "success");
                setTimeout(() => window.location.reload(), 2000);
            } else { 
                showToast(data.message, "error"); 
            }
        } catch (err) {
            showToast("Network error. Please try again.", "error");
        }
        btn.innerHTML = "Generate ZENTRO Key"; btn.disabled = false;
    }

    async function deleteKey() {
        if(!confirm("Are you sure? You will lose access to verify payments.")) return;
        try {
            const res = await fetch('/api/user/keys/delete', { method: 'POST', headers });
            if ((await res.json()).success) window.location.reload();
        } catch (err) {}
    }

    async function savePassword() {
        const p1 = document.getElementById('new-pwd').value;
        const p2 = document.getElementById('confirm-pwd').value;
        if (p1 !== p2) return alert("Passwords do not match");
        if (p1.length < 6) return alert("Password too short");
        
        try {
            const res = await fetch('/api/user/profile/update', { method: 'POST', headers, body: JSON.stringify({ password: p1 }) });
            if ((await res.json()).success) {
                alert("Password updated!");
                document.getElementById('new-pwd').value = '';
                document.getElementById('confirm-pwd').value = '';
            }
        } catch(err){}
    }

    async function saveAvatar() {
        const url = document.getElementById('avatar-url-input').value;
        if(!url) return;
        try {
            const res = await fetch('/api/user/profile/update', { method: 'POST', headers, body: JSON.stringify({ avatar_url: url }) });
            if ((await res.json()).success) {
                document.getElementById('profile-avatar-preview').src = url;
                document.getElementById('sidebar-avatar').src = url;
                alert("Avatar updated!");
            }
        } catch(err){}
    }

    function copyToClipboard(id) {
        const copyText = document.getElementById(id);
        copyText.select(); copyText.setSelectionRange(0, 99999);
        navigator.clipboard.writeText(copyText.value);
        
        // Show success animation
        const originalBg = copyText.style.background;
        copyText.style.background = 'rgba(16, 185, 129, 0.2)';
        setTimeout(() => copyText.style.background = originalBg, 500);
        showToast("Key copied!", "success");
    }
    
    function copyText(text) {
        navigator.clipboard.writeText(text);
        showToast("Link copied!", "success");
    }
    
    function showToast(message, type="success") {
        const toast = document.getElementById('toast');
        document.getElementById('toast-msg').innerText = message;
        document.getElementById('toast-icon').innerText = type === 'success' ? '✅' : '❌';
        
        if(type === 'error') toast.classList.add('error');
        else toast.classList.remove('error');
        
        toast.classList.add('show');
        setTimeout(() => toast.classList.remove('show'), 4000);
    }

    let pollingInterval = null;
    function startPlanPolling() {
        if (pollingInterval) return;
        pollingInterval = setInterval(async () => {
            try {
                const res = await fetch('/api/plans/verify_purchase', { method: 'POST', headers });
                const data = await res.json();
                if (data.success && data.purchases_processed > 0) {
                    showToast(data.kind === 'topup' ? `+${data.added} transactions added to your plan.` : `Monthly plan activated. Your quota has been updated.`, "success");
                    if (data.subscription) renderSubscriptionQuota(data.subscription);
                    loadDashboard(); // Refresh quota
                    loadPlans();
                    clearInterval(pollingInterval);
                    pollingInterval = null;
                }
            } catch(e) {}
        }, 3000);
        
        setTimeout(() => { if (pollingInterval) { clearInterval(pollingInterval); pollingInterval = null; } }, 300000);
    }

    if (!previewMode) startPlanPolling();

    // Initialize
    if (previewMode) loadPreviewDashboard(); else loadDashboard();
    if (requestedTab === 'plans') switchTab('plans');
    initSmartRouting();
    initSmsReceiverCard();
    loadMerchantOptions();
    loadMerchantConnections();
    loadTransactionHistory();
</script>

<script id="mobile-table-labels">
(function(){
  const tableSelector='#tab-dashboard table,#tab-transaction-history table,#tab-payment-links #links-table,#tab-connect-merchants #merchant-connections-list table';
  function applyLabels(root=document){
    root.querySelectorAll(tableSelector).forEach(table=>{
      const labels=[...table.querySelectorAll('thead th')].map(th=>th.textContent.trim());
      table.querySelectorAll('tbody tr').forEach(row=>{
        const cells=[...row.children].filter(cell=>cell.tagName==='TD');
        if(cells.length===1&&cells[0].hasAttribute('colspan'))return;
        cells.forEach((cell,index)=>{if(!cell.hasAttribute('data-label'))cell.setAttribute('data-label',labels[index]||`Column ${index+1}`)});
      });
    });
  }
  applyLabels();
  const observer=new MutationObserver(()=>requestAnimationFrame(()=>applyLabels()));
  ['#recent-transactions-tbody','#history-tbody','#links-table','#merchant-connections-list'].forEach(selector=>{
    const target=document.querySelector(selector);if(target)observer.observe(target,{childList:true,subtree:true});
  });
})();
</script>

<div id="zp-modal" role="dialog" aria-modal="true" aria-labelledby="zp-title">
  <div class="zp-box">
    <div class="zp-ico">🔒</div>
    <h3 id="zp-title">Feature locked</h3>
    <p id="zp-msg">Please buy subscription plan first to unlock this feature.</p>
    <div class="zp-actions"><button class="zp-btn" type="button" id="zp-buy">View plans · from ₹499</button><button class="zp-ghost" type="button" id="zp-close">Not now</button></div>
  </div>
</div>
<script id="zentro-lock-addon">
(function(){
  var LOCKED_TABS={'payment-links':'Payment Links','transaction-history':'Transaction History','api-keys':'API Keys','integrations':'Integrations','connect-merchants':'Connect Merchants'};
  var topups=[];
  function esc(v){return String(v==null?'':v).replace(/[&<>"']/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})}
  function unlocked(){var s=currentSubscription;return !!s&&['active','admin'].indexOf(s.status)>-1}
  function isActive(){return !!currentSubscription&&currentSubscription.status==='active'}
  function modal(name,msg){
    hide();
    origSwitch('plans');
    var t=document.getElementById('tab-plans');
    var n=document.getElementById('zp-plan-notice');
    if(!n&&t){n=document.createElement('div');n.id='zp-plan-notice';n.style.cssText='margin:0 0 18px;padding:16px 18px;border-radius:18px;border:1px solid rgba(245,192,74,.55);background:linear-gradient(120deg,rgba(245,192,74,.16),rgba(139,124,255,.18));font-weight:700;line-height:1.5';t.insertBefore(n,t.firstChild)}
    if(n){n.innerHTML='🔒 '+(name?esc(name)+' locked hai. ':'')+'Unlock all features — please purchase any one plan.';n.style.display='block'}
    window.scrollTo(0,0);var mc=document.querySelector('.main-content');if(mc)mc.scrollTop=0;
    showToast('Unlock all features: please purchase any one plan','error');
  }
  function hide(){document.getElementById('zp-modal').classList.remove('show')}
  document.getElementById('zp-close').onclick=hide;
  document.getElementById('zp-modal').addEventListener('click',function(e){if(e.target.id==='zp-modal')hide()});
  document.getElementById('zp-buy').onclick=function(){hide();origSwitch('plans')};
  document.addEventListener('keydown',function(e){if(e.key==='Escape')hide()});
  var origSwitch=window.switchTab;
  window.switchTab=function(id){
    if(!previewMode&&LOCKED_TABS[id]&&!unlocked()){modal(LOCKED_TABS[id]);return}
    return origSwitch(id);
  };
  /* lock chips on sidebar + banner on dashboard */
  document.querySelectorAll('.nav-link').forEach(function(a){
    var m=(a.getAttribute('onclick')||'').match(/switchTab\('([^']+)'\)/);
    if(m&&LOCKED_TABS[m[1]]){a.setAttribute('data-zp-lock','1');var c=document.createElement('span');c.className='lock-chip';c.textContent='🔒 Locked';a.appendChild(c)}
  });
  var dash=document.getElementById('tab-dashboard');
  if(dash){var b=document.createElement('div');b.id='zp-lock-banner';b.innerHTML='<div><b>🔒 Gateway features are locked</b><span>Koi bhi ek plan purchase karo, sab features unlock ho jayenge.</span></div><button class="zp-btn" type="button" onclick="switchTab(\'plans\')" style="padding:12px 20px;cursor:pointer">Buy plan · ₹499</button>';dash.insertBefore(b,dash.children[1]||null)}
  var origRender=window.renderSubscriptionQuota;
  window.renderSubscriptionQuota=function(s){
    origRender(s);
    document.body.classList.toggle('zp-locked',!previewMode&&!unlocked());var pn=document.getElementById('zp-plan-notice');if(pn&&unlocked())pn.style.display='none';
    renderTopups();
  };
  /* top-up packs */
  function renderTopups(){
    var g=document.getElementById('zp-topup-grid');if(!g||!topups.length)return;
    var ok=previewMode||isActive();
    g.innerHTML=topups.map(function(t,i){
      var per=(Number(t.price)/Number(t.quota)).toFixed(2);
      return '<div class="zp-topup'+(i===topups.length-1?' best':'')+'">'+(i===topups.length-1?'<span class="tag">BEST VALUE</span>':'')+
        '<div class="n">'+Number(t.quota)+'<small>transactions</small></div><div class="pr">₹'+Number(t.price)+'</div><div class="per">≈ ₹'+per+' per transaction</div>'+
        '<button class="zp-btn" type="button" '+(ok?'':'disabled ')+'onclick="zpBuyTopup('+Number(t.id)+')">'+(ok?'Buy '+Number(t.quota)+' transactions · ₹'+Number(t.price):'Buy a plan first')+'</button></div>';
    }).join('');
  }
  window.zpBuyTopup=async function(id){
    if(previewMode){showToast('Preview mode: payment disabled.','error');return}
    if(!isActive()){modal('Extra transactions','Buy or renew a monthly plan first. Extra transactions sirf active plan par add hote hain.');return}
    var t=topups.find(function(x){return Number(x.id)===Number(id)});if(!t)return;
    if(!confirm('Pay ₹'+t.price+' for '+t.quota+' extra transactions?'))return;
    try{
      var r=await fetch('/api/plans/purchase',{method:'POST',headers:headers,body:JSON.stringify({plan_id:id,topup:1})});
      var d=await r.json();
      if(d.success&&d.payment_url){location.href=d.payment_url}else{showToast(d.message||'Could not start payment.','error')}
    }catch(e){showToast('Error communicating with server.','error')}
  };
  async function loadTopups(){
    if(previewMode){topups=[{id:101,quota:25,price:10},{id:102,quota:80,price:50}];renderTopups();return}
    try{var r=await fetch('/api/plans/topups',{headers:headers});var d=await r.json();if(d.success){topups=d.topups||[];renderTopups()}}catch(e){}
  }
  loadTopups();
  if(currentSubscription)window.renderSubscriptionQuota(currentSubscription);
  /* if a locked tab was open via ?tab= link, bounce to plans */
  var rt=new URLSearchParams(location.search).get('tab');if(rt&&LOCKED_TABS[rt]){setTimeout(function(){if(!unlocked()&&!previewMode)modal(LOCKED_TABS[rt])},1500)}
  /* server says locked (402) -> show the same popup */
  var of=window.fetch;window.fetch=function(){return of.apply(this,arguments).then(function(res){if(res&&res.status===402){modal('',null)}return res})};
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
