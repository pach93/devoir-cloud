<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'UAHB Cloud Academy')</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root{
          --bg:#f4faf6;--bg3:#eaf5ee;--border2:rgba(0,0,0,0.12);
          --text:#0d1f15;--text2:#4a6358;--text3:#8aaa97;
          --uahb:#1a8a4a;--uahb3:#22c065;--uahb-light:#e6f5ec;
          --red:#dc2626;--shadow:0 1px 3px rgba(0,0,0,0.07),0 1px 2px rgba(0,0,0,0.04);
          --fh:'Plus Jakarta Sans',sans-serif;--fb:'Plus Jakarta Sans',sans-serif;--rs:9px;
        }
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:var(--fb);background:var(--bg);color:var(--text);min-height:100vh;font-size:14.5px;line-height:1.6}
        #page-login{min-height:100vh;display:flex;background:var(--bg)}
        .login-left{
          flex:1;background:linear-gradient(150deg,#0a2918 0%,#0f3d22 35%,#0d2d3a 100%);
          display:flex;flex-direction:column;justify-content:center;padding:3rem;position:relative;overflow:hidden;
        }
        .login-left::before{content:'';position:absolute;top:-100px;right:-100px;width:420px;height:420px;border-radius:50%;background:radial-gradient(circle,rgba(26,138,74,0.25) 0%,transparent 70%)}
        .login-left::after{content:'';position:absolute;bottom:-60px;left:-60px;width:280px;height:280px;border-radius:50%;background:radial-gradient(circle,rgba(34,192,101,0.12) 0%,transparent 70%)}
        .ll-deco{position:absolute;top:50%;right:2.5rem;transform:translateY(-50%);opacity:0.04;font-size:280px;font-weight:800;color:#fff;font-family:var(--fh);pointer-events:none;letter-spacing:-10px;line-height:1}
        .ll-logo{display:flex;align-items:center;gap:12px;margin-bottom:2.5rem;position:relative;z-index:1}
        .ll-logo-mark{width:52px;height:52px;border-radius:13px;background:linear-gradient(135deg,#1a8a4a,#22c065);display:flex;align-items:center;justify-content:center;font-family:var(--fh);font-size:17px;font-weight:800;color:#fff}
        .ll-logo-text{font-family:var(--fh);font-size:20px;font-weight:800;color:#fff}
        .ll-logo-sub{font-size:11px;color:rgba(255,255,255,0.4);margin-top:1px}
        .ll-tagline{font-family:var(--fh);font-size:30px;font-weight:800;color:#fff;line-height:1.25;margin-bottom:1rem;position:relative;z-index:1}
        .ll-tagline em{font-style:normal;color:var(--uahb3)}
        .ll-desc{font-size:13.5px;color:rgba(255,255,255,0.5);max-width:340px;position:relative;z-index:1;line-height:1.75;margin-bottom:2rem}
        .ll-levels{display:flex;gap:8px;margin-bottom:1.5rem;position:relative;z-index:1}
        .ll-level{padding:6px 14px;border-radius:20px;font-size:12px;font-weight:700}
        .ll-level-bachelor{background:rgba(26,138,74,0.25);border:1px solid rgba(26,138,74,0.4);color:#6ee8a0}
        .ll-level-master{background:rgba(34,192,101,0.15);border:1px solid rgba(34,192,101,0.35);color:#86efac}
        .ll-topics{display:flex;flex-wrap:wrap;gap:6px;position:relative;z-index:1}
        .ll-topic{background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.1);border-radius:20px;padding:4px 10px;font-size:11px;color:rgba(255,255,255,0.55)}
        .login-right{width:460px;display:flex;align-items:center;justify-content:center;padding:3rem 2.5rem;background:#fff}
        .login-box{width:100%;max-width:380px}
        .lr-badge{display:inline-flex;align-items:center;gap:6px;background:var(--uahb-light);color:var(--uahb);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;padding:5px 12px;border-radius:20px;margin-bottom:1.25rem;border:1px solid rgba(26,138,74,0.2)}
        .lr-title{font-family:var(--fh);font-size:26px;font-weight:800;color:var(--text);margin-bottom:.3rem}
        .lr-sub{font-size:13px;color:var(--text2);margin-bottom:2rem;line-height:1.6}
        .form-group{margin-bottom:1rem}
        .form-label{font-size:11.5px;color:var(--text2);font-weight:700;text-transform:uppercase;letter-spacing:.7px;margin-bottom:5px;display:block}
        .form-input{width:100%;background:#fff;border:1.5px solid var(--border2);border-radius:var(--rs);color:var(--text);padding:11px 14px;font-family:var(--fb);font-size:14px;outline:none;box-shadow:var(--shadow)}
        .btn-login{width:100%;padding:13px;border-radius:var(--rs);background:linear-gradient(135deg,#1a8a4a,#22c065);color:#fff;border:none;font-family:var(--fh);font-size:15px;font-weight:700;cursor:pointer;margin-top:.5rem}
        .login-err{color:var(--red);font-size:12.5px;margin-top:.75rem;background:#fff5f5;border:1px solid #fecaca;border-radius:var(--rs);padding:8px 12px}
        .login-hint{margin-top:1.25rem;font-size:11.5px;color:var(--text3);background:var(--bg3);border-radius:var(--rs);padding:10px 12px;border:1px solid rgba(26,138,74,0.12)}
        .login-hint b{color:var(--text2)}
        @media(max-width:1024px){.login-left{display:none}.login-right{width:100%}}
    </style>
</head>
<body>
@yield('content')
</body>
</html>
