<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Produit extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom', 'slug', 'categorie_id', 'marque_id', 'description', 
        'prix', 'image_main', 'image_thumb', 'images', 
        'details_techniques', 'stock', 'en_vedette', 'actif'
    ];

    protected $casts = [
        'images' => 'array',
        'en_vedette' => 'boolean',
        'actif' => 'boolean',
        'prix' => 'decimal:2'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($produit) {
            if (empty($produit->slug)) {
                $produit->slug = Str::slug($produit->nom);
            }
            if (!isset($produit->actif)) {
                $produit->actif = true;
            }
            if (!isset($produit->en_vedette)) {
                $produit->en_vedette = false;
            }
            if (!isset($produit->stock)) {
                $produit->stock = 0;
            }
            if (empty($produit->image_main)) {
                $produit->image_main = 'https://via.placeholder.com/800x600/f0f0f0/666666?text=Image+Produit';
            }
            if (empty($produit->image_thumb)) {
                $produit->image_thumb = 'https://via.placeholder.com/400x300/f0f0f0/666666?text=Image+Produit';
            }
        });
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    public function marque()
    {
        return $this->belongsTo(Marque::class);
    }

    // Scope pour les produits en vedette
    public function scopeEnVedette($query)
    {
        return $query->where('en_vedette', true)->where('actif', true);
    }

    // Scope pour les produits actifs
    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    // Scope pour filtrer par catégorie
    public function scopeParCategorie($query, $categorie_id)
    {
        if ($categorie_id && $categorie_id !== 'tous') {
            return $query->where('categorie_id', $categorie_id);
        }
        return $query;
    }

    // Scope pour filtrer par marque
    public function scopeParMarque($query, $marque_id)
    {
        if ($marque_id && $marque_id !== 'tous') {
            return $query->where('marque_id', $marque_id);
        }
        return $query;
    }

    // Scope pour recherche
    public function scopeRecherche($query, $search)
    {
        if ($search) {
            return $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        return $query;
    }

    // Scope pour tri
    public function scopeTri($query, $tri)
    {
        switch ($tri) {
            case 'prix-croissant':
                return $query->orderBy('prix', 'asc');
            case 'prix-decroissant':
                return $query->orderBy('prix', 'desc');
            case 'nouveautes':
                return $query->orderBy('created_at', 'desc');
            case 'nom':
                return $query->orderBy('nom', 'asc');
            default:
                return $query->orderBy('en_vedette', 'desc')->orderBy('created_at', 'desc');
        }
    }

    // Formatter le prix
    public function getPrixFormateAttribute()
    {
        return number_format($this->prix, 0, ',', ' ') . ' €';
    }

    // Obtenir les produits similaires (même catégorie)
    public function produitsSimilaires($limit = 3)
    {
        return self::where('categorie_id', $this->categorie_id)
            ->where('id', '!=', $this->id)
            ->where('actif', true)
            ->limit($limit)
            ->get();
    }
}