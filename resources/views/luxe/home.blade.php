@extends('luxe.layout')

@section('title', __('nav.home'))

@section('content')
<section class="hero" 
         style="background: linear-gradient(rgba(0,0,0,0.2), rgba(0,0,0,0.2)), 
                url('https://images.unsplash.com/photo-1539109136881-3be0616acf4b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
                background-size: cover;
                background-position: center;">
    <div class="hero-content">
        <h1 class="hero-title">{{ __('home.hero_title') }} <span>{{ __('home.hero_title_span') }}</span></h1>
        <p class="hero-subtitle">{{ __('home.hero_subtitle') }}</p>
        <a href="{{ route('collection') }}" class="hero-button">{{ __('home.hero_button') }}</a>
    </div>
</section>

<section class="featured">
    <h2 class="section-title">{{ __('home.featured_title') }}</h2>
    <div class="products-grid">
        @foreach($produits as $produit)
        <a href="{{ route('produit.details', $produit->id) }}" class="product-card">
            <div class="product-image">
                <div class="product-image-real" 
                     style="background-image: url('{{ $produit->image_thumb }}');">
                </div>
            </div>
            <div class="product-info">
                <h3>{{ $produit->marque->nom }}</h3>
                <p>{{ $produit->nom }}</p>
                <p class="price">{{ $produit->prix_formate }}</p>
            </div>
        </a>
        @endforeach
    </div>
</section>

@if($editorials->count() > 0)
<section class="editorial-preview">
    <div class="editorial-container">
        <div class="editorial-visual">
            <div class="editorial-image" 
                 style="background-image: url('https://images.unsplash.com/photo-1558769132-cb1aea458c5e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80');">
            </div>
        </div>
        <div class="editorial-content">
            <div class="editorial-number">{{ __('home.editorial_number') }}</div><br>
            <h2>{{ __('home.editorial_title') }}</h2>
            <p>{{ __('home.editorial_description') }}</p>
            <a href="{{ route('editorial') }}" class="editorial-link">
                {{ __('home.editorial_link') }} <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
@endif
@endsection