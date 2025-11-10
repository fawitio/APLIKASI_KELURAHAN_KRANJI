@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="w-full max-w-md">
    <!-- Logo dan Judul -->
    <div class="text-center mb-8">
        <div class="flex justify-center mb-4">
            <div class="bg-white p-4 rounded-2xl shadow-lg transform rotate-6">
                <i class="fas fa-landmark text-blue-600 text-4xl"></i>
            </div>
        </div>
        <h1 class="text-3xl font-bold text-white mb-2">Sistem Peminjaman Aset</h1>
        <p class="text-blue-100 text-lg">Kelurahan Duta Kranji</p>
    </div>

    <!-- Card Login -->
    <div class="login-card rounded-2xl p-8">
        <h2 class="text-2xl font-bold text-gray-800 text-center mb-2">Masuk ke Akun</h2>
        <p class="text-gray-600 text-center mb-8">Silakan masuk dengan kredensial Anda</p>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-500 text-lg"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-red-700 text-sm font-medium">
                            Email atau password yang Anda masukkan salah
                        </p>
                    </div>
                </div>
            </div>
        @endif

        @if(session('status'))
            <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-500 text-lg"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-green-700 text-sm font-medium">{{ session('status') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Input -->
            <div class="mb-6">
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-3">
                    <i class="fas fa-envelope mr-2 text-blue-500"></i>Alamat Email
                </label>
                <div class="input-group">
                    <i class="fas fa-user input-icon"></i>
                    <input 
                        id="email" 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required 
                        autocomplete="email"
                        autofocus
                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                        placeholder="masukkan email anda">
                </div>
            </div>

            <!-- Password Input -->
            <div class="mb-6">
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-3">
                    <i class="fas fa-lock mr-2 text-blue-500"></i>Password
                </label>
                <div class="input-group">
                    <i class="fas fa-key input-icon"></i>
                    <input 
                        id="password" 
                        type="password" 
                        name="password" 
                        required 
                        autocomplete="current-password"
                        class="w-full pl-10 pr-12 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                        placeholder="masukkan password">
                    <button type="button" id="togglePassword" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="flex items-center justify-between mb-8">
                <div class="flex items-center">
                    <input 
                        id="remember" 
                        name="remember" 
                        type="checkbox" 
                        {{ old('remember') ? 'checked' : '' }}
                        class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="remember" class="ml-2 block text-sm text-gray-700 font-medium">
                        Ingat saya
                    </label>
                </div>

                @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium transition">
                        Lupa password?
                    </a>
                @endif
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-4 px-4 rounded-xl transition duration-300 transform hover:scale-105 focus:outline-none focus:ring-4 focus:ring-blue-500 focus:ring-opacity-50 shadow-lg">
                <i class="fas fa-sign-in-alt mr-3"></i>Masuk ke Sistem
            </button>
        </form>

        <!-- Demo Credentials -->
        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-xl p-4">
            <h4 class="text-blue-800 font-semibold mb-3 text-center flex items-center justify-center">
                <i class="fas fa-info-circle mr-2"></i>Akun Demo
            </h4>
            <div class="text-blue-700 text-sm space-y-2">
                <div class="flex items-center">
                    <i class="fas fa-user-tie w-5 mr-2"></i>
                    <span><strong>Bendahara:</strong> bendahara@kelurahan.dev / password</span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-file-alt w-5 mr-2"></i>
                    <span><strong>Sekretariat:</strong> sekretariat@kelurahan.dev / password</span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-users w-5 mr-2"></i>
                    <span><strong>Pegawai:</strong> pegawai@kelurahan.dev / password</span>
                </div>
            </div>
        </div>

        <!-- Link ke Register -->
        <div class="mt-6 text-center">
            <p class="text-gray-600">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-800 font-semibold transition duration-200">
                    Daftar di sini
                </a>
            </p>
        </div>

        <!-- Role Information -->
        <div class="mt-6 pt-6 border-t border-gray-200">
            <h3 class="text-sm font-semibold text-gray-600 mb-4 text-center">Login Sebagai:</h3>
            <div class="grid grid-cols-3 gap-3 text-xs">
                <div class="bg-blue-50 text-blue-700 p-3 rounded-lg text-center border border-blue-200">
                    <i class="fas fa-user-tie block text-lg mb-2"></i>
                    <span class="font-semibold">Bendahara</span>
                </div>
                <div class="bg-green-50 text-green-700 p-3 rounded-lg text-center border border-green-200">
                    <i class="fas fa-file-alt block text-lg mb-2"></i>
                    <span class="font-semibold">Sekretariat</span>
                </div>
                <div class="bg-purple-50 text-purple-700 p-3 rounded-lg text-center border border-purple-200">
                    <i class="fas fa-users block text-lg mb-2"></i>
                    <span class="font-semibold">Pegawai</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Toggle password visibility
    document.getElementById('togglePassword').addEventListener('click', function() {
        const passwordInput = document.getElementById('password');
        const icon = this.querySelector('i');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });

    // Add loading state to form
    document.querySelector('form').addEventListener('submit', function() {
        const button = this.querySelector('button[type="submit"]');
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin mr-3"></i>Memproses...';
        button.disabled = true;
        
        // Reset button after 3 seconds (if still disabled)
        setTimeout(() => {
            if (button.disabled) {
                button.innerHTML = originalText;
                button.disabled = false;
            }
        }, 3000);
    });

    // Add focus effects to inputs
    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('ring-2', 'ring-blue-500', 'ring-opacity-50');
        });
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('ring-2', 'ring-blue-500', 'ring-opacity-50');
        });
    });
</script>
@endsection