<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sarah's Store</title>
    
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #8B5E3C;
            --secondary: #D4A373;
            --background: #FFF8F0;
            --accent: #F4E1C1;
        }
        
        body {
            background-color: var(--background);
            font-family: 'Inter', sans-serif;
            color: #2C2C2C;
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--background) 0%, var(--accent) 100%);
            padding: 100px 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        
        .hero-title {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 3.5rem;
            color: #2C2C2C;
            line-height: 1.2;
        }
        
        .hero-title span {
            color: var(--primary);
        }
        
        .btn-primary-custom {
            background: var(--primary);
            border: none;
            color: white;
            padding: 12px 32px;
            border-radius: 50px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-primary-custom:hover {
            background: #7a5233;
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(139, 94, 60, 0.3);
            color: white;
        }
        
        .btn-outline-custom {
            border: 2px solid var(--primary);
            color: var(--primary);
            padding: 12px 32px;
            border-radius: 50px;
            font-weight: 500;
            transition: all 0.3s;
            background: transparent;
        }
        
        .btn-outline-custom:hover {
            background: var(--primary);
            color: white;
        }
        
        .brand-text {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: var(--primary);
            font-size: 1.8rem;
        }
        
        .navbar-custom {
            background: white;
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
            padding: 1rem 0;
        }
        
        .nav-link-custom {
            color: #2C2C2C !important;
            font-weight: 500;
            padding: 0.5rem 1.2rem !important;
            transition: all 0.3s;
        }
        
        .nav-link-custom:hover {
            color: var(--primary) !important;
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            .hero-section {
                padding: 80px 0;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container">
            <a class="navbar-brand brand-text" href="#">
                <i class="fas fa-store-alt me-2"></i>Sarah's Store
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link nav-link-custom" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-custom" href="#">Shop</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-custom" href="#">About</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-custom" href="#">Contact</a></li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="btn btn-primary-custom btn-sm" href="#">Sign In</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="hero-title">
                        Handmade with <br><span>Love & Care</span>
                    </h1>
                    <p class="text-muted fs-5" style="line-height: 1.8;">
                        Discover our curated collection of handmade products, crafted with passion and attention to detail.
                    </p>
                    <div class="mt-4">
                        <a href="#" class="btn btn-primary-custom me-3">
                            <i class="fas fa-shopping-bag me-2"></i>Shop Now
                        </a>
                        <a href="#" class="btn btn-outline-custom">Learn More</a>
                    </div>
                </div>
                <div class="col-md-6 mt-4 mt-md-0 text-center">
                    <img src="https://images.unsplash.com/photo-1548624313-6c2bce1d2ef1?w=600" 
                         alt="Handmade products" 
                         class="img-fluid rounded-4 shadow-lg" 
                         style="max-height: 400px; width: 100%; object-fit: cover;">
                </div>
            </div>
        </div>
    </section>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>