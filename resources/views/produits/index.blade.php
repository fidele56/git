@extends('layouts.shop')

@section('title', 'Produits')

@section('content')
    <div class="head">
        <h1>📦 Produits</h1>
        <div style="display:flex; gap:10px; flex-wrap:wrap">
            <a class="btn btn-ghost" href="{{ route('produits.export', request()->query()) }}">📥 Exporter en Excel</a>
            <a class="btn" href="{{ route('produits.create') }}">+ Nouveau produit</a>
        </div>
    </div>

    <form class="filters" method="GET" action="{{ route('produits.index') }}">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="🔎 Rechercher un produit...">
        <select name="categorie" onchange="this.form.submit()">
            <option value="">Toutes les catégories</option>
            @foreach ($categories as $categorie)
                <option value="{{ $categorie->id }}" @selected(request('categorie') == $categorie->id)>{{ $categorie->nom }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-ghost">Filtrer</button>
    </form>

    @if ($produits->isEmpty())
        <div class="card empty">
            <span class="big">📦</span>
            Aucun produit à afficher.<br>Ajoute le premier !
        </div>
    @else
        <div class="grid">
            @foreach ($produits as $produit)
                <article class="pcard">
                    <div class="pimg">
                        @if ($produit->photo_url)
                            <img src="{{ $produit->photo_url }}" alt="{{ $produit->nom }}" loading="lazy">
                        @else
                            📦
                        @endif
                    </div>
                    <div class="pbody">
                        <span class="badge" style="align-self:flex-start">{{ $produit->categorie->nom }}</span>
                        <h3>{{ $produit->nom }}</h3>
                        <p>{{ \Illuminate\Support\Str::limit($produit->description, 90) }}</p>
                        <div class="pact">
                            <a class="btn btn-ghost btn-sm" href="{{ route('produits.edit', $produit) }}">Modifier</a>
                            <form method="POST" action="{{ route('produits.destroy', $produit) }}" onsubmit="return confirm('Supprimer ce produit ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if ($produits->hasPages())
            <div class="pager">
                @if ($produits->previousPageUrl())
                    <a class="btn btn-ghost btn-sm" href="{{ $produits->previousPageUrl() }}">← Précédent</a>
                @endif
                <span class="badge">Page {{ $produits->currentPage() }} / {{ $produits->lastPage() }}</span>
                @if ($produits->nextPageUrl())
                    <a class="btn btn-ghost btn-sm" href="{{ $produits->nextPageUrl() }}">Suivant →</a>
                @endif
            </div>
        @endif
    @endif
@endsection