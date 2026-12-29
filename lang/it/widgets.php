<?php

declare(strict_types=1);

return [
    'stats' => [
        'title' => 'Statistiche',
        'total_pages' => 'Totale pagine',
        'published_pages' => 'Pagine Pubblicate',
        'draft_pages' => 'Pagine in Bozza',
        'total_menus' => 'Totale menu',
        'active_menus' => 'Menu Attivi',
    ],
    'recent_pages' => [
        'title' => 'Pagine Recenti',
        'empty' => 'Nessuna pagina recente',
        'view_all' => 'Visualizza tutte',
    ],
    'quick_actions' => [
        'title' => 'Azioni Rapide',
        'create_page' => 'Crea pagina',
        'manage_menus' => 'Gestisci menu',
        'manage_media' => 'Gestisci media',
    ],
    'activity_log' => [
        'title' => 'Log Attività',
        'empty' => 'Nessuna attività recente',
        'actions' => [
            'created' => 'Creato',
            'updated' => 'Aggiornato',
            'deleted' => 'Eliminato',
            'published' => 'Pubblicato',
            'unpublished' => 'Ritirato',
        ],
    ],
    'label' => 'Widgets',
    'plural_label' => 'Widgets (Plurale)',
    'navigation' => [
        'name' => 'Widgets',
        'plural' => 'Widgets',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Widgets',
        'sort' => 1,
        'icon' => 'heroicon-o-rectangle-stack',
    ],
    'fields' => [
        'id' => [
            'label' => 'Identificativo',
            'tooltip' => 'Identificativo univoco del record',
            'helper_text' => '',
            'description' => '',
        ],
        'created_at' => [
            'label' => 'Data creazione',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Ultima modifica',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea widgets',
        ],
        'edit' => [
            'label' => 'Modifica widgets',
        ],
        'delete' => [
            'label' => 'Elimina widgets',
        ],
    ],
];
