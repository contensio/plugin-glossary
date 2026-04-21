<?php

/**
 * Glossary - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Glossary\Support;

use Contensio\Support\PluginOptions;

class GlossaryConfig
{
    private const PLUGIN = 'contensio/plugin-glossary';

    public static function all(): array
    {
        return PluginOptions::get(self::PLUGIN) ?? [];
    }

    public static function pageTitle(): string
    {
        return self::all()['page_title'] ?? 'Glossary';
    }

    public static function pageSlug(): string
    {
        return self::all()['page_slug'] ?? 'glossary';
    }

    /** Whether to auto-link glossary terms in post body content. */
    public static function enableAutoLink(): bool
    {
        return (bool) (self::all()['enable_autolink'] ?? false);
    }

    /**
     * Minimum character length of a term before it is eligible for auto-linking.
     * Prevents very short terms (e.g. "A", "IT") from creating noisy links.
     */
    public static function autoLinkMinLength(): int
    {
        return max(2, (int) (self::all()['autolink_min_length'] ?? 3));
    }

    public static function save(array $data): void
    {
        PluginOptions::save(self::PLUGIN, $data);
    }
}
