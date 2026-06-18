@extends('layouts.pizza')

@section('title', 'Home')

@section('content')

@php
    $whyItems = [
        ['icon' => 'fa-fire-flame-curved', 'title' => 'Fresh Every Day',     'desc' => 'Dough and sauces made fresh daily, never frozen.'],
        ['icon' => 'fa-truck-fast',        'title' => 'Fast Delivery',       'desc' => 'Hot pizza at your door in under 45 minutes.'],
        ['icon' => 'fa-leaf',              'title' => 'Premium Ingredients', 'desc' => 'Halal-certified, locally sourced ingredients.'],
        ['icon' => 'fa-star',              'title' => 'Top Rated',           'desc' => 'Rated 4.9/5 by over 10,000 happy customers.'],
    ];
@endphp

{{-- ===== HERO ===== --}}
<section class="relative w-full min-h-[680px] overflow-hidden flex items-center">
    <div class="absolute inset-0 w-full h-full z-0">
        <img src="{{ asset('images/pizza.jpg') }}" alt="Pizza Background"
             class="w-full h-full object-cover object-center block">
    </div>
    <div class="absolute inset-0 z-[1]"
         style="background: linear-gradient(to right, rgba(0,0,0,0.92) 0%, rgba(0,0,0,0.80) 25%, rgba(0,0,0,0.50) 50%, rgba(0,0,0,0.10) 100%);">
    </div>
    <div class="relative z-[2] px-[60px] py-20 max-w-[580px]">
        <h1 class="flex flex-col leading-[0.9] mb-7">
            <span class="font-[Anton] text-[120px] text-[#F5A623] italic tracking-[3px]"
                  style="text-shadow: 4px 4px 0 rgba(0,0,0,0.5);">PIZZA</span>
            <span class="font-[Anton] text-[90px] text-white italic tracking-[3px]"
                  style="text-shadow: 4px 4px 0 rgba(0,0,0,0.5);">DELIVERY</span>
        </h1>
        <p class="font-[Roboto] text-[17px] text-white leading-[1.6] mb-5">
            Authentic Italian Flavors, Premium<br>Quality, Friendly Prices.
        </p>
        <p class="font-[Roboto] text-[13px] font-light text-[#cccccc] leading-[1.9] ml-[100px]">
            Experience the deliciousness of pizza<br>
            with fresh ingredients, melted<br>
            mozzarella cheese, and dough made<br>
            daily.
        </p>
        <div class="mt-8 flex gap-4">
            <a href="{{ route('menu') }}"
               class="font-[Oswald] text-[15px] font-bold text-[#111] bg-[#F5A623] px-8 py-3 rounded tracking-wider hover:bg-[#D4891A] transition-colors duration-200">
                ORDER NOW
            </a>
            <a href="{{ route('about') }}"
               class="font-[Oswald] text-[15px] font-bold text-white border-2 border-white px-8 py-3 rounded tracking-wider hover:border-[#F5A623] hover:text-[#F5A623] transition-colors duration-200">
                LEARN MORE
            </a>
        </div>
    </div>
</section>

{{-- Divider --}}
<div class="w-full h-[6px] bg-[#C0392B]"></div>

{{-- ===== WHY CHOOSE US ===== --}}
<section class="bg-[#0d0d0d] py-14 px-[70px]">
    <h2 class="font-[Oswald] text-[34px] font-semibold text-[#F5C842] text-center tracking-[4px] mb-10">
        WHY CHOOSE US
    </h2>
    <div class="grid grid-cols-4 gap-6">
        @for($i = 0; $i < count($whyItems); $i++)
            <div class="bg-[#1a1a1a] border border-[#333] rounded-xl p-6 text-center hover:border-[#F5A623] transition-colors duration-300">
                <div class="text-[#F5A623] text-4xl mb-4">
                    <i class="fas {{ $whyItems[$i]['icon'] }}"></i>
                </div>
                <h3 class="font-[Oswald] text-[16px] font-semibold text-white tracking-wider mb-2">
                    {{ $whyItems[$i]['title'] }}
                </h3>
                <p class="font-[Roboto] text-[13px] text-[#cccccc] leading-[1.6]">
                    {{ $whyItems[$i]['desc'] }}
                </p>
            </div>
        @endfor
    </div>
