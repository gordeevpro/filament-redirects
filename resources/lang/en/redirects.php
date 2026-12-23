<?php

return [
    'navigation_label' => 'Redirects',
    'model_label' => 'Redirect',
    'empty_heading' => 'No redirects yet',
    'empty_description' => 'Create 301, 302, or 410 rules to preserve SEO equity when URLs change.',
    'fields' => [
        'from' => 'From path',
        'from_help' => 'Relative path on your site, e.g. /old-page',
        'from_placeholder' => '/old-page',
        'to' => 'Target URL or path',
        'to_help' => 'Relative path (/new-page) or full URL (https://example.com).',
        'to_placeholder' => '/new-page',
        'status_code' => 'HTTP status',
        'hits' => 'Hits',
        'created_at' => 'Created',
    ],
    'codes' => [
        301 => '301 Permanent',
        302 => '302 Temporary',
        410 => '410 Gone',
    ],
    'errors' => [
        'reserved' => 'This path is reserved by the system and cannot be redirected.',
        'taken' => 'A redirect for this source path already exists.',
        'target' => 'Target must start with / or https://.',
        'loop' => 'Source and target paths cannot be identical.',
    ],
];
