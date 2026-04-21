@extends('contensio::admin.layout')
@section('title', $term ? 'Edit Term' : 'New Term')

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('contensio-glossary.admin.index') }}"
       class="text-gray-400 hover:text-gray-600 transition-colors"><i class="bi bi-arrow-left text-lg"></i></a>
    <h1 class="text-xl font-semibold text-gray-900">{{ $term ? 'Edit Term' : 'New Term' }}</h1>
</div>

@if($errors->any())
    <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
        <ul class="list-disc list-inside space-y-0.5">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<form method="POST"
      action="{{ $term ? route('contensio-glossary.admin.update', $term->id) : route('contensio-glossary.admin.store') }}"
      class="max-w-2xl space-y-6">
    @csrf
    @if($term) @method('PUT') @endif

    {{-- Translations --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-5">
        <h2 class="text-base font-semibold text-gray-900">Content</h2>

        @if($languages->count() > 1)
        <div class="flex gap-1 border-b border-gray-200 mb-5" role="tablist">
            @foreach($languages as $i => $lang)
            <button type="button" role="tab" data-lang="{{ $lang->code }}"
                    class="lang-tab px-4 py-2 text-sm font-medium rounded-t-lg border border-b-0 transition-colors
                           {{ $i === 0 ? 'border-gray-200 bg-white text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                {{ $lang->name }}
                @if($lang->is_default) <span class="text-xs text-gray-400 ml-1">default</span> @endif
            </button>
            @endforeach
        </div>
        @endif

        @foreach($languages as $i => $lang)
        <div class="lang-panel space-y-4 {{ $i > 0 ? 'hidden' : '' }}" data-panel="{{ $lang->code }}">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Term @if($lang->is_default) <span class="text-red-500">*</span> @endif
                </label>
                <input name="translations[{{ $lang->code }}][title]" type="text" maxlength="300"
                       value="{{ old('translations.' . $lang->code . '.title', $translations[$lang->code]?->title ?? '') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent"
                       placeholder="e.g. Application Programming Interface"
                       {{ $lang->is_default ? 'required' : '' }}>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Definition</label>
                <textarea name="translations[{{ $lang->code }}][definition]" rows="5"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent"
                          placeholder="A clear, concise definition of this term...">{{ old('translations.' . $lang->code . '.definition', $translations[$lang->code]?->definition ?? '') }}</textarea>
            </div>

        </div>
        @endforeach
    </div>

    {{-- Identity --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
        <h2 class="text-base font-semibold text-gray-900">Identity</h2>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">URL Slug</label>
            <input type="text" name="slug" maxlength="200"
                   value="{{ old('slug', $term?->slug ?? '') }}"
                   pattern="[a-z0-9\-]*"
                   placeholder="auto-generated from the default term title"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-ember-400 focus:border-transparent">
            <p class="mt-1 text-xs text-gray-400">Leave blank to auto-generate. Only lowercase letters, numbers, and hyphens.</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select name="status"
                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                <option value="published" {{ old('status', $term?->status ?? 'published') === 'published' ? 'selected' : '' }}>Published</option>
                <option value="draft"     {{ old('status', $term?->status) === 'draft'     ? 'selected' : '' }}>Draft</option>
            </select>
        </div>
    </div>

    <div class="flex items-center gap-4">
        <button type="submit"
                class="px-5 py-2.5 bg-ember-500 hover:bg-ember-600 text-white text-sm font-medium rounded-lg transition-colors">
            {{ $term ? 'Save Changes' : 'Create Term' }}
        </button>
        <a href="{{ route('contensio-glossary.admin.index') }}"
           class="text-sm text-gray-500 hover:text-gray-700">Cancel</a>
    </div>
</form>

@if($languages->count() > 1)
<script>
document.querySelectorAll('.lang-tab').forEach(tab => {
    tab.addEventListener('click', function () {
        const lang = this.dataset.lang;
        document.querySelectorAll('.lang-tab').forEach(t => {
            t.classList.toggle('border-gray-200', t.dataset.lang === lang);
            t.classList.toggle('bg-white', t.dataset.lang === lang);
            t.classList.toggle('text-gray-900', t.dataset.lang === lang);
            t.classList.toggle('border-transparent', t.dataset.lang !== lang);
            t.classList.toggle('text-gray-500', t.dataset.lang !== lang);
        });
        document.querySelectorAll('.lang-panel').forEach(p => {
            p.classList.toggle('hidden', p.dataset.panel !== lang);
        });
    });
});
</script>
@endif
@endsection
