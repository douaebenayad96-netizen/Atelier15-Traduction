<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Afficher le panier
    public function cart()
    {
        return view('luxe.cart');
    }

    // Ajouter un produit au panier
    public function addToCart(Request $request, $id)
    {
        $product = Produit::find($id);
        $cart = session()->get('cart');

        // Si le panier est vide
        if (!$cart) {
            $cart = [
                $id => [
                    "name" => $product->nom,
                    "quantity" => 1,
                    "price" => $product->prix,
                    "photo" => $product->image_thumb,
                    "color" => $request->get('color', 'N/A'),
                    "size" => $request->get('size', 'N/A')
                ]
            ];
            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Produit ajouté au panier');
        }

        // Si le produit existe déjà → augmenter la quantité
        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Quantité mise à jour');
        }

        // Sinon → ajouter le produit
        $cart[$id] = [
            "name" => $product->nom,
            "quantity" => 1,
            "price" => $product->prix,
            "photo" => $product->image_thumb,
            "color" => $request->get('color', 'N/A'),
            "size" => $request->get('size', 'N/A')
        ];
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Produit ajouté au panier');
    }

    // Modifier la quantité
    public function updateCart(Request $request)
    {
        $cart = session()->get('cart');
        $cart[$request->id]['quantity'] = $request->quantity;
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Panier mis à jour');
    }

    // Supprimer un produit
    public function removeFromCart(Request $request)
    {
        $cart = session()->get('cart');
        unset($cart[$request->id]);
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Produit supprimé');
    }
}
