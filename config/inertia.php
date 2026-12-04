<?php

return [
    'ssr' => [
        'enabled' => false,
        'url' => 'http://127.0.0.1:13714',
    ],
    'pages' => [
        'paths' => [resource_path('js/pages')],
        'extensions' => ['vue'],
    ],
    'testing' => [
        'ensure_pages_exist' => true,
    ],
];
