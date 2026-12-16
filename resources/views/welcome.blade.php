<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes tâches</title>
    <style>
        :root { --bg:#f4f1fb; --card:#fff; --text:#1e1b2e; --muted:#7a7690; --accent:#6d4aff; --accent2:#b04aff; --line:#ece8f7; --chip:#f1edff; }
        @media (prefers-color-scheme: dark) {
            :root { --bg:#12101c; --card:#1c1930; --text:#f1eefc; --muted:#9a96b3; --line:#2b2745; --chip:#26223f; }
        }
        * { box-sizing: border-box; }
        body { margin:0; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:24px 16px;
            font-family: system-ui,-apple-system,"Segoe UI",Roboto,sans-serif; background:var(--bg); color:var(--text); }
        .blob { position:fixed; border-radius:50%; filter:blur(70px); opacity:.35; pointer-events:none; animation:float 14s ease-in-out infinite; }
        .b1 { width:320px; height:320px; background:var(--accent); top:-80px; left:-80px; }
        .b2 { width:280px; height:280px; background:var(--accent2); bottom:-60px; right:-60px; animation-delay:-6s; }
        @keyframes float { 0%,100%{transform:translate(0,0)} 50%{transform:translate(30px,-30px)} }
        .hero { position:relative; z-index:1; width:100%; max-width:460px; text-align:center;
            background:var(--card); border-radius:26px; padding:40px 28px; box-shadow:0 14px 40px rgba(80,60,160,.18); animation:pop .5s ease both; }
        @keyframes pop { from{opacity:0;transform:translateY(14px) scale(.98)} to{opacity:1;transform:none} }
        .logo { font-size:3.5rem; animation:bounce 2.2s ease-in-out infinite; }
        @keyframes bounce { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-10px)} }
        h1 { margin:8px 0 6px; font-size:2.2rem; background:linear-gradient(90deg,var(--accent),var(--accent2)); -webkit-background-clip:text; background-clip:text; color:transparent; }
        p.lead { margin:0 0 24px; color:var(--muted); line-height:1.5; }
        .features { display:flex; justify-content:center; gap:8px; flex-wrap:wrap; margin-bottom:28px; }
        .features span { background:var(--chip); border-radius:99px; padding:6px 12px; font-size:.85rem; font-weight:600; }
        .actions { display:flex; flex-direction:column; gap:12px; }
        .btn { display:block; padding:14px 20px; border-radius:14px; font-weight:700; font-size:1rem; text-decoration:none; transition:transform .15s, filter .2s; }
        .btn:hover { transform:translateY(-2px); filter:brightness(1.08); }
        .primary { color:#fff; background:linear-gradient(90deg,var(--accent),var(--accent2)); }
        .secondary { color:var(--accent); border:2px solid var(--accent); }
    </style>
</head>
<body>
<div class="blob b1"></div>
<div class="blob b2"></div>
<main class="hero">
    <div class="logo">✅</div>
    <h1>Mes tâches</h1>
    <p class="lead">Organise ta journée, suis ta progression et fête chaque victoire.</p>
    <div class="features">
        <span>📋 Tes propres tâches</span>
        <span>🎉 Confettis</span>
        <span>⭐ Niveaux</span>
    </div>
    <div class="actions">
        <a class="btn primary" href="{{ route('login') }}">Se connecter</a>
        <a class="btn secondary" href="{{ route('register') }}">Créer un compte</a>
    </div>
</main>
</body>
</html>