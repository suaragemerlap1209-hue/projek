@extends('layouts.pizza')

@section('title', 'About')

@section('content')

@php
    $ingredients = [
        ['image' => 'images/wheat.png',  'alt' => 'Wheat',  'title' => 'Fresh Wheat Dough',  'desc' => 'Delaire Pizza dough is made from selected wheat grains processed fresh every day — no instant products.', 'highlight' => true],
        ['image' => 'images/tomato.png', 'alt' => 'Tomato', 'title' => 'Fresh Tomato Sauce',  'desc' => 'Tomato sauce made from fresh whole peeled tomatoes, free from preservatives and excess sugar.', 'highlight' => false],
        ['image' => 'images/cheese.png', 'alt' => 'Cheese', 'title' => 'Pure Mozzarella',     'desc' => 'Pure mozzarella cheese without any vegetable fat or synthetic fillers.', 'highlight' => true],
        ['image' => 'images/sheld.png',  'alt' => 'Shield', 'title' => 'Food Safety First',   'desc' => 'Every process is halal-certified, sanitized, and delivered contactless for your safety.', 'highlight' => false],
    ];
    $safetyPillars = [
        ['icon' => 'fa-certificate', 'title' => 'Halal Certified',      'desc' => 'All ingredients are halal-certified and selected from trusted local suppliers.'],
        ['icon' => 'fa-broom',       'title' => 'Strict Sanitation',    'desc' => 'Our kitchen undergoes daily deep cleaning and strict hygiene protocols.'],
        ['icon' => 'fa-box',         'title' => 'Contactless Delivery', 'desc' => 'Orders packed securely and delivered contactless to keep you safe.'],
    ];
    $milestones = [
        ['number' => '2018', 'label' => 'Founded',    'sub' => 'Started as a small local pizzeria'],
        ['number' => '50+',  'label' => 'Menu Items', 'sub' => 'Variety of pizzas and sides'],
        ['number' => '10K+', 'label' => 'Customers',  'sub' => 'Happy customers served'],
        ['number' => '4.9',  'label' => 'Rating',     'sub' => 'Average rating out of 5'],
    ];
@endphp

{{-- PAGE HEADER --}}
<section class="bg-[#1a0900] py-16 px-[70px] border-b-4 border-[#C0392B]">
    <p class="font-[Oswald] text-[13px] text-[#F5A623] tracking-[4px] mb-1 uppercase">Our Story</p>
    <h1 class="font-[Anton] text-[72px] text-white italic tracking-[2px] leading-none mb-5">ABOUT US</h1>
    <p class="font-[Roboto] text-[15px] text-[#cccccc] leading-[1.8] max-w-[580px]">
        Born from a passion for authentic Italian pizza, Delaire Pizza has been serving
        the community since 2018. We believe great pizza starts with great ingredients.
    </p>
</section>

<div class="w-full h-[6px] bg-[#C0392B]"></div>

{{-- INGREDIENTS — @foreach + @if + $loop --}}
<section class="bg-[#1a0900] py-14 px-[70px]">
    <h2 class="font-[Oswald] text-[30px] font-semibold text-[#F5C842] tracking-[4px] text-center mb-10">OUR INGREDIENTS</h2>
    <div class="flex flex-col gap-8">
        @foreach($ingredients as $ingredient)
            <div class="flex items-center gap-8 {{ $loop->even ? 'flex-row-reverse' : '' }}">
                <div class="shrink-0 w-[110px] h-[110px] rounded-full flex items-center justify-center border-2 bg-[#2a0e00] {{ $ingredient['highlight'] ? 'border-[#F5A623]' : 'border-[#C0392B]/40' }}">
                    <img src="{{ asset($ingredient['image']) }}" alt="{{ $ingredient['alt'] }}" class="w-[70px] h-[70px] object-contain">
                </div>
                <div class="flex-1 {{ $loop->even ? 'text-right' : '' }}">
                    <div class="flex items-center gap-3 mb-2 {{ $loop->even ? 'justify-end' : '' }}">
                        <h3 class="font-[Oswald] text-[20px] font-bold text-white tracking-wider">{{ $ingredient['title'] }}</h3>
                        @if($ingredient['highlight'])
                            <span class="font-[Oswald] text-[11px] font-bold text-[#111] bg-[#F5A623] px-3 py-[2px] rounded-full">PREMIUM</span>
                        @endif
                    </div>
                    <p class="font-[Roboto] text-[14px] text-[#cccccc] leading-[1.8]">{{ $ingredient['desc'] }}</p>
                </div>
            </div>
            @if(!$loop->last)
                <div class="w-full h-px bg-[#333]"></div>
            @endif
        @endforeach
    </div>
</section>

<div class="w-full h-[6px] bg-[#C0392B]"></div>

{{-- FOOD SAFETY — @foreach --}}
<section class="bg-[#111111] py-14 px-[70px]">
    <h2 class="font-[Oswald] text-[30px] font-semibold text-[#F5C842] tracking-[4px] text-center mb-2">FOOD SAFETY</h2>
    <p class="font-[Roboto] text-[14px] text-[#cccccc] text-center mb-10">Three pillars that guarantee your safety on every order.</p>
    <div class="grid grid-cols-3 gap-6">
        @foreach($safetyPillars as $pillar)
            <div class="bg-[#1a1a1a] border border-[#333] rounded-xl p-8 text-center hover:border-[#C0392B] transition-colors duration-300">
                <div class="text-[#C0392B] text-[42px] mb-4"><i class="fas {{ $pillar['icon'] }}"></i></div>
                <h3 class="font-[Oswald] text-[18px] font-bold text-white tracking-wider mb-3">{{ $pillar['title'] }}</h3>
                <p class="font-[Roboto] text-[13px] text-[#cccccc] leading-[1.7]">{{ $pillar['desc'] }}</p>
            </div>
        @endforeach
    </div>
</section>

<div class="w-full h-[6px] bg-[#C0392B]"></div>

{{-- MILESTONES — @for --}}
<section class="bg-[#0d0d0d] py-14 px-[70px]">
    <h2 class="font-[Oswald] text-[30px] font-semibold text-[#F5C842] tracking-[4px] text-center mb-10">OUR JOURNEY</h2>
    <div class="grid grid-cols-4 gap-6">
        @for($i = 0; $i < count($milestones); $i++)
            <div class="text-center border border-[#222] rounded-xl py-8 px-4 hover:border-[#F5A623] transition-colors duration-300">
                <div class="font-[Anton] text-[52px] text-[#F5A623] italic leading-none mb-1">{{ $milestones[$i]['number'] }}</div>
                <div class="font-[Oswald] text-[13px] font-semibold text-white tracking-widest uppercase mb-1">{{ $milestones[$i]['label'] }}</div>
                <div class="font-[Roboto] text-[12px] text-[#666]">{{ $milestones[$i]['sub'] }}</div>
            </div>
        @endfor
    </div>
</section>

@endsection