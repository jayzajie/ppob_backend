<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>JayPay - Easy Way for All Payments</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F3F6FA] font-sans antialiased text-slate-800">

    <!-- Navbar -->
    <nav class="container mx-auto px-6 py-6 flex justify-between items-center relative z-20">
        <!-- Logo -->
        <div class="flex items-center gap-2">
            <img src="{{ asset('assets/jaypay.png') }}" alt="JayPay Logo" class="h-10 w-auto">
            <span class="text-blue-900 font-bold text-2xl tracking-tight">JayPay</span>
        </div>
        
        <!-- Desktop Menu -->
        <div class="hidden md:flex items-center gap-10 font-medium text-slate-600">
            <a href="#" class="text-blue-900 border-b-2 border-blue-900 pb-1">Home</a>
            <a href="#about" class="hover:text-blue-900 transition">About</a>
            <a href="{{ url('/products') }}" class="hover:text-blue-900 transition">Product List</a>
        </div>

        <!-- CTA Button -->
        <div class="hidden md:flex items-center gap-4">
             <a href="{{ url('/login') }}" class="text-blue-900 font-semibold hover:text-blue-700 transition">
                Login
            </a>
            <a href="#download" class="bg-blue-900 hover:bg-blue-800 text-white px-8 py-3 rounded-lg font-semibold transition shadow-lg shadow-blue-900/20 text-sm">
                DOWNLOAD
            </a>
        </div>

        <!-- Mobile Menu Button (Hamburger) -->
        <button class="md:hidden text-slate-700">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>
    </nav>

    <!-- Hero Section -->
    <section class="container mx-auto px-6 pt-10 pb-20 md:pt-20 md:pb-32 relative">
        <div class="flex flex-col md:flex-row items-center gap-12">
            <!-- Left: Illustration (Mobile first: order 1) -->
            <div class="w-full md:w-1/2 order-1 md:order-1 relative">
               <div class="relative z-10 w-full max-w-lg mx-auto">
                    <!-- Placeholder for Hero Illustration -->
                    <!-- In a real scenario, use: <img src="{{ asset('assets/landing/section1.png') }}" class="w-full h-auto drop-shadow-2xl"> -->
                    <!-- For now, we replicate roughly with the asset provided -->
                     <img src="{{ asset('assets/landing/section1.png') }}" alt="JayPay App Illustration" class="w-full h-auto object-contain transform origin-center">
               </div>
               <!-- Background blobs/shapes could go here -->
            </div>

            <!-- Right: Text (Mobile first: order 2) -->
            <div class="w-full md:w-1/2 order-2 md:order-2 text-center md:text-right">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-blue-900 leading-tight mb-6">
                    Si paling jadi pilihan <br>
                    buat nuntasin <span class="text-slate-900">Beban</span> <br>
                    <span class="text-slate-900">Tagihan</span> <span class="text-blue-500">kamu</span>
                </h1>
                
                <p class="text-slate-500 text-lg mb-8 max-w-md ml-auto mr-auto md:mr-0">
                    JayPay adalah aplikasi yang dapat mempermudah kamu dalam melakukan transaksi dan pembayaran PPOB secara online. Gaperlu risau bayar tagihan karna terbatas jarak dan waktu.
                </p>

                <div class="flex justify-center md:justify-end gap-4">
                    <a href="#" class="transition transform hover:scale-105">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Get it on Google Play" class="h-14">
                    </a>
                    <a href="#" class="transition transform hover:scale-105">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/3/3c/Download_on_the_App_Store_Badge.svg" alt="Download on the App Store" class="h-14">
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="about" class="bg-slate-50 py-16">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-blue-900 mb-4">
                Kenapa harus <span class="text-blue-600">JayPay?</span>
            </h2>
            <p class="text-slate-600 max-w-2xl mx-auto mb-12 text-sm md:text-base">
                Kami memastikan kenyamanan dan keamanan dalam setiap transaksi Anda. Solusi pembayaran modern yang mengerti kebutuhan Anda.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-5xl mx-auto">
                <!-- Feature 1 -->
                <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-lg transition-all duration-300 border border-slate-100 flex flex-col items-center group">
                    <div class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center mb-5 group-hover:bg-blue-600 transition-colors duration-300">
                        <svg class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="font-bold text-base text-slate-800 mb-2">Perlindungan Extra</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Keamanan sistem kelas dunia memantau transaksi Anda 24/7. Data Anda aman bersama kami.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-lg transition-all duration-300 border border-slate-100 flex flex-col items-center group">
                    <div class="w-14 h-14 bg-orange-50 rounded-xl flex items-center justify-center mb-5 group-hover:bg-orange-500 transition-colors duration-300">
                         <svg class="w-7 h-7 text-orange-500 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="font-bold text-base text-slate-800 mb-2">Pas Dikantong</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Nikmati produk dengan harga kompetitif dan promo menarik yang menghemat pengeluaran Anda.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-lg transition-all duration-300 border border-slate-100 flex flex-col items-center group">
                    <div class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center mb-5 group-hover:bg-blue-600 transition-colors duration-300">
                        <svg class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="font-bold text-base text-slate-800 mb-2">Mudah & Cepat</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Transaksi pulsa, paket data, dan tagihan lainnya semudah dan secepat kilat.
                    </p>
                </div>
                
                 <!-- Feature 4 -->
                <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-lg transition-all duration-300 border border-slate-100 flex flex-col items-center group md:col-start-1 lg:col-start-auto">
                    <div class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center mb-5 group-hover:bg-blue-600 transition-colors duration-300">
                         <svg class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                    </div>
                    <h3 class="font-bold text-base text-slate-800 mb-2">Bebas Biaya Admin</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Kami meniadakan biaya tambahan yang tidak perlu untuk kenyamanan transaksi Anda.
                    </p>
                </div>

                <!-- Feature 5 -->
                <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-lg transition-all duration-300 border border-slate-100 flex flex-col items-center group md:col-start-2 lg:col-start-auto">
                    <div class="w-14 h-14 bg-orange-50 rounded-xl flex items-center justify-center mb-5 group-hover:bg-orange-500 transition-colors duration-300">
                        <svg class="w-7 h-7 text-orange-500 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                    </div>
                    <h3 class="font-bold text-base text-slate-800 mb-2">Self Reward</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Dapatkan berbagai reward dan kejutan menarik dari setiap transaksi yang Anda lakukan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Product List Section -->
    <section id="products" class="py-20 relative overflow-hidden">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-blue-900 mb-12">Product List</h2>
            
            <div class="flex items-center justify-center gap-8 overflow-x-auto pb-10 hide-scroll">
                <!-- Arrow Left -->
                <button class="bg-white p-3 rounded-full shadow-md text-blue-900 hover:bg-blue-50 transition hidden md:block">
                     <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>

                <!-- Cards Wrapper -->
                <div class="flex gap-6 snap-x snap-mandatory">
                     <!-- Card 1 -->
                    <div class="w-72 h-96 bg-cover bg-center rounded-3xl shadow-xl relative snap-center flex-shrink-0 group overflow-hidden" style="background-image: url('{{ asset('assets/landing/section3.png') }}'); background-position: 20% center;">
                        <div class="absolute inset-0 bg-black/40 group-hover:bg-black/30 transition"></div>
                        <div class="absolute bottom-6 left-0 right-0 text-white p-4">
                            <h3 class="text-xl font-bold mb-1">Entertainment</h3>
                            <p class="text-xs text-slate-200">Mental Health is priority. Beli Paket hiburan kamu disini aja</p>
                        </div>
                    </div>

                    <!-- Card 2 (Center/Active) -->
                    <div class="w-80 h-[28rem] bg-cover bg-center rounded-3xl shadow-2xl relative snap-center flex-shrink-0 group overflow-hidden transform md:-translate-y-4" style="background-image: url('{{ asset('assets/landing/section3.png') }}'); background-position: 50% center;">
                        <div class="absolute inset-0 bg-black/30 group-hover:bg-black/20 transition"></div>
                        <div class="absolute bottom-10 left-0 right-0 text-white p-6">
                            <h3 class="text-3xl font-bold mb-2">Daily</h3>
                            <p class="text-sm text-slate-100 font-medium">Best price on your Dompet</p>
                            <button class="mt-4 px-6 py-2 bg-blue-600 rounded-full text-xs font-bold hover:bg-blue-500 transition">
                                Mampir Dulu aja &rarr;
                            </button>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="w-72 h-96 bg-cover bg-center rounded-3xl shadow-xl relative snap-center flex-shrink-0 group overflow-hidden" style="background-image: url('{{ asset('assets/landing/section3.png') }}'); background-position: 80% center;">
                        <div class="absolute inset-0 bg-black/40 group-hover:bg-black/30 transition"></div>
                         <div class="absolute bottom-6 left-0 right-0 text-white p-4">
                            <h3 class="text-xl font-bold mb-1">Bills</h3>
                            <p class="text-xs text-slate-200">Kurangin beban Tagihan kamu & keluargamu dengan cepat</p>
                        </div>
                    </div>
                </div>

                 <!-- Arrow Right -->
                <button class="bg-white p-3 rounded-full shadow-md text-blue-900 hover:bg-blue-50 transition hidden md:block">
                     <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-blue-900 text-white py-16">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-center text-center md:text-left gap-10">
                
                <!-- Brand & Links -->
                <div class="w-full md:w-1/3">
                     <div class="flex items-center justify-center md:justify-start gap-2 mb-6">
                        <img src="{{ asset('assets/jaypay.png') }}" alt="JayPay Logo" class="h-10 w-auto brightness-0 invert">
                        <span class="text-white font-bold text-2xl tracking-tight">JayPay</span>
                    </div>
                    <div class="flex justify-center md:justify-start gap-6 text-sm text-blue-200 font-medium mb-8">
                        <a href="#" class="hover:text-white transition">Download Now</a>
                        <a href="#" class="hover:text-white transition">License</a>
                        <a href="#" class="hover:text-white transition">About</a>
                        <a href="#" class="hover:text-white transition">Features</a>
                    </div>
                    <p class="text-blue-300 text-sm">
                        &copy; Copyright 2022 <span class="text-white font-bold">JayPay</span>
                    </p>
                </div>

                <!-- Divider Mobile -->
                <div class="w-full h-px bg-blue-800 md:hidden"></div>
                <div class="hidden md:block w-px h-32 bg-blue-800"></div>

                <!-- Contact -->
                <div class="w-full md:w-1/3">
                    <h3 class="text-2xl font-bold mb-4">Contact Us</h3>
                    <p class="text-blue-200 mb-6">Reach out to us for any inquiry</p>
                    <div class="flex flex-col md:flex-row items-center justify-center gap-6 text-sm">
                        <div class="flex items-center gap-2">
                             <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                             <span>(024) 20192933</span>
                        </div>
                        <div class="flex items-center gap-2">
                             <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                             <span>email@mail.com</span>
                        </div>
                    </div>
                </div>

                 <!-- Divider Mobile -->
                <div class="w-full h-px bg-blue-800 md:hidden"></div>
                <div class="hidden md:block w-px h-32 bg-blue-800"></div>

                <!-- App Store -->
                <div class="w-full md:w-1/3 text-center md:text-right">
                     <p class="text-blue-200 text-sm font-bold mb-4 text-center">Get in app</p>
                     <div class="flex justify-center gap-4">
                        <a href="#" class="transition transform hover:scale-105">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Get it on Google Play" class="h-12">
                        </a>
                        <a href="#" class="transition transform hover:scale-105">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/3/3c/Download_on_the_App_Store_Badge.svg" alt="Download on the App Store" class="h-12">
                        </a>
                     </div>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
