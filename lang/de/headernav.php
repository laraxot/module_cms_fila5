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
        'background_color' => [
            'label' => 'Hintergrundfarbe',
            'tooltip' => '',
        ],
        'background' => [
            'label' => 'Hintergrundbild',
            'tooltip' => '',
        ],
        'overlay_color' => [
            'label' => 'Überlagerungsfarbe',
            'tooltip' => '',
        ],
        'overlay_opacity' => [
            'label' => 'Deckkraft der Überlagerung (%)',
            'tooltip' => '',
        ],
        'class' => [
            'label' => 'CSS-Klasse',
            'tooltip' => '',
        ],
        'style' => [
            'label' => 'Inline-Stil',
            'tooltip' => '',
        ],
        'view' => [
            'label' => 'Vorlage',
            'tooltip' => '',
        ],
    ],
    'navigation' => [
        'label' => 'Kopfzeile',
        'plural_label' => 'Kopfzeile',
        'group' => 'Allgemein',
        'icon' => 'heroicon-o-puzzle-piece',
        'sort' => 100,
    ],
    'label' => 'Kopfzeile',
    'plural_label' => 'Kopfzeile',
    'title' => 'Kopfzeile der Website',
    'actions' => [
        'updateAction' => [
            'label' => 'Änderungen speichern',
        ],
    ],
    'messages' => [
        'saved' => 'Einstellungen gespeichert',
        'error' => 'Fehler beim Speichern',
    ],
];
