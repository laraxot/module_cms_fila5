<?php

declare(strict_types=1);

return [
    'fields' => [
        'title' => [
            'label' => 'Titolo',
        ],
        'parent_id' => [
            'label' => 'Voce superiore',
        ],
    ],
    'actions' => [
        'delete' => [
            'tooltip' => '',
            'icon' => 'delete',
            'label' => 'Elimina',
        ],
        'create' => [
            'label' => 'create',
        ],
        'layout' => [
            'label' => 'Layout',
        ],
        'view' => [
            'label' => 'Visualizza',
        ],
        'edit' => [
            'label' => 'Modifica',
        ],
    ],
    'table' => [
        'empty_heading' => 'Nessun menu',
        'empty_description' => 'Non ci sono voci di menu da mostrare: crea la prima voce o rimuovi i filtri attivi.',
    ],
    'filters' => [
        'parent_id' => [
            'label' => 'Livello',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-bars-3',
    ],
];
