@php
    $cartCount = 0;

    $bestSellers = [
        [
            'name'  => 'The OG',
            'desc'  => 'No topping (10 cm)',
            'price' => 32000,
            'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&w=150&q=80'
        ],
        [
            'name'  => 'Pink Cheesecake',
            'desc'  => 'Topping tutty frutty cream, 2 strawberries, and Regal crumble (10cm)',
            'price' => 32000,
            'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&w=150&q=80'
        ]
    ];

    $categories = [
        ['name' => 'Cheese<br>Cake',    'active' => true],
        ['name' => 'Cookies',           'active' => false],
        ['name' => 'Fudgy<br>Brownies', 'active' => false],
        ['name' => 'Cheese<br>Cake',    'active' => false],
        ['name' => 'Cheese<br>Cake',    'active' => false],
        ['name' => 'Cheese<br>Cake',    'active' => false],
    ];

    $products = [
        [
            'name'  => 'The OG',
            'desc'  => 'No topping (10 cm)',
            'price' => 32000,
            'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&w=150&q=80'
        ]
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Menu - Pacotta.Co</title>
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
<!-- Perhatikan min-h-screen, flex, dan flex-col di sini -->
<body class="bg-gray-100 text-black font-inria max-w-md mx-auto shadow-2xl min-h-screen flex flex-col overflow-x-hidden">

    <div class="bg-white min-h-screen flex flex-col relative">

        <!-- ================= HEADER DI KATALOG ================= -->
        <div class="bg-[#FFE6EA] shrink-0">
            <x-header title="" cartCount="0">
                <div class="bg-white rounded-full flex items-center px-4 py-1.5 border border-[#FFE6EA] w-full shadow-[inset_0px_4px_2.5px_rgba(255,138,157,0.5)]">
                    <input type="text" placeholder="Pacotta.Co Menu" class="font-freehand text-xl text-[rgba(255,54,106,0.67)] w-full outline-none placeholder-[rgba(255,54,106,0.67)] bg-transparent pb-1 [text-shadow:0px_4px_4px_rgba(255,54,106,0.3)]">
                    <i class="fa-solid fa-magnifying-glass text-[rgba(255,54,106,0.67)] text-lg [text-shadow:3px_3px_4px_rgba(255,54,106,0.3)]"></i>
                </div>
            </x-header>
        </div>

        <!-- ================= MAIN CONTENT (flex-1 untuk mendorong footer) ================= -->
        <main class="flex-1 flex flex-col">
            
            <!-- BEST SELLER SECTION -->
            <section class="relative mt-8 px-5">
                <div class="absolute -top-4 left-7 bg-[#FFE6EA] border border-[#FA858C] text-[#FA2D65] font-freehand text-[22px] px-5 pt-1 pb-0.5 rounded-full z-10 shadow-sm tracking-wide">
                    Best Seller
                </div>
                
                <div class="bg-[#FFE6EA] rounded-l-none rounded-r-[15px] pt-8 pb-5 px-4 flex flex-col gap-4">
                    @foreach ($bestSellers as $item)
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3 w-[65%]">
                                <div class="w-16 h-16 rounded-[25px] bg-[#FA858C] p-1 shrink-0 shadow-sm">
                                    <img src="{{ $item['image'] }}" class="w-full h-full object-cover rounded-[25px] border-2 border-white">
                                </div>
                                <div>
                                    <h3 class="font-bold text-[15px] leading-tight">{{ $item['name'] }}</h3>
                                    <p class="text-[10px] text-gray-700 leading-tight mt-0.5 pr-2">{{ $item['desc'] }}</p>
                                </div>
                            </div>
                            <div class="flex flex-col items-end gap-1.5 w-[35%]">
                                <p class="text-[#FA858C] italic text-[14px] font-bold tracking-wide">RP {{ number_format($item['price'], 0, ',', '.') }},-</p>
                                <button class="bg-white text-[#FA858C] text-[10px] font-bold px-3 py-1.5 rounded-full shadow-sm flex items-center gap-1.5 hover:bg-gray-50 transition">
                                    Add to Cart <i class="fa-solid fa-basket-shopping text-[10px]"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- CATEGORY PILLS -->
            <section class="mt-6 px-5">
                <div class="flex overflow-x-auto hide-scrollbar gap-2.5 py-2 snap-x">
                    @foreach ($categories as $cat)
                        @if ($cat['active'])
                            <button class="bg-[#FFE6EA] text-black text-[11px] font-bold w-16 h-16 rounded-[14px] shadow-[0_0_8px_rgba(250,133,140,0.4)] flex items-center justify-center shrink-0 border-[1.5px] border-white snap-start transition">
                                {!! $cat['name'] !!}
                            </button>
                        @else
                            <button class="bg-[#FFB5C2] bg-opacity-70 text-black text-[11px] font-bold w-16 h-16 rounded-[14px] flex items-center justify-center shrink-0 snap-start hover:opacity-100 transition">
                                {!! $cat['name'] !!}
                            </button>
                        @endif
                    @endforeach
                </div>
            </section>

            <!-- PRODUCT LIST -->
            <section class="px-5 mt-4 mb-10 flex flex-col gap-5">
                @foreach ($products as $item)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3 w-[65%]">
                            <div class="w-16 h-16 rounded-[25px] bg-[#FA858C] p-1 shrink-0 shadow-sm">
                                <img src="{{ $item['image'] }}" class="w-full h-full object-cover rounded-[25px] border-2 border-white">
                            </div>
                            <div>
                                <h3 class="font-bold text-[15px] leading-tight">{{ $item['name'] }}</h3>
                                <p class="text-[10px] text-gray-700 leading-tight mt-0.5 pr-1">{{ $item['desc'] }}</p>
                            </div>
                        </div>
                        <div class="flex flex-col items-end gap-1.5 w-[35%]">
                            <p class="text-[#FA858C] italic text-[14px] font-bold tracking-wide">RP {{ number_format($item['price'], 0, ',', '.') }},-</p>
                            <button class="bg-[#FFE6EA] text-[#FA858C] text-[10px] font-bold px-3 py-1.5 rounded-full flex items-center gap-1.5 hover:bg-[#ffd1d7] transition">
                                Add to Cart <i class="fa-solid fa-basket-shopping text-[10px]"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </section>

        </main>

        <!-- ================= FOOTER SECTION ================= -->
        <div class="shrink-0">
            <x-footer />
        </div>

    </div>

    <x-tnc-overlay />
</body>
</html>