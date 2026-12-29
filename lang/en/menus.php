<?php

declare(strict_types=1);

// File parziale (lotto filtri/empty #1315): le chiavi mancanti ricadono sulla lingua di fallback.
return [
    'table' => [
        'empty_heading' => 'No menus',
        'empty_description' => 'There are no menu items to show: create the first item or clear the active filters.',
    ],
    'filters' => [
        'parent_id' => [
            'label' => 'Level',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-bars-3',
    ],
];
