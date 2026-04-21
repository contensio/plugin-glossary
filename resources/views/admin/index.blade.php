@extends('contensio::admin.layout')
@section('title', 'Glossary')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-semibold text-gray-900">Glossary</h1>
    <div class="flex items-center gap-2">
        <a href="{{ route('contensio-glossary.settings.index') }}"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
            <i class="bi bi-gear"></i> Settings
        </a>
        <a href="{{ route('contensio-glossary.public.index') }}" target="_blank"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
            <i class="bi bi-box-arrow-up-right"></i> View glossary
        </a>
        <a href="{{ route('contensio-glossary.admin.create') }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 bg-ember-500 hover:bg-ember-600 text-white text-sm font-medium rounded-lg transition-colors">
            <i class="bi bi-plus-lg"></i> New term
        </a>
    </div>
</div>

@if(session('success'))
    <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
@endif

{{-- Status tabs --}}
<div class="flex gap-1 mb-4 border-b border-gray-200">
    @foreach(['all' => 'All', 'published' => 'Published', 'draft' => 'Draft'] as $key => $label)
    <a href="{{ route('contensio-glossary.admin.index', ['status' => $key, 'search' => $search]) }}"
       class="px-4 py-2 text-sm font-medium border-b-2 -mb-px transition-colors {{ $status === $key ? 'border-ember-500 text-ember-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
        {{ $label }} <span class="ml-1 text-xs {{ $status === $key ? 'text-ember-400' : 'text-gray-400' }}">{{ $counts[$key] }}</span>
    </a>
    @endforeach
</div>

{{-- Search --}}
<form method="GET" class="flex gap-3 mb-4">
    <input type="hidden" name="status" value="{{ $status }}">
    <input type="text" name="search" value="{{ $search }}" placeholder="Search terms..."
           class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
    <button type="submit" class="px-4 py-2 bg-ember-500 hover:bg-ember-600 text-white text-sm font-medium rounded-lg transition-colors">Search</button>
    @if($search)
        <a href="{{ route('contensio-glossary.admin.index', ['status' => $status]) }}"
           class="px-3 py-2 border border-gray-300 text-gray-600 text-sm rounded-lg hover:bg-gray-50 transition-colors">Clear</a>
    @endif
</form>

<div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
    @if($terms->isEmpty())
        <div class="px-6 py-16 text-center text-gray-400">
            <i class="bi bi-journal-text text-4xl block mb-3"></i>
            No terms found.
            @if(!$search)
                <div class="mt-3">
                    <a href="{{ route('contensio-glossary.admin.create') }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 bg-ember-500 hover:bg-ember-600 text-white text-sm font-medium rounded-lg transition-colors">
                        <i class="bi bi-plus-lg"></i> Add your first term
                    </a>
                </div>
            @endif
        </div>
    @else
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Term</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Slug</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Languages</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($terms as $term)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <span class="font-medium text-gray-900">{{ $term->title($defaultLang) }}</span>
                        @if($term->translations->count() > 1)
                            <span class="ml-1.5 text-xs text-gray-400">+{{ $term->translations->count() - 1 }} lang</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 font-mono text-xs text-gray-400">{{ $term->slug }}</td>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap gap-1">
                            @foreach($term->translations as $t)
                                <span class="inline-block bg-gray-100 text-gray-500 rounded px-1.5 py-0.5 text-xs uppercase">{{ $t->language_code }}</span>
                            @endforeach
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $term->status === 'published' ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-yellow-50 text-yellow-700 border border-yellow-200' }}">
                            {{ ucfirst($term->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('contensio-glossary.admin.edit', $term->id) }}"
                               class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                Edit
                            </a>
                            <form action="{{ route('contensio-glossary.admin.destroy', $term->id) }}" method="POST"
                                  onsubmit="return confirm('Delete this term?')">
                                @csrf @method('DELETE')
                                <button class="inline-flex items-center px-2 py-1.5 text-xs text-red-600 border border-red-200 rounded-lg hover:bg-red-50 transition-colors">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if($terms->hasPages())
            <div class="px-4 py-3 border-t border-gray-100">{{ $terms->links() }}</div>
        @endif
    @endif
</div>
@endsection
