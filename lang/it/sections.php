<?php

declare(strict_types=1);

return [
    'fields' => [
        'name' => [
            'label' => 'Nome',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'slug' => [
            'label' => 'Indirizzo (slug)',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'class' => [
            'label' => 'Classi CSS',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'id' => [
            'label' => 'ID HTML',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'background_color' => [
            'label' => 'Colore sfondo',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'text_color' => [
            'label' => 'Colore testo',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'blocks' => [
        'logo' => [
            'title' => 'Logo',
            'fields' => [
                'image' => 'Immagine',
                'alt' => 'Testo alternativo',
                'height' => 'Altezza',
            ],
        ],
        'navigation' => [
            'title' => 'Navigazione',
            'fields' => [
                'items' => 'Voci Menu',
                'label' => 'Etichetta',
                'url' => 'URL',
                'target' => 'Target',
                'is_active' => 'Attivo',
            ],
        ],
        'actions' => [
            'title' => 'Azioni',
            'fields' => [
                'items' => 'Bottoni',
                'label' => 'Etichetta',
                'url' => 'URL',
                'type' => 'Tipo',
            ],
            'types' => [
                'primary' => 'Primario',
                'secondary' => 'Secondario',
                'outline' => 'Outline',
                'link' => 'Link',
            ],
        ],
    ],
    'sections' => [
        'info' => 'Informazioni',
        'style' => 'Stile',
        'content' => 'Contenuti',
    ],
    'label' => 'Sezioni',
    'plural_label' => 'Sezioni',
    'navigation' => [
        'name' => 'Sezioni',
        'plural' => 'Sezioni',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Sezioni',
        'sort' => 1,
        'icon' => 'heroicon-o-rectangle-stack',
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea sezioni',
        ],
        'edit' => [
            'label' => 'Modifica sezioni',
        ],
        'delete' => [
            'label' => 'Elimina sezioni',
        ],
        'layout' => [
            'label' => 'Layout',
        ],
        'view' => [
            'label' => 'Visualizza',
        ],
    ],
    'preview' => [
        'empty' => 'Nessun contenuto disponibile per questa sezione',
        'no_blocks' => 'Nessun blocco configurato per questa sezione',
        'no_translation' => 'Nessuna traduzione disponibile per la lingua corrente',
    ],
    'table' => [
        'empty_heading' => 'Nessuna sezione',
        'empty_description' => 'Non ci sono sezioni da mostrare: crea la prima sezione.',
    ],
];
