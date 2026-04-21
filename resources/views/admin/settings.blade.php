@extends('contensio::admin.layout')
@section('title', 'Glossary - Settings')

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('contensio-glossary.admin.index') }}"
       class="text-gray-400 hover:text-gray-600 transition-colors"><i class="bi bi-arrow-left text-lg"></i></a>
    <h1 class="text-xl font-semibold text-gray-900">Glossary - Settings</h1>
</div>

@if(session('success'))
    <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
@endif

<form action="{{ route('contensio-glossary.settings.update') }}" method="POST" class="max-w-2xl space-y-6">
    @csrf

    {{-- General --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
        <h2 class="text-base font-semibold text-gray-900 flex items-center gap-2">
            <i class="bi bi-sliders text-gray-400"></i>
            General
        </h2>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Page Title</label>
            <input type="text" name="page_title" maxlength="200"
                   value="{{ old('page_title', $settings['page_title'] ?? 'Glossary') }}"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Page URL Slug</label>
            <div class="flex items-center gap-2">
                <span class="text-sm text-gray-400">{{ url('/') }}/</span>
                <input type="text" name="page_slug" maxlength="100"
                       value="{{ old('page_slug', $settings['page_slug'] ?? 'glossary') }}"
                       class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-ember-400 focus:border-transparent">
            </div>
            <p class="mt-1 text-xs text-gray-400">Changing this will break existing links.</p>
        </div>
    </div>

    {{-- Auto-linking --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
        <h2 class="text-base font-semibold text-gray-900 flex items-center gap-2">
            <i class="bi bi-link-45deg text-gray-400"></i>
            Auto-Linking
        </h2>

        <label class="flex items-start gap-3 cursor-pointer">
            <input type="hidden" name="enable_autolink" value="0">
            <input type="checkbox" name="enable_autolink" value="1"
                   {{ old('enable_autolink', $settings['enable_autolink'] ?? false) ? 'checked' : '' }}
                   class="mt-0.5 w-4 h-4 rounded border-gray-300 text-ember-500 focus:ring-ember-400">
            <div>
                <div class="text-sm font-medium text-gray-700">Auto-link terms in post content</div>
                <div class="text-xs text-gray-400 mt-0.5">The first occurrence of each glossary term in post body text is automatically linked to its glossary page. Existing links, headings, and code blocks are skipped.</div>
            </div>
        </label>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Minimum term length for auto-linking</label>
            <input type="number" name="autolink_min_length" min="2" max="50"
                   value="{{ old('autolink_min_length', $settings['autolink_min_length'] ?? 3) }}"
                   class="w-24 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
            <p class="mt-1 text-xs text-gray-400">Terms shorter than this many characters will not be auto-linked. Prevents noise from very short abbreviations.</p>
        </div>
    </div>

    <button type="submit"
            class="px-5 py-2.5 bg-ember-500 hover:bg-ember-600 text-white text-sm font-medium rounded-lg transition-colors">
        Save Settings
    </button>
</form>
@endsection
