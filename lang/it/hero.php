<?php

declare(strict_types=1);

return [
    'fields' => [
        'title' => [
            'tooltip' => '',
            'label' => 'Titolo',
        ],
        'subtitle' => [
            'tooltip' => '',
            'label' => 'Sottotitolo',
        ],
        'image' => [
            'tooltip' => '',
            'label' => 'Immagine',
        ],
        'cta_text' => [
            'tooltip' => '',
            'label' => 'Testo dell\'invito all\'azione',
        ],
        'cta_link' => [
            'tooltip' => '',
            'label' => 'Collegamento dell\'invito all\'azione',
        ],
        'background_color' => [
            'tooltip' => '',
            'label' => 'Colore di sfondo',
        ],
        'text_color' => [
            'tooltip' => '',
            'label' => 'Colore del testo',
        ],
        'cta_color' => [
            'tooltip' => '',
            'label' => 'Colore dell\'invito all\'azione',
        ],
    ],
    'label' => 'Hero',
    'plural_label' => 'Hero (Plurale)',
    'navigation' => [
        'name' => 'Hero',
        'plural' => 'Hero',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Hero',
        'sort' => 1,
        'icon' => 'heroicon-o-rectangle-stack',
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea hero',
        ],
        'edit' => [
            'label' => 'Modifica hero',
        ],
        'delete' => [
            'label' => 'Elimina hero',
        ],
    ],
];
