<?php

declare(strict_types=1);

return [
    'fields' => [
        'title' => [
            'tooltip' => '',
            'label' => 'Titolo',
        ],
        'links' => [
            'tooltip' => '',
            'label' => 'Collegamenti',
        ],
        'platform' => [
            'tooltip' => '',
            'label' => 'Piattaforma',
        ],
        'url' => [
            'tooltip' => '',
            'label' => 'url',
        ],
        'icon' => [
            'tooltip' => '',
            'label' => 'Icona',
        ],
    ],
    'label' => 'Social Links',
    'plural_label' => 'Social Links (Plurale)',
    'navigation' => [
        'name' => 'Social Links',
        'plural' => 'Social Links',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Social Links',
        'sort' => 1,
        'icon' => 'heroicon-o-rectangle-stack',
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea social links',
        ],
        'edit' => [
            'label' => 'Modifica social links',
        ],
        'delete' => [
            'label' => 'Elimina social links',
        ],
    ],
];
