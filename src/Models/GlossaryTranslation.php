<?php

/**
 * Glossary - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Glossary\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GlossaryTranslation extends Model
{
    protected $table = 'contensio_glossary_translations';

    protected $fillable = [
        'term_id',
        'language_code',
        'title',
        'definition',
    ];

    public function term(): BelongsTo
    {
        return $this->belongsTo(GlossaryTerm::class, 'term_id');
    }
}
