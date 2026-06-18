@extends('layouts.pizza')

@section('title', 'Settings')

@section('content')

<section class="bg-[#0d0d0d] py-14 px-[70px] border-b-4 border-[#C0392B]">
    <p class="font-[Oswald] text-[13px] text-[#F5A623] tracking-[4px] mb-1 uppercase">Account</p>
    <h1 class="font-[Anton] text-[64px] text-white italic tracking-[3px] leading-none mb-3">SETTINGS</h1>
    <p class="font-[Roboto] text-[15px] text-[#cccccc] leading-[1.7]">Kelola keamanan akun kamu.</p>
</section>

<div class="w-full h-[6px] bg-[#C0392B]"></div>

<section class="bg-[#111111] px-[70px] py-14">
    <div class="max-w-[600px]">

        {{-- Status Message --}}
        @if(session('status'))
            <div class="bg-green-600/20 border border-green-600 rounded-xl px-5 py-4 mb-8">
                <p class="font-[Roboto] text-[14px] text-green-400">{{ session('status') }}</p>
            </div>
        @endif

        {{-- 2FA Section --}}
        <div class="bg-[#1a1a1a] border border-[#333] rounded-xl p-8">
            <h2 class="font-[Oswald] text-[22px] font-bold text-white tracking-wider mb-2">
                Two-Factor Authentication
            </h2>
            <p class="font-[Roboto] text-[13px] text-[#cccccc] mb-6 leading-[1.7]">
                Tambahkan keamanan ekstra pada akunmu dengan mengaktifkan autentikasi dua faktor (2FA).
                Setiap login akan memerlukan kode dari aplikasi authenticator kamu.
            </p>

            @if(auth()->user()->two_factor_secret)
                {{-- 2FA AKTIF --}}
                <div class="mb-6">
                    <span class="inline-flex items-center gap-2 font-[Oswald] text-[13px] font-bold tracking-wider text-green-400 mb-4">
                        <span class="w-2 h-2 rounded-full bg-green-400"></span>
                        2FA AKTIF
                    </span>

                    {{-- QR Code --}}
                    @if(auth()->user()->two_factor_secret && !auth()->user()->two_factor_confirmed_at)
                        <div class="bg-white p-4 rounded-xl inline-block mb-4">
                            {!! auth()->user()->twoFactorQrCodeSvg() !!}
                        </div>
                        <p class="font-[Roboto] text-[13px] text-[#cccccc] mb-4">
                            Scan QR code di atas menggunakan aplikasi Google Authenticator atau Authy.
                        </p>
                    @endif

                    {{-- Konfirmasi Kode TOTP --}}
                    @if(!auth()->user()->two_factor_confirmed_at)
                        <form method="POST" action="{{ url('/user/confirmed-two-factor-authentication') }}" class="mt-6">
                            @csrf
                            <div class="mb-4">
                                <label class="font-[Oswald] text-[12px] text-[#cccccc] tracking-widest uppercase block mb-2">
                                    Konfirmasi Kode dari Authenticator
                                </label>
                                <input type="text"
                                    name="code"
                                    maxlength="6"
                                    placeholder="000000"
                                    class="w-full bg-[#111] border border-[#333] rounded px-4 py-3 font-[Roboto] text-[20px] text-white text-center tracking-[8px] placeholder-[#555] focus:outline-none focus:border-[#F5A623] transition-colors duration-200">
                                @error('code')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <button type="submit"
                                    class="font-[Oswald] text-[13px] font-bold text-[#111] bg-[#F5A623] px-6 py-2 rounded tracking-wider hover:bg-[#D4891A] transition-colors duration-200">
                                KONFIRMASI & AKTIFKAN 2FA
                            </button>
                        </form>
                    @else
                        <p class="font-[Roboto] text-[13px] text-green-400 mt-4">✅ 2FA sudah dikonfirmasi dan aktif sepenuhnya.</p>
                    @endif

                    {{-- Recovery Codes --}}
                    @if(auth()->user()->recoveryCodes())
                        <div class="bg-[#111] border border-[#333] rounded-xl p-4 mb-6">
                            <p class="font-[Oswald] text-[12px] text-[#666] tracking-widest uppercase mb-3">Recovery Codes</p>
                            <div class="grid grid-cols-2 gap-2">
                                @foreach(auth()->user()->recoveryCodes() as $code)
                                    <code class="font-mono text-[13px] text-[#F5A623]">{{ $code }}</code>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Regenerate Recovery Codes --}}
                    <form method="POST" action="{{ route('two-factor.regenerate') }}" class="mb-4">
                        @csrf
                        <button type="submit"
                                class="font-[Oswald] text-[13px] font-bold text-white border border-[#444] px-6 py-2 rounded tracking-wider hover:border-[#F5A623] hover:text-[#F5A623] transition-colors duration-200">
                            REGENERATE RECOVERY CODES
                        </button>
                    </form>

                    {{-- Disable 2FA --}}
                    <form method="POST" action="{{ route('two-factor.disable') }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                onclick="return confirm('Yakin ingin menonaktifkan 2FA?')"
                                class="font-[Oswald] text-[13px] font-bold text-white bg-[#C0392B] px-6 py-2 rounded tracking-wider hover:bg-[#96281B] transition-colors duration-200">
                            DISABLE 2FA
                        </button>
                    </form>
                </div>

            @else
                {{-- 2FA TIDAK AKTIF --}}
                <div class="mb-6">
                    <span class="inline-flex items-center gap-2 font-[Oswald] text-[13px] font-bold tracking-wider text-[#666] mb-6">
                        <span class="w-2 h-2 rounded-full bg-[#666]"></span>
                        2FA TIDAK AKTIF
                    </span>

                    <form method="POST" action="{{ route('two-factor.enable') }}">
                        @csrf
                        <button type="submit"
                                class="font-[Oswald] text-[15px] font-bold text-[#111] bg-[#F5A623] px-8 py-3 rounded tracking-wider hover:bg-[#D4891A] transition-colors duration-200">
                            ENABLE 2FA
                        </button>
                    </form>
                </div>
            @endif

        </div>
    </div>
</section>

<div class="w-full h-[6px] bg-[#C0392B]"></div>

@endsection