{{-- resources/views/pages/contact.blade.php --}}

@extends('layouts.pizza')

@section('title', 'Contact')

@section('content')

@php
    $contactInfo = [
        [
            'icon'  => 'fa-location-dot',
            'title' => 'Our Address',
            'lines' => [
                'Gedung Pedang Pemburu (The Sword of Orion), Lantai 42',
                'Jl. Sabuk Astronomi No. 1344',
                'Kawasan Kosmik Selatan, Galaksi Bima Sakti',
                'Kode Pos: 01344-M42',
            ],
        ],
        [
            'icon'  => 'fa-phone',
            'title' => 'Phone',
            'lines' => [
                '(021) 1344-1670',
                '+62 842-1654-8076 (WhatsApp)',
            ],
        ],
        [
            'icon'  => 'fa-envelope',
            'title' => 'Email',
            'lines' => [
                'hub@nebulaorion.space',
                'support@nebulaorion.space',
            ],
        ],
        [
            'icon'  => 'fa-clock',
            'title' => 'Opening Hours',
            'lines' => [
                'Monday – Friday : 09.00 – 22.00',
                'Saturday         : 10.00 – 23.00',
                'Sunday           : 11.00 – 21.00',
            ],
        ],
    ];

    $socials = [
        ['icon' => 'fab fa-whatsapp',  'label' => 'WhatsApp',  'value' => '+62 842-1654-8076',     'color' => 'text-[#25D366]'],
        ['icon' => 'fab fa-instagram', 'label' => 'Instagram', 'value' => '@nebulaorion.space',    'color' => 'text-[#E1306C]'],
        ['icon' => 'fab fa-twitter',   'label' => 'Twitter',   'value' => '@NebulaOrion_',         'color' => 'text-[#1DA1F2]'],
        ['icon' => 'fab fa-facebook',  'label' => 'Facebook',  'value' => '@nebulaorion.official', 'color' => 'text-[#1877F2]'],
    ];

    $faqs = [
        [
            'q' => 'How long does delivery take?',
            'a' => 'We guarantee delivery within 45 minutes. If we are late, your next order is on us!',
        ],
        [
            'q' => 'Is the menu halal certified?',
            'a' => 'Yes! All ingredients and our kitchen are fully halal-certified and regularly audited.',
        ],
        [
            'q' => 'Do you offer vegetarian options?',
            'a' => 'Absolutely. We have a dedicated Vegetarian category with fresh vegetable toppings.',
        ],
        [
            'q' => 'Can I customize my pizza?',
            'a' => 'Yes, contact us via WhatsApp and our team will help you build your custom pizza.',
        ],
    ];
@endphp

{{-- ===== PAGE HEADER ===== --}}
<section class="bg-[#0d0d0d] py-16 px-[70px] border-b-4 border-[#C0392B]">
    <p class="font-[Oswald] text-[13px] text-[#F5A623] tracking-[4px] mb-1 uppercase">Get In Touch</p>
    <h1 class="font-[Anton] text-[72px] text-white italic tracking-[2px] leading-none mb-4">CONTACT US</h1>
    <p class="font-[Roboto] text-[15px] text-[#cccccc] leading-[1.7]">
        Have a question, special request, or just want to say hi? We'd love to hear from you.
    </p>
</section>

<div class="w-full h-[6px] bg-[#C0392B]"></div>

{{-- ===== CONTACT INFO CARDS — @foreach ===== --}}
<section class="bg-[#111111] py-14 px-[70px]">
    <h2 class="font-[Oswald] text-[28px] font-semibold text-[#F5C842] tracking-[4px] mb-8">FIND US</h2>
    <div class="grid grid-cols-4 gap-5">
        @foreach($contactInfo as $info)
            <div class="bg-[#1a1a1a] border border-[#333] rounded-xl p-6 hover:border-[#F5A623] transition-colors duration-300">
                <div class="text-[#F5A623] text-[28px] mb-4">
                    <i class="fas {{ $info['icon'] }}"></i>
                </div>
                <h3 class="font-[Oswald] text-[15px] font-bold text-white tracking-wider mb-3 uppercase">
                    {{ $info['title'] }}
                </h3>
                @foreach($info['lines'] as $line)
                    <p class="font-[Roboto] text-[12px] text-[#cccccc] leading-[1.9]">{{ $line }}</p>
                @endforeach
            </div>
        @endforeach
    </div>
</section>

<div class="w-full h-[6px] bg-[#C0392B]"></div>

