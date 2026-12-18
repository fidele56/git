<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes tâches</title>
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
            --chip: #f1edff; --shadow: 0 14px 40px rgba(80, 60, 160, .15);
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
            margin: 0; min-height: 100vh; padding: 36px 16px 60px; position: relative; overflow-x: hidden;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: var(--bg); color: var(--text); transition: background .3s, color .3s;
        }
        .blob { position: fixed; border-radius: 50%; filter: blur(70px); opacity: .35; z-index: 0; pointer-events: none; animation: float 14s ease-in-out infinite; }
        .b1 { width: 320px; height: 320px; background: var(--accent); top: -80px; left: -80px; }
        .b2 { width: 280px; height: 280px; background: var(--accent2); bottom: -60px; right: -60px; animation-delay: -6s; }
        @keyframes float { 0%, 100% { transform: translate(0, 0); } 50% { transform: translate(30px, -30px); } }

        .wrap { max-width: 600px; margin: 0 auto; position: relative; z-index: 1; }
        .top { display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 18px; font-size: .9rem; color: var(--muted); flex-wrap: wrap; }
        .top a, .linkbtn { color: var(--accent); text-decoration: none; font-weight: 600; }
        .top a:hover, .linkbtn:hover { text-decoration: underline; }
        .linkbtn { background: none; padding: 0; font: inherit; font-weight: 600; }
        .right { display: flex; gap: 12px; align-items: center; }
        .theme { background: var(--chip); border-radius: 99px; width: 36px; height: 36px; font-size: 1.1rem; }

        h1 {
            margin: 0 0 4px; font-size: 2.2rem; line-height: 1.15;
            background: linear-gradient(90deg, var(--accent), var(--accent2));
            -webkit-background-clip: text; background-clip: text; color: transparent;
        }
        .hello { margin: 0; font-size: 1.05rem; }
        .quote { margin: 6px 0 14px; color: var(--muted); font-style: italic; min-height: 1.4em; }
        .level {
            display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px; border-radius: 99px;
            font-weight: 700; font-size: .85rem; color: #fff;
            background: linear-gradient(90deg, var(--accent), var(--accent2));
            box-shadow: 0 6px 18px rgba(109, 74, 255, .35);
        }

        .card { margin-top: 22px; background: var(--card); border-radius: 22px; padding: 24px; box-shadow: var(--shadow); animation: pop .5s ease both; }
        @keyframes pop { from { opacity: 0; transform: translateY(14px) scale(.98); } to { opacity: 1; transform: none; } }

        .chips { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 18px; }
        .chip { background: var(--chip); border-radius: 14px; padding: 12px 8px; text-align: center; }
        .chip b { display: block; font-size: 1.5rem; }
        .chip small { font-size: .78rem; color: var(--muted); }

        .stats { display: flex; justify-content: space-between; font-size: .9rem; color: var(--muted); margin-bottom: 8px; }
        .bar { height: 12px; background: var(--line); border-radius: 99px; overflow: hidden; margin-bottom: 22px; }
        .bar > i {
            display: block; height: 100%; border-radius: 99px;
            background: linear-gradient(90deg, var(--accent), var(--accent2), var(--accent));
            background-size: 200% 100%; animation: shimmer 2.5s linear infinite; transition: width .6s;
        }
        @keyframes shimmer { to { background-position: -200% 0; } }

        form.add { display: flex; gap: 8px; margin-bottom: 14px; }
        input[type=text] {
            flex: 1; min-width: 0; padding: 13px 15px; font-size: 1rem; color: var(--text);
            background: transparent; border: 1.5px solid var(--line); border-radius: 14px; outline: none;
            transition: border-color .2s, box-shadow .2s;
        }
        input[type=text]:focus { border-color: var(--accent); box-shadow: 0 0 0 4px rgba(109, 74, 255, .15); }
        button { font: inherit; cursor: pointer; border: 0; color: inherit; }
        .btn {
            padding: 13px 20px; border-radius: 14px; color: #fff; font-weight: 700;
            background: linear-gradient(90deg, var(--accent), var(--accent2)); transition: transform .15s, filter .2s;
        }
        .btn:hover { filter: brightness(1.1); transform: translateY(-2px); }
        .btn:active { transform: scale(.96); }

        .filters { display: flex; gap: 8px; margin-bottom: 8px; flex-wrap: wrap; }
        .filters button { background: var(--chip); color: var(--muted); padding: 7px 14px; border-radius: 99px; font-size: .85rem; font-weight: 600; transition: all .2s; }
        .filters button.on { background: linear-gradient(90deg, var(--accent), var(--accent2)); color: #fff; }

        ul { list-style: none; margin: 0; padding: 0; }
        li { display: flex; align-items: center; gap: 12px; padding: 13px 6px; border-bottom: 1px solid var(--line); border-radius: 12px; animation: slide .4s ease both; transition: background .2s; }
        li:hover { background: var(--chip); }
        li:last-child { border-bottom: 0; }
        @keyframes slide { from { opacity: 0; transform: translateX(-16px); } to { opacity: 1; transform: none; } }
        .check { width: 28px; height: 28px; border-radius: 50%; flex: none; border: 2px solid var(--accent); background: transparent; color: #fff; font-size: .9rem; transition: transform .2s, background .2s; }
        .check:hover { transform: scale(1.15); background: rgba(109, 74, 255, .15); }
        .done .check { background: var(--accent); }
        .title { flex: 1; word-break: break-word; }
        .done .title { text-decoration: line-through; color: var(--muted); }
        .del { background: transparent; color: var(--muted); font-size: 1.15rem; padding: 4px 9px; border-radius: 10px; opacity: .6; transition: all .2s; }
        li:hover .del { opacity: 1; }
        .del:hover { color: var(--danger); background: rgba(229, 72, 77, .12); transform: rotate(90deg); }
        .nomatch { display: none; text-align: center; color: var(--muted); padding: 18px 0 6px; }

        .empty { text-align: center; color: var(--muted); padding: 30px 0 14px; }
        .empty .big { font-size: 3rem; display: block; animation: bounce 2s ease-in-out infinite; }
        @keyframes bounce { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        .error { color: var(--danger); font-size: .9rem; margin: -4px 0 12px; }
        .win { text-align: center; font-weight: 700; padding: 12px; margin-bottom: 14px; border-radius: 14px; background: linear-gradient(90deg, rgba(109, 74, 255, .15), rgba(176, 74, 255, .15)); animation: pop .5s ease both; }
        #confetti { position: fixed; inset: 0; width: 100%; height: 100%; pointer-events: none; z-index: 50; }
    </style>
</head>
<body data-user="{{ Auth::user()->name }}" data-celebrate="{{ session('celebrate') ? '1' : '0' }}">
<div class="blob b1"></div>
<div class="blob b2"></div>
<canvas id="confetti"></canvas>

@php
    $level = intdiv($done, 3) + 1;
    $toNext = 3 - ($done % 3);
@endphp

<div class="wrap">
    <div class="top">
        <span>👤 {{ Auth::user()->name }}</span>
        <div class="right">
            <a href="{{ route('profile.edit') }}">Profil</a>
            <a href="{{ route('produits.index') }}">📦 Produits</a>
            <a href="{{ route('categories.index') }}">🏷️ Catégories</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button type="submit" class="linkbtn">Se déconnecter</button>
            </form>
            <button class="theme" id="theme" type="button" aria-label="Changer de thème">🌙</button>
        </div>
    </div>

    <header>
        <h1>Mes tâches</h1>
        <p class="hello" id="hello">Bonjour {{ Auth::user()->name }} 👋</p>
        <p class="quote" id="quote"></p>
        <span class="level">⭐ Niveau {{ $level }} · encore {{ $toNext }} tâche(s) pour monter</span>
    </header>

    <div class="card">
        @if ($total > 0 && $progress === 100)
            <div class="win">🏆 Tout est terminé ! Tu es en feu 🔥</div>
        @endif

        <div class="chips">
            <div class="chip"><b>{{ $total }}</b><small>📋 Total</small></div>
            <div class="chip"><b>{{ $total - $done }}</b><small>⏳ À faire</small></div>
            <div class="chip"><b>{{ $done }}</b><small>✅ Terminées</small></div>
        </div>

        <div class="stats">
            <span>{{ $done }} sur {{ $total }} terminée(s)</span>
            <span>{{ $progress }} %</span>
        </div>
        <div class="bar"><i style="width: {{ $progress }}%"></i></div>

        <form class="add" method="POST" action="{{ route('tasks.store') }}">
            @csrf
            <input type="text" name="title" placeholder="✏️ Nouvelle tâche..." value="{{ old('title') }}" maxlength="120" required autofocus>
            <button class="btn" type="submit">Ajouter</button>
        </form>
        @error('title')
            <p class="error">{{ $message }}</p>
        @enderror

        @if ($tasks->isEmpty())
            <div class="empty">
                <span class="big">🚀</span>
                Aucune tâche pour le moment.<br>Ajoute la première et lance-toi !
            </div>
        @else
            <div class="filters">
                <button type="button" class="on" data-f="all">Toutes</button>
                <button type="button" data-f="todo">À faire</button>
                <button type="button" data-f="done">Terminées</button>
            </div>
            <ul id="list">
                @foreach ($tasks as $task)
                    <li class="{{ $task->done ? 'done' : '' }}" data-state="{{ $task->done ? 'done' : 'todo' }}" style="animation-delay: {{ $loop->index * 60 }}ms">
                        <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                            @csrf
                            @method('PATCH')
                            <button class="check" type="submit" aria-label="Terminer">{{ $task->done ? '✓' : '' }}</button>
                        </form>
                        <span class="title">{{ $task->title }}</span>
                        <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                            @csrf
                            @method('DELETE')
                            <button class="del" type="submit" aria-label="Supprimer">✕</button>
                        </form>
                    </li>
                @endforeach
            </ul>
            <p class="nomatch" id="nomatch">Rien à afficher dans cette catégorie 🙃</p>
        @endif
    </div>
</div>

<script>
    var userName = document.body.dataset.user;

    // Salutation selon l'heure
    (function () {
        var h = new Date().getHours();
        var msg = h < 6 ? 'Encore debout 🌙' : h < 12 ? 'Bonjour ☀️' : h < 18 ? 'Bon après-midi 🌤️' : 'Bonsoir 🌆';
        document.getElementById('hello').textContent = msg + ', ' + userName + ' !';
    })();

    // Phrase d'encouragement
    var quotes = [
        'Un petit pas chaque jour finit par faire un grand voyage. 🧭',
        'Fait vaut mieux que parfait. ✨',
        'Une tâche à la fois, tu vas y arriver. 💪',
        'Le meilleur moment pour commencer, c’est maintenant. ⏰',
        'Chaque case cochée est une victoire. 🏅',
        'Tu es plus proche du but que tu ne le crois. 🎯'
    ];
    document.getElementById('quote').textContent = quotes[Math.floor(Math.random() * quotes.length)];

    // Filtres (choix mémorisé entre deux actions)
    var filterButtons = document.querySelectorAll('.filters button');
    function applyFilter(f) {
        filterButtons.forEach(function (b) { b.classList.toggle('on', b.dataset.f === f); });
        var visible = 0;
        document.querySelectorAll('#list li').forEach(function (li) {
            var show = (f === 'all' || li.dataset.state === f);
            li.style.display = show ? '' : 'none';
            if (show) { visible++; }
        });
        var nm = document.getElementById('nomatch');
        if (nm) { nm.style.display = visible ? 'none' : 'block'; }
        try { sessionStorage.setItem('filter', f); } catch (e) {}
    }
    filterButtons.forEach(function (btn) {
        btn.addEventListener('click', function () { applyFilter(btn.dataset.f); });
    });
    if (filterButtons.length) {
        var f0 = 'all';
        try { f0 = sessionStorage.getItem('filter') || 'all'; } catch (e) {}
        applyFilter(f0);
    }

    // Thème clair / sombre
    var root = document.documentElement;
    var themeBtn = document.getElementById('theme');
    function isDark() {
        var t = root.getAttribute('data-theme');
        return t === 'dark' || (!t && window.matchMedia('(prefers-color-scheme: dark)').matches);
    }
    function refreshIcon() { themeBtn.textContent = isDark() ? '☀️' : '🌙'; }
    refreshIcon();
    themeBtn.addEventListener('click', function () {
        var next = isDark() ? 'light' : 'dark';
        root.setAttribute('data-theme', next);
        try { localStorage.setItem('theme', next); } catch (e) {}
        refreshIcon();
    });

    // Confettis
    function confetti() {
        var c = document.getElementById('confetti');
        var ctx = c.getContext('2d');
        c.width = window.innerWidth;
        c.height = window.innerHeight;
        var colors = ['#6d4aff', '#b04aff', '#ff6bd6', '#ffd23f', '#3ddc97', '#4db8ff'];
        var parts = [];
        for (var i = 0; i < 140; i++) {
            parts.push({
                x: c.width / 2, y: c.height / 3,
                vx: (Math.random() - 0.5) * 16, vy: Math.random() * -14 - 2,
                s: Math.random() * 8 + 4, r: Math.random() * 6, vr: (Math.random() - 0.5) * 0.4,
                col: colors[Math.floor(Math.random() * colors.length)]
            });
        }
        var t = 0;
        (function frame() {
            ctx.clearRect(0, 0, c.width, c.height);
            parts.forEach(function (p) {
                p.vy += 0.35; p.x += p.vx; p.y += p.vy; p.r += p.vr;
                ctx.save();
                ctx.translate(p.x, p.y);
                ctx.rotate(p.r);
                ctx.fillStyle = p.col;
                ctx.fillRect(-p.s / 2, -p.s / 2, p.s, p.s * 0.6);
                ctx.restore();
            });
            t++;
            if (t < 150) { requestAnimationFrame(frame); } else { ctx.clearRect(0, 0, c.width, c.height); }
        })();
    }
    if (document.body.dataset.celebrate === '1') { confetti(); }
</script>
</body>
</html>