@php
    $cartCount = 0; 

    $products = [
        ['name' => 'The OG', 'desc' => 'No topping (10 cm)', 'price' => 32000, 'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&w=150&q=80'],
        ['name' => 'The OG', 'desc' => 'No topping (10 cm)', 'price' => 32000, 'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&w=150&q=80'],
        ['name' => 'The OG', 'desc' => 'No topping (10 cm)', 'price' => 32000, 'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&w=150&q=80'],
        ['name' => 'The OG', 'desc' => 'No topping (10 cm)', 'price' => 32000, 'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&w=150&q=80'],
        ['name' => 'The OG', 'desc' => 'No topping (10 cm)', 'price' => 32000, 'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&w=150&q=80'],
        ['name' => 'The OG', 'desc' => 'No topping (10 cm)', 'price' => 32000, 'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&w=150&q=80'],
        ['name' => 'The OG', 'desc' => 'No topping (10 cm)', 'price' => 32000, 'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&w=150&q=80'],
        ['name' => 'The OG', 'desc' => 'No topping (10 cm)', 'price' => 32000, 'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&w=150&q=80'],
        ['name' => 'The OG', 'desc' => 'No topping (10 cm)', 'price' => 32000, 'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&w=150&q=80'],
        ['name' => 'The OG', 'desc' => 'No topping (10 cm)', 'price' => 32000, 'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&w=150&q=80'],
        ['name' => 'The OG', 'desc' => 'No topping (10 cm)', 'price' => 32000, 'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&w=150&q=80'],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Pacotta.Co</title>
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
        
        .snake-char {
            display: inline-block;
            transition: transform 0.2s ease, color 0.2s ease;
        }
    </style>
</head>
<body class="bg-[#EAEAEA] text-black font-inria max-w-md mx-auto relative shadow-2xl min-h-screen flex flex-col">

    <div class="bg-white min-h-screen flex flex-col flex-1 relative overflow-x-hidden">
        
        <!-- ================= HERO SECTION ================= -->
        <header class="relative pt-6 pb-2 z-40 shrink-0">
            <x-header title="Home" :cartCount="$cartCount ?? 0" />
        </header>

        <!-- Background SVG Hero -->
        <div class="absolute top-0 left-0 w-full z-10 pointer-events-none opacity-80">
            <svg class="w-full h-auto" viewBox="0 0 440 377" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g opacity="1" filter="url(#filter0_d_75_150)">
                    <path d="M-8 0H440.449L442.442 321.935C442.442 321.935 371.334 380.581 216.038 321.935C60.7418 263.29 -6.00674 321.935 -6.00674 321.935L-8 0Z" fill="#FFC0CB"/>
                </g>
                <defs>
                    <filter id="filter0_d_75_150" x="-36.6411" y="-28.6411" width="507.724" height="405.282" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                        <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                        <feMorphology radius="5.26061" operator="dilate" in="SourceAlpha" result="effect1_dropShadow_75_150"/>
                        <feOffset/>
                        <feGaussianBlur stdDeviation="11.6903"/>
                        <feComposite in2="hardAlpha" operator="out"/>
                        <feColorMatrix type="matrix" values="0 0 0 0 0.752156 0 0 0 0 0.8875 0 0 0 0 0.8875 0 0 0 0.29 0"/>
                        <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_75_150"/>
                        <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_75_150" result="shape"/>
                    </filter>
                </defs>
            </svg>
        </div>

        <!-- ================= MAIN CONTENT (Terkunci dengan flex-1) ================= -->
        <main class="flex-1 flex flex-col pb-12 z-20 relative">

            <div class="relative flex items-center px-2 mt-4 h-48 z-20 shrink-0">
                <img src="{{ asset('images/hero-foto.png') }}" alt="Hero" class="w-[60%] object-contain -ml-4 z-10 -mt-20 opacity-55">

                <div class="w-[50%] flex flex-col items-center justify-center cursor-pointer relative ml-2 mb-10 z-30">
                    <div class="absolute -z-10 top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-full flex justify-center scale-125">
                        <svg width="143" height="130" viewBox="0 0 143 130" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path opacity="0.92" d="M142.5 65.1602C138.119 104.582 76.8757 115.084 64.5 128.5C8.80936 136.513 13 94.5 0 65.1602C13.5 49.5 30 13 55.8085 0C92.2614 0 142.5 37.4377 142.5 65.1602Z" fill="white"/>
                            <path opacity="0.92" d="M133.5 59.8577C129.252 99.477 104.846 120.394 69.5 120.394C13.146 130.976 5.5 97.8082 5.5 69.9471C5.5 42.0859 34.1538 9.41064 69.5 9.41064C104.846 9.41064 133.5 31.9965 133.5 59.8577Z" fill="#FFEAED" fill-opacity="0.99"/>
                        </svg>
                    </div>
                    
                    <div class="text-center relative z-10" id="snake-container">
                        <h2 id="snake-title" class="font-freehand text-[34px] drop-shadow-md tracking-wide">Pacotta.Co</h2>
                        <p id="snake-slogan" class="text-[11px] font-bold mt-1 leading-tight text-gray-800">baked with joy,<br>served with love</p>
                    </div>
                </div>
            </div>

            <!-- ================= KATEGORI ================= -->
            <section class="mt-2 px-6 relative z-30 shrink-0">
                <div class="flex gap-3">
                    <button class="bg-[#FFE6EA] shadow-[0px_4px_10px_rgba(255,181,194,0.6)] rounded-2xl p-2 w-20 h-16 flex items-center justify-center border-2 border-white transition-all">
                        <span class="font-bold text-xs text-center text-black leading-tight">Cheese<br>Cake</span>
                    </button>
                </div>
            </section>

            <!-- ================= MENU PRODUK ================= -->
            <section class="mt-8 relative z-30 shrink-0">
                <div class="relative flex items-center w-full">
                    
                    <div class="absolute left-0 top-0 bottom-0 w-[45px] bg-gradient-to-r from-white via-white/80 to-transparent backdrop-blur-[2px] z-20 flex items-center justify-start pl-2 pointer-events-none">
                        <button id="btn-left" onclick="scrollSlider(-document.getElementById('product-slider').clientWidth)" class="text-3xl text-gray-800 drop-shadow-md pb-6 transition-all duration-300 pointer-events-auto">
                            <i class="fa-solid fa-angles-left"></i>
                        </button>
                    </div>
                    
                    <div id="product-slider" class="grid grid-rows-2 grid-flow-col overflow-x-auto px-6 py-2 gap-y-6 w-full scroll-smooth snap-x snap-mandatory hide-scrollbar" style="grid-auto-columns: calc(100% / 3);">
                        @foreach ($products as $product)
                            <div class="flex justify-center w-full px-1 snap-start">
                                <x-product :product="$product" />
                            </div>
                        @endforeach
                    </div>

                    <div class="absolute right-0 top-0 bottom-0 w-[45px] bg-gradient-to-l from-white via-white/80 to-transparent backdrop-blur-[2px] z-20 flex items-center justify-end pr-2 pointer-events-none">
                        <button id="btn-right" onclick="scrollSlider(document.getElementById('product-slider').clientWidth)" class="text-3xl text-gray-800 drop-shadow-md pb-6 transition-all duration-300 pointer-events-auto">
                            <i class="fa-solid fa-angles-right"></i>
                        </button>
                    </div>

                </div>
                
                <div id="slider-indicators" class="flex justify-center items-center gap-1.5 mt-6">
                </div>
            </section>
        </main>

        <!-- ================= CONTACT / FLOAT ================= -->
        @if(isset($cartCount) && $cartCount > 0)
            <div class="fixed bottom-[180px] right-4 flex items-end gap-3 z-50">
                <div class="bg-[#FFE6EA] px-4 py-3 rounded-2xl relative shadow-md border border-white">
                    <p class="text-xs font-bold text-black max-w-[120px] leading-snug">Cek isi keranjang dan pesan kue disini!</p>
                    <div class="absolute -right-1.5 top-1/2 -translate-y-1/2 w-4 h-4 bg-[#FFE6EA] rotate-45 border-r border-t border-white"></div>
                </div>
                
                <a href="#" class="relative block">
                    <button class="bg-[#FFE6EA] p-4 rounded-full shadow-lg border-2 border-white">
                        <i class="fa-solid fa-basket-shopping text-2xl text-[#FA858C]"></i>
                    </button>
                    <span class="absolute -top-1 -right-1 bg-white text-red-500 text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full border border-gray-200">
                        {{ $cartCount }}
                    </span>
                </a>
            </div>
        @endif

        <!-- ================= FOOTER ================= -->
        <div class="shrink-0 w-full mt-auto">
            <x-footer />
        </div>

    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {            
            function applySnakeEffect(elementId) {
                const el = document.getElementById(elementId);
                if (!el) return;

                const nodes = Array.from(el.childNodes);
                el.innerHTML = '';

                nodes.forEach(node => {
                    if (node.nodeType === Node.TEXT_NODE) {
                        const chars = node.textContent.split('');
                        chars.forEach(char => {
                            const span = document.createElement('span');
                            span.className = 'snake-char';
                            span.innerHTML = char === ' ' ? '&nbsp;' : char;
                            el.appendChild(span);
                        });
                    } else {
                        el.appendChild(node);
                    }
                });

                const container = document.getElementById('snake-container');
                container.addEventListener('mouseenter', () => {
                    const spans = container.querySelectorAll('.snake-char');
                    spans.forEach((span, index) => {
                        setTimeout(() => {
                            span.style.transform = 'translateY(-8px)';
                            setTimeout(() => {
                                span.style.transform = 'translateY(0px)';
                            }, 250);
                        }, index * 40);
                    });
                });
            }

            applySnakeEffect('snake-title');
            applySnakeEffect('snake-slogan');

            // Slider & Indikator Titik
            const slider = document.getElementById('product-slider');
            const btnLeft = document.getElementById('btn-left');
            const btnRight = document.getElementById('btn-right');
            const indicators = document.getElementById('slider-indicators');

            window.scrollSlider = function (amount) {
                slider.scrollBy({ left: amount, behavior: 'smooth' });
            };

            function updateSliderUI() {
                const maxScrollLeft = slider.scrollWidth - slider.clientWidth;
                
                if (slider.scrollLeft <= 5) {
                    btnLeft.classList.add('opacity-50', 'cursor-not-allowed');
                    btnLeft.classList.remove('hover:scale-110');
                } else {
                    btnLeft.classList.remove('opacity-50', 'cursor-not-allowed');
                    btnLeft.classList.add('hover:scale-110');
                }

                if (slider.scrollLeft >= maxScrollLeft - 5) {
                    btnRight.classList.add('opacity-50', 'cursor-not-allowed');
                    btnRight.classList.remove('hover:scale-110');
                } else {
                    btnRight.classList.remove('opacity-50', 'cursor-not-allowed');
                    btnRight.classList.add('hover:scale-110');
                }

                const totalPages = Math.ceil(slider.scrollWidth / slider.clientWidth);
                let currentPage = Math.round(slider.scrollLeft / slider.clientWidth);
                
                if(totalPages > 1) {
                    indicators.innerHTML = '';
                    for (let i = 0; i < totalPages; i++) {
                        const dot = document.createElement('div');
                        dot.className = `w-2 h-2 rounded-full transition-all duration-300 ${i === currentPage ? 'bg-[#FA858C] scale-110' : 'bg-[#333333]'}`;
                        indicators.appendChild(dot);
                    }
                }
            }

            slider.addEventListener('scroll', updateSliderUI);
            
            setTimeout(updateSliderUI, 150);
            window.addEventListener('resize', updateSliderUI);
        });
    </script>
    <x-tnc-overlay />
</body>
</html>