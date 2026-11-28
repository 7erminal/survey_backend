<x-app-layout>
    <x-slot name="header">
        <p class="text-sm font-semibold uppercase tracking-widest text-brand-200">Community member</p>
        <h2 class="mt-1 text-2xl font-bold">{{ $user->name }}</h2>
    </x-slot>

    <div class="grid gap-8 lg:grid-cols-3">
        <x-card class="p-6 text-center lg:col-span-1">
            <img src="{{ $user->avatarUrl }}" alt="" class="mx-auto h-28 w-28 rounded-full object-cover ring-4 ring-brand-100">
            <h3 class="mt-4 text-xl font-bold">{{ $user->name }}</h3>
            <p class="text-sm text-brand-500">{{ '@'.$user->username }}</p>
            <x-badge class="mt-3">{{ $user->role->label() }}</x-badge>

            @if ($user->bio)
                <p class="mt-4 text-sm leading-relaxed text-brand-600">{{ $user->bio }}</p>
            @endif

            @if ($viewer = request()->user())
                @if (! $viewer->is($user))
                    <form method="POST" action="{{ route('follows.store', $user) }}" class="mt-6">
                        @csrf
                        <x-primary-button>{{ $isFollowing ? 'Following — unfollow' : 'Follow' }}</x-primary-button>
                    </form>
                @endif
            @endif
        </x-card>

        <div class="lg:col-span-2">
            <div class="grid gap-4 sm:grid-cols-3">
                @foreach ([
                    ['Polls', $user->questions_count],
                    ['Stories', $user->stories_count],
                    ['Followers', $user->followers_count],
                ] as $stat)
                    <x-card class="p-5 text-center">
                        <div class="text-3xl font-bold text-brand-500">{{ $stat[1] }}</div>
                        <div class="mt-1 text-sm text-brand-600">{{ $stat[0] }}</div>
                    </x-card>
                @endforeach
            </div>

            <x-card class="mt-6 p-6">
                <h3 class="text-lg font-bold">About {{ $user->username }}</h3>
                <dl class="mt-4 divide-y divide-brand-100 text-sm">
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-brand-500">Member since</dt>
                        <dd class="font-semibold">{{ $user->created_at->format('M Y') }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-brand-500">Following</dt>
                        <dd class="font-semibold">{{ $user->following_count }}</dd>
                    </div>
                </dl>
            </x-card>
        </div>
    </div>
</x-app-layout>
