
<nav class="sticky top-0 z-50 flex items-center justify-between bg-[#0d0d0d] px-10 py-2 border-b-2 border-[#222] min-h-[65px]">

    {{-- Brand / Logo --}}
    <a href="{{ route('home') }}" class="flex items-center gap-2">
        <div class="w-12 h-12 flex items-center justify-center overflow-hidden">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-12 h-12 object-contain">
        </div>
        <div class="flex flex-col leading-tight">
            <span class="font-[Oswald] text-[13px] font-bold text-white tracking-widest">PIZZA SHOP</span>
            <span class="font-[Oswald] text-[11px] font-normal text-[#cccccc] tracking-wider">DELIVERY</span>
        </div>
    </a>

    {{-- Nav Links --}}
    @php
        $navLinks = [
            ['label' => 'HOME',    'route' => 'home'],
            ['label' => 'MENU',    'route' => 'menu'],
            ['label' => 'ABOUT',   'route' => 'about'],
            ['label' => 'CONTACT', 'route' => 'contact'],
        ];
    @endphp

    <ul class="flex list-none gap-9 items-center">
        @foreach($navLinks as $link)
            <li>
                <a href="{{ route($link['route']) }}"
                   class="font-[Oswald] text-[15px] font-medium tracking-widest pb-[3px] border-b-2 transition-all duration-200
                          {{ request()->routeIs($link['route'])
                              ? 'text-[#F5A623] border-[#F5A623]'
                              : 'text-white border-transparent hover:text-[#F5A623] hover:border-[#F5A623]' }}">
                    {{ $link['label'] }}
                </a>
            </li>
        @endforeach
    </ul>

    {{-- Auth Buttons --}}
    <div class="flex items-center gap-2 border-l border-[#444] pl-5">
        <a href="#"
           class="font-[Oswald] text-[14px] font-medium text-white tracking-wider px-3 py-1 hover:text-[#F5A623] transition-colors duration-200">
            LOG IN
        </a>
        <a href="#"
           class="font-[Oswald] text-[14px] font-bold text-[#111111] bg-[#F5A623] tracking-wider px-5 py-2 rounded hover:bg-[#D4891A] transition-colors duration-200">
            SIGN UP
        </a>
    </div>

</nav>