@extends('layouts.shop')

@section('title', $produit->exists ? 'Modifier le produit' : 'Nouveau produit')

@section('content')
    <div class="head">
        <h1>{{ $produit->exists ? 'Modifier le produit' : 'Nouveau produit' }}</h1>
    </div>

    <div class="card">
        <form method="POST" enctype="multipart/form-data"
              action="{{ $produit->exists ? route('produits.update', $produit) : route('produits.store') }}">
            @csrf
            @if ($produit->exists)
                @method('PUT')
            @endif

            <label for="nom">Nom</label>
            <input id="nom" type="text" name="nom" value="{{ old('nom', $produit->nom) }}" maxlength="150" required autofocus>
            @error('nom')
                <p class="err">{{ $message }}</p>
            @enderror

            <label for="categorie_id">Catégorie</label>
            <select id="categorie_id" name="categorie_id" required>
                <option value="">Choisir une catégorie...</option>
                @foreach ($categories as $categorie)
                    <option value="{{ $categorie->id }}" @selected(old('categorie_id', $produit->categorie_id) == $categorie->id)>{{ $categorie->nom }}</option>
                @endforeach
            </select>
            @error('categorie_id')
                <p class="err">{{ $message }}</p>
            @enderror

            <label for="description">Description</label>
            <textarea id="description" name="description" maxlength="2000">{{ old('description', $produit->description) }}</textarea>
            @error('description')
                <p class="err">{{ $message }}</p>
            @enderror

            <label for="photo">Photo du produit (JPG, PNG ou WEBP, 2 Mo maximum)</label>
            <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp">
            @error('photo')
                <p class="err">{{ $message }}</p>
            @enderror

            @if ($produit->photo_url)
                <img class="preview" id="current" src="{{ $produit->photo_url }}" alt="Photo actuelle">
                <label class="check">
                    <input type="checkbox" name="remove_photo" value="1"> Supprimer la photo actuelle
                </label>
            @endif
            <img class="preview" id="preview" alt="" style="display:none">

            <div class="actions">
                <button type="submit" class="btn">Enregistrer</button>
                <a class="btn btn-ghost" href="{{ route('produits.index') }}">Annuler</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('photo').addEventListener('change', function (e) {
        var file = e.target.files[0];
        var img = document.getElementById('preview');
        var current = document.getElementById('current');
        if (!file) { img.style.display = 'none'; return; }
        var reader = new FileReader();
        reader.onload = function (ev) {
            img.src = ev.target.result;
            img.style.display = 'block';
            if (current) { current.style.display = 'none'; }
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush