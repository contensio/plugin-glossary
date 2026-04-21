<?php

/**
 * Glossary - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Glossary\Http\Controllers\Admin;

use Contensio\Glossary\Support\GlossaryConfig;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = GlossaryConfig::all();
        return view('contensio-glossary::admin.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'page_title'          => 'nullable|string|max:200',
            'page_slug'           => 'nullable|string|max:100|regex:/^[a-z0-9\-]+$/',
            'autolink_min_length' => 'nullable|integer|min:2|max:50',
        ]);

        GlossaryConfig::save([
            'page_title'          => strip_tags(trim($request->input('page_title', 'Glossary'))),
            'page_slug'           => trim($request->input('page_slug', 'glossary')) ?: 'glossary',
            'enable_autolink'     => $request->boolean('enable_autolink'),
            'autolink_min_length' => (int) $request->input('autolink_min_length', 3),
        ]);

        return back()->with('success', 'Settings saved.');
    }
}
