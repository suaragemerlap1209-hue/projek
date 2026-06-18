{{-- resources/views/pages/menu.blade.php --}}

@extends('layouts.pizza')

@section('title', 'Menu')

@section('content')

{{-- PAGE HEADER --}}
<section class="bg-[#0d0d0d] py-14 px-[70px] border-b-4 border-[#C0392B]">
    <p class="font-[Oswald] text-[13px] text-[#F5A623] tracking-[4px] mb-1 uppercase">Explore</p>
    <h1 class="font-[Anton] text-[64px] text-white italic tracking-[3px] leading-none mb-3">OUR MENU</h1>
    <p class="font-[Roboto] text-[15px] text-[#cccccc] leading-[1.7]">Crafted with love, baked to perfection.</p>
</section>

{{-- CATEGORY FILTER --}}
<section class="bg-[#111111] px-[70px] pt-8 pb-5 border-b border-[#222]">
    <div class="flex gap-3 flex-wrap">
        <a href="{{ route('menu') }}"
           class="font-[Oswald] text-[13px] font-semibold tracking-wider px-5 py-[6px] rounded-full border transition-colors duration-200
                  {{ !$selectedCategory ? 'bg-[#F5A623] text-[#111] border-[#F5A623]' : 'bg-transparent text-white border-[#444] hover:border-[#F5A623] hover:text-[#F5A623]' }}">
            All
        </a>
        @foreach($categories as $category)
            <a href="{{ route('menu', ['category' => $category->slug]) }}"
               class="font-[Oswald] text-[13px] font-semibold tracking-wider px-5 py-[6px] rounded-full border transition-colors duration-200
                      {{ $selectedCategory === $category->slug ? 'bg-[#F5A623] text-[#111] border-[#F5A623]' : 'bg-transparent text-white border-[#444] hover:border-[#F5A623] hover:text-[#F5A623]' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>
</section>

{{-- MENU GRID --}}
<section class="bg-[#111111] px-[70px] py-12">
    <div class="grid grid-cols-4 gap-5">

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
                        <a href="{{ route('menu.detail', $item->id) }}"
                           class="font-[Oswald] text-[11px] font-semibold text-[#111] bg-[#F5A623] px-4 py-1 rounded-full hover:bg-[#D4891A] transition-colors duration-200">
                            Detail
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <p class="col-span-4 text-center text-[#cccccc] font-[Roboto] py-10">Menu belum tersedia.</p>
        @endforelse

    </div>
</section>

<div class="w-full h-[6px] bg-[#C0392B]"></div>

<section class="bg-[#C0392B] py-14 px-[70px] text-center">
    <h2 class="font-[Anton] text-[42px] text-white italic tracking-[2px] mb-3">HUNGRY? ORDER NOW!</h2>
    <p class="font-[Roboto] text-[15px] text-white/80 mb-6">Delivery within 45 minutes or your next order is on us.</p>
    <a href="{{ route('contact') }}"
       class="font-[Oswald] text-[15px] font-bold text-[#111] bg-[#F5A623] px-10 py-3 rounded tracking-wider hover:bg-[#D4891A] transition-colors duration-200">
        CONTACT US
    </a>
</section>

@endsection