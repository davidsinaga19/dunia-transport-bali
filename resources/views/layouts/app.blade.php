<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dunia Transport - Sewa Mobil & Motor Bali</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap'); body { font-family: 'Plus+Jakarta+Sans', sans-serif; }</style>
</head>
<body class="bg-white text-slate-900">

    <nav class="sticky top-0 bg-white z-50 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="font-bold text-2xl tracking-tighter text-slate-900">Dunia Transport</a>
            <div class="hidden md:flex gap-8 font-medium text-sm text-slate-700">
                <a href="/tentang" class="hover:text-orange-500">Tentang Kami</a>
                <a href="/sewa-mobil" class="hover:text-orange-500">Sewa Mobil Bali</a>
                <a href="/sewa-motor" class="hover:text-orange-500">Sewa Motor Bali</a>
                <a href="/syarat-ketentuan" class="hover:text-orange-500">Syarat & Ketentuan</a>
            </div>
            <a href="https://wa.me/6281234567890" target="_blank" class="bg-slate-900 text-white px-6 py-2.5 rounded-full font-bold text-sm hover:bg-slate-800 transition">
                <i class="fab fa-whatsapp mr-2"></i> Chat WA
            </a>
        </div>
    </nav>

    @yield('content')

</body>
</html>