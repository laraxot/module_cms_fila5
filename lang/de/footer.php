<?php

declare(strict_types=1);

return [
    'sections' => [
        'background' => [
            'heading' => 'Hintergrund',
            'description' => 'Farbe und Bild hinter dem Inhalt.',
        ],
        'layout' => [
            'heading' => 'Vorlage und Stil',
            'description' => 'Von der Website genutzte Ansicht und zusätzliche CSS-Klassen.',
        ],
    ],
    'fields' => [
        'view' => [
            'label' => 'Vorlage',
            'tooltip' => 'Seleziona la visualizzazione da mostrare',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'updateAction' => [
            'label' => 'Aggiorna Footer',
            'tooltip' => 'Aggiorna le impostazioni del footer',
            'color' => 'primary',
        ],
    ],
    'navigation' => [
        'label' => 'Fußzeile',
        'plural_label' => 'Fußzeile',
        'group' => 'Allgemein',
        'icon' => 'heroicon-o-puzzle-piece',
        'sort' => 100,
    ],
    'label' => 'Fußzeile',
    'plural_label' => 'Fußzeile',
    'title' => 'Fußzeile der Website',
    'messages' => [
        'saved' => 'Einstellungen gespeichert',
        'error' => 'Fehler beim Speichern',
    ],
];
