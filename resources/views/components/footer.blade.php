{{-- resources/views/components/footer.blade.php --}}

<footer class="bg-[#C0392B] px-[70px] py-10">
    <div class="grid gap-10 items-start max-w-[1150px] mx-auto"
         style="grid-template-columns: 170px 1fr 150px 220px;">

        {{-- Brand --}}
        <div class="flex flex-col items-center gap-3">
            <div class="w-[100px] h-[100px] rounded-full bg-white/10 flex items-center justify-center overflow-hidden">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-full h-full object-contain">
            </div>
            <div class="flex flex-col items-center font-[Oswald] text-[13px] font-bold text-white tracking-widest leading-[1.5] text-center border-2 border-white px-3 py-1 rounded">
                <span>PIZZA SHOP</span>
                <span>DELIVERY</span>
            </div>
        </div>

        {{-- Address --}}
        <div>
            <h4 class="font-[Oswald] text-[15px] font-bold text-white tracking-widest uppercase mb-3">PT. ORION NEBULA</h4>
            <address class="font-[Roboto] text-[12px] text-white/85 leading-[1.85] not-italic">
                PT. NEBULA ORION<br>
                Gedung Pedang Pemburu (The Sword of Orion), Lantai 42<br>
                Jl. Sabuk Astronomi No. 1344<br>
                Kawasan Kosmik Selatan, Galaksi Bima Sakti<br>
                Kode Pos: 01344-M42<br><br>
                (021) 1344-1670<br>
                hub@nebulaorion.space
            </address>
        </div>

        {{-- Information Links --}}
        <div>
            <h4 class="font-[Oswald] text-[15px] font-bold text-white tracking-widest uppercase mb-3">INFORMATION</h4>
            @php
                $infoLinks = [
                    ['label' => 'HOME',    'route' => 'home'],
                    ['label' => 'ABOUT',   'route' => 'about'],
                    ['label' => 'MENU',    'route' => 'menu'],
                    ['label' => 'CONTACT', 'route' => 'contact'],
                ];
            @endphp
            <ul class="list-none flex flex-col gap-2">
                @foreach($infoLinks as $link)
                    <li>
                        <a href="{{ route($link['route']) }}"
                           class="font-[Oswald] text-[13px] text-white tracking-wider hover:opacity-70 transition-opacity duration-200">
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Social Media --}}
        <div>
            <h4 class="font-[Oswald] text-[15px] font-bold text-white tracking-widest uppercase mb-3">STAY CONNECTED</h4>
            @php
                $socials = [
                    ['icon' => 'fab fa-whatsapp',  'text' => '+62 842-1654-8076'],
                    ['icon' => 'fab fa-instagram', 'text' => '@nebulaorion.space'],
                    ['icon' => 'fab fa-twitter',   'text' => '@NebulaOrion_'],
                    ['icon' => 'fab fa-facebook',  'text' => '@nebulaorion.official'],
                ];
            @endphp
            <ul class="list-none flex flex-col gap-2">
                @foreach($socials as $social)
                    <li class="flex items-center gap-2 font-[Roboto] text-[12px] text-white">
                        <i class="{{ $social['icon'] }} text-base w-[18px] text-center"></i>
                        <span>{{ $social['text'] }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="mt-4 text-right">
                <img src="{{ asset('images/halal.png') }}" alt="Halal" class="w-[60px] h-[60px] object-contain inline-block">
            </div>
        </div>

    </div>

    {{-- Copyright --}}
    <div class="text-center mt-8 pt-4 border-t border-white/20 font-[Roboto] text-[11px] text-white/60 tracking-wider">
        &copy; {{ date('Y') }} Pizza Shop Delivery &mdash; PT. Orion Nebula. All rights reserved.
    </div>
</footer>