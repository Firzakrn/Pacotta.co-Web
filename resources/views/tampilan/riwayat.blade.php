@php
    $cartCount = 0; 
    $products = [
        [
            'name' => 'The OG Cheesecake', 
            'desc' => 'No topping (10 cm)', 
            'price' => 32000, 
            'qty' => 1,
            'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&w=150&q=80'
        ],
        [
            'name' => 'Creamy strawberry', 
            'desc' => 'Topping tutty frutty cream, 2 strawberries, and Regal crumble (10cm)', 
            'price' => 32000, 
            'qty' => 1,
            'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&w=150&q=80'
        ],
    ];
@endphp

<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Riwayat Pesanan - Pacotta.Co</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Freehand&family=Inria+Serif:wght@300;400;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .font-freehand {
            font-family: "Freehand", cursive;
        }
        .font-inria {
            font-family: "Inria Serif", serif;
        }
    </style>
</head>
<body class="bg-[#EAEAEA] text-black font-inria max-w-md mx-auto relative shadow-2xl min-h-screen flex flex-col">
    
    <div class="bg-white min-h-screen flex flex-col flex-1 relative overflow-x-hidden">
        
        <div class="bg-[#FFE6EA] shrink-0 pt-6 pb-2 relative z-40">
            <x-header title="Riwayat Pesanan" />
        </div>

        <main class="flex-1 flex flex-col pb-12 w-full">
            
            <!-- TABS -->
            <section class="flex justify-between items-center px-4 mt-6 mb-6">
                <button class="tab-btn active w-[32%] py-1.5 rounded-[50px] text-[14px] font-bold italic text-[#FA858C] bg-[rgba(255,230,234,0.75)] shadow-[0px_4px_8px_rgba(250,133,140,0.4)] transition-all" data-target="proses">
                    Dalam Proses
                </button>
                <button class="tab-btn w-[30%] py-1.5 rounded-full text-[13px] font-semibold text-black bg-[#FFC0CB] opacity-90 transition-all" data-target="selesai">
                    Selesai
                </button>
                <button class="tab-btn w-[30%] py-1.5 rounded-full text-[13px] font-semibold text-black bg-[#FFC0CB] opacity-90 transition-all" data-target="batal">
                    Dibatalkan
                </button>
            </section>

            <!-- LIST RIWAYAT -->
            <section id="order-container" class="px-3 flex flex-col gap-6">
                <a href="/detail-pesanan" class="relative w-full flex order-item hover:opacity-95 transition-opacity" data-status="proses">
                    <div class="w-[10px] bg-[#FFC0CB] rounded-[2px] shrink-0 z-10"></div>

                    <div class="flex-1 bg-[rgba(255,236,239,0.5)] rounded-r-[10px] pl-5 pr-4 pt-[50px] pb-4 relative -ml-[1px]">
                        <div class="absolute top-0 left-4 bg-[#FFC0CB] shadow-[0px_2px_2px_#FF8A9D] rounded-b-[5px] px-4 py-1.5 flex items-center justify-center">
                            <span class="font-inria font-bold text-[16px] text-black">08 Agustus 2026</span>
                        </div>

                        <!-- LOOPING PRODUK -->
                        <div class="flex flex-col gap-4">
                            @foreach ($products as $item)
                                <div class="flex items-center justify-between gap-2 w-full">
                                    <div class="flex items-center gap-2 flex-1 min-w-0">
                                        <div class="w-[60px] h-[60px] bg-[#FF8A9D] rounded-[20px] p-[2px] shrink-0">
                                            <img src="{{ $item['image'] }}" alt="Cake" class="w-full h-full object-cover rounded-[18px] border border-white/50" />
                                        </div>
                                        <div class="flex flex-col justify-center min-w-0">
                                            <h3 class="font-bold text-[14px] leading-tight text-black truncate">
                                                {{ $item['name'] }}
                                            </h3>
                                            <p class="text-[9px] leading-tight text-black mt-0.5 line-clamp-2 pr-1">
                                                {{ $item['desc'] }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-end gap-2 shrink-0">
                                        <div class="w-[30px] h-[30px] bg-[rgba(255,174,188,0.75)] rounded-[9px] flex items-center justify-center font-inria text-[14px] font-bold text-black shrink-0">
                                            {{ $item['qty'] }}
                                        </div>
                                        <p class="font-freehand text-[#FF8A9D] text-[16px] whitespace-nowrap">
                                            RP {{ number_format($item['price'], 0, ',', '.') }},-
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="w-full h-[4px] bg-[#FA858C] rounded-[2px] mt-5 mb-3"></div>

                        <div class="flex justify-between items-center px-1">
                            <p class="font-inria font-bold text-[#FF7079] text-[12px]">
                                Tanggal Ambil : 07/12/2026 12:00
                            </p>
                            <p class="font-freehand text-[#FF8A9D] text-[18px]">
                                RP 64.000,-
                            </p>
                        </div>
                    </div>
                </a>
            </section>

        </main>

        <div class="shrink-0 w-full mt-auto">
            <x-footer />
        </div>

    </div>

    <!-- JAVASCRIPT -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const tabs = document.querySelectorAll(".tab-btn");

            const activeClasses = [
                "active",
                "text-[#FA858C]",
                "bg-[rgba(255,230,234,0.75)]",
                "shadow-[0px_4px_8px_rgba(250,133,140,0.4)]",
                "italic",
                "font-bold",
            ];
            const inactiveClasses = [
                "text-black",
                "bg-[#FFC0CB]",
                "font-semibold",
                "opacity-90",
            ];

            tabs.forEach((tab) => {
                tab.addEventListener("click", function () {
                    tabs.forEach((t) => {
                        t.classList.remove(...activeClasses);
                        t.classList.add(...inactiveClasses);
                    });

                    this.classList.remove(...inactiveClasses);
                    this.classList.add(...activeClasses);
                });
            });
        });
    </script>
    <x-tnc-overlay />
</body>
</html>