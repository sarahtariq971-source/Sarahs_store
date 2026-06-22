<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', "Sarah's Store")</title>
    
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #7B9E8F;
            --primary-dark: #5D7D70;
            --secondary: #D4A5A5;
            --background: #FDF8F3;
            --accent: #C4A882;
            --text: #3D2C1E;
            --light-text: #8A7A6A;
            --white: #FFFFFF;
            --shadow: 0 4px 20px rgba(123, 158, 143, 0.15);
            --shadow-hover: 0 8px 40px rgba(123, 158, 143, 0.25);
            --radius: 16px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background-color: var(--background);
            font-family: 'Inter', sans-serif;
            color: var(--text);
            padding-top: 80px;
        }
        
        /* Navbar */
        .navbar-custom {
            background: var(--white);
            box-shadow: var(--shadow);
            padding: 0.8rem 0;
        }
        
        .brand-text {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: var(--primary);
            font-size: 1.8rem;
            text-decoration: none;
        }
        
        .brand-text:hover {
            color: var(--primary-dark);
        }
        
        .nav-link-custom {
            color: var(--text) !important;
            font-weight: 500;
            padding: 0.5rem 1.2rem !important;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .nav-link-custom::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s ease;
        }
        
        .nav-link-custom:hover::after {
            width: 60%;
        }
        
        .nav-link-custom:hover {
            color: var(--primary) !important;
        }
        
        /* Buttons */
        .btn-primary-custom {
            background: var(--primary);
            border: none;
            color: var(--white);
            padding: 0.6rem 1.8rem;
            border-radius: 50px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-primary-custom:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(123, 158, 143, 0.3);
            color: var(--white);
        }
        
        .btn-outline-custom {
            border: 2px solid var(--primary);
            color: var(--primary);
            padding: 0.6rem 1.8rem;
            border-radius: 50px;
            font-weight: 500;
            transition: all 0.3s ease;
            background: transparent;
        }
        
        .btn-outline-custom:hover {
            background: var(--primary);
            color: var(--white);
            transform: translateY(-2px);
        }
        
        .btn-secondary-custom {
            background: var(--secondary);
            border: none;
            color: var(--white);
            padding: 0.6rem 1.8rem;
            border-radius: 50px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-secondary-custom:hover {
            background: #c49494;
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(212, 165, 165, 0.3);
            color: var(--white);
        }
        
        /* Product Cards */
        .product-card {
            background: var(--white);
            border-radius: var(--radius);
            overflow: hidden;
            transition: all 0.4s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            height: 100%;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }
        
        .product-card .card-img-wrapper {
            position: relative;
            overflow: hidden;
            padding-top: 75%;
            background: #F5EDE6;
        }
        
        .product-card .card-img-wrapper img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }
        
        .product-card:hover .card-img-wrapper img {
            transform: scale(1.05);
        }
        
        .product-card .card-body {
            padding: 1.2rem;
        }
        
        .product-card .card-price {
            color: var(--primary);
            font-weight: 600;
            font-size: 1.2rem;
        }
        
        .product-card .card-title {
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--text);
        }
        
        /* Section Title */
        .section-title {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: var(--text);
            position: relative;
            padding-bottom: 1rem;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: var(--secondary);
            border-radius: 10px;
        }
        
        .section-title.text-start::after {
            left: 0;
            transform: none;
        }
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--background) 0%, #F0E8DF 100%);
            min-height: 80vh;
            display: flex;
            align-items: center;
            padding: 80px 0;
        }
        
        .hero-title {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 3.5rem;
            color: var(--text);
            line-height: 1.2;
        }
        
        .hero-title span {
            color: var(--primary);
        }
        
        .hero-subtitle {
            font-size: 1.1rem;
            color: var(--light-text);
            line-height: 1.8;
        }
        
        /* Footer */
        .footer {
            background: var(--text);
            color: rgba(255,255,255,0.8);
            padding: 4rem 0 2rem;
            margin-top: 4rem;
        }
        
        .footer a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer a:hover {
            color: var(--secondary);
        }
        
        .footer-title {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
            color: var(--white);
            margin-bottom: 1.5rem;
        }
        
        /* Cart Badge */
        .cart-badge {
            position: absolute;
            top: -6px;
            right: -6px;
            background: var(--secondary);
            color: var(--white);
            border-radius: 50%;
            padding: 0.15rem 0.45rem;
            font-size: 0.65rem;
            font-weight: 600;
            min-width: 18px;
            text-align: center;
        }
        
        /* Alert */
        .alert-custom {
            border-radius: var(--radius);
            border: none;
            padding: 1rem 1.5rem;
        }
        
        /* Badge */
        .badge-custom {
            background: #F5EDE6;
            color: var(--primary);
            font-weight: 500;
            padding: 0.3rem 1rem;
            border-radius: 50px;
        }
        
        /* Category Card */
        .category-card {
            transition: all 0.3s ease;
            cursor: pointer;
            border-radius: var(--radius);
        }
        
        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding-top: 70px;
            }
            .hero-title {
                font-size: 2.5rem;
            }
            .brand-text {
                font-size: 1.4rem;
            }
            .hero-section {
                padding: 60px 0;
                min-height: auto;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container">
            <a class="navbar-brand brand-text" href="{{ route('home') }}">
                <i class="fas fa-store-alt me-2"></i>Sarah's Store
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link nav-link-custom" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-custom" href="{{ route('products.index') }}">Shop</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-custom" href="{{ route('about') }}">About</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-custom" href="{{ route('contact') }}">Contact</a></li>
                </ul>
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom" href="{{ route('orders.index') }}">
                                <i class="fas fa-box"></i> Orders
                            </a>
                        </li>
                    @endauth
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom position-relative" href="{{ route('cart.index') }}">
                            <i class="fas fa-shopping-bag"></i>
                            @auth
                                @if(auth()->user()->cart_count > 0)
                                    <span class="cart-badge">{{ auth()->user()->cart_count }}</span>
                                @endif
                            @endauth
                        </a>
                    </li>
                    @guest
                        <li class="nav-item">
                            <a class="btn btn-primary-custom btn-sm" href="{{ route('login') }}">Sign In</a>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i> {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>
    
    <main>
        @if(session('success'))
            <div class="container mt-4">
                <div class="alert alert-success alert-custom alert-dismissible fade show">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif
        
        @if(session('error'))
            <div class="container mt-4">
                <div class="alert alert-danger alert-custom alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif
        
        @yield('content')
    </main>
    
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h5 class="footer-title">
                        <i class="fas fa-store-alt me-2"></i>Sarah's Store
                    </h5>
                    <p style="font-size: 0.95rem;">Handmade with love. Each piece is crafted with care and attention to detail.</p>
                </div>
                <div class="col-md-4">
                    <h5 class="footer-title">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('products.index') }}">Shop</a></li>
                        <li><a href="{{ route('about') }}">About</a></li>
                        <li><a href="{{ route('contact') }}">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5 class="footer-title">Connect With Us</h5>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white fs-5"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white fs-5"><i class="fab fa-pinterest"></i></a>
                        <a href="#" class="text-white fs-5"><i class="fab fa-facebook"></i></a>
                    </div>
                    <p class="mt-3"><i class="fas fa-envelope me-2"></i> hello@sarahsstore.com</p>
                </div>
            </div>
            <hr class="mt-4" style="border-color: rgba(255,255,255,0.1);">
            <div class="text-center text-white-50">
                &copy; {{ date('Y') }} Sarah's Store. All rights reserved.
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>