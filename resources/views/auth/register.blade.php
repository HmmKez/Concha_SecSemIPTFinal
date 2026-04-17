<x-guest-layout>
    <div class="mb-6 text-center">
        <a href="/" class="text-2xl font-bold text-indigo-600">FreelanceHub</a>
        <p class="text-sm text-gray-500 mt-1">Create your account and get started.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Full Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text"
                name="name" :value="old('name')" required autofocus
                autocomplete="name" placeholder="John Doe" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email"
                name="email" :value="old('email')" required
                autocomplete="username" placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Role -->
        <div class="mt-4">
            <x-input-label for="role" :value="__('I want to...')" />
            <div class="mt-2 grid grid-cols-2 gap-3">
                <label class="relative cursor-pointer">
                    <input type="radio" name="role" value="freelancer"
                           class="peer sr-only"
                           {{ old('role', 'freelancer') === 'freelancer' ? 'checked' : '' }}>
                    <div class="border-2 border-gray-200 rounded-lg p-3 text-center text-sm
                                peer-checked:border-indigo-500 peer-checked:bg-indigo-50
                                hover:border-indigo-300 transition">
                        <div class="text-xl mb-1">💼</div>
                        <div class="font-medium text-gray-700">Find Work</div>
                        <div class="text-xs text-gray-400 mt-0.5">I'm a freelancer</div>
                    </div>
                </label>
                <label class="relative cursor-pointer">
                    <input type="radio" name="role" value="client"
                           class="peer sr-only"
                           {{ old('role') === 'client' ? 'checked' : '' }}>
                    <div class="border-2 border-gray-200 rounded-lg p-3 text-center text-sm
                                peer-checked:border-indigo-500 peer-checked:bg-indigo-50
                                hover:border-indigo-300 transition">
                        <div class="text-xl mb-1">🧑‍💼</div>
                        <div class="font-medium text-gray-700">Hire Talent</div>
                        <div class="text-xs text-gray-400 mt-0.5">I'm a client</div>
                    </div>
                </label>
            </div>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password"
                name="password" required autocomplete="new-password"
                placeholder="Min. 8 characters" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                name="password_confirmation" required autocomplete="new-password"
                placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Submit -->
        <div class="mt-6">
            <button type="submit"
                class="w-full bg-indigo-600 text-white py-2.5 rounded-lg hover:bg-indigo-700
                       font-medium transition duration-150">
                Create Account
            </button>
        </div>

        <!-- Login link -->
        <p class="mt-6 text-center text-sm text-gray-500">
            Already have an account?
            <a href="{{ route('login') }}" class="text-indigo-600 font-medium hover:underline">
                Sign in here
            </a>
        </p>
    </form>
</x-guest-layout>