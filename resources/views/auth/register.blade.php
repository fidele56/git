<x-guest-layout>
    <h2>Créer un compte</h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <label for="name">Nom</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
            @error('name')
                <ul><li>{{ $message }}</li></ul>
            @enderror
        </div>

        <div class="mt-4">
            <label for="email">Adresse e-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
            @error('email')
                <ul><li>{{ $message }}</li></ul>
            @enderror
        </div>

        <div class="mt-4">
            <label for="password">Mot de passe</label>
            <input id="password" type="password" name="password" required autocomplete="new-password">
            @error('password')
                <ul><li>{{ $message }}</li></ul>
            @enderror
        </div>

        <div class="mt-4">
            <label for="password_confirmation">Confirmer le mot de passe</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
            @error('password_confirmation')
                <ul><li>{{ $message }}</li></ul>
            @enderror
        </div>

        <div class="row mt-4">
            <a href="{{ route('login') }}">Déjà inscrit ?</a>
            <button type="submit">S'inscrire</button>
        </div>
    </form>
</x-guest-layout>