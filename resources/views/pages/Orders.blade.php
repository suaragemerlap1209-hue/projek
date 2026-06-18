@extends('layouts.pizza')

@section('title', 'Orders')

@section('content')

<section class="bg-[#0d0d0d] py-14 px-[70px] border-b-4 border-[#C0392B]">
    <p class="font-[Oswald] text-[13px] text-[#F5A623] tracking-[4px] mb-1 uppercase">Riwayat</p>
    <h1 class="font-[Anton] text-[64px] text-white italic tracking-[3px] leading-none mb-3">ORDER LIST</h1>
    <p class="font-[Roboto] text-[15px] text-[#cccccc] leading-[1.7]">Daftar seluruh pesanan yang masuk.</p>
</section>

<div class="w-full h-[6px] bg-[#C0392B]"></div>


<section class="bg-[#111111] px-[70px] py-12">
    @forelse($orders as $order)
        <div class="bg-[#1a1a1a] border border-[#333] rounded-xl p-6 mb-6 hover:border-[#F5A623] transition-colors duration-300">

            <div class="flex items-start justify-between mb-5">
                <div>
                    <p class="font-[Oswald] text-[11px] text-[#666] tracking-[3px] uppercase mb-1">Order #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</p>
                    <h2 class="font-[Oswald] text-[22px] font-bold text-white tracking-wider">
                        {{ $order->customer_name }}
                    </h2>
                    <p class="font-[Roboto] text-[13px] text-[#cccccc] mt-1">
                        {{ $order->customer_phone }} · {{ $order->customer_address }}
                    </p>
                    @if($order->notes)
                        <p class="font-[Roboto] text-[12px] text-[#F5A623] mt-1 italic">
                            📝 {{ $order->notes }}
                        </p>
                    @endif
                </div>
                <div class="text-right">
                    <span class="inline-block font-[Oswald] text-[12px] font-bold tracking-wider px-4 py-1 rounded-full uppercase
                        @if($order->status === 'delivered') bg-green-600 text-white
                        @elseif($order->status === 'confirmed') bg-blue-600 text-white
                        @else bg-[#333] text-[#cccccc]
                        @endif">
                        {{ $order->status }}
                    </span>
                    <p class="font-[Anton] text-[28px] text-[#F5A623] italic mt-2">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </p>
                </div>
            </div>

           
            <div class="w-full h-px bg-[#333] mb-4"></div>

            <p class="font-[Oswald] text-[11px] text-[#666] tracking-[3px] uppercase mb-3">Items Dipesan</p>
            <div class="flex flex-col gap-3">
                @foreach($order->orderItems as $orderItem)
                    <div class="flex items-center gap-4 bg-[#111] rounded-lg px-4 py-3">
                        <div class="w-[50px] h-[50px] rounded-lg overflow-hidden shrink-0">
                            <img src="{{ $orderItem->menu->image_url }}"
                                 alt="{{ $orderItem->menu->name }}"
                                 class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1">
                            <p class="font-[Oswald] text-[15px] font-semibold text-white">
                                {{ $orderItem->menu->name }}
                            </p>
                            <p class="font-[Roboto] text-[12px] text-[#666]">
                                {{ $orderItem->menu->category->name }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="font-[Roboto] text-[13px] text-[#cccccc]">
                                {{ $orderItem->quantity }}x · Rp {{ number_format($orderItem->menu->price, 0, ',', '.') }}
                            </p>
                            <p class="font-[Roboto] text-[13px] font-bold text-[#F5A623]">
                                Rp {{ number_format($orderItem->subtotal, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    @empty
        <p class="text-center font-[Roboto] text-[#cccccc] py-10">Belum ada pesanan masuk.</p>
    @endforelse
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