<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Login - ACE ORBIS Admin</title>
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary-pink': '#FF4081',
                        'secondary-pink': '#F48FB1',
                        'dark-pink': '#C2185B',
                        'light-pink': '#FFF0F5',
                    },
                    fontFamily: {
                        'sans': ['Poppins', 'sans-serif'],
                        'montserrat': ['Montserrat', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <style>
        body {
            background: linear-gradient(135deg, #FFF0F5 0%, #FFFFFF 100%);
        }
        
        .login-card {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }
    </style>
</head>
<body class="font-sans">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-gradient-to-br from-primary-pink via-secondary-pink to-light-pink opacity-20"></div>
        
        <div class="relative w-full max-w-md">
            <!-- Logo -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gradient-to-r from-primary-pink to-dark-pink mb-4">
                    <i class="bi bi-shop text-3xl text-white"></i>
                </div>
                <h1 class="text-3xl font-bold text-gray-800 font-montserrat">ACE ORBIS</h1>
                <p class="text-gray-600 mt-2">Admin Dashboard Login</p>
            </div>
            
            <!-- Login Card -->
            <div class="login-card rounded-2xl shadow-2xl p-8 border border-gray-100">
                <form method="POST" action="{{ route('admin.login.submit') }}">
                    @csrf
                    
                    <!-- Email -->
                    <div class="mb-6">
                        <label class="block text-gray-700 mb-2 font-medium" for="email">
                            <i class="bi bi-envelope mr-2"></i>Email Address
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}"
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent transition"
                               placeholder="admin@example.com"
                               required
                               autofocus>
                        @error('email')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Password -->
                    <div class="mb-6">
                        <label class="block text-gray-700 mb-2 font-medium" for="password">
                            <i class="bi bi-lock mr-2"></i>Password
                        </label>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent transition"
                               placeholder="••••••••"
                               required>
                        @error('password')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Remember Me -->
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center">
                            <input type="checkbox" 
                                   id="remember" 
                                   name="remember"
                                   class="w-4 h-4 text-primary-pink border-gray-300 rounded focus:ring-primary-pink">
                            <label for="remember" class="ml-2 text-gray-700">Remember me</label>
                        </div>
                        <a href="#" class="text-primary-pink hover:underline text-sm">Forgot password?</a>
                    </div>
                    
                    <!-- Submit Button -->
                    <button type="submit" 
                            class="w-full bg-gradient-to-r from-primary-pink to-dark-pink text-white py-3 rounded-lg font-semibold hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                        <i class="bi bi-box-arrow-in-right mr-2"></i>Sign In
                    </button>
                    
                    @if(session('error'))
                        <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                            <div class="flex items-center">
                                <i class="bi bi-exclamation-circle text-red-500 mr-2"></i>
                                <span class="text-red-700">{{ session('error') }}</span>
                            </div>
                        </div>
                    @endif
                </form>
            </div>
            
            <!-- Footer -->
            <div class="text-center mt-6 text-gray-500 text-sm">
                <p>&copy; {{ date('Y') }} ACE ORBIS. All rights reserved.</p>
            </div>
        </div>
    </div>
    
    <script>
        // Preloader
        document.body.style.overflow = 'hidden';
        setTimeout(() => {
            document.body.style.overflow = 'auto';
        }, 500);
    </script>
</body>
</html>