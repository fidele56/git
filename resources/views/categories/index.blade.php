@extends('layouts.shop')

@section('title', 'Catégories')

@section('content')
    <div class="head">
        <h1>🏷️ Catégories</h1>
        <a class="btn" href="{{ route('categories.create') }}">+ Nouvelle catégorie</a>
    </div>

    <div class="card">
        @forelse ($categories as $categorie)
            <div class="row">
                <div class="grow">
                    <strong>{{ $categorie->nom }}</strong>
                    @if ($categorie->description)
                        <small>{{ $categorie->description }}</small>
                    @endif
                </div>
                <span class="badge">{{ $categorie->produits_count }} produit(s)</span>
                <a class="btn btn-ghost btn-sm" href="{{ route('categories.edit', $categorie) }}">Modifier</a>
                <form method="POST" action="{{ route('categories.destroy', $categorie) }}" onsubmit="return confirm('Supprimer cette catégorie ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                </form>
            </div>
        @empty
            <div class="empty">
                <span class="big">🏷️</span>
                Aucune catégorie pour le moment.<br>Crée la première pour pouvoir ajouter des produits.
            </div>
        @endforelse
    </div>
@endsection