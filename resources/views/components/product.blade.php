@props(['product'])

<div class="flex flex-col items-center flex-shrink-0 w-28 snap-center">
    <a href="{{ route('product.detail') }}" class="block cursor-pointer transition transform hover:-translate-y-1">
    <div class="w-full aspect-square bg-[#FFE6EA] rounded-2xl flex items-center justify-center p-2 shadow-sm">
        <img
            src="{{ $product['image'] }}"
            alt="{{ $product['name'] }}"
            class="w-full h-full object-cover drop-shadow-md">
    </div>

    <div class="mt-2 text-center w-full">
        <h3 class="text-xs font-bold text-black leading-tight">
            {{ $product['name'] }}
        </h3>

        <p class="text-[10px] text-gray-700 font-semibold mt-0.5">
            {{ $product['desc'] }}
        </p>

        <p class="text-[#FA858C] font-bold italic text-xs mt-1">
            {{ number_format($product['price'], 0, ',', '.') }}
        </p>
    </div>
    </a>

</div>