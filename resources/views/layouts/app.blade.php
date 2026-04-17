<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'UAHB Cloud Academy')</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root{
          --bg:#f4faf6;--bg2:#ffffff;--bg3:#eaf5ee;--card:#ffffff;--card2:#f4faf6;
          --border:rgba(0,0,0,0.07);--border2:rgba(0,0,0,0.12);
          --text:#0d1f15;--text2:#4a6358;--text3:#8aaa97;
          --uahb:#1a8a4a;--uahb2:#146e3a;--uahb3:#22c065;--uahb-light:#e6f5ec;
          --blue:#2563eb;--green:#16a34a;--red:#dc2626;
          --amber:#d97706;--purple:#7c3aed;--teal:#0d9488;
          --pink:#db2777;--orange:#ea580c;--cyan:#0891b2;--lime:#65a30d;
          --indigo:#4f46e5;
          --shadow:0 1px 3px rgba(0,0,0,0.07),0 1px 2px rgba(0,0,0,0.04);
          --shadow-md:0 4px 6px rgba(0,0,0,0.06),0 2px 4px rgba(0,0,0,0.04);
          --shadow-lg:0 10px 20px rgba(0,0,0,0.07),0 4px 6px rgba(0,0,0,0.04);
          --fh:'Plus Jakarta Sans',sans-serif;
          --fb:'Plus Jakarta Sans',sans-serif;
          --fm:'JetBrains Mono',monospace;
          --r:14px;--rs:9px;
        }
        *{box-sizing:border-box;margin:0;padding:0}
        html{scroll-behavior:smooth}
        body{font-family:var(--fb);background:var(--bg);color:var(--text);min-height:100vh;font-size:14.5px;line-height:1.6}
        #app{display:flex;min-height:100vh}
        .sidebar{
          width:245px;min-width:245px;background:#fff;
          border-right:1px solid var(--border);
          display:flex;flex-direction:column;
          position:fixed;height:100vh;top:0;left:0;z-index:100;
          overflow-y:auto;box-shadow:var(--shadow);
        }
        .sb-logo{padding:1.1rem 1.1rem .8rem;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:9px}
        .sb-logo-mark{
          width:32px;height:32px;border-radius:8px;
          background:linear-gradient(135deg,#1a8a4a,#22c065);
          display:flex;align-items:center;justify-content:center;
          font-family:var(--fh);font-size:12px;font-weight:800;color:#fff;
        }
        .sb-logo-text{font-family:var(--fh);font-size:13.5px;font-weight:800;color:var(--text);letter-spacing:-0.3px}
        .sb-logo-sub{font-size:10px;color:var(--text3);margin-top:1px}
        .sb-user{padding:.75rem 1rem;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:9px}
        .sb-avatar{
          width:33px;height:33px;border-radius:50%;
          background:linear-gradient(135deg,#1a8a4a,#22c065);
          display:flex;align-items:center;justify-content:center;
          font-family:var(--fh);font-size:11px;font-weight:700;color:#fff;flex-shrink:0;
        }
        .sb-uname{font-size:12.5px;font-weight:600;color:var(--text);flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .sb-role{font-size:10px;padding:2px 7px;border-radius:10px;font-weight:700}
        .sb-role.admin{background:var(--uahb-light);color:var(--uahb)}
        .sb-role.bachelor{background:#eff6ff;color:var(--blue)}
        .sb-role.master{background:#f5f3ff;color:var(--purple)}
        .nav-sec{padding:.75rem .75rem .25rem}
        .nav-lbl{font-size:10px;font-weight:700;letter-spacing:1.2px;color:var(--text3);text-transform:uppercase;padding:0 .5rem .4rem}
        .nav-item{
          display:flex;align-items:center;gap:9px;padding:8px 11px;
          border-radius:var(--rs);cursor:pointer;color:var(--text2);
          font-size:13px;font-weight:500;transition:all .15s;margin-bottom:2px;
        }
        a.nav-item{text-decoration:none}
        .nav-item:hover{background:var(--bg3);color:var(--text)}
        .nav-item.active{background:var(--uahb-light);color:var(--uahb);font-weight:700}
        .nav-icon{font-size:15px;min-width:18px;text-align:center}
        .sb-bottom{margin-top:auto;padding:.75rem;border-top:1px solid var(--border)}
        .btn-logout{
          width:100%;padding:8px;border-radius:var(--rs);background:#fff;
          border:1.5px solid var(--border2);color:var(--text2);
          font-family:var(--fb);font-size:13px;font-weight:500;cursor:pointer;transition:all .15s;
        }
        .btn-logout:hover{border-color:#fca5a5;color:var(--red);background:#fff5f5}
        .main{margin-left:245px;flex:1}
        .topbar{
          background:#fff;border-bottom:1px solid var(--border);
          padding:.875rem 1.75rem;display:flex;align-items:center;
          justify-content:space-between;position:sticky;top:0;z-index:50;box-shadow:var(--shadow);
        }
        .topbar-title{font-family:var(--fh);font-size:16px;font-weight:700;color:var(--text)}
        .topbar-right{display:flex;align-items:center;gap:8px}
        .xp-badge{
          background:var(--bg3);border:1.5px solid rgba(26,138,74,0.2);
          padding:4px 11px;border-radius:20px;font-size:12px;font-weight:500;color:var(--text2);
        }
        .xp-badge span{color:var(--uahb);font-weight:700}
        .screen{display:none;padding:1.75rem;animation:fadeUp .2s ease}
        .screen.active{display:block}
        @keyframes fadeUp{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:translateY(0)}}
        .card{background:#fff;border:1.5px solid var(--border);border-radius:var(--r);padding:1.25rem;box-shadow:var(--shadow)}
        .card-title{font-size:11px;font-weight:700;color:var(--text2);text-transform:uppercase;letter-spacing:1.2px;margin-bottom:1rem}
        .sec-title{font-family:var(--fh);font-size:22px;font-weight:800;margin-bottom:.3rem;letter-spacing:-.3px}
        .sec-sub{font-size:13px;color:var(--text2);margin-bottom:1.5rem}
        .grid-4{display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.5rem}
        .grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:1.25rem}
        .grid-2{display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;margin-bottom:1.25rem}
        .btn{padding:9px 18px;border-radius:var(--rs);font-family:var(--fb);font-size:13px;font-weight:600;cursor:pointer;border:1.5px solid transparent;transition:all .15s;display:inline-flex;align-items:center;gap:6px}
        .btn-primary{background:linear-gradient(135deg,#1a8a4a,#22c065);color:#fff;border:none;box-shadow:0 2px 8px rgba(26,138,74,0.25)}
        .btn-primary:hover{background:linear-gradient(135deg,#146e3a,#1a8a4a);transform:translateY(-1px)}
        .btn-secondary{background:#fff;border-color:var(--border2);color:var(--text);box-shadow:var(--shadow)}
        .btn-secondary:hover{background:var(--bg3);border-color:var(--text3)}
        .btn-danger{background:#fff5f5;border-color:#fca5a5;color:var(--red)}
        .btn-danger:hover{background:#fee2e2}
        .btn-sm{padding:5px 12px;font-size:12px}
        .btn-success{background:#f0fdf4;border-color:#86efac;color:var(--green)}
        .tbl{width:100%;border-collapse:collapse}
        .tbl th{font-size:11px;text-transform:uppercase;letter-spacing:.8px;color:var(--text3);font-weight:700;padding:9px 12px;border-bottom:1.5px solid var(--border);text-align:left;background:var(--bg3)}
        .tbl td{padding:11px 12px;border-bottom:1px solid var(--border);font-size:13px;color:var(--text)}
        .pill{display:inline-block;padding:3px 9px;border-radius:20px;font-size:11px;font-weight:600}
        .pill-green{background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0}
        .pill-red{background:#fff5f5;color:#dc2626;border:1px solid #fecaca}
        .pill-amber{background:#fffbeb;color:#b45309;border:1px solid #fde68a}
        .pill-blue{background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe}
        .pill-gray{background:var(--bg3);color:var(--text2);border:1px solid var(--border2)}
        .pill-purple{background:#f5f3ff;color:#6d28d9;border:1px solid #ddd6fe}
        .pill-uahb{background:var(--uahb-light);color:var(--uahb);border:1px solid rgba(26,138,74,0.25)}
        .prog-row{display:flex;align-items:center;gap:10px;margin-bottom:9px}
        .prog-name{font-size:12px;font-weight:600;color:var(--text);min-width:95px}
        .prog-bg{flex:1;height:7px;background:var(--bg3);border-radius:4px;overflow:hidden}
        .prog-fill{height:7px;border-radius:4px;transition:width .8s cubic-bezier(.4,0,.2,1)}
        .prog-pct{font-size:12px;color:var(--text2);font-weight:600;min-width:36px;text-align:right}
        .modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,0.35);backdrop-filter:blur(4px);z-index:200;display:none;align-items:center;justify-content:center}
        .modal-overlay.open{display:flex}
        .modal{background:#fff;border:1.5px solid var(--border);border-radius:16px;padding:2rem;width:100%;max-width:520px;max-height:90vh;overflow-y:auto;box-shadow:var(--shadow-lg)}
        .modal-title{font-family:var(--fh);font-size:18px;font-weight:800;margin-bottom:1.25rem;color:var(--text)}
        .modal-footer{display:flex;gap:8px;margin-top:1.5rem;justify-content:flex-end}
        .form-row{display:grid;grid-template-columns:1fr 1fr;gap:.75rem}
        .form-group{margin-bottom:1rem}
        .form-label{font-size:11.5px;color:var(--text2);font-weight:700;text-transform:uppercase;letter-spacing:.7px;margin-bottom:5px;display:block}
        .form-input{width:100%;background:#fff;border:1.5px solid var(--border2);border-radius:var(--rs);color:var(--text);padding:11px 14px;font-family:var(--fb);font-size:14px;outline:none;box-shadow:var(--shadow)}
        .search-bar{background:#fff;border:1.5px solid var(--border2);border-radius:var(--rs);color:var(--text);padding:9px 14px;font-family:var(--fb);font-size:13px;outline:none;width:260px;box-shadow:var(--shadow)}
        .toolbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;flex-wrap:wrap;gap:.5rem}
        .cfg-sel{width:100%;background:#fff;border:1.5px solid var(--border2);border-radius:var(--rs);color:var(--text);padding:9px 12px;font-family:var(--fb);font-size:13px;outline:none;cursor:pointer;box-shadow:var(--shadow)}
        .quiz-config-card{max-width:780px;margin:0 auto;background:#fff;border:1.5px solid var(--border);border-radius:16px;padding:2rem;box-shadow:var(--shadow-md)}
        .qcfg-title{font-family:var(--fh);font-size:22px;font-weight:800;margin-bottom:.4rem;letter-spacing:-.3px}
        .qcfg-sub{font-size:13px;color:var(--text2);margin-bottom:1.75rem}
        .topic-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(130px,1fr));gap:8px;margin-bottom:1.5rem}
        .cfg-row{display:grid;grid-template-columns:1fr 1fr 1fr;gap:.75rem;margin-bottom:1.25rem}
        .cfg-lbl{font-size:11px;color:var(--text2);font-weight:700;text-transform:uppercase;letter-spacing:.7px;margin-bottom:5px}
        .btn-launch{width:100%;padding:14px;border-radius:var(--rs);background:linear-gradient(135deg,#1a8a4a,#22c065);color:#fff;border:none;font-family:var(--fh);font-size:15px;font-weight:800;cursor:pointer}
        .quiz-hdr{background:#fff;border:1.5px solid var(--border);border-radius:var(--r);padding:.875rem 1.25rem;display:flex;align-items:center;gap:14px;max-width:860px;margin:0 auto 1.25rem;box-shadow:var(--shadow)}
        .qh-counter{font-size:12px;color:var(--text2);font-weight:600;min-width:70px}
        .qh-prog{flex:1;height:5px;background:var(--bg3);border-radius:3px}
        .qh-fill{height:5px;background:var(--uahb);border-radius:3px}
        .qh-timer{font-family:var(--fm);font-size:13px;font-weight:500;background:var(--bg3);border:1.5px solid var(--border2);padding:4px 11px;border-radius:var(--rs);white-space:nowrap;color:var(--text)}
        .qh-score{font-size:12px;color:var(--text3);font-weight:600;min-width:55px;text-align:right}
        .q-wrap{max-width:860px;margin:0 auto}
        .quiz-nav{max-width:860px;margin:0 auto;display:flex;gap:10px}
        .res-hero{background:#fff;border:1.5px solid var(--border);border-radius:16px;padding:2rem;text-align:center;margin-bottom:1.25rem;max-width:760px;margin-left:auto;margin-right:auto;box-shadow:var(--shadow-md)}
        .res-grade{font-family:var(--fh);font-size:72px;font-weight:800;line-height:1;margin-bottom:.2rem;letter-spacing:-2px}
        .res-mention{font-size:16px;font-weight:700;margin-bottom:.4rem}
        .res-detail{font-size:13px;color:var(--text2)}
        .res-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:.75rem;margin-top:1.25rem}
        .rs-box{background:var(--bg3);border-radius:var(--rs);padding:.875rem;text-align:center;border:1px solid var(--border)}
        .rs-val{font-family:var(--fh);font-size:22px;font-weight:800;letter-spacing:-.3px}
        .rs-lbl{font-size:11px;color:var(--text3);margin-top:2px;font-weight:500}
        .empty{text-align:center;padding:3rem;color:var(--text3)}
        @media(max-width:900px){.sidebar{transform:translateX(-100%)}.main{margin-left:0}.grid-4{grid-template-columns:1fr 1fr}.grid-3{grid-template-columns:1fr}.cfg-row{grid-template-columns:1fr}}
    </style>
</head>
<body>
@yield('content')
</body>
</html>
