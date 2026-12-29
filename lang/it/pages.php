<?php

declare(strict_types=1);

return [
    'fields' => [
        'title' => [
            'label' => 'Titolo',
        ],
        'slug' => [
            'label' => 'Indirizzo (slug)',
        ],
        'description' => [
            'label' => 'Descrizione',
        ],
        'middleware' => [
            'label' => 'Middleware',
        ],
    ],
    'actions' => [
        'delete' => [
            'tooltip' => '',
            'icon' => 'delete',
            'label' => 'Elimina',
        ],
        'edit' => [
            'icon' => 'edit',
            'label' => 'Modifica',
        ],
        'create' => [
            'label' => 'Crea',
        ],
        'layout' => [
            'label' => 'Layout',
        ],
        'view' => [
            'label' => 'Visualizza',
        ],
    ],
    'table' => [
        'empty_heading' => 'Nessuna pagina',
        'empty_description' => 'Non ci sono pagine da mostrare: crea la prima pagina o rimuovi i filtri attivi.',
    ],
    'filters' => [
        'middleware' => [
            'label' => 'Middleware',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-document-text',
    ],
];
