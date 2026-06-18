<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Update Profile Information --}}
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            {{-- Update Password --}}
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            {{-- Two Factor Authentication --}}
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <h2 class="text-lg font-medium text-gray-900">Two-Factor Authentication</h2>
                    <p class="mt-1 text-sm text-gray-600">
                        Tambahkan keamanan ekstra pada akun kamu dengan autentikasi dua faktor.
                    </p>

                    {{-- Status Message --}}
                    @if(session('status'))
                        <div class="mt-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded text-sm">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="mt-6">

                        {{-- ===== BADGE STATUS (3 kondisi) ===== --}}
                        @if(auth()->user()->two_factor_confirmed_at)
                            {{-- KONDISI 1: 2FA AKTIF PENUH --}}
                            <div class="flex items-center gap-2 mb-4">
                                <span class="w-3 h-3 rounded-full bg-green-500"></span>
                                <span class="text-sm font-semibold text-green-600">2FA Aktif</span>
                            </div>
                        @elseif(auth()->user()->two_factor_secret)
                            {{-- KONDISI 2: MENUNGGU KONFIRMASI OTP --}}
                            <div class="flex items-center gap-2 mb-4">
                                <span class="w-3 h-3 rounded-full bg-yellow-500"></span>
                                <span class="text-sm font-semibold text-yellow-600">
                                    Menunggu Konfirmasi — Scan QR & masukkan kode
                                </span>
                            </div>
                        @else
                            {{-- KONDISI 3: 2FA TIDAK AKTIF --}}
                            <div class="flex items-center gap-2 mb-4">
                                <span class="w-3 h-3 rounded-full bg-gray-400"></span>
                                <span class="text-sm font-semibold text-gray-500">2FA Tidak Aktif</span>
                            </div>
                        @endif

                        {{-- ===== QR CODE + FORM KONFIRMASI OTP (kondisi 2) ===== --}}
                        @if(auth()->user()->two_factor_secret && !auth()->user()->two_factor_confirmed_at)
                            <div class="mb-4">
                                <p class="text-sm text-gray-600 mb-3">
                                    Scan QR code ini menggunakan Google Authenticator atau Authy:
                                </p>
                                <div class="inline-block p-2 bg-white border border-gray-200 rounded">
                                    {!! auth()->user()->twoFactorQrCodeSvg() !!}
                                </div>

                                {{-- Konfirmasi Kode TOTP --}}
                                <form method="POST" action="{{ url('/user/confirmed-two-factor-authentication') }}" class="mt-4">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">
                                            Masukkan kode dari Authenticator untuk mengaktifkan:
                                        </label>
                                        <input type="text" name="code" maxlength="6" placeholder="000000"
                                               class="border border-gray-300 rounded px-3 py-2 text-center tracking-widest text-lg w-40 focus:outline-none focus:border-indigo-500">
                                        @error('code')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <button type="submit"
                                            class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded hover:bg-indigo-700 transition">
                                        Konfirmasi & Aktifkan
                                    </button>
                                </form>
                            </div>

                        {{-- ===== RECOVERY CODES (kondisi 1) ===== --}}
                        @elseif(auth()->user()->two_factor_confirmed_at)
                            <p class="text-sm text-green-600 mb-4">✅ 2FA sudah dikonfirmasi dan aktif sepenuhnya.</p>

                            @if(auth()->user()->recoveryCodes())
                                <div class="mb-4 p-3 bg-gray-50 border border-gray-200 rounded">
                                    <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Recovery Codes</p>
                                    <div class="grid grid-cols-2 gap-1">
                                        @foreach(auth()->user()->recoveryCodes() as $code)
                                            <code class="text-xs text-gray-700">{{ $code }}</code>
                                        @endforeach
                                    </div>
                                </div>

                                <form method="POST" action="{{ route('two-factor.regenerate') }}" class="mb-3">
                                    @csrf
                                    <button type="submit"
                                            class="px-4 py-2 bg-gray-600 text-white text-sm font-semibold rounded hover:bg-gray-700 transition">
                                        Regenerate Recovery Codes
                                    </button>
                                </form>
                            @endif
                        @endif

                        {{-- ===== TOMBOL ENABLE / DISABLE ===== --}}
                        @if(auth()->user()->two_factor_secret)
                            {{-- Disable 2FA --}}
                            <form method="POST" action="{{ route('two-factor.disable') }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('Yakin ingin menonaktifkan 2FA?')"
                                        class="px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded hover:bg-red-700 transition">
                                    Disable 2FA
                                </button>
                            </form>
                        @else
                            {{-- Enable 2FA --}}
                            <form method="POST" action="{{ route('two-factor.enable') }}">
                                @csrf
                                <button type="submit"
                                        class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded hover:bg-indigo-700 transition">
                                    Enable 2FA
                                </button>
                            </form>
                        @endif

                    </div>
                </div>
            </div>

            {{-- Delete Account --}}
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>