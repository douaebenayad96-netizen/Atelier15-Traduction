<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ÉLÉGANCE | @yield('title', 'Haute Couture')</title>
    <link rel="stylesheet" href="{{ asset('css/luxe.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=Montserrat:wght@300;400&display=swap" rel="stylesheet">
    <style>
        .nav-link-button {
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            font: inherit;
            text-decoration: none;
            padding: 0;
            font-size: 0.9rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            transition: color 0.3s;
            position: relative;
        }
        .nav-link-button:hover {
            color: #1a1a1a;
        }
        .nav-link-button::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 1px;
            background: #1a1a1a;
            transition: width 0.3s;
        }
        .nav-link-button:hover::after {
            width: 100%;
        }
        .language-selector {
            margin: 10px 0;
        }
        .radio-group {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        .radio-option {
            display: flex;
            align-items: center;
            cursor: pointer;
            padding: 5px 10px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .radio-option:hover {
            background-color: #f5f5f5;
        }
        .radio-option input[type="radio"] {
            margin-right: 5px;
        }
        .radio-option span {
            font-size: 14px;
            font-weight: 500;
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="nav-luxe">
        <div class="nav-container">
            <a href="{{ route('home') }}" class="logo">ÉLÉGANCE</a>
            
            <!-- Sélecteur de langue -->
            <div class="language-selector">
                <form action="{{ route('change.language') }}" method="POST" id="languageForm">
                    @csrf
                    <div class="radio-group">
                        <label class="radio-option">
                            <input type="radio" name="language" value="fr" {{ session('locale', 'fr') == 'fr' ? 'checked' : '' }} onchange="this.form.submit()">
                            <span>🇫🇷 FR</span>
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="language" value="en" {{ session('locale', 'fr') == 'en' ? 'checked' : '' }} onchange="this.form.submit()">
                            <span>🇬🇧 EN</span>
                        </label>
                    </div>
                </form>
            </div>
            
            <div class="nav-links">
                <a href="{{ route('home') }}">Accueil</a>
                <a href="{{ route('collection') }}">Collection</a>
                <a href="{{ route('editorial') }}">Éditorial</a>
                <a href="{{ route('contact') }}">Contact</a>
                
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    @else
                        <a href="{{ route('black-friday') }}">Black Friday</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="nav-link-button">Déconnexion</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Connexion</a>
                    <a href="{{ route('register') }}">Inscription</a>
                @endauth
            </div>
            <div class="nav-icons">
                @auth
                    <a href="#" class="nav-icon"><i class="far fa-heart"></i></a>
                    <a href="{{ route('cart') }}" class="nav-icon">
                        <i class="fas fa-shopping-bag"></i>
                        @if(session('cart') && count(session('cart')) > 0)
                        <span class="cart-count">{{ count(session('cart')) }}</span>
                        @endif
                    </a>
                    <a href="#" class="nav-icon"><i class="far fa-user"></i></a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Contenu -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer-luxe">
        <div class="footer-content">
            <div class="footer-section">
                <h3>ÉLÉGANCE</h3>
                <p>Paris · Milan · Tokyo</p>
                <p>contact@elegance-luxe.com</p>
            </div>
            
            <div class="footer-section">
                <h4>Services</h4>
                <a href="#">Conseil personnalisé</a>
                <a href="#">Livraison internationale</a>
                <a href="#">Retours & Échanges</a>
                <a href="#">Guide des tailles</a>
            </div>
            
            <div class="footer-section">
                <h4>À propos</h4>
                <a href="#">Notre histoire</a>
                <a href="#">Nos ateliers</a>
                <a href="#">Carrières</a>
                <a href="#">Presse</a>
            </div>
            
            <div class="footer-section">
                <h4>Newsletter</h4>
                <p>Inscrivez-vous pour recevoir nos nouveautés</p>
                <form class="newsletter-form">
                    <input type="email" placeholder="Votre email" required>
                    <button type="submit"><i class="fas fa-arrow-right"></i></button>
                </form>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2026 ÉLÉGANCE Haute Couture. Tous droits réservés.</p>
            <div class="footer-social">
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-pinterest"></i></a>
                <a href="#"><i class="fab fa-facebook-f"></i></a>
            </div>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>