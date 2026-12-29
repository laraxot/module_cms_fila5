<?php

declare(strict_types=1);

return [
    'sections' => [
        'background' => [
            'heading' => 'Sfondo',
            'description' => 'Colore e immagine dietro il contenuto.',
        ],
        'layout' => [
            'heading' => 'Modello e stile',
            'description' => 'Vista usata dal sito e classi CSS aggiuntive.',
        ],
    ],
    'fields' => [
        'view' => [
            'label' => 'Modello',
            'tooltip' => 'Seleziona la visualizzazione da mostrare',
            'helper_text' => '',
            'description' => '',
        ],
        'background_color' => [
            'label' => 'Colore di sfondo',
        ],
        'background' => [
            'label' => 'Immagine di sfondo',
        ],
        'overlay_color' => [
            'label' => 'Colore di sovrapposizione',
        ],
        'overlay_opacity' => [
            'label' => 'Opacità della sovrapposizione (%)',
        ],
        'class' => [
            'label' => 'Classe CSS',
        ],
        'style' => [
            'label' => 'Stile in linea',
        ],
    ],
    'actions' => [
        'updateAction' => [
            'label' => 'Salva modifiche',
            'tooltip' => '',
            'color' => 'primary',
        ],
    ],
    'label' => 'Piè di pagina',
    'plural_label' => 'Piè di pagina',
    'navigation' => [
        'name' => 'Footer',
        'plural' => 'Footer',
        'group' => [
            'name' => 'Generale',
            'description' => 'Impostazioni generali',
        ],
        'label' => 'Piè di pagina',
        'sort' => 1,
        'icon' => 'heroicon-o-rectangle-stack',
    ],
    'messages' => [
        'saved' => 'Impostazioni salvate',
        'error' => 'Errore durante il salvataggio',
    ],
    'title' => 'Piè di pagina del sito',
];
