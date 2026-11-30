<?php

declare(strict_types=1);

return [
    'fields' => [
        'title' => [
            'tooltip' => '',
<<<<<<< HEAD
        ],
        'social_links' => [
            'tooltip' => '',
        ],
        'platform' => [
            'tooltip' => '',
        ],
        'url' => [
            'tooltip' => '',
=======
            'label' => 'title',
        ],
        'social_links' => [
            'tooltip' => '',
            'label' => 'social_links',
        ],
        'platform' => [
            'tooltip' => '',
            'label' => 'platform',
        ],
        'url' => [
            'tooltip' => '',
            'label' => 'url',
>>>>>>> laraxot/dev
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
            'label' => 'Crea Social',
        ],
        'edit' => [
            'label' => 'Modifica Social',
        ],
        'delete' => [
            'label' => 'Elimina Social',
        ],
    ],
];
