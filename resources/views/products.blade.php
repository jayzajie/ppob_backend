<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>JayPay - Product List</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-800">

    <!-- Navbar (Reuse from Landing) -->
    <nav class="container mx-auto px-6 py-6 flex justify-between items-center relative z-20">
        <!-- Logo -->
        <a href="{{ url('/') }}" class="flex items-center gap-2">
            <img src="{{ asset('assets/jaypay.png') }}" alt="JayPay Logo" class="h-10 w-auto">
            <span class="text-blue-900 font-bold text-2xl tracking-tight">JayPay</span>
        </a>
        
        <!-- Desktop Menu -->
        <div class="hidden md:flex items-center gap-10 font-medium text-slate-600">
            <a href="{{ url('/') }}" class="hover:text-blue-900 transition">Home</a>
            <a href="{{ url('/') }}#about" class="hover:text-blue-900 transition">About</a>
            <a href="#" class="text-blue-900 border-b-2 border-blue-900 pb-1">Product List</a>
        </div>

        <!-- CTA Button -->
        <a href="#download" class="hidden md:block bg-blue-900 hover:bg-blue-800 text-white px-8 py-3 rounded-lg font-semibold transition shadow-lg shadow-blue-900/20 text-sm">
            DOWNLOAD
        </a>

        <!-- Mobile Menu Button -->
        <button class="md:hidden text-slate-700">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>
    </nav>

    <!-- Hero Section -->
    <section class="relative h-[600px] flex items-center">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1494587416117-f101a292419f?q=80&w=2070&auto=format&fit=crop" alt="Hero Background" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-blue-900/60 mix-blend-multiply"></div>
        </div>

        <div class="container mx-auto px-6 relative z-10 text-white text-center md:text-left">
            <div class="max-w-2xl">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                    Rasakan kemudahan <br>
                    dalam menuntaskan <br>
                    <span class="text-yellow-400">Beban Tagihan</span> dengan <br>
                    satu aplikasi
                </h1>
                
                <p class="text-lg md:text-xl text-slate-200 mb-8 max-w-lg">
                    Bersama JayPay, hempaskan tagihan dalam satu menit.
                </p>

                <div class="flex justify-center md:justify-start gap-4">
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

    <!-- App Showcase Section -->
    <section class="py-20 bg-blue-50/50">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row items-center gap-12 lg:gap-20">
                <!-- Text Content -->
                <div class="w-full md:w-1/2">
                    <div class="relative">
                        <!-- Decorative square -->
                        <div class="absolute -top-10 -left-10 w-32 h-32 bg-blue-100 rounded-3xl -z-10 opacity-50"></div>
                        
                        <h2 class="text-3xl md:text-4xl font-bold text-blue-900 leading-tight mb-6">
                            Bayar tagihan gapake <br>
                            panas - panasan
                        </h2>
                        <p class="text-slate-600 text-lg leading-relaxed mb-8">
                            Gak perlu risau, gak pake antri, gak usah nunggu. 
                            Bayar tagihan bulanan kamu dari rumah dengan nyaman dan tentram pake <span class="font-bold text-blue-900 italic">JayPay</span>
                        </p>
                    </div>
                </div>

                <!-- Image/Mockup -->
                <div class="w-full md:w-1/2 flex justify-center relative">
                     <!-- Decorative squares -->
                     <div class="absolute top-0 right-10 w-40 h-40 border-4 border-blue-100 rounded-3xl -z-10"></div>
                     <div class="absolute bottom-10 left-10 w-24 h-24 bg-slate-100 rounded-2xl -z-10"></div>
                     
                    <img src="https://images.unsplash.com/photo-1556656793-02715d8dd6f8?q=80&w=2670&auto=format&fit=crop" alt="JayPay App Mockup" class="w-full max-w-sm h-auto object-cover rounded-3xl shadow-2xl drop-shadow-2xl grayscale hover:grayscale-0 transition duration-500">
                </div>
            </div>
        </div>
    </section>

    <!-- Promo/Rewards Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-6">
             <div class="flex flex-col md:flex-row-reverse items-center gap-12 lg:gap-20">
                <!-- Text Content -->
                <div class="w-full md:w-1/2 text-center md:text-right">
                    <h2 class="text-3xl md:text-4xl font-bold text-blue-900 leading-tight mb-6">
                        Kasih Reward buat Dompet kamu <br>
                        dengan promo yang menarik
                    </h2>
                    <p class="text-slate-600 text-lg leading-relaxed mb-8">
                        Temukan berbagai reward yang pastinya menarik dan dapatkan keuntungan lainnya dari para sobat brand JayPay
                    </p>
                    
                    <a href="#" class="inline-block bg-blue-900 text-white px-8 py-3 rounded-lg font-bold text-sm hover:bg-blue-800 transition shadow-lg shadow-blue-900/20 uppercase tracking-wider">
                        Download Sekarang Juga!
                    </a>
                </div>

                <!-- Illustration -->
                <div class="w-full md:w-1/2 flex justify-center">
                    <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?q=80&w=2070&auto=format&fit=crop" alt="Shopping Rewards Illustration" class="w-full max-w-md h-auto object-cover rounded-3xl shadow-xl">
                </div>
            </div>
        </div>
    </section>

    <!-- Footer (Reuse from Landing) -->
    <footer id="download" class="bg-blue-900 text-white py-16">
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
                        <a href="{{ url('/') }}#about" class="hover:text-white transition">About</a>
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
