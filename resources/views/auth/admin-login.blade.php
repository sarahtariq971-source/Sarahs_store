<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login - Sarah's Store</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #7B9E8F;
            --primary-dark: #5D7D70;
            --secondary: #D4A5A5;
            --background: #FDF8F3;
        }
        
        body {
            background: linear-gradient(135deg, var(--background) 0%, #F0E8DF 100%);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .login-card {
            background: white;
            border-radius: 30px;
            padding: 2.5rem;
            box-shadow: 0 20px 60px rgba(123, 158, 143, 0.15);
            max-width: 420px;
            width: 100%;
        }
        
        .login-icon {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            width: 70px;
            height: 70px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
        }
        
        .login-icon i {
            font-size: 30px;
            color: white;
        }
        
        .btn-admin-login {
            background: var(--primary);
            color: white;
            padding: 12px;
            border-radius: 50px;
            border: none;
            font-weight: 600;
            transition: all 0.3s;
            width: 100%;
        }
        
        .btn-admin-login:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(123, 158, 143, 0.3);
            color: white;
        }
        
        .form-control {
            border-radius: 15px;
            padding: 12px 16px;
            border: 1px solid #e5e5e5;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(123, 158, 143, 0.1);
        }
        
        .back-link {
            color: var(--primary);
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .back-link:hover {
            color: var(--primary-dark);
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-icon">
            <i class="fas fa-store"></i>
        </div>
        <h2 class="text-center fw-bold" style="font-family: 'Playfair Display', serif; color: #3D2C1E;">Admin Login</h2>
        <p class="text-center text-muted mb-4">Sign in to manage your store</p>
        
        {{-- ✅ FIX: CSRF Token Added --}}
        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            
            <div class="mb-3">
                <label class="form-label fw-semibold">Email Address</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                       value="{{ old('email') }}" placeholder="Enter your email" required autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                       placeholder="Enter your password" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <button type="submit" class="btn-admin-login">
                <i class="fas fa-sign-in-alt me-2"></i>Login
            </button>
        </form>
        
        <div class="text-center mt-4">
            <a href="{{ route('home') }}" class="back-link">
                <i class="fas fa-arrow-left me-1"></i>Back to Store
            </a>
        </div>
    </div>
</body>
</html>