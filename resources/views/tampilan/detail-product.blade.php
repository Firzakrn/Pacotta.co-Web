@php
    $cartCount = 0;

    $product = [
        'category' => 'Cheesecake',
        'name' => 'The OG',
        'desc' => 'No topping (10 cm)',
        'price' => 32000,
        'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&w=400&q=80', 
        'rating' => 4.9,
        'reviews' => 2000
    ];

    $additionals = [
        ['name' => 'Paper Bag', 'desc' => 'Paper Bag khusus slice', 'price' => 'Rp 2.000,-', 'qty' => true],
        ['name' => 'Rosegold Candle', 'desc' => 'Rosegold Swirl Candle', 'price' => 'Rp 2.500,-', 'qty' => true],
        ['name' => 'Cake Knife', 'desc' => 'Gratis 2 Mini Candle', 'price' => 'Rp 3.000,-', 'qty' => true],
        ['name' => 'Simple design', 'desc' => 'Gratis 2Simple design on cookie/fudgy, include text, ribbon, and gift card Mini Candle', 'price' => 'Rp 6.000,-', 'qty' => false],
        ['name' => 'Character', 'desc' => 'Adjustable character', 'price' => "Rp 10.000\nsampai\nRp 30.000", 'qty' => false, 'upload' => true],
        ['name' => 'Gift package', 'desc' => 'Include transparant box 20x20cm, 2 mini candles, ribbon, and gift card', 'price' => 'Rp 15.000,-', 'qty' => false],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product['category'] }} - {{ $product['name'] }} - Pacotta.Co</title>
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
        .size-btn { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
    </style>
</head>
<body class="bg-gray-100 text-black font-inria max-w-md mx-auto relative shadow-2xl min-h-screen">

    <div class="bg-white min-h-screen relative pb-12 overflow-x-hidden">
        
        <!-- ================= HEADER SECTION ================= -->
        <div class="bg-[#FFE6EA] pt-4 relative z-15 text-black">
            <x-header title="{{ $product['category'] }}" :cartCount="$cartCount" iconColor="text-[#FA858C]">
                <p class="font-inria text-[22px] italic leading-none mt-1">{{ $product['name'] }}</p>
            </x-header>
        </div>

        <!-- ================= FOTO PRODUK ================= -->
        <section class="px-5 mt-6 relative z-10">
            <div class="bg-[#FA858C] p-2 rounded-[28px] shadow-sm">
                <img src="{{ $product['image'] }}" class="w-full h-auto rounded-[20px] object-cover aspect-[5/4]" alt="{{ $product['name'] }}">
            </div>
        </section>

        <!-- ================= DETAIL INFO PRODUK ================= -->
        <section class="px-6 mt-5">
            <h2 class="text-[28px] font-bold font-inria tracking-wide">{{ $product['name'] }}</h2>
            <p class="text-xs text-gray-800 mt-1.5 leading-snug">{{ $product['desc'] }}</p>
            
            <div class="flex items-center gap-1 mt-2 text-sm">
                <i class="fa-solid fa-star text-[#FFC107] text-sm"></i>
                <i class="fa-solid fa-star text-[#FFC107] text-sm"></i>
                <i class="fa-solid fa-star text-[#FFC107] text-sm"></i>
                <i class="fa-solid fa-star text-[#FFC107] text-sm"></i>
                <i class="fa-solid fa-star text-black text-sm"></i>
                <span class="text-[11px] text-gray-800 ml-1 font-semibold">{{ $product['rating'] }} | {{ $product['reviews'] }} Review</span>
            </div>
            
            <p class="text-xl font-bold mt-2">RP {{ number_format($product['price'], 2, ',', '.') }}</p>
        </section>

        <!-- ================= SIZE SELECTION ================= -->
        <section class="px-6 mt-4">
            <p class="text-[15px] text-black mb-2">Size</p>
            <div class="flex gap-3 h-10 w-full" id="size-container">
                <button onclick="selectSize('10')" id="btn-10" class="size-btn w-1/3 bg-[#FFE6EA] text-gray-500 opacity-60 text-sm rounded-lg flex items-center justify-center">
                    10 Cm
                </button>
                <button onclick="selectSize('16')" id="btn-16" class="size-btn w-2/3 bg-[#FFB5C2] text-black font-bold text-[15px] rounded-lg shadow-sm flex items-center justify-center">
                    16 Cm
                </button>
            </div>
        </section>

        <!-- ================= ACTION BUTTONS (CART & BUY) ================= -->
        <section class="px-6 mt-6">
            <div class="flex items-center gap-4">
                <div class="flex items-center justify-between bg-[#FFE6EA] rounded-lg h-[42px] px-2 w-[100px]">
                    <button onclick="updateMainQty(-1)" class="w-6 h-6 flex items-center justify-center text-gray-600 font-bold text-lg">-</button>
                    <span id="main-qty" class="text-[15px] font-bold">1</span>
                    <button onclick="updateMainQty(1)" class="w-6 h-6 flex items-center justify-center text-gray-600 font-bold text-lg">+</button>
                </div>
                
                <button class="flex-1 bg-[#FFE6EA] text-[#FA858C] font-bold text-sm rounded-3xl h-[42px] flex items-center justify-center gap-2 transition hover:bg-[#ffd1d7]">
                    Add to Cart <i class="fa-solid fa-basket-shopping text-lg"></i>
                </button>
            </div>

            <button class="w-full bg-[#FA858C] text-white font-bold text-[17px] rounded-full py-3 shadow-md mt-4 transition hover:bg-[#e86b72]">
                Buy Now
            </button>
        </section>

        <!-- ================= ADDITIONAL MENU ================= -->
        <section class="px-6 mt-8">
            <div class="flex justify-between items-center border-b-[3px] border-[#FA858C] pb-1 cursor-pointer" onclick="toggleAdditional()">
                <h3 class="text-xl font-bold tracking-widest font-inria">ADDITIONAL</h3>
                <i id="additional-chevron" class="fa-solid fa-chevron-down text-[#FA858C] text-xl transition-transform duration-300"></i>
            </div>
            
            <div id="additional-list" class="mt-4 flex flex-col gap-3 transition-all duration-300 origin-top">
                @foreach ($additionals as $index => $item)
                    <div class="bg-[#FFE6EA] rounded-3xl p-3.5 flex items-center justify-between shadow-sm relative overflow-hidden cursor-pointer" onclick="toggleAdditionalItem({{ $index }})">
                        
                        <div class="flex items-start gap-3 w-full">
                            <div id="add-radio-{{ $index }}" class="w-[22px] h-[22px] rounded-full bg-gray-400 opacity-60 flex-shrink-0 mt-0.5 transition-colors duration-300"></div>
                            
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
                                    <button onclick="updateAddQty({{ $index }}, -1)" class="w-[18px] h-[18px] bg-transparent border border-gray-400 rounded-[4px] flex items-center justify-center text-xs font-bold text-gray-600 pb-0.5">-</button>
                                    <span id="add-qty-{{ $index }}" class="text-xs font-bold bg-[#FFB5C2] w-[18px] h-[18px] rounded-[4px] flex items-center justify-center">1</span>
                                    <button onclick="updateAddQty({{ $index }}, 1)" class="w-[18px] h-[18px] bg-transparent border border-gray-400 rounded-[4px] flex items-center justify-center text-xs font-bold text-gray-600 pb-0.5">+</button>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- ================= FOOTER / CONTACT ================= -->
        <section class="mt-12 bg-[#FFE6EA] rounded-t-[40px] px-8 pt-8 pb-12 relative shadow-[0_-4px_15px_rgba(0,0,0,0.05)]">
            <h2 class="font-freehand text-[34px] leading-none text-black">Pacotta.Co</h2>
            <h3 class="font-bold text-lg mt-2 text-black font-inria tracking-wide">Contact Us!</h3>
            
            <div class="mt-2 text-sm space-y-1.5 font-bold text-gray-800">
                <p class="flex items-center gap-2">
                    <i class="fa-brands fa-whatsapp text-lg"></i> 08123456789
                </p>
                <p class="flex items-center gap-2">
                    <i class="fa-brands fa-instagram text-lg"></i> @Pacotta
                </p>
            </div>
            
            <!-- Menggunakan image mailbox atau svg dummy -->
            <div class="absolute right-2 bottom-4 w-36 h-32">
                <img src="{{ asset('images/mailbox.png') }}" alt="Mailbox" class="w-full h-full object-contain" onerror="this.style.display='none'">
            </div>
        </section>

    </div>

    <!-- JAVASCRIPT -->
    <script>
        // Logika Pilihan Ukuran (Lebar tombol memanjang dan warna berubah)
        function selectSize(size) {
            const btn10 = document.getElementById('btn-10');
            const btn16 = document.getElementById('btn-16');

            if (size === '10') {
                btn10.className = "size-btn w-2/3 bg-[#FFB5C2] text-black font-bold text-[15px] rounded-lg shadow-sm flex items-center justify-center";
                btn16.className = "size-btn w-1/3 bg-[#FFE6EA] text-gray-500 opacity-60 text-sm rounded-lg flex items-center justify-center";
            } else {
                btn16.className = "size-btn w-2/3 bg-[#FFB5C2] text-black font-bold text-[15px] rounded-lg shadow-sm flex items-center justify-center";
                btn10.className = "size-btn w-1/3 bg-[#FFE6EA] text-gray-500 opacity-60 text-sm rounded-lg flex items-center justify-center";
            }
        }

        let isAdditionalOpen = true;
        function toggleAdditional() {
            const list = document.getElementById('additional-list');
            const icon = document.getElementById('additional-chevron');
            
            if (isAdditionalOpen) {
                list.style.display = 'none';
                icon.style.transform = 'rotate(-90deg)';
                isAdditionalOpen = false;
            } else {
                list.style.display = 'flex';
                icon.style.transform = 'rotate(0deg)';
                isAdditionalOpen = true;
            }
        }

        let mainQty = 1;
        function updateMainQty(change) {
            mainQty += change;
            if (mainQty < 1) mainQty = 1; 
            document.getElementById('main-qty').innerText = mainQty;
        }

        const additionalStates = {};
        const additionalQtys = {};

        function toggleAdditionalItem(index) {
            const radio = document.getElementById('add-radio-' + index);
            additionalStates[index] = !additionalStates[index];
            
            if (additionalStates[index]) {
                radio.classList.remove('bg-gray-400', 'opacity-60');
                radio.classList.add('bg-[#FA858C]', 'opacity-100');
            } else {
                radio.classList.remove('bg-[#FA858C]', 'opacity-100');
                radio.classList.add('bg-gray-400', 'opacity-60');
            }
        }

        // Fungsi tambah/kurang kuantitas di masing-masing opsi additional
        function updateAddQty(index, change) {
            if (additionalQtys[index] === undefined) additionalQtys[index] = 1;
            
            additionalQtys[index] += change;
            if (additionalQtys[index] < 1) additionalQtys[index] = 1; 

            document.getElementById('add-qty-' + index).innerText = additionalQtys[index];

            additionalStates[index] = true;
            const radio = document.getElementById('add-radio-' + index);
            radio.classList.remove('bg-gray-400', 'opacity-60');
            radio.classList.add('bg-[#FA858C]', 'opacity-100');
        }
    </script>
    <x-tnc-overlay />
</body>
</html>