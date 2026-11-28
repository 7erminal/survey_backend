<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-brand-100 bg-white/90 backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 justify-between gap-6">
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="flex shrink-0 items-center gap-2">
                    <x-application-logo class="h-9 w-auto fill-brand-500" />
                    <span class="text-lg font-bold tracking-tight text-brand-900">{{ config('app.name', 'Survey') }}</span>
                </a>

                <div class="hidden items-center gap-6 lg:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('polls.index')" :active="request()->routeIs('polls.*')">
                        {{ __('Polls') }}
                    </x-nav-link>
                    <x-nav-link :href="route('stories.index')" :active="request()->routeIs('stories.*')">
                        {{ __('Stories') }}
                    </x-nav-link>
                </div>
            </div>

            <form method="GET" action="{{ route('search.index') }}" class="hidden w-64 items-center md:flex">
                <x-text-input name="q" type="search" placeholder="Search polls and stories"
                              :value="request('q')" class="w-full py-2 text-sm" />
            </form>

            <div class="hidden items-center gap-3 sm:flex">
                <x-badge>{{ Auth::user()->role->label() }}</x-badge>

                <x-dropdown align="right" width="56">
                    <x-slot name="trigger">
                        <button class="flex items-center gap-2 rounded-full py-1 pe-2 ps-1 text-sm font-medium text-brand-700 transition hover:bg-brand-50 focus:outline-none">
                            <img src="{{ Auth::user()->avatarUrl }}" alt="" class="h-8 w-8 rounded-full object-cover ring-2 ring-brand-200">
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('users.show', Auth::user())">
                            {{ __('My profile') }}
                        </x-dropdown-link>
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Settings') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="rounded-lg p-2 text-brand-600 hover:bg-brand-50 focus:outline-none" aria-label="Toggle navigation">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-brand-100 bg-white sm:hidden">
        <div class="space-y-1 px-4 py-3">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">{{ __('Dashboard') }}</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('polls.index')" :active="request()->routeIs('polls.*')">{{ __('Polls') }}</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('stories.index')" :active="request()->routeIs('stories.*')">{{ __('Stories') }}</x-responsive-nav-link>
        </div>

        <form method="GET" action="{{ route('search.index') }}" class="px-4 pb-3">
            <x-text-input name="q" type="search" placeholder="Search" :value="request('q')" class="w-full" />
        </form>

        <div class="border-t border-brand-100 px-4 py-4">
            <div class="flex items-center gap-3">
                <img src="{{ Auth::user()->avatarUrl }}" alt="" class="h-10 w-10 rounded-full object-cover">
                <div>
                    <div class="font-medium">{{ Auth::user()->name }}</div>
                    <div class="text-sm text-brand-500">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-4 space-y-1">
                <x-responsive-nav-link :href="route('users.show', Auth::user())">{{ __('My profile') }}</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('profile.edit')">{{ __('Settings') }}</x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
