@php
    $cartCount = 2;

    $checkoutItems = [
        [
            'name' => 'The OG',
            'desc' => 'No topping (10 cm)',
            'price' => 32000,
            'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&w=400&q=80',
            'qty' => 1,
            'additional' => '+ Paperbag'
        ],
        [
            'name' => 'The OG',
            'desc' => 'No topping (10 cm)',
            'price' => 32000,
            'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&w=400&q=80',
            'qty' => 1,
            'additional' => '+ Character'
        ],
        [
            'name' => 'The OG',
            'desc' => 'No topping (10 cm)',
            'price' => 32000,
            'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&w=400&q=80',
            'qty' => 1,
            'additional' => '+ Lilin'
        ]
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Pacotta.Co</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Freehand&family=Inria+Serif:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .font-freehand { font-family: 'Freehand', cursive; }
        .font-inria { font-family: 'Inria Serif', serif; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-gray-100 text-black font-inria max-w-md mx-auto shadow-2xl min-h-screen flex flex-col overflow-x-hidden">

    <!-- ================= HEADER SECTION ================= -->
    <div class="bg-[#FFE6EA] pt-4 text-black shrink-0">
        <x-header title="Checkout" :cartCount="$cartCount" />
    </div>

    <!-- ================= MAIN CONTENT (flex-1 mendorong footer ke bawah) ================= -->
    <main class="flex-1 bg-white pt-6 pb-10 flex flex-col gap-8 px-6">
        
        <!-- ALAMAT PENGIRIMAN -->
        <div class="bg-[#FFE6EA] p-4 rounded-xl flex gap-3 text-[#FA858C] shadow-sm">
            <i class="fa-solid fa-location-dot mt-1 text-lg"></i>
            <div>
                <h3 class="font-bold text-[14px] uppercase tracking-wide">NAN INTINIA YUMANIA</h3>
                <p class="text-[12px] mt-0.5">+62 812-3456-7890</p>
                <p class="text-[12px] mt-0.5 leading-snug">Jl. Melati Indah No. 25, Kel. Sukamaju, Kec. Sejahtera, Kota Surabaya, Jawa Timur 60231</p>
            </div>
        </div>

        <!-- DETAIL PESANAN -->
        <section>
            <h3 class="font-bold text-[16px] mb-4">Detail Pesanan</h3>
            <div class="flex flex-col gap-5">
                @foreach ($checkoutItems as $item)
                    <div class="flex items-center justify-between">
                        <!-- Kiri: Foto & Info -->
                        <div class="flex items-center gap-3">
                            <div class="w-[65px] h-[65px] rounded-full bg-[#FA858C] p-1 flex-shrink-0 shadow-sm">
                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover rounded-full border-2 border-white">
                            </div>
                            <div class="flex flex-col justify-center">
                                <h3 class="font-bold text-[15px] leading-tight">{{ $item['name'] }}</h3>
                                <p class="text-[10px] text-gray-700 leading-tight mb-1.5">{{ $item['desc'] }}</p>
                                <div class="flex items-center gap-1.5">
                                    <span class="w-[20px] h-[20px] bg-[#FFE6EA] text-[#FA858C] rounded flex items-center justify-center font-bold text-xs">-</span>
                                    <span class="w-[20px] h-[20px] bg-[#FFB5C2] text-black font-bold rounded flex items-center justify-center text-xs">{{ $item['qty'] }}</span>
                                    <span class="w-[20px] h-[20px] bg-[#FFE6EA] text-[#FA858C] rounded flex items-center justify-center font-bold text-xs">+</span>
                                </div>
                            </div>
                        </div>

                        <!-- Kanan: Harga & Additional -->
                        <div class="flex flex-col items-end gap-1.5">
                            <p class="text-[#FA858C] italic text-[14px] font-bold">RP {{ number_format($item['price'], 0, ',', '.') }},-</p>
                            <span class="bg-[#FFE6EA] text-[#FA858C] text-[9.5px] font-bold px-3 py-1 rounded-full">
                                {{ $item['additional'] }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- CATATAN -->
        <section>
            <h3 class="font-bold text-[16px] mb-2">Catatan</h3>
            <div class="bg-[#FFE6EA] p-3.5 rounded-lg">
                <p class="text-[#FA858C] text-[12px] font-semibold leading-relaxed">
                    Tolong tambahkan tulisan 'Happy Birthday, Aulia' di atas cheesecake. Jika memungkinkan, gunakan lilin angka 21. Cheesecake dikirim dalam kondisi rapi dan dingin. Terima kasih!
                </p>
            </div>
        </section>

        <hr class="border-[1.5px] border-[#FA858C]">

        <!-- PILIHAN (TANGGAL, METODE, PENGIRIMAN) -->
        <section class="flex flex-col gap-4">
            <div class="flex justify-between items-center">
                <span class="font-bold text-[15px]">Tanggal Ambil Kue</span>
                <button class="bg-[#FFE6EA] text-[#FA858C] font-bold text-[12px] px-3 py-1.5 rounded-full flex items-center gap-2">
                    <i class="fa-regular fa-circle-down"></i> 
                    <div class="text-right leading-tight">
                        <p>07 Desember</p>
                        <p>12.00 WIB</p>
                    </div>
                </button>
            </div>
            <div class="flex justify-between items-center">
                <span class="font-bold text-[15px]">Metode Pembayaran</span>
                <button class="bg-[#FFE6EA] text-[#FA858C] font-bold text-[12px] px-4 py-2 rounded-full flex items-center gap-2">
                    <i class="fa-regular fa-circle-down"></i> BANK BCA
                </button>
            </div>
            <div class="flex justify-between items-center">
                <span class="font-bold text-[15px]">Pengiriman</span>
                <button class="bg-[#FFE6EA] text-[#FA858C] font-bold text-[12px] px-4 py-2 rounded-full flex items-center gap-2">
                    <i class="fa-regular fa-circle-down"></i> GOJEK
                </button>
            </div>
        </section>

        <!-- ALAMAT TOKO -->
        <div class="bg-[#FFE6EA] p-4 rounded-xl flex justify-between items-start text-[#FA858C] shadow-sm">
            <div class="flex gap-3">
                <i class="fa-solid fa-location-dot mt-1 text-lg"></i>
                <div>
                    <h3 class="font-bold text-[14px] uppercase tracking-wide">PACOTTA CAKE STORE</h3>
                    <p class="text-[12px] mt-0.5">Toko cat pink</p>
                    <p class="text-[12px] mt-0.5 leading-snug">Jl. Melati Indah No. 25, Kel. Sukamaju, Kec. Sejahtera, Kota Surabaya, Jawa Timur 60231</p>
                </div>
            </div>
            <button class="bg-[#FFB5C2] text-white font-bold text-[11px] px-4 py-1.5 rounded-full shadow-sm hover:bg-[#FA858C] transition">
                Copy
            </button>
        </div>

        <!-- RINCIAN PEMBAYARAN -->
        <section>
            <h3 class="font-bold text-[16px] mb-2">Rincian Pembayaran</h3>
            <div class="border-t-[2px] border-[#FA858C] pt-3 flex flex-col gap-3">
                <div class="flex justify-between items-center text-[14px]">
                    <span class="font-bold">Total Harga Produk</span>
                    <span class="font-bold">RP 26.000,-</span>
                </div>
                <div class="flex justify-between items-center text-[14px]">
                    <span class="font-bold">Diskon</span>
                    <input type="text" placeholder="Masukkan Kode Voucher" class="border border-[#FA858C] rounded-full px-3 py-1 text-[11px] text-center text-gray-700 outline-none w-[160px] bg-white placeholder-gray-400">
                </div>
            </div>
            <div class="border-t-[1.5px] border-gray-200 mt-4 pt-3 flex justify-between items-center">
                <span class="font-bold text-2xl tracking-wide">Total</span>
                <span class="font-bold text-xl tracking-wide">RP 26.000,-</span>
            </div>
        </section>

        <!-- SYARAT & TOMBOL AKSI -->
        <section class="flex flex-col items-center mt-2 gap-3">
            <a href="#" class="flex items-center gap-1.5 text-[#FA858C] text-[11px] font-bold hover:opacity-80 transition-opacity">
                <i class="fa-solid fa-heart text-[10px]"></i> Syarat Dan Ketentuan
            </a>
            
            <button class="w-full bg-[#FA2D65] text-white font-inria font-bold text-xl rounded-full py-2.5 shadow-md transition hover:bg-[#e01b52] tracking-wider">
                Pesan
            </button>
            <button class="w-full bg-[#FFB5C2] text-white font-inria font-bold text-xl rounded-full py-2.5 shadow-sm transition hover:bg-[#FA858C] tracking-wider">
                Batal
            </button>
        </section>

    </main>

    <!-- ================= FOOTER SECTION ================= -->
    <div class="shrink-0">
        <x-footer />
    </div>
    <x-tnc-overlay />
</body>
</html>