</section>

{{-- Divider --}}
<div class="w-full h-[6px] bg-[#C0392B]"></div>

{{-- ===== MENU PREVIEW — data dari Eloquent ===== --}}
<section class="bg-[#1a1a1a] py-14 px-[70px] relative">
    <h2 class="font-[Oswald] text-[34px] font-semibold text-[#F5C842] text-center tracking-[4px] mb-2">
        OUR MENU
    </h2>
    <a href="{{ route('menu') }}"
       class="absolute top-[56px] right-[70px] font-[Oswald] text-[13px] font-bold text-white bg-[#C0392B] px-5 py-2 rounded tracking-wider hover:bg-[#96281B] transition-colors duration-200">
        SEE MORE
    </a>
    <div class="grid grid-cols-4 gap-5 mt-8">
        @forelse($menuItems as $item)
            <div class="bg-black rounded-[10px] overflow-hidden border-2 border-[#F5A623] transition-all duration-300 hover:-translate-y-[5px] hover:shadow-[0_12px_32px_rgba(245,166,35,0.3)] group">
                <div class="h-[175px] w-full overflow-hidden bg-[#222] relative">
                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}"
                         class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.06] block">
                    <span class="absolute top-2 left-2 bg-[#C0392B] text-white font-[Oswald] text-[11px] font-bold tracking-wider px-2 py-[2px] rounded">
                        {{ $item->category->name }}
                    </span>
                </div>
                <div class="p-3 bg-[#111]">
                    <h3 class="font-[Oswald] text-[16px] font-semibold text-white mb-1">{{ $item->name }}</h3>
                    <p class="font-[Roboto] text-[12px] text-[#cccccc] mb-3 leading-[1.4]">{{ $item->description }}</p>
                    <div class="flex items-center justify-between">
                        <span class="font-[Roboto] text-[13px] font-bold text-[#F5A623]">
                            Rp {{ number_format($item->price, 0, ',', '.') }}
                        </span>
                        {{-- Gunakan $item->id dari database --}}
                        <a href="{{ route('menu.detail', $item->id) }}"
                           class="font-[Oswald] text-[11px] font-semibold text-[#111] bg-[#F5A623] px-4 py-1 rounded-full hover:bg-[#D4891A] transition-colors duration-200">
                            Detail
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <p class="col-span-4 text-center text-[#cccccc] font-[Roboto] py-10">
                Menu belum tersedia saat ini.
            </p>
        @endforelse
    </div>
</section>

{{-- ===== ABOUT PREVIEW ===== --}}
<section class="bg-[#1a0900] py-14 px-[70px] relative">
    <h2 class="font-[Oswald] text-[34px] font-semibold text-[#F5C842] text-center tracking-[4px] mb-8">
        ABOUT US
    </h2>
    <a href="{{ route('about') }}"
       class="absolute top-[56px] right-[70px] font-[Oswald] text-[13px] font-semibold text-[#111] bg-[#F5A623] px-5 py-[6px] rounded-full hover:bg-[#D4891A] transition-colors duration-200">
        Detail
    </a>
    @php
        $pillars = [
            ['image' => 'images/wheat.png',  'alt' => 'Wheat',  'text' => 'Dough made from selected wheat grains, processed fresh every day.'],
            ['image' => 'images/tomato.png', 'alt' => 'Tomato', 'text' => 'Tomato sauce from fresh whole peeled tomatoes, free from preservatives.'],
            ['image' => 'images/cheese.png', 'alt' => 'Cheese', 'text' => 'Pure mozzarella cheese without vegetable fat or synthetic fillers.'],
        ];
    @endphp
    <div class="grid grid-cols-3 gap-6">
        @foreach($pillars as $pillar)
            <div class="bg-[#2a0e00] border border-[#C0392B]/30 rounded-xl p-6 flex flex-col items-center text-center gap-4">
                <img src="{{ asset($pillar['image']) }}" alt="{{ $pillar['alt'] }}" class="w-[70px] h-[70px] object-contain">
                <p class="font-[Roboto] text-[13px] text-[#cccccc] leading-[1.75]">{{ $pillar['text'] }}</p>
            </div>
        @endforeach
    </div>
</section>

@endsection