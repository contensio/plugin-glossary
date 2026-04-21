<?php

/**
 * Glossary - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Glossary\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class GlossaryTerm extends Model
{
    protected $table = 'contensio_glossary_terms';

    protected $fillable = ['slug', 'status', 'sort_order'];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    const STATUS_PUBLISHED = 'published';
    const STATUS_DRAFT     = 'draft';

    /* ── Relations ─────────────────────────────────────────────────────── */

    public function translations(): HasMany
    {
        return $this->hasMany(GlossaryTranslation::class, 'term_id');
    }

    /* ── Scopes ────────────────────────────────────────────────────────── */

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_DRAFT);
    }

    /* ── Helpers ───────────────────────────────────────────────────────── */

    /**
     * Get the translation for the given locale, falling back to the default
     * locale and then the first available translation.
     */
    public function translation(?string $lang = null, ?string $default = null): ?GlossaryTranslation
    {
        $lang    = $lang    ?? app()->getLocale();
        $default = $default ?? config('app.locale', 'en');

        return $this->translations->firstWhere('language_code', $lang)
            ?? $this->translations->firstWhere('language_code', $default)
            ?? $this->translations->first();
    }

    public function title(?string $lang = null): string
    {
        return $this->translation($lang)?->title ?? $this->slug;
    }

    public function definition(?string $lang = null): ?string
    {
        return $this->translation($lang)?->definition;
    }

    /** Uppercase first letter of the term title for A-Z grouping. */
    public function firstLetter(?string $lang = null): string
    {
        $title = $this->title($lang);
        if ($title === '') {
            return '#';
        }
        $first = mb_strtoupper(mb_substr($title, 0, 1));
        return ctype_alpha($first) ? $first : '#';
    }

    /** Generate a unique slug, optionally excluding the given ID (for updates). */
    public static function generateSlug(string $title, ?int $exceptId = null): string
    {
        $base = Str::slug($title) ?: 'term';
        $slug = $base;
        $i    = 1;

        while (
            static::where('slug', $slug)
                ->when($exceptId, fn ($q) => $q->where('id', '!=', $exceptId))
                ->exists()
        ) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
