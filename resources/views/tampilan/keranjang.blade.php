@php
    $cartCount = 1;

    $cartItems = [
        [
            'id' => 1,
            'name' => 'The OG',
            'desc' => 'No topping (10 cm)',
            'price' => 32000,
            'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&w=400&q=80',
            'qty' => 1,
            'has_additional' => false
        ]
    ];

    $additionals = [
        ['name' => 'Paper Bag', 'desc' => 'Paper Bag khusus slice', 'price' => 'Rp 2.000,-', 'qty' => true],
        ['name' => 'Rosegold Candle', 'desc' => 'Rosegold Swirl Candle', 'price' => 'Rp 2.500,-', 'qty' => true],
        ['name' => 'Cake Knife', 'desc' => 'Gratis 2 Mini Candle', 'price' => 'Rp 3.000,-', 'qty' => true],
        ['name' => 'Simple design', 'desc' => 'Gratis 2 Mini Candle', 'price' => 'Rp 6.000,-', 'qty' => false],
        ['name' => 'Character', 'desc' => 'Adjustable character', 'price' => "Rp 10.000\n-\nRp 30.000", 'qty' => false, 'upload' => true],
        ['name' => 'Gift package', 'desc' => 'Include transparant box', 'price' => 'Rp 15.000,-', 'qty' => false],
    ];

    $totalProduk = 32000;
    $diskon = 0;
    $total = $totalProduk - $diskon;
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - Pacotta.Co</title>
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
<body class="bg-gray-100 text-black font-inria max-w-md mx-auto relative shadow-2xl min-h-screen">

    <div class="bg-white min-h-screen relative overflow-x-hidden flex flex-col">

        <!-- ================= HEADER ================= -->
        <div class="bg-[#FFE6EA] pt-4 text-black shrink-0">
            <x-header title="Keranjang Saya" :cartCount="$cartCount"/>
        </div>

        <!-- ================= CART ITEMS ================= -->
        <main class="flex-1 px-6 mt-8 pb-10 flex flex-col gap-6">
            @foreach ($cartItems as $index => $item)
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-[72px] h-[72px] rounded-full bg-[#FA858C] p-1 flex-shrink-0 shadow-sm">
                            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover rounded-full border-2 border-white">
                        </div>
                        <div class="flex flex-col justify-center">
                            <h3 class="font-bold text-[16px] leading-tight">{{ $item['name'] }}</h3>
                            <p class="text-[11px] text-gray-700 leading-tight mb-2">{{ $item['desc'] }}</p>
                            
                            <div class="flex items-center gap-1.5">
                                <button onclick="updateCartQty({{ $index }}, -1)" class="w-[22px] h-[22px] bg-[#FFE6EA] text-[#FA858C] rounded-[4px] flex items-center justify-center font-bold text-xs pb-0.5">-</button>
                                <span id="cart-qty-{{ $index }}" class="w-[22px] h-[22px] bg-[#FFB5C2] text-black font-bold rounded-[4px] flex items-center justify-center text-xs">{{ $item['qty'] }}</span>
                                <button onclick="updateCartQty({{ $index }}, 1)" class="w-[22px] h-[22px] bg-[#FFE6EA] text-[#FA858C] rounded-[4px] flex items-center justify-center font-bold text-xs pb-0.5">+</button>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col items-end justify-center gap-2">
                        <p class="text-[#FA858C] italic text-[15px] font-bold">RP {{ number_format($item['price'], 0, ',', '.') }},-</p>
                        
                        <button onclick="openAdditionalOverlay()" class="bg-[#FFE6EA] text-[#FA858C] text-[9.5px] font-bold px-3 py-1.5 rounded-full transition hover:bg-[#ffd1d7]">
                            {{ $item['has_additional'] ? '+ Paperbag, +...' : 'Add Additional' }}
                        </button>
                    </div>
                </div>
            @endforeach

            <!-- ================= PAYMENT DETAILS ================= -->
            <section class="mt-8">
                <h3 class="font-bold text-[15px] mb-2 font-inria tracking-wide">Detail Pembayaran</h3>
                <div class="border-t-[1.5px] border-gray-300 pt-3 flex flex-col gap-2">
                    <div class="flex justify-between items-center text-[14px]">
                        <span class="font-bold">Total Harga Produk</span>
                        <span class="font-bold">RP {{ number_format($totalProduk, 0, ',', '.') }},-</span>
                    </div>
                    <div class="flex justify-between items-center text-[14px]">
                        <span class="font-bold">Diskon</span>
                        <span class="font-bold">-</span>
                    </div>
                    <div class="flex justify-between items-center mt-4">
                        <span class="font-bold text-2xl tracking-wide">Total</span>
                        <span class="font-bold text-xl tracking-wide">RP {{ number_format($total, 0, ',', '.') }},-</span>
                    </div>
                </div>

                <a href="{{ route('checkout') }}" class="w-full bg-[#FA2D65] text-white font-bold text-lg rounded-full py-3 mt-6 shadow-md transition hover:bg-[#e01b52] tracking-widest text-center block">
                    CHECKOUT
                </a>
            </section>
        </main>

        <!-- ================= FOOTER ================= -->
        <div class="shrink-0">
            <x-footer />
        </div>
        
    </div>

    <!-- ================= OVERLAY ADDITIONAL (BOTTOM SHEET) ================= -->
    <div id="cart-add-overlay" class="fixed inset-0 bg-black/50 z-40 opacity-0 pointer-events-none transition-opacity duration-300 max-w-md mx-auto" onclick="closeAdditionalOverlay()"></div>
    
    <div id="cart-add-sheet" class="fixed bottom-0 left-0 right-0 max-w-md mx-auto bg-white z-50 rounded-t-[30px] p-6 transform translate-y-full transition-transform duration-300 flex flex-col shadow-[0_-10px_40px_rgba(0,0,0,0.1)] max-h-[75vh]">
        
        <div class="flex justify-between items-center mb-5">
            <h3 class="text-xl font-bold tracking-widest font-inria uppercase border-b-[3px] border-[#FA858C] pb-1">Additional</h3>
            <button onclick="closeAdditionalOverlay()" class="text-gray-400 hover:text-black transition transform hover:scale-110">
                <i class="fa-solid fa-xmark text-2xl"></i>
            </button>
        </div>
        
        <!-- List Additional -->
        <div class="flex-1 overflow-y-auto hide-scrollbar flex flex-col gap-3 pb-4">
            @foreach ($additionals as $index => $item)
                <div class="bg-[#FFE6EA] rounded-3xl p-3.5 flex items-center justify-between shadow-sm relative overflow-hidden cursor-pointer" onclick="toggleAdditionalItem({{ $index }})">
                    
                    <div class="flex items-start gap-3 w-full">
                        <div id="cart-radio-{{ $index }}" class="w-[22px] h-[22px] rounded-full bg-gray-400 opacity-60 flex-shrink-0 mt-0.5 transition-colors duration-300"></div>
                        
                        <div class="flex-1">
                            <p class="text-[13.5px] font-bold text-black leading-tight">{{ $item['name'] }}</p>
                            <p class="text-[9.5px] text-gray-600 leading-tight mt-0.5 pr-2">{{ $item['desc'] }}</p>
                            
                            @if(isset($item['upload']) && $item['upload'])
                                <button class="mt-2 text-[10px] bg-[#FFC0CB] bg-opacity-40 text-gray-800 px-3 py-1.5 rounded-lg border border-[#FA858C] border-opacity-30 flex items-center justify-between w-[90%] shadow-sm" onclick="event.stopPropagation()">
                                    Upload Gambar karakter <span class="text-sm leading-none">+</span>
                                </button>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-col items-end justify-center min-w-[90px] gap-1.5 text-right">
                        <p class="text-[13px] font-bold text-black whitespace-pre-line leading-tight">{!! nl2br(e($item['price'])) !!}</p>
                        
                        @if($item['qty'])
                            <div class="flex items-center gap-1.5 bg-white bg-opacity-40 rounded px-1 py-0.5" onclick="event.stopPropagation()">
                                <button onclick="updateAddQty({{ $index }}, -1, event)" class="w-[18px] h-[18px] bg-transparent border border-gray-400 rounded-[4px] flex items-center justify-center text-xs font-bold text-gray-600 pb-0.5">-</button>
                                <span id="cart-add-qty-{{ $index }}" class="text-xs font-bold bg-[#FFB5C2] w-[18px] h-[18px] rounded-[4px] flex items-center justify-center">1</span>
                                <button onclick="updateAddQty({{ $index }}, 1, event)" class="w-[18px] h-[18px] bg-transparent border border-gray-400 rounded-[4px] flex items-center justify-center text-xs font-bold text-gray-600 pb-0.5">+</button>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        
        <button onclick="closeAdditionalOverlay()" class="w-full bg-[#FA2D65] text-white font-bold text-lg rounded-full py-3 shadow-md mt-2 transition hover:bg-[#e01b52]">
            Simpan Tambahan
        </button>
    </div>

    <!-- JAVASCRIPT -->
    <script>
        const cartQtys = {
            @foreach($cartItems as $index => $item)
                {{ $index }}: {{ $item['qty'] }},
            @endforeach
        };

        function updateCartQty(index, change) {
            cartQtys[index] += change;
            if (cartQtys[index] < 1) cartQtys[index] = 1; 
            document.getElementById('cart-qty-' + index).innerText = cartQtys[index];
        }

        // --- Buka/Tutup Overlay Additional ---
        function openAdditionalOverlay() {
            const overlay = document.getElementById('cart-add-overlay');
            const sheet = document.getElementById('cart-add-sheet');
            
            overlay.classList.remove('opacity-0', 'pointer-events-none');
            overlay.classList.add('opacity-100', 'pointer-events-auto');
            
            sheet.classList.remove('translate-y-full');
            sheet.classList.add('translate-y-0');
            document.body.style.overflow = 'hidden';
        }

        function closeAdditionalOverlay() {
            const overlay = document.getElementById('cart-add-overlay');
            const sheet = document.getElementById('cart-add-sheet');
            
            overlay.classList.remove('opacity-100', 'pointer-events-auto');
            overlay.classList.add('opacity-0', 'pointer-events-none');
            
            sheet.classList.remove('translate-y-0');
            sheet.classList.add('translate-y-full');
            document.body.style.overflow = 'auto';
        }

        // --- Logika Pilihan & Kuantitas di dalam Overlay Additional ---
        const additionalStates = {};
        const additionalQtys = {};

        function toggleAdditionalItem(index) {
            const radio = document.getElementById('cart-radio-' + index);
            additionalStates[index] = !additionalStates[index];
            
            if (additionalStates[index]) {
                radio.classList.remove('bg-gray-400', 'opacity-60');
                radio.classList.add('bg-[#FA858C]', 'opacity-100');
            } else {
                radio.classList.remove('bg-[#FA858C]', 'opacity-100');
                radio.classList.add('bg-gray-400', 'opacity-60');
            }
        }

        function updateAddQty(index, change, event) {
            event.stopPropagation(); 
            
            if (additionalQtys[index] === undefined) additionalQtys[index] = 1;
            
            additionalQtys[index] += change;
            if (additionalQtys[index] < 1) additionalQtys[index] = 1;

            document.getElementById('cart-add-qty-' + index).innerText = additionalQtys[index];

            additionalStates[index] = true;
            const radio = document.getElementById('cart-radio-' + index);
            radio.classList.remove('bg-gray-400', 'opacity-60');
            radio.classList.add('bg-[#FA858C]', 'opacity-100');
        }
    </script>
    <x-tnc-overlay />
</body>
</html>