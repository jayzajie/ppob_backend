<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>JayPay - Admin Login</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans antialiased text-slate-800">

    <div class="flex h-screen w-full overflow-hidden">
        <!-- Left Side: Illustration / BRANDING -->
        <div class="hidden lg:flex w-1/2 bg-blue-50 relative items-center justify-center p-12">
             <!-- Background Shapes -->
            <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0">
                <div class="absolute -top-24 -left-24 w-96 h-96 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70"></div>
                <div class="absolute top-1/2 right-0 w-72 h-72 bg-purple-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70"></div>
                 <div class="absolute -bottom-8 left-20 w-72 h-72 bg-pink-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70"></div>
            </div>
            
            <div class="relative z-10 w-full max-w-lg">
                <div class="flex items-center gap-2 mb-8">
                    <img src="{{ asset('assets/jaypay.png') }}" alt="JayPay Logo" class="h-10 w-auto">
                    <span class="text-blue-900 font-bold text-2xl tracking-tight">JayPay</span>
                </div>
                <h2 class="text-4xl font-bold text-blue-900 mb-6 leading-tight">
                    Manage your PPOB business <br> with <span class="text-blue-600">JayPay Admin</span>
                </h2>
                <p class="text-slate-600 text-lg mb-8">
                    Monitoring transaksi, kelola produk, dan pantau user dalam satu dashboard terintegrasi.
                </p>
                <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=2070&auto=format&fit=crop" alt="Admin Dashboard Illustration" class="w-full h-auto rounded-xl shadow-2xl transform rotate-1 hover:rotate-0 transition duration-500">
            </div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 md:p-12 lg:p-24 bg-white relative">
             <!-- Mobile Branding (Logo only) -->
             <div class="absolute top-8 left-8 lg:hidden flex items-center gap-2">
                <img src="{{ asset('assets/jaypay.png') }}" alt="JayPay Logo" class="h-8 w-auto">
                <span class="text-blue-900 font-bold text-xl tracking-tight">JayPay</span>
            </div>

            <div class="w-full max-w-md">
                <div class="mb-10 text-center lg:text-left">
                    <h3 class="text-3xl font-bold text-blue-900 mb-2">Admin Login</h3>
                    <p class="text-slate-500">Selamat datang kembali! Silahkan masuk ke akun anda.</p>
                </div>

                <form action="{{ route('login') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <!-- Error Message -->
                    @if ($errors->any())
                        <div class="bg-red-50 text-red-500 p-3 rounded-lg text-sm">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <input type="email" name="email" id="email" class="pl-10 w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition outline-none" placeholder="Masukkan email" value="{{ old('email') }}" required autofocus>
                        </div>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700 mb-2">Kata sandi</label>
                        <div class="relative">
                             <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            </div>
                            <input type="password" name="password" id="password" class="pl-10 w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition outline-none" placeholder="Masukkan Kata sandi" required>
                            
                             <!-- Eye Icon (Toggle Password) -->
                             <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-between text-sm">
                        <label class="flex items-center text-slate-600 cursor-pointer">
                            <input type="checkbox" class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2">Remember me</span>
                        </label>
                        <a href="#" class="text-blue-600 hover:text-blue-800 font-medium">Lupa kata sandi?</a>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full bg-blue-900 hover:bg-blue-800 text-white font-bold py-3.5 rounded-lg shadow-lg shadow-blue-900/20 transition transform hover:-translate-y-0.5">
                        LOGIN
                    </button>
                    
                     <div class="mt-6 text-center text-sm text-slate-500">
                        Belum punya akun? <a href="#" class="text-blue-600 font-bold hover:underline">Hubungi Super Admin</a>
                    </div>
                </form>
            </div>
            
            <!-- Footer -->
             <div class="absolute bottom-6 text-xs text-slate-400">
                &copy; 2022 JayPay Admin Dashboard. All rights reserved.
            </div>
        </div>
    </div>

</body>
</html>
