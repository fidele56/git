<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Mes tâches')</title>
    <script>
        try {
            var t = localStorage.getItem('theme');
            if (t) { document.documentElement.setAttribute('data-theme', t); }
        } catch (e) {}
    </script>
    <style>
        :root {
            --bg: #f4f1fb; --card: #ffffff; --text: #1e1b2e; --muted: #7a7690;
            --accent: #6d4aff; --accent2: #b04aff; --line: #ece8f7; --danger: #e5484d;
            --chip: #f1edff; --ok: #2e9e6b; --shadow: 0 14px 40px rgba(80, 60, 160, .15);
        }
        @media (prefers-color-scheme: dark) {
            :root:not([data-theme="light"]) {
                --bg: #12101c; --card: #1c1930; --text: #f1eefc; --muted: #9a96b3;
                --line: #2b2745; --chip: #26223f; --shadow: 0 14px 40px rgba(0, 0, 0, .45);
            }
        }
        :root[data-theme="dark"] {
            --bg: #12101c; --card: #1c1930; --text: #f1eefc; --muted: #9a96b3;
            --line: #2b2745; --chip: #26223f; --shadow: 0 14px 40px rgba(0, 0, 0, .45);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; padding: 28px 16px 60px; position: relative; overflow-x: hidden;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: var(--bg); color: var(--text);
        }
        .blob { position: fixed; border-radius: 50%; filter: blur(70px); opacity: .3; z-index: 0; pointer-events: none; animation: float 14s ease-in-out infinite; }
        .b1 { width: 320px; height: 320px; background: var(--accent); top: -80px; left: -80px; }
        .b2 { width: 280px; height: 280px; background: var(--accent2); bottom: -60px; right: -60px; animation-delay: -6s; }
        @keyframes float { 0%, 100% { transform: translate(0, 0); } 50% { transform: translate(30px, -30px); } }
        .wrap { max-width: 980px; margin: 0 auto; position: relative; z-index: 1; }

        .nav { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; background: var(--card); border-radius: 18px; padding: 10px 14px; box-shadow: var(--shadow); margin-bottom: 22px; }
        .nav a { color: var(--muted); text-decoration: none; font-weight: 600; padding: 8px 14px; border-radius: 99px; transition: all .2s; }
        .nav a:hover { background: var(--chip); color: var(--text); }
        .nav a.on { background: linear-gradient(90deg, var(--accent), var(--accent2)); color: #fff; }
        .nav .sp { flex: 1; }
        .nav .who { color: var(--muted); font-size: .9rem; }
        .linkbtn { background: none; border: 0; font: inherit; font-weight: 600; color: var(--accent); cursor: pointer; padding: 8px 10px; }

        .head { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 18px; }
        h1 { margin: 0; font-size: 2rem; background: linear-gradient(90deg, var(--accent), var(--accent2)); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .card { background: var(--card); border-radius: 22px; padding: 24px; box-shadow: var(--shadow); animation: pop .5s ease both; }
        @keyframes pop { from { opacity: 0; transform: translateY(14px) scale(.98); } to { opacity: 1; transform: none; } }

        .btn { display: inline-block; border: 0; cursor: pointer; font: inherit; font-weight: 700; padding: 11px 18px; border-radius: 12px; color: #fff; text-decoration: none; background: linear-gradient(90deg, var(--accent), var(--accent2)); transition: transform .15s, filter .2s; }
        .btn:hover { filter: brightness(1.1); transform: translateY(-2px); }
        .btn-ghost { background: var(--chip); color: var(--text); }
        .btn-danger { background: rgba(229, 72, 77, .12); color: var(--danger); }
        .btn-sm { padding: 7px 12px; font-size: .85rem; border-radius: 10px; }

        label { display: block; font-weight: 600; font-size: .9rem; margin: 14px 0 6px; }
        input[type=text], textarea, select, input[type=file] {
            width: 100%; padding: 12px 14px; font: inherit; color: var(--text); background: transparent;
            border: 1.5px solid var(--line); border-radius: 12px; outline: none; transition: border-color .2s, box-shadow .2s;
        }
        select option { color: #1e1b2e; }
        input:focus, textarea:focus, select:focus { border-color: var(--accent); box-shadow: 0 0 0 4px rgba(109, 74, 255, .15); }
        textarea { min-height: 110px; resize: vertical; }
        .err { color: var(--danger); font-size: .85rem; margin: 6px 0 0; }
        .actions { display: flex; gap: 10px; margin-top: 22px; flex-wrap: wrap; }

        .flash { padding: 12px 16px; border-radius: 14px; margin-bottom: 16px; font-weight: 600; }
        .flash.ok { background: rgba(46, 158, 107, .14); color: var(--ok); }
        .flash.ko { background: rgba(229, 72, 77, .12); color: var(--danger); }

        .row { display: flex; align-items: center; gap: 12px; padding: 14px 6px; border-bottom: 1px solid var(--line); flex-wrap: wrap; }
        .row:last-child { border-bottom: 0; }
        .row .grow { flex: 1; min-width: 180px; }
        .row small { color: var(--muted); display: block; margin-top: 2px; }
        .badge { background: var(--chip); color: var(--accent); border-radius: 99px; padding: 4px 12px; font-size: .8rem; font-weight: 700; }

        .filters { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 18px; }
        .filters input[type=text] { flex: 1; min-width: 160px; }
        .filters select { width: auto; min-width: 160px; }

        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 18px; }
        .pcard { background: var(--card); border-radius: 20px; overflow: hidden; box-shadow: var(--shadow); display: flex; flex-direction: column; animation: pop .5s ease both; transition: transform .2s; }
        .pcard:hover { transform: translateY(-4px); }
        .pimg { aspect-ratio: 4 / 3; background: var(--chip); display: flex; align-items: center; justify-content: center; font-size: 3rem; overflow: hidden; }
        .pimg img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .pbody { padding: 14px 16px 16px; display: flex; flex-direction: column; gap: 8px; flex: 1; }
        .pbody h3 { margin: 0; font-size: 1.05rem; }
        .pbody p { margin: 0; color: var(--muted); font-size: .9rem; flex: 1; }
        .pact { display: flex; gap: 8px; }
        .empty { text-align: center; color: var(--muted); padding: 40px 0; }
        .empty .big { font-size: 3rem; display: block; }
        .pager { display: flex; justify-content: center; gap: 12px; margin-top: 22px; }
        .preview { max-width: 220px; border-radius: 14px; margin-top: 10px; display: block; }
        .check { display: flex; align-items: center; gap: 8px; font-weight: 400; }
        .check input { width: auto; accent-color: var(--accent); }
    </style>
</head>
<body>
<div class="blob b1"></div>
<div class="blob b2"></div>

<div class="wrap">
    <nav class="nav">
        <a href="{{ route('tasks.index') }}" class="{{ request()->routeIs('tasks.*') ? 'on' : '' }}">✅ Tâches</a>
        <a href="{{ route('produits.index') }}" class="{{ request()->routeIs('produits.*') ? 'on' : '' }}">📦 Produits</a>
        <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'on' : '' }}">🏷️ Catégories</a>
        <span class="sp"></span>
        <span class="who">👤 {{ Auth::user()->name }}</span>
        <a href="{{ route('profile.edit') }}">Profil</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline">
            @csrf
            <button type="submit" class="linkbtn">Se déconnecter</button>
        </form>
    </nav>

    @if (session('status'))
        <div class="flash ok">{{ session('status') }}</div>
    @endif
    @if (session('error'))
        <div class="flash ko">{{ session('error') }}</div>
    @endif

    @yield('content')
</div>

@stack('scripts')
</body>
</html>