<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use App\Models\Categorie;
use App\Models\Marque;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    public function index()
    {
        $produits = Produit::with(['categorie', 'marque'])->get();
        return view('admin.produits.index', compact('produits'));
    }

    public function create()
    {
        $categories = Categorie::all();
        $marques = Marque::all();
        return view('admin.produits.create', compact('categories', 'marques'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prix' => 'required|numeric',
            'description' => 'nullable|string',
            'categorie_id' => 'required|exists:categories,id',
            'marque_id' => 'required|exists:marques,id',
            'stock' => 'required|integer|min:0',
            'image_main' => 'required|url',
            'image_thumb' => 'required|url',
            'images' => 'nullable|string',
            'details_techniques' => 'nullable|string',
        ]);

        // Traiter les checkboxes
        $validated['en_vedette'] = $request->has('en_vedette');
        $validated['actif'] = $request->has('actif');

        // Traiter les images additionnelles
        if ($validated['images']) {
            $imageLines = array_filter(explode("\n", $validated['images']));
            $validated['images'] = json_encode(array_map('trim', $imageLines));
        }

        Produit::create($validated);
        return redirect()->route('admin.produits.index')->with('success', 'Produit créé avec succès');
    }

    public function show($id)
    {
        $produit = Produit::findOrFail($id);
        return view('admin.produits.show', compact('produit'));
    }

    public function edit($id)
    {
        $produit = Produit::findOrFail($id);
        $categories = Categorie::all();
        $marques = Marque::all();
        return view('admin.produits.edit', compact('produit', 'categories', 'marques'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prix' => 'required|numeric',
            'description' => 'nullable|string',
            'categorie_id' => 'required|exists:categories,id',
            'marque_id' => 'required|exists:marques,id',
            'stock' => 'required|integer|min:0',
            'image_main' => 'required|url',
            'image_thumb' => 'required|url',
            'images' => 'nullable|string',
            'details_techniques' => 'nullable|string',
        ]);

        // Traiter les checkboxes
        $validated['en_vedette'] = $request->has('en_vedette');
        $validated['actif'] = $request->has('actif');

        // Traiter les images additionnelles
        if ($validated['images']) {
            $imageLines = array_filter(explode("\n", $validated['images']));
            $validated['images'] = json_encode(array_map('trim', $imageLines));
        }

        $produit = Produit::findOrFail($id);
        $produit->update($validated);
        return redirect()->route('admin.produits.index')->with('success', 'Produit modifié avec succès');
    }

    public function destroy($id)
    {
        Produit::findOrFail($id)->delete();
        return redirect()->route('admin.produits.index');
    }
}