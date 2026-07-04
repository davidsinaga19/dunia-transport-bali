<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dunia Transport - Sewa Mobil & Motor Bali</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap');
        body { font-family: 'Plus+Jakarta+Sans', sans-serif; scroll-behavior: smooth; }
    </style>
</head>
<body class="bg-white text-slate-900">

    <!-- Navbar -->
    <nav class="sticky top-0 bg-white z-50 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="font-bold text-2xl tracking-tighter text-slate-900">Dunia Transport</a>
            
            <div class="hidden md:flex gap-8 font-medium text-sm text-slate-700">
                <a href="/tentang" class="hover:text-orange-500">Tentang Kami</a>
                <a href="/sewa-mobil" class="hover:text-orange-500">Sewa Mobil Bali <i class="fas fa-chevron-down text-[10px] ml-1"></i></a>
                <a href="/sewa-motor" class="hover:text-orange-500">Sewa Motor Bali</a>
                <a href="/syarat-ketentuan" class="hover:text-orange-500">Syarat & Ketentuan</a>
                <a href="/testimonial" class="hover:text-orange-500">Testimonial</a>
                <a href="/faq" class="hover:text-orange-500">FAQ</a>
            </div>
            <a href="https://wa.me/6282325032387" target="_blank" class="bg-slate-900 text-white px-6 py-2.5 rounded-full font-bold text-sm hover:bg-slate-800 transition">
                <i class="fab fa-whatsapp mr-2"></i> Chat WA
            </a>
        </div>
    </nav>

   <!-- Hero Section -->
<section class="max-w-7xl mx-auto px-6 py-16 grid md:grid-cols-2 gap-12 items-center">
    <div>
        <div class="inline-flex items-center bg-orange-50 text-orange-600 px-4 py-1.5 rounded-full text-xs font-bold mb-6">
            <i class="fas fa-map-marker-alt mr-2"></i> Lokasi: Tuban, Kuta (5 Menit dari Bandara)
        </div>
        <h1 class="text-5xl md:text-6xl font-extrabold text-slate-900 leading-tight mb-6">
            Sewa Mobil & Motor <span class="text-orange-500">Dekat Bandara</span> I Gusti Ngurah Rai.
        </h1>
        <p class="text-slate-600 mb-8 text-lg leading-relaxed">
            Turun pesawat, langsung jalan. Solusi sewa kendaraan #GapakeRibet untuk liburan Anda di Bali. Tersedia lepas kunci, dengan driver, hingga bus.
        </p>
        <!-- Bagian Tombol Booking & Lihat Unit sudah dihapus di sini untuk kesan lebih clean -->
    </div>
    
    <div class="h-[450px] rounded-[2rem] overflow-hidden shadow-2xl shadow-slate-200">
        <img src="{{ asset('images/hero-unit.jpg') }}" 
             alt="Sewa Mobil Bali" 
             class="w-full h-full object-cover">
    </div>
</section>

    <!-- Section Destinasi -->
    <section class="max-w-7xl mx-auto px-6 py-16">
        <h2 class="text-3xl font-extrabold mb-10 text-center">Jelajahi Destinasi Populer Bali</h2>
        <div class="grid md:grid-cols-4 gap-6">
            @php
                $destinasi = [
                    ["nama" => "Uluwatu", "color" => "bg-blue-100"],
                    ["nama" => "Ubud", "color" => "bg-green-100"],
                    ["nama" => "Kintamani", "color" => "bg-orange-100"],
                    ["nama" => "Nusa Dua", "color" => "bg-sky-100"]
                ];
            @endphp

            @foreach($destinasi as $item)
<div class="group cursor-pointer">
    <!-- Ganti bagian ini dengan tag img -->
    <img src="{{ asset('images/' . strtolower($item['nama']) . '.jpg') }}" 
         alt="{{ $item['nama'] }}"
         class="w-full h-48 object-cover rounded-3xl mb-4 group-hover:scale-105 transition duration-300 shadow-sm">
    
    <h3 class="font-bold text-lg text-center">{{ $item['nama'] }}</h3>
</div>
@endforeach
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-400 py-20">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-12">
            <div>
                <h3 class="text-white font-bold text-xl mb-6">Dunia Transport</h3>
                <p class="text-sm leading-relaxed">Jasa sewa mobil & motor terpercaya di Bali. Lokasi strategis dekat Bandara I Gusti Ngurah Rai.</p>
            </div>
            <div>
                <h4 class="text-white font-bold mb-6">Layanan</h4>
                <ul class="space-y-4 text-sm">
                    <li><a href="#" class="hover:text-white">Sewa Lepas Kunci</a></li>
                    <li><a href="#" class="hover:text-white">Sewa dengan Driver</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-6">Kontak</h4>
                <ul class="space-y-4 text-sm">
                    <li>Jl. Pelita No.35, Tuban, Kuta</li>
                    <li>+6282325032387</li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-6">Legal</h4>
                <ul class="space-y-4 text-sm">
                    <li><a href="/syarat-ketentuan" class="hover:text-white">Syarat & Ketentuan</a></li>
                    <li><a href="#" class="hover:text-white">Kebijakan Privasi</a></li>
                </ul>
            </div>
        </div>
    </footer>
</body>
</html>