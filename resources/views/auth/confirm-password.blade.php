@extends('layouts.pizza')

@section('title', 'Konfirmasi Password')

@section('content')

<section class="bg-[#111111] px-[70px] py-14">
    <div class="max-w-[500px]">
        <h1 class="font-[Anton] text-[42px] text-white italic tracking-[3px] mb-4">KONFIRMASI PASSWORD</h1>
        <p class="font-[Roboto] text-[14px] text-[#cccccc] mb-8">
            Masukkan password kamu untuk melanjutkan.
        </p>

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf
            <div class="mb-4">
                <label class="font-[Oswald] text-[12px] text-[#cccccc] tracking-widest uppercase block mb-2">Password</label>
                <input type="password" name="password" required
                       class="w-full bg-[#1a1a1a] border border-[#333] rounded px-4 py-3 font-[Roboto] text-[13px] text-white focus:outline-none focus:border-[#F5A623] transition-colors duration-200">
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit"
                    class="font-[Oswald] text-[15px] font-bold text-[#111] bg-[#F5A623] px-8 py-3 rounded tracking-wider hover:bg-[#D4891A] transition-colors duration-200">
                KONFIRMASI
            </button>
        </form>
    </div>
</section>

@endsection