<?php

/**
 * Glossary - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Glossary;

use Contensio\Glossary\Support\AutoLinker;
use Contensio\Glossary\Support\GlossaryConfig;
use Contensio\Support\Hook;
use Illuminate\Support\ServiceProvider;

class GlossaryServiceProvider extends ServiceProvider
{
    /**
     * contensio/plugin-glossary -> contensio-glossary
     */
    protected string $ns = 'contensio-glossary';

    public function register(): void {}

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', $this->ns);
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        $this->loadTranslationsFrom(__DIR__ . '/../lang', $this->ns);

        // Admin routes (auth-protected, available immediately)
        $this->loadRoutesFrom(__DIR__ . '/../routes/admin.php');

        // Public routes (loaded after boot so GlossaryConfig slug is available)
        $this->app->booted(function () {
            $this->loadRoutesFrom(__DIR__ . '/../routes/public.php');
        });

        // Settings hub card
        Hook::add('contensio/admin/settings-cards', function () {
            return view($this->ns . '::partials.settings-hub-card')->render();
        });

        // Auto-link glossary terms in post body content
        Hook::addFilter('contensio/content/body', function (string $html): string {
            if (! GlossaryConfig::enableAutoLink()) {
                return $html;
            }
            return AutoLinker::process($html, app()->getLocale());
        });
    }

    public function onInstall(): void {}
    public function onEnable(): void {}
    public function onDisable(): void {}
    public function onUninstall(): void {}
}