{{-- ===== FORM + SOCIAL MEDIA ===== --}}
<section class="bg-[#1a1a1a] py-14 px-[70px]">
    <div class="grid grid-cols-2 gap-12">

        {{-- Form --}}
        <div>
            <h2 class="font-[Oswald] text-[28px] font-semibold text-[#F5C842] tracking-[4px] mb-6">
                SEND A MESSAGE
            </h2>
            <div class="flex flex-col gap-4">
                <div>
                    <label class="font-[Oswald] text-[12px] text-[#cccccc] tracking-widest uppercase block mb-1">Full Name</label>
                    <input type="text" placeholder="Your full name"
                           class="w-full bg-[#111] border border-[#333] rounded px-4 py-3 font-[Roboto] text-[13px] text-white placeholder-[#555] focus:outline-none focus:border-[#F5A623] transition-colors duration-200">
                </div>
                <div>
                    <label class="font-[Oswald] text-[12px] text-[#cccccc] tracking-widest uppercase block mb-1">Email</label>
                    <input type="email" placeholder="your@email.com"
                           class="w-full bg-[#111] border border-[#333] rounded px-4 py-3 font-[Roboto] text-[13px] text-white placeholder-[#555] focus:outline-none focus:border-[#F5A623] transition-colors duration-200">
                </div>
                <div>
                    <label class="font-[Oswald] text-[12px] text-[#cccccc] tracking-widest uppercase block mb-1">Subject</label>
                    <input type="text" placeholder="What is this about?"
                           class="w-full bg-[#111] border border-[#333] rounded px-4 py-3 font-[Roboto] text-[13px] text-white placeholder-[#555] focus:outline-none focus:border-[#F5A623] transition-colors duration-200">
                </div>
                <div>
                    <label class="font-[Oswald] text-[12px] text-[#cccccc] tracking-widest uppercase block mb-1">Message</label>
                    <textarea rows="5" placeholder="Write your message here..."
                              class="w-full bg-[#111] border border-[#333] rounded px-4 py-3 font-[Roboto] text-[13px] text-white placeholder-[#555] focus:outline-none focus:border-[#F5A623] transition-colors duration-200 resize-none"></textarea>
                </div>
                <button class="font-[Oswald] text-[15px] font-bold text-[#111] bg-[#F5A623] px-8 py-3 rounded tracking-wider hover:bg-[#D4891A] transition-colors duration-200 w-fit">
                    SEND MESSAGE
                </button>
            </div>
        </div>

        {{-- Social Media — @foreach + @if --}}
        <div>
            <h2 class="font-[Oswald] text-[28px] font-semibold text-[#F5C842] tracking-[4px] mb-6">
                STAY CONNECTED
            </h2>
            <div class="flex flex-col gap-4">
                @foreach($socials as $social)
                    <div class="flex items-center gap-4 bg-[#111] border border-[#333] rounded-xl px-5 py-4 hover:border-[#F5A623] transition-colors duration-200 group">
                        <i class="{{ $social['icon'] }} text-[24px] {{ $social['color'] }}"></i>
                        <div>
                            <p class="font-[Oswald] text-[12px] text-[#666] tracking-widest uppercase">
                                {{ $social['label'] }}
                            </p>
                            <p class="font-[Roboto] text-[14px] text-white group-hover:text-[#F5A623] transition-colors duration-200">
                                {{ $social['value'] }}
                            </p>
                        </div>
                        @if($social['label'] === 'WhatsApp')
                            <span class="ml-auto font-[Oswald] text-[11px] font-bold text-[#111] bg-[#25D366] px-3 py-[3px] rounded-full tracking-wider">
                                CHAT NOW
                            </span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</section>

<div class="w-full h-[6px] bg-[#C0392B]"></div>

{{-- ===== FAQ — @forelse ===== --}}
<section class="bg-[#0d0d0d] py-14 px-[70px]">
    <h2 class="font-[Oswald] text-[28px] font-semibold text-[#F5C842] tracking-[4px] mb-8">
        FREQUENTLY ASKED
    </h2>
    <div class="flex flex-col gap-4 max-w-[800px]">
        @forelse($faqs as $index => $faq)
            <div class="bg-[#1a1a1a] border border-[#333] rounded-xl px-6 py-5 hover:border-[#C0392B] transition-colors duration-300">
                <div class="flex items-start gap-4">
                    <span class="font-[Anton] text-[20px] text-[#C0392B] italic shrink-0">
                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <div>
                        <h3 class="font-[Oswald] text-[16px] font-bold text-white tracking-wider mb-2">
                            {{ $faq['q'] }}
                        </h3>
                        <p class="font-[Roboto] text-[13px] text-[#cccccc] leading-[1.7]">
                            {{ $faq['a'] }}
                        </p>
                    </div>
                </div>
            </div>
        @empty
            <p class="font-[Roboto] text-[14px] text-[#555]">Belum ada FAQ tersedia.</p>
        @endforelse
    </div>
</section>

@endsection