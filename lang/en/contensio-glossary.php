<?php

return [

    'public' => [
        'all_terms'       => 'All Terms',
        'no_terms'        => 'No glossary terms found.',
        'terms'           => 'terms',
        'term'            => 'term',
        'letter'          => 'Letter',
        'more_terms'      => 'More :letter terms',
        'no_definition'   => 'No definition available.',
        'back_to_glossary'=> 'Back to Glossary',
    ],

    'admin' => [
        'title'           => 'Glossary',
        'new_term'        => 'New term',
        'edit_term'       => 'Edit Term',
        'create_term'     => 'Create Term',
        'save_changes'    => 'Save Changes',
        'cancel'          => 'Cancel',
        'no_terms'        => 'No terms found.',
        'add_first'       => 'Add your first term',
        'term_created'    => 'Term created.',
        'term_updated'    => 'Term updated.',
        'term_deleted'    => 'Term deleted.',
        'delete_confirm'  => 'Delete this term?',
        'search'          => 'Search terms...',
        'clear'           => 'Clear',
        'view_glossary'   => 'View glossary',
    ],

    'form' => [
        'term'            => 'Term',
        'definition'      => 'Definition',
        'slug'            => 'URL Slug',
        'slug_hint'       => 'Leave blank to auto-generate. Only lowercase letters, numbers, and hyphens.',
        'status'          => 'Status',
        'published'       => 'Published',
        'draft'           => 'Draft',
        'content_section' => 'Content',
        'identity_section'=> 'Identity',
        'default_lang'    => 'default',
        'required'        => 'required',
    ],

    'settings' => [
        'page_title'             => 'Page Title',
        'page_slug'              => 'Page URL Slug',
        'page_slug_hint'         => 'Changing this will break existing links.',
        'enable_autolink'        => 'Auto-link terms in post content',
        'enable_autolink_hint'   => 'The first occurrence of each glossary term in post body text is automatically linked to its glossary page. Existing links, headings, and code blocks are skipped.',
        'autolink_min_length'    => 'Minimum term length for auto-linking',
        'autolink_min_length_hint'=> 'Terms shorter than this many characters will not be auto-linked.',
        'save'                   => 'Save Settings',
        'saved'                  => 'Settings saved.',
        'general_section'        => 'General',
        'autolink_section'       => 'Auto-Linking',
    ],

];
