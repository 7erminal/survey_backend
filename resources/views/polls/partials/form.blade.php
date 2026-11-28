@php
    $isEdit = isset($poll);
    $optionValues = old('options', $isEdit ? $poll->options->pluck('label')->all() : ['', '']);
@endphp

<form method="POST" action="{{ $isEdit ? route('polls.update', $poll) : route('polls.store') }}"
      x-data='{ options: {{ json_encode($optionValues) }} }' class="space-y-6">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div>
        <x-input-label for="question" value="Question" />
        <x-text-input id="question" name="question" type="text" class="mt-2 block w-full"
                      :value="old('question', $poll->question ?? '')" required autofocus />
        @error('question') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <x-input-label for="category_id" value="Category" />
        <select id="category_id" name="category_id" required
                class="mt-2 block w-full rounded-lg border-brand-200 focus:border-brand-400 focus:ring-brand-300">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $poll->category_id ?? '') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <div class="flex items-center justify-between gap-4">
            <x-input-label value="Answer options" />
            <button type="button" @click="options.push('')" class="text-sm font-semibold text-brand-600 hover:text-brand-800">+ Add option</button>
        </div>

        <div class="mt-3 space-y-3">
            <template x-for="(option, index) in options" :key="index">
                <div class="flex items-center gap-3">
                    <span class="w-6 text-sm font-semibold text-brand-400" x-text="index + 1"></span>
                    <input :name="'options[' + index + ']'" x-model="options[index]" type="text"
                           class="block w-full rounded-lg border-brand-200 focus:border-brand-400 focus:ring-brand-300 shadow-sm placeholder:text-brand-300"
                           placeholder="Answer choice" required />
                    <button type="button" @click="options.splice(index, 1)" x-show="options.length > 2"
                            class="rounded-lg px-3 py-2 text-sm text-red-500 hover:bg-red-50">Remove</button>
                </div>
            </template>
        </div>

        @error('options') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        @error('options.*') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <p class="text-sm text-brand-500">Results stay hidden until each person votes. Once votes exist, answer text can no longer change.</p>

    <div class="flex items-center gap-4">
        <x-primary-button>{{ $isEdit ? 'Save changes' : 'Publish poll' }}</x-primary-button>
        <a href="{{ $isEdit ? route('polls.show', $poll) : route('polls.index') }}" class="text-sm font-semibold text-brand-600">Cancel</a>
    </div>
</form>
