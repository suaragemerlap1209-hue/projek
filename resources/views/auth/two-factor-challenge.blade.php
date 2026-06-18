<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('CONFIRM YOUR ACCOUNT') }}
    </div>

    @if ($errors->any())
        <div class="mb-4 text-sm text-red-600">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ url('/two-factor-challenge') }}">
        @csrf

        <div>
            <x-input-label for="code" :value="__('Code')" />
            <x-text-input id="code"
                          class="block mt-1 w-full tracking-widest text-center text-lg"
                          type="text"
                          name="code"
                          inputmode="numeric"
                          autofocus
                          autocomplete="one-time-code"
                          maxlength="6"
                          placeholder="000000" />
            <x-input-error :messages="$errors->get('code')" class="mt-2" />
        </div>
    </form>
</x-guest-layout>