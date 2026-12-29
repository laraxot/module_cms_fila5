<?php

declare(strict_types=1);

return [
    'fields' => [
        'title' => [
            'tooltip' => '',
            'label' => 'Titolo',
        ],
        'stats' => [
            'tooltip' => '',
            'label' => 'Statistiche',
        ],
        'number' => [
            'tooltip' => '',
            'label' => 'Numero',
        ],
        'label' => [
            'tooltip' => '',
            'label' => 'label',
        ],
    ],
    'label' => 'Stats',
    'plural_label' => 'Stats (Plurale)',
    'navigation' => [
        'name' => 'Stats',
        'plural' => 'Stats',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Stats',
        'sort' => 1,
        'icon' => 'heroicon-o-rectangle-stack',
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea stats',
        ],
        'edit' => [
            'label' => 'Modifica stats',
        ],
        'delete' => [
            'label' => 'Elimina stats',
        ],
    ],
];
