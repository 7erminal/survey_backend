<x-app-layout>
    <x-slot name="header">
        <p class="text-sm font-semibold uppercase tracking-widest text-brand-200">New story</p>
        <h2 class="mt-1 text-2xl font-bold">Start with a title and a cover</h2>
    </x-slot>

    <x-card class="max-w-2xl p-6 sm:p-8">
        <form method="POST" action="{{ route('stories.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <x-input-label for="title" value="Title" />
                <x-text-input id="title" name="title" type="text" class="mt-2 block w-full" :value="old('title')" required autofocus />
                @error('title') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <x-input-label for="summary" value="Short summary" />
                <textarea id="summary" name="summary" rows="3" class="mt-2 block w-full rounded-lg border-brand-200 focus:border-brand-400 focus:ring-brand-300">{{ old('summary') }}</textarea>
                @error('summary') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <x-input-label for="cover_image" value="Cover image (optional)" />
                <input id="cover_image" type="file" name="cover_image" accept="image/*"
                       class="mt-2 block w-full text-sm text-brand-600 file:mr-4 file:rounded-lg file:border-0 file:bg-brand-100 file:px-4 file:py-2 file:font-semibold file:text-brand-700 hover:file:bg-brand-200">
                @error('cover_image') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <p class="text-sm text-brand-500">You will add pages and choices on the next screen.</p>

            <div class="flex items-center gap-4">
                <x-primary-button>Create story</x-primary-button>
                <a href="{{ route('stories.index') }}" class="text-sm font-semibold text-brand-600">Cancel</a>
            </div>
        </form>
    </x-card>
</x-app-layout>
