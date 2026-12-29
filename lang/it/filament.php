<?php

declare(strict_types=1);

return [
    'resources' => [
        'section' => [
            'label' => 'Sezione',
            'plural' => 'Sezioni',
            'navigation' => [
                'label' => 'Sezioni',
                'icon' => 'heroicon-o-rectangle-stack',
            ],
        ],
    ],
    'blocks' => [
        'footer' => [
            'label' => 'Footer',
            'info' => [
                'label' => 'Info Footer',
                'fields' => [
                    'logo' => 'Logo Footer',
                    'company_name' => 'Nome azienda',
                    'description' => 'Descrizione',
                    'email' => 'Email',
                    'phone' => 'Telefono',
                    'address' => 'Indirizzo',
                ],
            ],
            'links' => [
                'label' => 'Link Footer',
                'fields' => [
                    'title' => 'Titolo sezione',
                    'links' => [
                        'label' => 'Link',
                        'fields' => [
                            'label' => 'Etichetta Link',
                            'url' => 'URL',
                            'icon' => 'Icona (opzionale]',
                        ],
                    ],
                ],
            ],
            'social' => [
                'label' => 'Social Footer',
                'fields' => [
                    'title' => 'Titolo sezione',
                    'social_links' => 'Link Social',
                    'platform' => 'Piattaforma Social',
                    'url' => 'URL Profilo',
                ],
            ],
            'contact' => [
                'label' => 'Contatti Footer',
                'fields' => [
                    'title' => 'Titolo sezione',
                    'address' => 'Indirizzo',
                    'phone' => 'Telefono',
                    'email' => 'Email',
                ],
            ],
            'newsletter' => [
                'label' => 'Newsletter Footer',
                'fields' => [
                    'title' => 'Titolo sezione',
                    'description' => 'Descrizione',
                    'button_text' => 'Testo pulsante',
                ],
            ],
            'quick_links' => [
                'label' => 'Link Rapidi Footer',
                'fields' => [
                    'title' => 'Titolo',
                    'links' => [
                        'label' => 'Link Rapidi',
                        'fields' => [
                            'label' => 'Etichetta',
                            'url' => 'URL',
                            'target' => 'Target',
                        ],
                    ],
                ],
            ],
        ],
    ],
    'label' => 'Filament',
    'plural_label' => 'Filament (Plurale)',
    'navigation' => [
        'name' => 'Filament',
        'plural' => 'Filament',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Filament',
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
            'label' => 'Crea Filament',
        ],
        'edit' => [
            'label' => 'Modifica Filament',
        ],
        'delete' => [
            'label' => 'Elimina Filament',
        ],
    ],
];
