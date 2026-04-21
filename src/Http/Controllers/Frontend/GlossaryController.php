<?php

/**
 * Glossary - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Glossary\Http\Controllers\Frontend;

use Contensio\Glossary\Models\GlossaryTerm;
use Contensio\Glossary\Support\GlossaryConfig;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class GlossaryController extends Controller
{
    public function index(Request $request)
    {
        $lang   = app()->getLocale();
        $letter = strtoupper($request->query('letter', ''));
        $letter = (mb_strlen($letter) === 1 && ctype_alpha($letter)) ? $letter : '';

        // Load all published terms with translations
        $all = GlossaryTerm::published()
            ->with('translations')
            ->get()
            ->sortBy(fn ($term) => mb_strtolower($term->title($lang)));

        // Build alphabet index showing which letters have terms
        $available = $all->map(fn ($t) => $t->firstLetter($lang))
            ->unique()
            ->sort()
            ->values();

        // Filter by letter if requested
        $terms = $letter
            ? $all->filter(fn ($t) => $t->firstLetter($lang) === $letter)->values()
            : $all->values();

        // Group by first letter
        $grouped = $terms->groupBy(fn ($t) => $t->firstLetter($lang))
            ->sortKeys();

        $title = GlossaryConfig::pageTitle();

        return view('contensio-glossary::public.index',
            compact('grouped', 'available', 'letter', 'title', 'lang'));
    }

    public function show(string $slug)
    {
        $lang = app()->getLocale();
        $term = GlossaryTerm::published()
            ->where('slug', $slug)
            ->with('translations')
            ->firstOrFail();

        $title = GlossaryConfig::pageTitle();

        return view('contensio-glossary::public.show',
            compact('term', 'lang', 'title'));
    }
}
