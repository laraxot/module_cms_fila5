<?php

declare(strict_types=1);

return [
    'logo' => [
        'label' => 'Logo',
        'fields' => [
            'image' => 'Immagine',
            'alt' => 'Testo alternativo',
            'text' => 'Testo logo',
            'type' => 'Tipo logo',
            'width' => 'Larghezza',
            'height' => 'Altezza',
            'url' => 'Link',
        ],
    ],
    'navigation' => [
        'label' => 'Navigazione',
        'fields' => [
            'items' => 'Voci Menu',
            'label' => 'Etichetta',
            'url' => 'URL',
            'type' => 'Tipo',
            'style' => 'Stile',
            'children' => 'Sottomenu',
            'alignment' => 'Allineamento',
            'orientation' => 'Orientamento',
        ],
    ],
    'header_nav' => [
        'label' => 'Navigazione Header',
        'fields' => [
            'label' => 'Etichetta',
            'url' => 'URL',
            'data_element' => 'Data element',
            'nav_group' => 'Gruppo navigazione',
            'type' => 'Tipo',
            'order' => 'Ordine',
            'enabled' => 'Abilitato',
            'visible' => 'Visibile',
            'active_patterns' => 'Pattern Active',
            'children' => 'Sottomenu',
        ],
    ],
    'actions' => [
        'label' => 'Azioni',
        'fields' => [
            'items' => 'Elementi',
            'label' => 'Etichetta',
            'url' => 'URL',
            'style' => 'Stile',
            'icon' => 'Icona',
            'size' => 'Dimensione',
            'alignment' => 'Allineamento',
            'gap' => 'Spaziatura',
        ],
    ],
    'social_links' => [
        'label' => 'Link Social',
        'fields' => [
            'title' => 'Titolo',
            'links' => 'Link Social',
            'platform' => 'Piattaforma',
            'url' => 'URL',
            'icon' => 'Icona',
        ],
    ],
    'quick_links' => [
        'label' => 'Link Rapidi',
        'fields' => [
            'title' => 'Titolo',
            'links' => 'Link',
            'label' => 'Etichetta',
            'url' => 'URL',
            'target' => 'Target',
        ],
    ],
    'newsletter' => [
        'label' => 'Newsletter',
        'fields' => [
            'title' => 'Titolo',
            'description' => 'Descrizione',
            'button_text' => 'Testo pulsante',
            'placeholder' => 'Placeholder Email',
            'success_message' => 'Messaggio di successo',
            'error_message' => 'Messaggio di errore',
        ],
    ],
    'links' => [
        'label' => 'Menu Link',
        'fields' => [
            'title' => 'Titolo',
            'links' => 'Link',
            'label' => 'Etichetta',
            'url' => 'URL',
            'target' => 'Target',
            'icon' => 'Icona',
        ],
    ],
    'contact' => [
        'label' => 'Contatti',
        'fields' => [
            'title' => 'Titolo',
            'description' => 'Descrizione',
            'email' => 'Email',
            'phone' => 'Telefono',
            'address' => 'Indirizzo',
            'map_url' => 'URL Mappa',
        ],
    ],
    'info' => [
        'label' => 'Informazioni',
        'fields' => [
            'title' => 'Titolo',
            'description' => 'Descrizione',
            'logo' => 'Logo',
            'copyright' => 'Copyright',
        ],
    ],
    'hero' => [
        'label' => 'Hero',
        'fields' => [
            'title' => 'Titolo',
            'subtitle' => 'Sottotitolo',
            'image' => 'Immagine di sfondo',
            'cta_text' => 'Testo pulsante',
            'cta_link' => 'Link pulsante',
            'background_color' => 'Colore sfondo',
            'text_color' => 'Colore testo',
            'cta_color' => 'Colore pulsante',
        ],
    ],
    'rich_text' => [
        'label' => 'Testo formattato',
        'fields' => [
            'content' => 'Contenuto',
            'style' => 'Stile',
        ],
    ],
    'features' => [
        'label' => 'Features',
        'fields' => [
            'title' => 'Titolo',
            'sections' => 'Sezioni',
            'section_title' => 'Titolo sezione',
            'description' => 'Descrizione',
            'icon' => 'Icona',
        ],
    ],
    'stats' => [
        'label' => 'Statistiche',
        'fields' => [
            'title' => 'Titolo',
            'stats' => 'Statistiche',
            'number' => 'Numero',
            'label' => 'Etichetta',
        ],
    ],
    'label' => 'Blocks',
    'plural_label' => 'Blocks (Plurale)',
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
];
