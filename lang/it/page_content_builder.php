<?php

declare(strict_types=1);

return [
    'fields' => [
        'blocks' => [
            'label' => 'Blocchi',
            'tooltip' => '',
        ],
        'content_blocks' => [
            'tooltip' => '',
            'label' => 'Blocchi di contenuto',
        ],
        'sidebar_blocks' => [
            'tooltip' => '',
            'label' => 'Blocchi della barra laterale',
        ],
        'footer_blocks' => [
            'tooltip' => '',
            'label' => 'Blocchi del piè di pagina',
        ],
        'content' => [
            'tooltip' => '',
        ],
        'view' => [
            'label' => 'Modello',
        ],
    ],
    'label' => 'Page Content Builder',
    'plural_label' => 'Page Content Builder (Plurale)',
    'navigation' => [
        'name' => 'Page Content Builder',
        'plural' => 'Page Content Builder',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Page Content Builder',
        'sort' => 1,
        'icon' => 'heroicon-o-rectangle-stack',
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea page content builder',
        ],
        'edit' => [
            'label' => 'Modifica page content builder',
        ],
        'delete' => [
            'label' => 'Elimina page content builder',
        ],
    ],
    'messages' => [
        'block_unavailable' => [
            'title' => 'Blocco non disponibile',
            'body' => 'Il blocco ":block" non può essere caricato e non è mostrato nell\'editor. Controllare il log prima di salvare.',
        ],
    ],
    'blocks' => [
        'actions' => 'Pulsanti',
        'contact' => 'Contatti',
        'cta' => 'Invito all\'azione',
        'feature_sections' => 'Sezioni in evidenza',
        'header_nav' => 'Barra di navigazione',
        'hero' => 'Apertura (hero)',
        'info' => 'Informazioni',
        'links' => 'Link',
        'logo' => 'Logo',
        'navigation' => 'Navigazione',
        'newsletter' => 'Newsletter',
        'paragraph' => 'Paragrafo',
        'quick_links' => 'Link rapidi',
        'social' => 'Social',
        'social_links' => 'Link ai social',
        'stats' => 'Numeri',
        'map' => 'Mappa',
        'category' => 'Categoria',
        'heading' => 'Intestazione',
        'image' => 'Immagine',
        'image_spatie' => 'Immagine da archivio',
        'images_gallery' => 'Galleria di immagini',
        'page' => 'Pagina',
        'post' => 'Articolo',
        'slider' => 'Slider',
        'title' => 'Titolo',
        'video_spatie' => 'Video da archivio',
    ],
    'add_block' => 'Aggiungi blocco',
];
