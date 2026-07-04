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

    <!-- Katalog Section -->
    <section id="katalog" class="max-w-7xl mx-auto px-6 py-20">
        <h2 class="text-3xl font-extrabold mb-12">Pilihan 10 Unit Terbaik Kami</h2>
        <div class="grid md:grid-cols-5 gap-6">
            @php
                $cars = [
                    ["nama" => "Toyota Avanza", "harga" => "300K"],
                    ["nama" => "Daihatsu Xenia", "harga" => "275K"],
                    ["nama" => "Toyota Innova Reborn", "harga" => "600K"],
                    ["nama" => "Toyota Fortuner", "harga" => "1.200K"],
                    ["nama" => "Mitsubishi Pajero", "harga" => "1.250K"],
                    ["nama" => "Honda HR-V", "harga" => "700K"],
                    ["nama" => "Toyota Hiace", "harga" => "900K"],
                    ["nama" => "Daihatsu Ayla", "harga" => "250K"],
                    ["nama" => "Suzuki Ertiga", "harga" => "350K"],
                    ["nama" => "Toyota Alphard", "harga" => "2.500K"]
                ];
            @endphp
            
            @foreach($cars as $car)
<div class="bg-slate-50 p-4 rounded-2xl border border-slate-100 hover:shadow-md transition">
    
    <!-- Bagian Foto yang Diperbarui -->
    <div class="h-40 rounded-xl mb-4 overflow-hidden">
        <img src="{{ asset('images/' . strtolower(str_replace([' ', '.', '-'], '', $car['nama'])) . '.jpg') }}" 
             alt="{{ $car['nama'] }}" 
             class="w-full h-full object-cover">
    </div>

    <h4 class="font-bold mb-1">{{ $car['nama'] }}</h4>
    <p class="text-orange-600 font-bold text-sm mb-4">Mulai dari IDR {{ $car['harga'] }}/hari</p>
    
    <a href="https://wa.me/6282325032387?text=Halo%20Admin,%20saya%20ingin%20memesan%20unit%20{{ $car['nama'] }}" 
       target="_blank" 
       class="block text-center w-full py-2 bg-white border border-slate-200 rounded-lg text-sm font-bold hover:bg-slate-900 hover:text-white transition">
       Pesan
    </a>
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
                    <li><a href="#" class="hover:text-white">Syarat & Ketentuan</a></li>
                    <li><a href="#" class="hover:text-white">Kebijakan Privasi</a></li>
                </ul>
            </div>
        </div>
    </footer>
</body>
</html>