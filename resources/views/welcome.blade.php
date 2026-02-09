<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ÉLÉGANCE - Haute Couture</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background: #f9f7f4;
        }
        
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            background: linear-gradient(135deg, #f9f7f4 0%, #e8e6e1 100%);
        }
        
        .logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 4rem;
            letter-spacing: 6px;
            color: #1a1a1a;
            margin-bottom: 2rem;
        }
        
        .subtitle {
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 3rem;
            letter-spacing: 2px;
        }
        
        .admin-links {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-top: 2rem;
        }
        
        .btn-admin {
            background: #1a1a1a;
            border: none;
            padding: 1rem 2rem;
            margin: 0.5rem;
            color: white;
            text-decoration: none;
            display: inline-block;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .btn-admin:hover {
            background: #333;
            color: white;
            text-decoration: none;
            transform: translateY(-2px);
        }
        
        .status {
            background: #d4edda;
            color: #155724;
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="hero">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h1 class="logo">ÉLÉGANCE</h1>
                    <p class="subtitle">HAUTE COUTURE</p>
                    
                    <div class="admin-links">
                        <div class="status">
                            ✅ Système d'authentification configuré avec succès
                        </div>
                        
                        <h3 class="mb-4">Administration</h3>
                        
                        <div class="d-flex flex-wrap justify-content-center">
                            <a href="{{ route('login') }}" class="btn-admin">
                                🔐 Connexion Admin
                            </a>
                            <a href="{{ route('register') }}" class="btn-admin">
                                👤 Créer un compte
                            </a>
                            @auth
                                <a href="{{ route('admin.dashboard') }}" class="btn-admin">
                                    📊 Dashboard
                                </a>
                                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn-admin" style="border: none;">
                                        🚪 Déconnexion
                                    </button>
                                </form>
                            @endauth
                        </div>
                        
                        @guest
                        <div class="mt-4">
                            <h5>Compte de test :</h5>
                            <p class="mb-1"><strong>Email :</strong> admin@elegance.com</p>
                            <p><strong>Mot de passe :</strong> admin123</p>
                        </div>
                        @endguest
                        
                        @auth
                        <div class="mt-4">
                            <p>Connecté en tant que : <strong>{{ auth()->user()->name }}</strong></p>
                            <p>Rôle : <strong>{{ auth()->user()->role }}</strong></p>
                        </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>