@extends(config('contensio-glossary.public_layout', 'contensio::public.layout'))
@section('title', $title)

@section('content')
<div class="contensio-glossary">

    {{-- Header --}}
    <div style="margin-bottom:2rem;">
        <h1 style="font-size:1.875rem;font-weight:800;color:#111827;margin:0 0 .375rem;">{{ $title }}</h1>
        <p style="color:#6b7280;font-size:1rem;margin:0;">
            {{ $grouped->flatten()->count() }} {{ $grouped->flatten()->count() === 1 ? 'term' : 'terms' }}
            @if($letter) &middot; Letter {{ $letter }} @endif
        </p>
    </div>

    @if($grouped->isEmpty())
        <div style="text-align:center;padding:4rem 1rem;color:#9ca3af;">
            <div style="font-size:3rem;margin-bottom:.75rem;">&#128218;</div>
            No glossary terms found.
        </div>
    @else

    {{-- A-Z alphabet nav --}}
    <div style="display:flex;flex-wrap:wrap;gap:.375rem;margin-bottom:2rem;padding:1rem 1.25rem;background:#f9fafb;border:1px solid #e5e7eb;border-radius:10px;">
        <a href="{{ route('contensio-glossary.public.index') }}"
           style="display:inline-flex;align-items:center;justify-content:center;width:2.125rem;height:2.125rem;border-radius:6px;font-size:.875rem;font-weight:700;text-decoration:none;{{ !$letter ? 'background:#f97316;color:#fff;border:1px solid #f97316;' : 'background:#fff;color:#374151;border:1px solid #e5e7eb;' }}">
            All
        </a>
        @foreach(range('A', 'Z') as $alpha)
            @if($available->contains($alpha))
                <a href="{{ route('contensio-glossary.public.index', ['letter' => $alpha]) }}"
                   style="display:inline-flex;align-items:center;justify-content:center;width:2.125rem;height:2.125rem;border-radius:6px;font-size:.875rem;font-weight:700;text-decoration:none;{{ $letter === $alpha ? 'background:#f97316;color:#fff;border:1px solid #f97316;' : 'background:#fff;color:#374151;border:1px solid #e5e7eb;' }}"
                   onmouseover="{{ ($letter !== $alpha) ? "this.style.background='#fff7ed';this.style.borderColor='#fed7aa'" : '' }}"
                   onmouseout="{{ ($letter !== $alpha) ? "this.style.background='#fff';this.style.borderColor='#e5e7eb'" : '' }}">
                    {{ $alpha }}
                </a>
            @else
                <span style="display:inline-flex;align-items:center;justify-content:center;width:2.125rem;height:2.125rem;border-radius:6px;font-size:.875rem;font-weight:700;color:#d1d5db;">
                    {{ $alpha }}
                </span>
            @endif
        @endforeach
    </div>

    {{-- Term groups --}}
    <div style="display:flex;flex-direction:column;gap:2rem;">
        @foreach($grouped as $groupLetter => $groupTerms)
        <div>
            {{-- Letter heading --}}
            <div style="display:flex;align-items:center;gap:.875rem;margin-bottom:1rem;">
                <span style="display:flex;align-items:center;justify-content:center;width:2.5rem;height:2.5rem;border-radius:8px;background:#f97316;color:#fff;font-size:1.375rem;font-weight:800;flex-shrink:0;">
                    {{ $groupLetter }}
                </span>
                <div style="flex:1;height:1px;background:#e5e7eb;"></div>
            </div>

            {{-- Terms in this group --}}
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:.75rem;">
                @foreach($groupTerms->sortBy(fn($t) => mb_strtolower($t->title($lang))) as $term)
                <a href="{{ route('contensio-glossary.public.show', $term->slug) }}"
                   style="display:block;border:1px solid #e5e7eb;border-radius:10px;padding:1rem 1.125rem;background:#fff;text-decoration:none;transition:box-shadow .15s;"
                   onmouseover="this.style.boxShadow='0 2px 10px rgba(0,0,0,.07)';this.style.borderColor='#fbd5ab'"
                   onmouseout="this.style.boxShadow='none';this.style.borderColor='#e5e7eb'">
                    <div style="font-size:1rem;font-weight:700;color:#111827;margin-bottom:.25rem;">
                        {{ $term->title($lang) }}
                    </div>
                    @if($term->definition($lang))
                        <div style="font-size:.875rem;color:#6b7280;overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;">
                            {{ $term->definition($lang) }}
                        </div>
                    @endif
                </a>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
    @endif

</div>
@endsection
