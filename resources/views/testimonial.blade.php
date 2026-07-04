<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testimonial - Dunia Transport</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap');
        body { font-family: 'Plus+Jakarta+Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900">

    <!-- Navbar -->
    <nav class="sticky top-0 bg-white z-50 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="font-bold text-2xl tracking-tighter text-slate-900">Dunia Transport</a>
            <div class="hidden md:flex gap-8 font-medium text-sm text-slate-700">
                <a href="/tentang" class="hover:text-orange-500">Tentang Kami</a>
                <a href="/sewa-mobil" class="hover:text-orange-500">Sewa Mobil Bali</a>
                <a href="/testimonial" class="text-orange-500 font-bold">Testimonial</a>
            </div>
        </div>
    </nav>

    <!-- Header Testimonial -->
    <section class="max-w-4xl mx-auto px-6 py-16 text-center">
        <h1 class="text-4xl font-extrabold mb-4">Apa Kata Mereka?</h1>
        <p class="text-slate-600">Ribuan wisatawan telah mempercayakan perjalanan mereka di Bali bersama kami.</p>
    </section>

    <!-- Grid Testimonial -->
    <section class="max-w-7xl mx-auto px-6 pb-20">
        <div class="grid md:grid-cols-3 gap-8">
            
            <!-- Kartu Testimonial 1 -->
            <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
                <div class="text-orange-400 mb-4 text-sm">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <p class="text-slate-700 mb-6 italic">"Sewa mobil di sini sangat praktis! Begitu mendarat di Ngurah Rai, unit langsung ready. Admin sangat responsif."</p>
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center font-bold text-slate-500">A</div>
                    <div>
                        <h4 class="font-bold text-sm">Andi Setiawan</h4>
                        <span class="text-[10px] text-slate-400">Wisatawan Solo</span>
                    </div>
                </div>
            </div>

            <!-- Kartu Testimonial 2 -->
            <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
                <div class="text-orange-400 mb-4 text-sm">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <p class="text-slate-700 mb-6 italic">"Unit motornya sangat prima. Saya pakai keliling Bali 3 hari tanpa kendala sama sekali. Highly recommended!"</p>
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center font-bold text-slate-500">B</div>
                    <div>
                        <h4 class="font-bold text-sm">Budi Santoso</h4>
                        <span class="text-[10px] text-slate-400">Backpacker</span>
                    </div>
                </div>
            </div>

            <!-- Kartu Testimonial 3 -->
            <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
                <div class="text-orange-400 mb-4 text-sm">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <p class="text-slate-700 mb-6 italic">"Pelayanan ramah, harga transparan, dan tidak banyak syarat yang rumit. Pasti langganan kalau ke Bali lagi."</p>
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center font-bold text-slate-500">C</div>
                    <div>
                        <h4 class="font-bold text-sm">Citra Lestari</h4>
                        <span class="text-[10px] text-slate-400">Family Trip</span>
                    </div>
                </div>
            </div>

        </div>
    </section>

</body>
</html>