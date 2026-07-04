<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: -apple-system, sans-serif; background: #fafafa; color: #1a1a1a; }
        .btn-whatsapp { transition: all 0.3s; }
        .btn-whatsapp:hover { background-color: #25D366; transform: translateY(-4px); }
    </style>
</head>
<body class="py-20 px-6">

    <div class="max-w-5xl mx-auto">
        <a href="/" class="text-xs font-bold uppercase tracking-widest hover:text-gray-500 transition mb-12 block">← Kembali ke Katalog</a>

        <div class="grid md:grid-cols-2 gap-16 items-start">
            
            <div class="bg-gray-200 overflow-hidden shadow-sm">
                <img src="{{ $car['img'] }}" class="w-full aspect-square object-cover opacity-90">
            </div>

            <div>
                <h1 class="text-6xl font-bold tracking-tighter mb-6">{{ $car['model'] }}</h1>
                <p class="text-lg text-gray-600 mb-10 leading-relaxed font-light">{{ $car['desc'] }}</p>

                <a href="https://wa.me/6281234567890?text=Halo%20Admin,%20saya%20tertarik%20menyewa%20{{ urlencode($car['model']) }}" 
                   target="_blank"
                   class="btn-whatsapp block text-center w-full bg-black text-white py-6 font-bold uppercase tracking-widest text-sm">
                   BOOKING SEKARANG
                </a>
            </div>
        </div>

        <div class="mt-20 border-t border-gray-300 pt-12">
            <h2 class="text-2xl font-bold mb-8">Spesifikasi Kendaraan</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="bg-white p-6 border border-gray-200 rounded-xl">
                    <p class="text-gray-500 text-xs uppercase font-bold">Transmisi</p>
                    <p class="mt-2 text-lg font-semibold">{{ $car['transmisi'] }}</p>
                </div>
                <div class="bg-white p-6 border border-gray-200 rounded-xl">
                    <p class="text-gray-500 text-xs uppercase font-bold">Kapasitas</p>
                    <p class="mt-2 text-lg font-semibold">{{ $car['kursi'] }}</p>
                </div>
                <div class="bg-white p-6 border border-gray-200 rounded-xl">
                    <p class="text-gray-500 text-xs uppercase font-bold">Bahan Bakar</p>
                    <p class="mt-2 text-lg font-semibold">Bensin</p>
                </div>
                <div class="bg-white p-6 border border-gray-200 rounded-xl">
                    <p class="text-gray-500 text-xs uppercase font-bold">Tahun Produksi</p>
                    <p class="mt-2 text-lg font-semibold">2024 - 2025</p>
                </div>
            </div>
            
            <div class="mt-8 bg-white p-8 border border-gray-200 rounded-2xl">
                <h3 class="font-bold text-lg mb-4">Catatan Penyewaan:</h3>
                <ul class="list-disc list-inside text-gray-600 space-y-2">
                    <li>Harga sudah termasuk asuransi dasar.</li>
                    <li>Wajib memiliki SIM A yang berlaku.</li>
                    <li>Layanan pengantaran unit tersedia (biaya tambahan).</li>
                    <li>Pemesanan minimal H-1 sebelum keberangkatan.</li>
                </ul>
            </div>
        </div>
    </div>

</body>
</html>