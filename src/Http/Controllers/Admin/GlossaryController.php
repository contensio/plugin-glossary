<?php

/**
 * Glossary - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Glossary\Http\Controllers\Admin;

use Contensio\Glossary\Models\GlossaryTerm;
use Contensio\Glossary\Models\GlossaryTranslation;
use Contensio\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Validation\Rule;

class GlossaryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status', 'all');

        $terms = GlossaryTerm::with('translations')
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->when($search, function ($q) use ($search) {
                $q->whereHas('translations', fn ($t) => $t->where('title', 'like', '%' . $search . '%'));
            })
            ->orderBy('id')
            ->paginate(50)
            ->withQueryString();

        $defaultLang = $this->defaultLangCode();

        $counts = [
            'all'       => GlossaryTerm::count(),
            'published' => GlossaryTerm::published()->count(),
            'draft'     => GlossaryTerm::draft()->count(),
        ];

        return view('contensio-glossary::admin.index',
            compact('terms', 'search', 'status', 'counts', 'defaultLang'));
    }

    public function create()
    {
        $languages    = $this->languages();
        $term         = null;
        $translations = [];

        return view('contensio-glossary::admin.form',
            compact('term', 'languages', 'translations'));
    }

    public function store(Request $request)
    {
        $languages   = $this->languages();
        $defaultCode = $languages->firstWhere('is_default', true)?->code ?? 'en';

        $request->validate([
            'slug'                                    => ['nullable', 'string', 'max:200', 'regex:/^[a-z0-9\-]*$/'],
            'status'                                  => ['required', Rule::in(['published', 'draft'])],
            'translations.' . $defaultCode . '.title' => ['required', 'string', 'max:300'],
        ]);

        $defaultTitle = strip_tags(trim($request->input('translations.' . $defaultCode . '.title', '')));
        $slug = trim($request->input('slug', '')) ?: GlossaryTerm::generateSlug($defaultTitle);
        $slug = GlossaryTerm::generateSlug($defaultTitle, null); // ensure unique

        // Re-use provided slug if given and unique
        $rawSlug = trim($request->input('slug', ''));
        if ($rawSlug && ! GlossaryTerm::where('slug', $rawSlug)->exists()) {
            $slug = $rawSlug;
        }

        $term = GlossaryTerm::create([
            'slug'   => $slug,
            'status' => $request->input('status'),
        ]);

        $this->saveTranslations($term->id, $request->input('translations', []));

        return redirect()->route('contensio-glossary.admin.index')
            ->with('success', 'Term created.');
    }

    public function edit(int $id)
    {
        $term         = GlossaryTerm::with('translations')->findOrFail($id);
        $languages    = $this->languages();
        $translations = [];

        foreach ($languages as $lang) {
            $translations[$lang->code] = $term->translations->firstWhere('language_code', $lang->code);
        }

        return view('contensio-glossary::admin.form',
            compact('term', 'languages', 'translations'));
    }

    public function update(Request $request, int $id)
    {
        $term        = GlossaryTerm::findOrFail($id);
        $languages   = $this->languages();
        $defaultCode = $languages->firstWhere('is_default', true)?->code ?? 'en';

        $request->validate([
            'slug'                                    => ['nullable', 'string', 'max:200', 'regex:/^[a-z0-9\-]*$/',
                Rule::unique('contensio_glossary_terms', 'slug')->ignore($id)],
            'status'                                  => ['required', Rule::in(['published', 'draft'])],
            'translations.' . $defaultCode . '.title' => ['required', 'string', 'max:300'],
        ]);

        $defaultTitle = strip_tags(trim($request->input('translations.' . $defaultCode . '.title', '')));
        $rawSlug      = trim($request->input('slug', ''));
        $slug         = $rawSlug ?: GlossaryTerm::generateSlug($defaultTitle, $id);

        $term->update([
            'slug'   => $slug,
            'status' => $request->input('status'),
        ]);

        $this->saveTranslations($term->id, $request->input('translations', []));

        return redirect()->route('contensio-glossary.admin.index')
            ->with('success', 'Term updated.');
    }

    public function destroy(int $id)
    {
        GlossaryTerm::findOrFail($id)->delete(); // translations cascade via FK
        return back()->with('success', 'Term deleted.');
    }

    /* ── Private helpers ────────────────────────────────────────────────── */

    private function languages()
    {
        try {
            return Language::where('is_active', true)
                ->orderByDesc('is_default')
                ->orderBy('position')
                ->get();
        } catch (\Throwable) {
            return collect([
                (object) ['code' => 'en', 'name' => 'English', 'is_default' => true],
            ]);
        }
    }

    private function defaultLangCode(): string
    {
        try {
            return Language::where('is_active', true)->where('is_default', true)->value('code') ?? 'en';
        } catch (\Throwable) {
            return 'en';
        }
    }

    private function saveTranslations(int $termId, array $translations): void
    {
        foreach ($translations as $code => $t) {
            $title = strip_tags(trim($t['title'] ?? ''));
            if ($title === '') {
                continue;
            }
            GlossaryTranslation::updateOrCreate(
                ['term_id' => $termId, 'language_code' => $code],
                [
                    'title'      => $title,
                    'definition' => isset($t['definition']) && trim($t['definition']) !== ''
                                        ? trim($t['definition'])
                                        : null,
                ]
            );
        }
    }
}
