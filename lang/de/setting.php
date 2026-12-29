<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Einstellungen',
        'group' => 'Konfiguration',
        'icon' => 'heroicon-o-cog-6-tooth',
        'sort' => 99,
    ],
    'title' => 'Einstellungen',
    'fields' => [
        'pub_theme' => [
            'label' => 'Theme der öffentlichen Website',
            'placeholder' => 'Ein Theme wählen',
            'helper_text' => 'Nur die in Themes/ installierten Themes. Wird bei jeder Anfrage gelesen, ohne config:cache.',
            'tooltip' => '',
            'description' => '',
        ],
        'register_pub_theme' => [
            'label' => 'Views und Übersetzungen des Themes registrieren',
            'placeholder' => '',
            'helper_text' => 'Aus: Die Website verwendet die Views der Module. Ein: Das gewählte Theme überschreibt die Views und lädt seine Übersetzungen.',
            'tooltip' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'save' => [
            'label' => 'Speichern',
            'icon' => 'heroicon-o-check',
            'tooltip' => 'Speichern',
        ],
        'profile' => [
            'label' => 'Profil',
            'icon' => 'heroicon-o-user-circle',
            'tooltip' => 'Profil',
        ],
        'logout' => [
            'label' => 'Abmelden',
            'icon' => 'heroicon-o-arrow-left-on-rectangle',
            'tooltip' => 'Abmelden',
        ],
    ],
];
