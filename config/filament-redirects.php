<?php

return [
    'table' => 'redirects',
    'model' => \GordeevPro\FilamentRedirects\Models\Redirect::class,
    'reserved_prefixes' => [
        'admin',
        'livewire',
        'storage',
        'build',
        'up',
        'filament',
    ],
    'preserve_query_string' => true,
    'track_hits' => true,
];
