@extends('luxe.layout')

@section('title', 'Panier')

@section('content')
<div class="cart-page">
    <div class="cart-container">
        <h1 class="cart-title">Mon Panier</h1>

        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        @php
            $cart = session()->get('cart');
            $total = 0;
        @endphp

        @if(!$cart || count($cart) == 0)
        <div class="empty-cart">
            <i class="fas fa-shopping-bag"></i>
            <h2>Votre panier est vide</h2>
            <p>Découvrez notre collection et ajoutez des produits à votre panier</p>
            <a href="{{ route('collection') }}" class="btn-continue">Continuer mes achats</a>
        </div>
        @else
        <div class="cart-content">
            <div class="cart-items">
                @foreach($cart as $id => $details)
                @php
                    $subtotal = $details['price'] * $details['quantity'];
                    $total += $subtotal;
                @endphp
                <div class="cart-item">
                    <div class="item-image">
                        <img src="{{ $details['photo'] }}" alt="{{ $details['name'] }}">
                    </div>
                    <div class="item-details">
                        <h3>{{ $details['name'] }}</h3>
                        <p class="item-price">{{ number_format($details['price'], 0, ',', ' ') }} €</p>
                        @if(isset($details['color']) || isset($details['size']))
                        <p class="item-options">
                            @if(isset($details['color']))<span>Couleur: {{ $details['color'] }}</span>@endif
                            @if(isset($details['size']))<span>Taille: {{ $details['size'] }}</span>@endif
                        </p>
                        @endif
                    </div>
                    <div class="item-quantity">
                        <form action="{{ route('update.cart') }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="id" value="{{ $id }}">
                            <div class="quantity-controls">
                                <button type="submit" name="quantity" value="{{ $details['quantity'] - 1 }}" 
                                        class="qty-btn" {{ $details['quantity'] <= 1 ? 'disabled' : '' }}>-</button>
                                <span class="qty-value">{{ $details['quantity'] }}</span>
                                <button type="submit" name="quantity" value="{{ $details['quantity'] + 1 }}" 
                                        class="qty-btn">+</button>
                            </div>
                        </form>
                    </div>
                    <div class="item-subtotal">
                        <p>{{ number_format($subtotal, 0, ',', ' ') }} €</p>
                    </div>
                    <div class="item-remove">
                        <form action="{{ route('remove.from.cart') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="id" value="{{ $id }}">
                            <button type="submit" class="remove-btn">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="cart-summary">
                <h2>Résumé de la commande</h2>
                <div class="summary-line">
                    <span>Sous-total</span>
                    <span>{{ number_format($total, 0, ',', ' ') }} €</span>
                </div>
                <div class="summary-line">
                    <span>Livraison</span>
                    <span>Gratuite</span>
                </div>
                <div class="summary-line total">
                    <span>Total</span>
                    <span>{{ number_format($total, 0, ',', ' ') }} €</span>
                </div>
                <button class="checkout-btn">
                    <i class="fas fa-lock"></i>
                    Passer la commande
                </button>
                <a href="{{ route('collection') }}" class="continue-shopping">
                    Continuer mes achats
                </a>
            </div>
        </div>
        @endif
    </div>
</div>

<style>
.cart-page {
    padding: 60px 20px;
    max-width: 1400px;
    margin: 0 auto;
}

.cart-title {
    font-size: 2.5rem;
    margin-bottom: 40px;
    text-align: center;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 30px;
    text-align: center;
}

.empty-cart {
    text-align: center;
    padding: 80px 20px;
}

.empty-cart i {
    font-size: 5rem;
    color: #ddd;
    margin-bottom: 20px;
}

.empty-cart h2 {
    font-size: 1.8rem;
    margin-bottom: 10px;
}

.empty-cart p {
    color: #666;
    margin-bottom: 30px;
}

.btn-continue {
    display: inline-block;
    background: #1a1a1a;
    color: white;
    padding: 15px 40px;
    text-decoration: none;
    border-radius: 4px;
    transition: background 0.3s;
}

.btn-continue:hover {
    background: #333;
}

.cart-content {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 40px;
}

.cart-items {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.cart-item {
    display: grid;
    grid-template-columns: 120px 1fr 150px 120px 50px;
    gap: 20px;
    align-items: center;
    padding: 20px;
    background: white;
    border: 1px solid #eee;
    border-radius: 8px;
}

.item-image img {
    width: 100%;
    height: 120px;
    object-fit: cover;
    border-radius: 4px;
}

.item-details h3 {
    font-size: 1.1rem;
    margin-bottom: 8px;
}

.item-price {
    color: #666;
    font-size: 0.95rem;
}

.item-options {
    margin-top: 8px;
    font-size: 0.85rem;
    color: #888;
}

.item-options span {
    display: inline-block;
    margin-right: 15px;
}

.quantity-controls {
    display: flex;
    align-items: center;
    gap: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    padding: 5px;
}

.qty-btn {
    background: none;
    border: none;
    width: 30px;
    height: 30px;
    cursor: pointer;
    font-size: 1.2rem;
    transition: background 0.3s;
}

.qty-btn:hover:not(:disabled) {
    background: #f5f5f5;
}

.qty-btn:disabled {
    opacity: 0.3;
    cursor: not-allowed;
}

.qty-value {
    min-width: 30px;
    text-align: center;
}

.item-subtotal p {
    font-weight: 600;
    font-size: 1.1rem;
}

.remove-btn {
    background: none;
    border: none;
    color: #dc3545;
    cursor: pointer;
    font-size: 1.2rem;
    transition: color 0.3s;
}

.remove-btn:hover {
    color: #c82333;
}

.cart-summary {
    background: #f8f8f8;
    padding: 30px;
    border-radius: 8px;
    height: fit-content;
    position: sticky;
    top: 100px;
}

.cart-summary h2 {
    font-size: 1.5rem;
    margin-bottom: 25px;
}

.summary-line {
    display: flex;
    justify-content: space-between;
    padding: 12px 0;
    border-bottom: 1px solid #ddd;
}

.summary-line.total {
    font-size: 1.3rem;
    font-weight: 600;
    margin-top: 15px;
    padding-top: 20px;
    border-top: 2px solid #333;
    border-bottom: none;
}

.checkout-btn {
    width: 100%;
    background: #1a1a1a;
    color: white;
    padding: 18px;
    border: none;
    border-radius: 4px;
    font-size: 1.1rem;
    cursor: pointer;
    margin-top: 25px;
    transition: background 0.3s;
}

.checkout-btn:hover {
    background: #333;
}

.checkout-btn i {
    margin-right: 8px;
}

.continue-shopping {
    display: block;
    text-align: center;
    margin-top: 15px;
    color: #666;
    text-decoration: none;
}

.continue-shopping:hover {
    color: #333;
}

@media (max-width: 1024px) {
    .cart-content {
        grid-template-columns: 1fr;
    }
    
    .cart-summary {
        position: static;
    }
}

@media (max-width: 768px) {
    .cart-item {
        grid-template-columns: 80px 1fr;
        gap: 15px;
    }
    
    .item-quantity,
    .item-subtotal {
        grid-column: 2;
    }
    
    .item-remove {
        grid-column: 2;
        text-align: right;
    }
}
</style>
@endsection
