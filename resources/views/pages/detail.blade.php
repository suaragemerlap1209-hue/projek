{{-- resources/views/pages/detail.blade.php --}}

@extends('layouts.pizza')

@section('title', $item->name)

@section('content')

{{-- PAGE HEADER --}}
<section class="bg-[#0d0d0d] py-14 px-[70px] border-b-4 border-[#C0392B]">
    <div class="flex items-center gap-2 mb-4">
        <a href="{{ route('menu') }}"
           class="font-[Oswald] text-[12px] text-[#cccccc] tracking-[3px] uppercase hover:text-[#F5A623] transition-colors duration-200">
            ← BACK TO MENU
        </a>
    </div>
    <p class="font-[Oswald] text-[13px] text-[#F5A623] tracking-[4px] mb-1 uppercase">
        {{ $item->category->name }}
    </p>
    <h1 class="font-[Anton] text-[64px] text-white italic tracking-[3px] leading-none mb-3">
        {{ strtoupper($item->name) }}
    </h1>
    <p class="font-[Roboto] text-[15px] text-[#cccccc] leading-[1.7]">
        {{ $item->description }}
    </p>
</section>

<div class="w-full h-[6px] bg-[#C0392B]"></div>

{{-- DETAIL CONTENT --}}
<section class="bg-[#111111] px-[70px] py-14">
    <div class="grid grid-cols-2 gap-16 items-start">

        {{-- LEFT: Image --}}
        <div class="relative">
            <div class="rounded-[12px] overflow-hidden border-2 border-[#F5A623] h-[420px]">
                <img src="{{ $item->image_url }}"
                     alt="{{ $item->name }}"
                     class="w-full h-full object-cover block">
            </div>
            {{-- Category Badge --}}
            <span class="absolute top-4 left-4 bg-[#C0392B] text-white font-[Oswald] text-[12px] font-bold tracking-wider px-3 py-1 rounded uppercase">
                {{ $item->category->name }}
            </span>
            {{-- Availability Badge --}}
            <span class="absolute top-4 right-4 font-[Oswald] text-[12px] font-bold tracking-wider px-3 py-1 rounded uppercase
                {{ $item->is_available ? 'bg-green-600 text-white' : 'bg-[#333] text-[#cccccc]' }}">
                {{ $item->is_available ? 'Available' : 'Unavailable' }}
            </span>
        </div>

        {{-- RIGHT: Info --}}
        <div class="flex flex-col gap-6 pt-2">

            {{-- Price Block --}}
            <div class="border-b border-[#222] pb-6">
                <p class="font-[Oswald] text-[13px] text-[#666] tracking-[4px] uppercase mb-2">Price</p>
                <span class="font-[Anton] text-[56px] text-[#F5A623] italic leading-none">
                    Rp {{ number_format($item->price, 0, ',', '.') }}
                </span>
            </div>

            {{-- Category Block --}}
            <div class="border-b border-[#222] pb-6">
                <p class="font-[Oswald] text-[13px] text-[#666] tracking-[4px] uppercase mb-3">Category</p>
                <span class="inline-block font-[Oswald] text-[14px] font-semibold text-[#111] bg-[#F5A623] px-5 py-[6px] rounded-full tracking-wider uppercase">
                    {{ $item->category->name }}
                </span>
            </div>

            {{-- Stock & Availability Block --}}
            <div class="border-b border-[#222] pb-6">
                <p class="font-[Oswald] text-[13px] text-[#666] tracking-[4px] uppercase mb-3">Availability</p>
                <div class="flex items-center gap-6">
                    {{-- Stock --}}
                    <div class="flex flex-col">
                        <span class="font-[Oswald] text-[11px] text-[#666] tracking-[3px] uppercase mb-1">Stock</span>
                        <span class="font-[Anton] text-[36px] italic leading-none
                            {{ $item->stock > 5 ? 'text-green-400' : ($item->stock > 0 ? 'text-[#F5A623]' : 'text-red-500') }}">
                            {{ $item->stock }}
                        </span>
                    </div>
                    {{-- Divider --}}
                    <div class="w-px h-12 bg-[#333]"></div>
                    {{-- Status --}}
                    <div class="flex flex-col">
                        <span class="font-[Oswald] text-[11px] text-[#666] tracking-[3px] uppercase mb-2">Status</span>
                        <span class="inline-flex items-center gap-2 font-[Oswald] text-[13px] font-semibold tracking-wider uppercase
                            {{ $item->is_available ? 'text-green-400' : 'text-red-500' }}">
                            <span class="w-2 h-2 rounded-full {{ $item->is_available ? 'bg-green-400' : 'bg-red-500' }}"></span>
                            {{ $item->is_available ? 'In Stock' : 'Out of Stock' }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Description Block --}}
            <div class="border-b border-[#222] pb-6">
                <p class="font-[Oswald] text-[13px] text-[#666] tracking-[4px] uppercase mb-3">Description</p>
                <p class="font-[Roboto] text-[15px] text-[#cccccc] leading-[1.8]">
                    {{ $item->description }}
                </p>
            </div>

            {{-- CTA --}}
            @if($item->is_available && $item->stock > 0)
                <div class="flex gap-4 pt-2">
                    <a href="{{ route('contact') }}"
                       class="font-[Oswald] text-[15px] font-bold text-[#111] bg-[#F5A623] px-10 py-3 rounded tracking-wider hover:bg-[#D4891A] transition-colors duration-200">
                        ORDER NOW
                    </a>
                    <a href="{{ route('menu') }}"
                       class="font-[Oswald] text-[15px] font-bold text-white border-2 border-[#444] px-8 py-3 rounded tracking-wider hover:border-[#F5A623] hover:text-[#F5A623] transition-colors duration-200">
                        SEE ALL MENU
                    </a>
                </div>
            @else
                <div class="flex gap-4 pt-2">
                    <span class="font-[Oswald] text-[15px] font-bold text-[#666] bg-[#222] px-10 py-3 rounded tracking-wider cursor-not-allowed">
                        OUT OF STOCK
                    </span>
                    <a href="{{ route('menu') }}"
                       class="font-[Oswald] text-[15px] font-bold text-white border-2 border-[#444] px-8 py-3 rounded tracking-wider hover:border-[#F5A623] hover:text-[#F5A623] transition-colors duration-200">
                        SEE ALL MENU
                    </a>
                </div>
            @endif

        </div>
    </div>
</section>

<div class="w-full h-[6px] bg-[#C0392B]"></div>

{{-- CTA BOTTOM --}}
<section class="bg-[#C0392B] py-14 px-[70px] text-center">
    <h2 class="font-[Anton] text-[42px] text-white italic tracking-[2px] mb-3">HUNGRY? ORDER NOW!</h2>
    <p class="font-[Roboto] text-[15px] text-white/80 mb-6">Delivery within 45 minutes or your next order is on us.</p>
    <a href="{{ route('contact') }}"
       class="font-[Oswald] text-[15px] font-bold text-[#111] bg-[#F5A623] px-10 py-3 rounded tracking-wider hover:bg-[#D4891A] transition-colors duration-200">
        CONTACT US
    </a>
</section>

@endsection