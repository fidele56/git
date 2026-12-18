<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategorieController extends Controller
{
    public function index()
    {
        $categories = Categorie::withCount('produits')->orderBy('nom')->get();

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.form', ['categorie' => new Categorie]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:100', 'unique:categories,nom'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        Categorie::create($data);

        return redirect()->route('categories.index')->with('status', 'Catégorie créée ✅');
    }

    public function edit(Categorie $categorie)
    {
        return view('categories.form', compact('categorie'));
    }

    public function update(Request $request, Categorie $categorie)
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:100', Rule::unique('categories', 'nom')->ignore($categorie->id)],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $categorie->update($data);

        return redirect()->route('categories.index')->with('status', 'Catégorie modifiée ✅');
    }

    public function destroy(Categorie $categorie)
    {
        if ($categorie->produits()->exists()) {
            return back()->with('error', 'Impossible : cette catégorie contient des produits.');
        }

        $categorie->delete();

        return redirect()->route('categories.index')->with('status', 'Catégorie supprimée 🗑️');
    }
}