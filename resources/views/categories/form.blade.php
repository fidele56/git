@extends('layouts.shop')

@section('title', $categorie->exists ? 'Modifier la catégorie' : 'Nouvelle catégorie')

@section('content')
    <div class="head">
        <h1>{{ $categorie->exists ? 'Modifier la catégorie' : 'Nouvelle catégorie' }}</h1>
    </div>

    <div class="card">
        <form method="POST" action="{{ $categorie->exists ? route('categories.update', $categorie) : route('categories.store') }}">
            @csrf
            @if ($categorie->exists)
                @method('PUT')
            @endif

            <label for="nom">Nom</label>
            <input id="nom" type="text" name="nom" value="{{ old('nom', $categorie->nom) }}" maxlength="100" required autofocus>
            @error('nom')
                <p class="err">{{ $message }}</p>
            @enderror

            <label for="description">Description</label>
            <textarea id="description" name="description" maxlength="500">{{ old('description', $categorie->description) }}</textarea>
            @error('description')
                <p class="err">{{ $message }}</p>
            @enderror

            <div class="actions">
                <button type="submit" class="btn">Enregistrer</button>
                <a class="btn btn-ghost" href="{{ route('categories.index') }}">Annuler</a>
            </div>
        </form>
    </div>
@endsection