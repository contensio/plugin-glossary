<?php

/**
 * Glossary - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Glossary\Support;

use Contensio\Glossary\Models\GlossaryTerm;

class AutoLinker
{
    /**
     * Replace the first occurrence of each published glossary term in $html
     * with an anchor link pointing to the glossary page.
     *
     * - Skips text already inside <a>, <h1>-<h6>, <code>, <pre> tags.
     * - Sorts terms longest-first to prevent partial matches.
     * - Replaces only the first occurrence of each term per page.
     */
    public static function process(string $html, string $lang): string
    {
        if (trim($html) === '') {
            return $html;
        }

        $minLen = GlossaryConfig::autoLinkMinLength();
        $slug   = GlossaryConfig::pageSlug();
        $base   = url('/' . $slug);

        // Load all published terms with translations for this locale (cached per request).
        static $cache = [];
        if (! isset($cache[$lang])) {
            try {
                $cache[$lang] = GlossaryTerm::published()
                    ->with('translations')
                    ->get()
                    ->map(fn ($term) => [
                        'title' => $term->title($lang),
                        'slug'  => $term->slug,
                    ])
                    ->filter(fn ($t) => mb_strlen($t['title']) >= $minLen)
                    ->sortByDesc(fn ($t) => mb_strlen($t['title']))
                    ->values()
                    ->all();
            } catch (\Throwable) {
                $cache[$lang] = [];
            }
        }

        $terms = $cache[$lang];
        if (empty($terms)) {
            return $html;
        }

        // Split the HTML on "protected" segments: existing anchors, headings, code/pre blocks.
        // Odd-indexed parts in the split array are the protected segments; even parts are plain.
        $protected = '(<a[\s\S]*?<\/a>|<h[1-6][\s\S]*?<\/h[1-6]>|<(?:code|pre)[\s\S]*?<\/(?:code|pre)>)';
        $parts     = preg_split('/' . $protected . '/i', $html, -1, PREG_SPLIT_DELIM_CAPTURE);

        $result = '';
        foreach ($parts as $i => $part) {
            if ($i % 2 === 1) {
                // Protected segment - pass through unchanged.
                $result .= $part;
                continue;
            }

            // Plain segment - replace first occurrence of each term.
            foreach ($terms as $term) {
                $escaped = preg_quote($term['title'], '/');
                $url     = e($base . '/' . $term['slug']);
                $part    = preg_replace(
                    '/(?<![a-zA-Z0-9\-])(' . $escaped . ')(?![a-zA-Z0-9\-])/ui',
                    '<a href="' . $url . '" class="contensio-glossary-link">$1</a>',
                    $part,
                    1   // first occurrence only
                );
            }

            $result .= $part;
        }

        return $result;
    }
}
