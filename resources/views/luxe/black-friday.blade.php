@extends('luxe.layout')

@section('title', 'Black Friday')

@section('content')
<section class="hero" style="background: linear-gradient(45deg, #000, #333); color: white; text-align: center; padding: 100px 0;">
    <div class="hero-content">
        <h1 class="hero-title">BLACK <span style="color: #ff6b6b;">FRIDAY</span></h1>
        <p class="hero-subtitle">Jusqu'à -50% sur une sélection de produits</p>
        <p style="font-size: 1.2rem; margin-top: 20px;">Offre limitée - Profitez-en maintenant !</p>
    </div>
</section>

<section class="featured" style="padding: 80px 0;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        <h2 class="section-title" style="text-align: center; margin-bottom: 50px;">Produits en Promotion</h2>
        <div class="products-grid">
            @foreach($produits as $produit)
            <a href="{{ route('produit.details', $produit->id) }}" class="product-card" style="position: relative;">
                <div class="product-image">
                    <div class="product-image-real" 
                         style="background-image: url('{{ $produit->image_thumb }}');">
                    </div>
                    <div style="position: absolute; top: 10px; right: 10px; background: #ff6b6b; color: white; padding: 5px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: bold;">
                        -{{ rand(20, 50) }}%
                    </div>
                </div>
                <div class="product-info">
                    <h3>{{ $produit->marque->nom }}</h3>
                    <p>{{ $produit->nom }}</p>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <p class="price" style="text-decoration: line-through; color: #999; font-size: 0.9rem;">
                            {{ number_format($produit->prix * 1.3, 0, ',', ' ') }}€
                        </p>
                        <p class="price" style="color: #ff6b6b; font-weight: bold;">
                            {{ $produit->prix_formate }}
                        </p>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endsection