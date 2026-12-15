<header>
    <h1>Mes tâches</h1>
    <p class="sub">
        Bonjour {{ auth()->user()->name }}
        · <a href="{{ route('profile.edit') }}">Profil</a>
        ·
        <form method="POST" action="{{ route('logout') }}" style="display:inline">
            @csrf
            <button type="submit" style="background:none;color:var(--accent);padding:0;text-decoration:underline">Se déconnecter</button>
        </form>
    </p>
</header>