<?php

declare(strict_types=1);

return [
    'fields' => [
        'title' => [
            'tooltip' => '',
            'label' => 'Titolo',
        ],
        'social_links' => [
            'tooltip' => '',
            'label' => 'Collegamenti social',
        ],
        'platform' => [
            'tooltip' => '',
            'label' => 'Piattaforma',
        ],
        'url' => [
            'tooltip' => '',
            'label' => 'url',
        ],
    ],
    'label' => 'Social',
    'plural_label' => 'Social (Plurale)',
    'navigation' => [
        'name' => 'Social',
        'plural' => 'Social',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Social',
        'sort' => 1,
        'icon' => 'heroicon-o-rectangle-stack',
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea social',
        ],
        'edit' => [
            'label' => 'Modifica social',
        ],
        'delete' => [
            'label' => 'Elimina social',
        ],
    ],
];
