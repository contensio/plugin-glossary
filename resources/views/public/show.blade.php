@extends(config('contensio-glossary.public_layout', 'contensio::public.layout'))
@section('title', $term->title($lang) . ' - ' . $title)

@section('content')
<div class="contensio-glossary-term" style="max-width:720px;margin:0 auto;">

    {{-- Breadcrumb --}}
    <div style="margin-bottom:1.5rem;">
        <a href="{{ route('contensio-glossary.public.index') }}"
           style="font-size:.9rem;color:#6b7280;text-decoration:none;display:inline-flex;align-items:center;gap:.375rem;">
            <i class="bi bi-arrow-left"></i> {{ $title }}
        </a>
    </div>

    <div style="border:1px solid #e5e7eb;border-radius:14px;background:#fff;overflow:hidden;">

        {{-- Letter badge + term title --}}
        <div style="padding:2rem 2rem 1.5rem;border-bottom:1px solid #f3f4f6;">
            <div style="display:flex;align-items:flex-start;gap:1.25rem;">
                <div style="width:3rem;height:3rem;border-radius:10px;background:#f97316;color:#fff;font-size:1.5rem;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    {{ $term->firstLetter($lang) }}
                </div>
                <div>
                    <h1 style="font-size:1.75rem;font-weight:800;color:#111827;margin:0 0 .25rem;line-height:1.25;">
                        {{ $term->title($lang) }}
                    </h1>
                    <div style="font-size:.8125rem;color:#9ca3af;font-family:monospace;">
                        /{{ $term->slug }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Definition --}}
        <div style="padding:1.75rem 2rem;">
            @if($term->definition($lang))
                <div style="font-size:1.0625rem;line-height:1.75;color:#374151;">
                    {!! nl2br(e($term->definition($lang))) !!}
                </div>
            @else
                <p style="color:#9ca3af;font-style:italic;">No definition available.</p>
            @endif
        </div>

        {{-- Navigation footer --}}
        <div style="padding:1rem 2rem;border-top:1px solid #f3f4f6;display:flex;justify-content:flex-end;">
            <a href="{{ route('contensio-glossary.public.index', ['letter' => $term->firstLetter($lang)]) }}"
               style="font-size:.9rem;color:#f97316;text-decoration:none;display:inline-flex;align-items:center;gap:.375rem;">
                More {{ $term->firstLetter($lang) }} terms <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

</div>
@endsection
