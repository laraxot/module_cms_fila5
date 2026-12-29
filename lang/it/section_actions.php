<?php

declare(strict_types=1);

return [
    'actions' => [
        'create' => [
            'label' => 'Crea sezione',
            'modal' => [
                'heading' => 'Crea nuova sezione',
                'submit' => 'Crea',
                'cancel' => 'Annulla',
            ],
        ],
        'edit' => [
            'label' => 'Modifica sezione',
            'modal' => [
                'heading' => 'Modifica sezione',
                'submit' => 'Salva',
                'cancel' => 'Annulla',
            ],
        ],
        'delete' => [
            'label' => 'Elimina sezione',
            'modal' => [
                'heading' => 'Elimina sezione',
                'description' => 'Sei sicuro di voler eliminare questa sezione?',
                'submit' => 'Elimina',
                'cancel' => 'Annulla',
            ],
        ],
        'view' => [
            'label' => 'Visualizza sezione',
        ],
        'activeLocale' => [
            'label' => 'Lingua attiva',
        ],
    ],
];
