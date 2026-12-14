<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes tâches</title>
    <style>
        :root {
            --bg: #f4f1fb; --card: #ffffff; --text: #1e1b2e; --muted: #7a7690;
            --accent: #6d4aff; --accent2: #b04aff; --line: #ece8f7; --danger: #e5484d;
        }
        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #12101c; --card: #1c1930; --text: #f1eefc; --muted: #9a96b3;
                --line: #2b2745;
            }
        }
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; padding: 40px 16px;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: var(--bg); color: var(--text);
        }
        .wrap { max-width: 560px; margin: 0 auto; }
        header { margin-bottom: 24px; }
        h1 {
            margin: 0 0 6px; font-size: 2rem;
            background: linear-gradient(90deg, var(--accent), var(--accent2));
            -webkit-background-clip: text; background-clip: text; color: transparent;
        }
        .sub { color: var(--muted); margin: 0; }
        .card {
            background: var(--card); border-radius: 18px; padding: 22px;
            box-shadow: 0 10px 30px rgba(80, 60, 160, .12);
        }
        .stats { display: flex; justify-content: space-between; font-size: .9rem; color: var(--muted); margin-bottom: 8px; }
        .bar { height: 10px; background: var(--line); border-radius: 99px; overflow: hidden; margin-bottom: 20px; }
        .bar span {
            display: block; height: 100%; width: {{ $progress }}%;
            background: linear-gradient(90deg, var(--accent), var(--accent2));
            border-radius: 99px; transition: width .4s;
        }
        form.add { display: flex; gap: 8px; margin-bottom: 18px; }
        input[type=text] {
            flex: 1; padding: 12px 14px; font-size: 1rem; color: var(--text);
            background: transparent; border: 1.5px solid var(--line); border-radius: 12px; outline: none;
        }
        input[type=text]:focus { border-color: var(--accent); }
        button { font: inherit; cursor: pointer; border: 0; }
        .btn {
            padding: 12px 18px; border-radius: 12px; color: #fff; font-weight: 600;
            background: linear-gradient(90deg, var(--accent), var(--accent2));
        }
        .btn:hover { filter: brightness(1.08); }
        ul { list-style: none; margin: 0; padding: 0; }
        li { display: flex; align-items: center; gap: 12px; padding: 12px 4px; border-bottom: 1px solid var(--line); }
        li:last-child { border-bottom: 0; }
        .check {
            width: 26px; height: 26px; border-radius: 50%; flex: none;
            border: 2px solid var(--accent); background: transparent; color: #fff; font-size: .85rem;
        }
        .done .check { background: var(--accent); }
        .title { flex: 1; word-break: break-word; }
        .done .title { text-decoration: line-through; color: var(--muted); }
        .del { background: transparent; color: var(--muted); font-size: 1.2rem; padding: 4px 8px; border-radius: 8px; }
        .del:hover { color: var(--danger); background: rgba(229, 72, 77, .1); }
        .empty { text-align: center; color: var(--muted); padding: 28px 0; }
        .error { color: var(--danger); font-size: .9rem; margin: -8px 0 12px; }
    </style>
</head>
<body>
<div class="wrap">
    <header>
        <h1>Mes tâches</h1>
        <p class="sub">Organise ta journée simplement.</p>
    </header>

    <div class="card">
        <div class="stats">
            <span>{{ $done }} sur {{ $total }} terminée(s)</span>
            <span>{{ $progress }} %</span>
        </div>
        <div class="bar"><span></span></div>

        <form class="add" method="POST" action="{{ route('tasks.store') }}">
            @csrf
            <input type="text" name="title" placeholder="Nouvelle tâche..." value="{{ old('title') }}" maxlength="120" required autofocus>
            <button class="btn" type="submit">Ajouter</button>
        </form>
        @error('title') <p class="error">{{ $message }}</p> @enderror

        @if ($tasks->isEmpty())
            <p class="empty">Aucune tâche pour le moment. Ajoute la première !</p>
        @else
            <ul>
                @foreach ($tasks as $task)
                    <li class="{{ $task->done ? 'done' : '' }}">
                        <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                            @csrf @method('PATCH')
                            <button class="check" type="submit" aria-label="Terminer">{{ $task->done ? '✓' : '' }}</button>
                        </form>
                        <span class="title">{{ $task->title }}</span>
                        <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                            @csrf @method('DELETE')
                            <button class="del" type="submit" aria-label="Supprimer">✕</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
</body>
</html>