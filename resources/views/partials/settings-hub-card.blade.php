{{-- Settings hub card for Glossary plugin --}}
@php
    try {
        $glossaryTotal     = \Contensio\Glossary\Models\GlossaryTerm::count();
        $glossaryPublished = \Contensio\Glossary\Models\GlossaryTerm::published()->count();
    } catch (\Throwable) {
        $glossaryTotal     = 0;
        $glossaryPublished = 0;
    }
@endphp
<div class="bg-white border border-gray-200 rounded-xl p-5">
    <div class="flex items-center justify-between mb-3">
        <h3 class="text-sm font-semibold text-gray-900 flex items-center gap-2">
            <i class="bi bi-journal-text text-gray-400"></i>
            Glossary
        </h3>
        <a href="{{ route('contensio-glossary.settings.index') }}"
           class="text-xs text-ember-500 hover:text-ember-600">Settings</a>
    </div>
    <div class="grid grid-cols-2 gap-3 mb-3 text-sm">
        <div>
            <div class="text-xl font-bold text-green-600">{{ $glossaryPublished }}</div>
            <div class="text-xs text-gray-500">Published</div>
        </div>
        <div>
            <div class="text-xl font-bold text-gray-900">{{ $glossaryTotal }}</div>
            <div class="text-xs text-gray-500">Total</div>
        </div>
    </div>
    <a href="{{ route('contensio-glossary.admin.index') }}"
       class="block w-full px-3 py-1.5 text-xs text-center border border-gray-200 text-gray-600 rounded-lg hover:bg-gray-50 transition-colors">
        Manage Terms
    </a>
</div>
