<?php

declare(strict_types=1);

return [
    'fields' => [
        'title' => [
            'label' => 'Titolo',
        ],
        'description' => [
            'label' => 'Descrizione',
        ],
        'slug' => [
            'label' => 'Indirizzo (slug)',
        ],
        'disk' => [
            'label' => 'Archivio',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea',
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
        'delete' => [
            'label' => 'Elimina',
        ],
    ],
    'table' => [
        'empty_heading' => 'Nessun allegato',
        'empty_description' => 'Non ci sono allegati da mostrare: carica il primo allegato o rimuovi i filtri attivi.',
    ],
    'filters' => [
        'disk' => [
            'label' => 'Disco',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-paper-clip',
    ],
];
