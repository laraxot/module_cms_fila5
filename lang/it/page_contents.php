<?php

declare(strict_types=1);

return [
    'fields' => [
        'name' => [
            'label' => 'Nome',
        ],
        'slug' => [
            'label' => 'Indirizzo (slug)',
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
        'empty_heading' => 'Nessun contenuto pagina',
        'empty_description' => 'Non ci sono contenuti da mostrare: rimuovi i filtri attivi.',
    ],
];
