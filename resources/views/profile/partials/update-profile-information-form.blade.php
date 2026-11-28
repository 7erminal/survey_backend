<section>
    <header>
        <h2 class="text-lg font-medium text-brand-900">Profile Information</h2>
        <p class="mt-1 text-sm text-brand-600">Update your account details and public profile.</p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <x-input-label for="name" value="Name" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                <x-input-error class="mt-2" :messages="$errors->get('name')" />
            </div>

            <div>
                <x-input-label for="username" value="Username" />
                <x-text-input id="username" name="username" type="text" class="mt-1 block w-full" :value="old('username', $user->username)" required autocomplete="username" />
                <x-input-error class="mt-2" :messages="$errors->get('username')" />
            </div>

            <div>
                <x-input-label for="email" value="Email" />
                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="email" />
                <x-input-error class="mt-2" :messages="$errors->get('email')" />

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="mt-2 text-sm text-brand-700">
                        <p>Your email address is unverified.</p>
                        <button form="send-verification" class="underline hover:text-brand-900">Resend verification email</button>
                    </div>
                @endif
            </div>

            <div>
                <x-input-label for="avatar" value="Avatar" />
                <input id="avatar" type="file" name="avatar" accept="image/*" class="mt-1 block w-full text-sm text-brand-600">
                <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
            </div>

            <div>
                <x-input-label for="first_name" value="First name" />
                <x-text-input id="first_name" name="first_name" type="text" class="mt-1 block w-full" :value="old('first_name', $user->first_name)" />
            </div>

            <div>
                <x-input-label for="last_name" value="Last name" />
                <x-text-input id="last_name" name="last_name" type="text" class="mt-1 block w-full" :value="old('last_name', $user->last_name)" />
            </div>

            <div>
                <x-input-label for="phone" value="Phone" />
                <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $user->phone)" />
            </div>

            <div>
                <x-input-label for="date_of_birth" value="Date of birth" />
                <x-text-input id="date_of_birth" name="date_of_birth" type="date" class="mt-1 block w-full" :value="old('date_of_birth', $user->date_of_birth?->toDateString())" />
            </div>

            <div>
                <x-input-label for="gender" value="Gender" />
                <x-text-input id="gender" name="gender" type="text" class="mt-1 block w-full" :value="old('gender', $user->gender)" />
            </div>
        </div>

        <div>
            <x-input-label for="bio" value="Bio" />
            <textarea id="bio" name="bio" rows="3" class="mt-1 block w-full rounded-lg border-brand-200 focus:border-brand-400 focus:ring-brand-300">{{ old('bio', $user->bio) }}</textarea>
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>Save</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-brand-600">Saved.</p>
            @endif
        </div>
    </form>
</section>
