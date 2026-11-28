<x-guest-layout>
    <h1 class="mb-6 text-2xl font-bold text-brand-900">Create your account</h1>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <x-input-label for="name" value="Name" />
            <x-text-input id="name" class="mt-1 block w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="mt-4">
            <x-input-label for="username" value="Username" />
            <x-text-input id="username" class="mt-1 block w-full" type="text" name="username" :value="old('username')" required autocomplete="username" />
            @error('username') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="mt-4">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autocomplete="email" />
            @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="mt-4">
            <x-input-label for="role" value="Account type" />
            <select id="role" name="role" required class="mt-1 block w-full rounded-lg border-brand-200 focus:border-brand-400 focus:ring-brand-300">
                @foreach ($roles as $role)
                    <option value="{{ $role->value }}" @selected(old('role', App\Enums\UserRole::Reader->value) === $role->value)>
                        {{ $role->label() }} — {{ $role->canAuthorStories() ? 'create polls and stories' : 'vote and read stories' }}
                    </option>
                @endforeach
            </select>
            @error('role') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="new-password" />
            @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Confirm Password" />
            <x-text-input id="password_confirmation" class="mt-1 block w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
        </div>

        <div class="mt-6 flex items-center justify-between gap-4">
            <a class="text-sm text-brand-600 hover:text-brand-800" href="{{ route('login') }}">
                Already registered?
            </a>

            <x-primary-button>Register</x-primary-button>
        </div>
    </form>
</x-guest-layout>
