@php
    $cartCount = 0;

    // Dummy data produk sesuai foto mockup
    $orderItems = [
        [
            'name' => 'The OG Cheesecake',
            'desc' => 'No topping (10 cm)',
            'price' => 32000,
            'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&w=400&q=80',
            'qty' => 1,
            'additional' => '+ Paperbag'
        ],
        [
            'name' => 'Creamy strawberry',
            'desc' => 'Topping tutty frutty cream, 2 strawberries, and Regal crumble (10cm)',
            'price' => 32000,
            'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&w=400&q=80',
            'qty' => 1,
            'additional' => null
        ],
        [
            'name' => 'Pink Cheesecake',
            'desc' => 'Strawberry topping (10 cm)',
            'price' => 32000,
            'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&w=400&q=80',
            'qty' => 1,
            'additional' => null
        ]
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - Pacotta.Co</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Freehand&family=Inria+Serif:ital,wght@0,300;0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .font-freehand { font-family: 'Freehand', cursive; }
        .font-inria { font-family: 'Inria Serif', serif; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-gray-200 text-black font-inria max-w-md mx-auto shadow-2xl min-h-screen flex flex-col overflow-x-hidden">

    <div class="bg-white min-h-screen flex flex-col flex-1 relative overflow-x-hidden">
        
        <!-- ================= HEADER SECTION ================= -->
        <div class="bg-[#FFE6EA] pt-4 pb-2 text-black shrink-0 relative z-40">
            <x-header title="Detail Pesanan" :cartCount="$cartCount">
                <p class="font-inria italic text-[16px] text-black font-bold mt-1 tracking-wide">06/08/2026 16:58</p>
            </x-header>
        </div>

        <!-- ================= MAIN CONTENT ================= -->
        <main class="flex-1 bg-white pt-6 pb-10 flex flex-col gap-6 px-6">
            
            <!-- ALERT BERHASIL -->
            <div class="bg-[rgba(255,230,234,0.6)] p-4 rounded-md flex gap-4 items-center border border-[#FFE6EA]">
                <div class="w-[50px] h-[50px] bg-[#FA2D65] rounded-full flex items-center justify-center text-white shrink-0 shadow-md text-2xl">
                    <i class="fa-solid fa-check"></i>
                </div>
                <div class="flex flex-col justify-center">
                    <h3 class="font-bold text-[#FA2D65] text-[15px] mb-0.5">Pesanan Berhasil Dibuat!</h3>
                    <p class="text-[#FA858C] text-[11px] leading-tight pr-2">Pesanan Anda sedang diproses oleh penjual. Jangan lupa ambil pesanan sesuai tanggal ambil yang ditentukan.</p>
                </div>
            </div>

            <!-- DETAIL PESANAN LIST -->
            <section class="mt-2">
                <h2 class="font-bold text-[18px] mb-4 text-black">Detail Pesanan</h2>
                <div class="flex flex-col gap-5">
                    @foreach ($orderItems as $item)
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3 w-[55%]">
                                <div class="w-[65px] h-[65px] rounded-full bg-[#FA858C] p-[2px] flex-shrink-0 shadow-sm">
                                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover rounded-full border-2 border-white">
                                </div>
                                <div class="flex flex-col justify-center">
                                    <h3 class="font-bold text-[14px] leading-tight text-black">{{ $item['name'] }}</h3>
                                    <p class="text-[9px] text-gray-800 leading-tight mt-0.5">{{ $item['desc'] }}</p>
                                </div>
                            </div>

                            <div class="flex items-center justify-end gap-3 w-[45%]">
                                <div class="w-[34px] h-[34px] bg-[rgba(255,174,188,0.75)] rounded-[9px] flex items-center justify-center font-inria font-bold text-[16px] text-black shrink-0">
                                    {{ $item['qty'] }}
                                </div>
                                <div class="flex flex-col items-end shrink-0">
                                    <p class="text-[#FA858C] font-freehand text-[18px] leading-none mb-1">RP {{ number_format($item['price'], 0, ',', '.') }},-</p>
                                    @if($item['additional'])
                                        <span class="bg-[#FFE6EA] text-[#FA858C] text-[9px] font-semibold px-2 py-0.5 rounded-full">
                                            {{ $item['additional'] }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- CATATAN -->
            <section class="mt-2">
                <h3 class="font-bold text-[18px] mb-2 text-black">Catatan</h3>
                <div class="bg-[rgba(255,230,234,0.6)] p-4 rounded-md">
                    <p class="text-[#FA858C] text-[12.5px] leading-snug">
                        Tolong tambahkan tulisan 'Happy Birthday, Aulia' di atas cheesecake. Jika memungkinkan, gunakan lilin angka 21. Cheesecake dikirim dalam kondisi rapi dan dingin. Terima kasih!
                    </p>
                </div>
            </section>

            <hr class="border-[2px] border-[#FA858C] rounded-full my-1">

            <!-- PILIHAN (TANGGAL, METODE, PENGIRIMAN) -->
            <section class="flex flex-col gap-4">
                <div class="flex justify-between items-center">
                    <span class="font-bold text-[16px] text-black">Tanggal Ambil Kue</span>
                    <div class="border-[1.5px] border-[#FA858C] text-[#FA858C] bg-[rgba(255,230,234,0.4)] px-3 py-1 rounded-[50px] flex items-center gap-2">
                        <i class="fa-regular fa-circle-down text-lg"></i> 
                        <div class="text-right text-[11px] font-bold leading-tight">
                            <p>07 Desember</p>
                            <p>12.00 WIB</p>
                        </div>
                    </div>
                </div>
                <div class="flex justify-between items-center">
                    <span class="font-bold text-[16px] text-black">Metode Pembayaran</span>
                    <div class="border-[1.5px] border-[#FA858C] text-[#FA858C] bg-[rgba(255,230,234,0.4)] px-4 py-1.5 rounded-[50px] flex items-center gap-2 font-bold text-[12px]">
                        <i class="fa-regular fa-circle-down text-lg"></i> BANK BCA
                    </div>
                </div>
                <div class="flex justify-between items-center">
                    <span class="font-bold text-[16px] text-black">Pengiriman</span>
                    <div class="border-[1.5px] border-[#FA858C] text-[#FA858C] bg-[rgba(255,230,234,0.4)] px-4 py-1.5 rounded-[50px] flex items-center gap-2 font-bold text-[12px]">
                        <i class="fa-regular fa-circle-down text-lg"></i> GOJEK
                    </div>
                </div>
            </section>

            <!-- ALAMAT TOKO -->
            <div class="bg-[rgba(255,230,234,0.6)] p-4 rounded-md flex justify-between items-start text-[#FA858C] mt-2">
                <div class="flex gap-3">
                    <i class="fa-solid fa-location-dot mt-0.5 text-xl"></i>
                    <div>
                        <h3 class="font-bold text-[14px] uppercase tracking-wide">PACOTTA CAKE STORE</h3>
                        <p class="text-[12px] mt-0.5 font-semibold">Toko cat pink</p>
                        <p class="text-[12px] mt-0.5 leading-snug">Jl. Melati Indah No. 25, Kel. Sukamaju, Kec. Sejahtera, Kota Surabaya, Jawa Timur 60231</p>
                    </div>
                </div>
                <button class="bg-[#FFB5C2] text-white font-bold text-[11px] px-4 py-1.5 rounded-full shadow-sm shrink-0 hover:bg-[#FA858C] transition">
                    Copy
                </button>
            </div>

            <!-- RINCIAN PEMBAYARAN -->
            <section class="mt-4">
                <h3 class="font-bold text-[18px] mb-2 text-black border-b-[1.5px] border-gray-300 pb-2">Rincian Pembayaran</h3>
                
                <div class="border-b-[1.5px] border-[#FA858C] pb-3 flex flex-col gap-2.5 mt-3">
                    <div class="flex justify-between items-center text-[14px]">
                        <span class="font-bold text-black">Total Harga Produk</span>
                        <span class="font-bold text-black">RP 26.000,-</span>
                    </div>
                    <div class="flex justify-between items-center text-[14px]">
                        <span class="font-bold text-black">Total Harga Additional Produk</span>
                        <span class="font-bold text-black">RP 6.000,-</span>
                    </div>
                    <div class="flex justify-between items-center text-[14px]">
                        <span class="font-bold text-black">Diskon</span>
                        <span class="font-bold text-black">-</span>
                    </div>
                </div>

                <div class="mt-4 flex justify-between items-center">
                    <span class="font-bold text-[22px] tracking-wide text-black">Total</span>
                    <span class="font-bold text-[22px] tracking-wide text-black">RP 32.000,-</span>
                </div>
            </section>

            <section class="flex flex-col items-center mt-6 gap-4">
                <a href="#" class="flex items-center gap-2 text-[#FA858C] text-[11px] font-bold hover:opacity-80 transition-opacity">
                    <i class="fa-solid fa-heart text-[10px]"></i> Syarat Dan Ketentuan
                </a>
                
                <button class="w-full bg-[#FA2D65] text-white font-inria font-bold text-xl rounded-full py-3 shadow-md transition hover:bg-[#e01b52] tracking-wider">
                    Chat dengan penjual
                </button>
            </section>

        </main>

        <!-- ================= FOOTER SECTION ================= -->
        <div class="shrink-0 w-full mt-auto">
            <x-footer />
        </div>

    </div>
    <x-tnc-overlay />
</body>
</html>