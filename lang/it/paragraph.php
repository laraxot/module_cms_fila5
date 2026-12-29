<?php

declare(strict_types=1);

return [
    'fields' => [
        'content' => [
            'tooltip' => '',
            'label' => 'Contenuto',
        ],
    ],
    'label' => 'Paragraph',
    'plural_label' => 'Paragraph (Plurale)',
    'navigation' => [
        'name' => 'Paragraph',
        'plural' => 'Paragraph',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Paragraph',
        'sort' => 1,
        'icon' => 'heroicon-o-rectangle-stack',
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea paragraph',
        ],
        'edit' => [
            'label' => 'Modifica paragraph',
        ],
        'delete' => [
            'label' => 'Elimina paragraph',
        ],
    ],
];
