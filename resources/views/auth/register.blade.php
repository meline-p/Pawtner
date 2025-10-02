<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div x-data="{ civility: {{ old('civility', 'null') }} }">

            <!-- Civility -->
            <div class="mt-4">
                <x-input-label for="civility" :value="__('Civilité')" />
                <x-select name="civility" id="civility" x-model="civility" :options="App\Models\User::CIVILITIES" :selected="old('civility')"
                    :messages="$errors->get('civility')" />
            </div>

            <!-- Shelter Name -->
            <div x-show="civility == 3" class="mt-4">
                <x-input-label for="shelter_name" :value="__('Nom du Refuge')" />
                <x-text-input id="shelter_name" class="block mt-1 w-full" type="text" name="shelter_name"
                    :value="old('shelter_name')" autofocus autocomplete="shelter_name" />
                <x-input-error :messages="$errors->get('shelter_name')" class="mt-2" />
            </div>

            <!-- First Name -->
            <div class="mt-4">
                <x-input-label for="first_name" :value="__('Prénom')" />
                <x-text-input id="first_name" class="block mt-1 w-full" type="text" name="first_name"
                    value="{{ old('first_name') }}" autofocus autocomplete="first_name" required />

                <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
            </div>

            <!-- Last Name -->
            <div class="mt-4">
                <x-input-label for="last_name" :value="__('Nom')" />
                <x-text-input id="last_name" class="block mt-1 w-full" type="text" name="last_name"
                    value="{{ old('last_name') }}" autofocus autocomplete="last_name" required />

                <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
            </div>

            <!-- Email Address -->
            <div class="mt-4">
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                    required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" />

                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                    autocomplete="new-password" />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div class="mt-4">
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

                <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                    name="password_confirmation" required autocomplete="new-password" />

                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800"
                href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
<script src="//unpkg.com/alpinejs" defer></script>
