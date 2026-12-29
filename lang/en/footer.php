<?php

declare(strict_types=1);

return [
    'sections' => [
        'background' => [
            'heading' => 'Background',
            'description' => 'Colour and image behind the content.',
        ],
        'layout' => [
            'heading' => 'Template and style',
            'description' => 'View used by the site and extra CSS classes.',
        ],
    ],
    'fields' => [
        'view' => [
            'label' => 'Template',
            'tooltip' => 'Select the view to display',
            'helper_text' => '',
            'description' => '',
        ],
        'background_color' => [
            'label' => 'Background colour',
        ],
        'background' => [
            'label' => 'Background image',
        ],
        'overlay_color' => [
            'label' => 'Overlay colour',
        ],
        'overlay_opacity' => [
            'label' => 'Overlay opacity (%)',
        ],
        'class' => [
            'label' => 'CSS class',
        ],
        'style' => [
            'label' => 'Inline style',
        ],
    ],
    'actions' => [
        'updateAction' => [
            'label' => 'Save changes',
            'tooltip' => '',
            'color' => 'primary',
        ],
    ],
    'navigation' => [
        'label' => 'Footer',
        'plural_label' => 'Missing Navigation Plural Label',
        'group' => [
            'name' => 'General',
            'description' => 'General settings',
        ],
        'icon' => 'heroicon-o-puzzle-piece',
        'sort' => 100,
    ],
    'label' => 'Footer',
    'plural_label' => 'Footer',
    'messages' => [
        'saved' => 'Settings saved',
        'error' => 'Could not save the settings',
    ],
    'title' => 'Site footer',
];
