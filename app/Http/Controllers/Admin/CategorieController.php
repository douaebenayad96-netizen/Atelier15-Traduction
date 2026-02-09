<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategorieController extends Controller
{
    public function index()
    {
        $categories = Categorie::all();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        $validated['slug'] = Str::slug($validated['nom']);
        Categorie::create($validated);
        
        return redirect()->route('admin.categories.index')->with('success', 'Catégorie créée avec succès');
    }

    public function show(Categorie $category)
    {
        return view('admin.categories.show', compact('category'));
    }

    public function edit(Categorie $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Categorie $category)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        $validated['slug'] = Str::slug($validated['nom']);
        $category->update($validated);
        
        return redirect()->route('admin.categories.index')->with('success', 'Catégorie modifiée avec succès');
    }

    public function destroy(Categorie $category)
    {
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Catégorie supprimée avec succès');
    }
}