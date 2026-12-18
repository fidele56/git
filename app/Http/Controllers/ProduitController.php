<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProduitController extends Controller
{
    private function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'categorie_id' => ['required', 'exists:categories,id'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function index(Request $request)
    {
        $produits = Produit::with('categorie')
            ->when($request->filled('categorie'), fn ($q) => $q->where('categorie_id', $request->input('categorie')))
            ->when($request->filled('q'), fn ($q) => $q->where('nom', 'like', '%'.$request->input('q').'%'))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Categorie::orderBy('nom')->get();

        return view('produits.index', compact('produits', 'categories'));
    }

    public function create()
    {
        $categories = Categorie::orderBy('nom')->get();

        if ($categories->isEmpty()) {
            return redirect()->route('categories.create')
                ->with('error', 'Crée d’abord une catégorie.');
        }

        return view('produits.form', ['produit' => new Produit, 'categories' => $categories]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('produits', 'public');
        }

        Produit::create($data);

        return redirect()->route('produits.index')->with('status', 'Produit ajouté 🎉');
    }

    public function edit(Produit $produit)
    {
        $categories = Categorie::orderBy('nom')->get();

        return view('produits.form', compact('produit', 'categories'));
    }

    public function update(Request $request, Produit $produit)
    {
        $data = $request->validate($this->rules());

        if ($request->boolean('remove_photo') && $produit->photo) {
            Storage::disk('public')->delete($produit->photo);
            $data['photo'] = null;
        }

        if ($request->hasFile('photo')) {
            if ($produit->photo) {
                Storage::disk('public')->delete($produit->photo);
            }
            $data['photo'] = $request->file('photo')->store('produits', 'public');
        }

        $produit->update($data);

        return redirect()->route('produits.index')->with('status', 'Produit modifié ✅');
    }

    public function destroy(Produit $produit)
    {
        if ($produit->photo) {
            Storage::disk('public')->delete($produit->photo);
        }

        $produit->delete();

        return redirect()->route('produits.index')->with('status', 'Produit supprimé 🗑️');
    }
}