<?php
declare(strict_types=1);

return [
    'DebugKit' => [
        'onlyDebug' => true,
    ],
    'Bake' => [
        'onlyCli' => true,
        'optional' => true,
    ],
    'Migrations' => [
        'onlyCli' => true,
    ],
    'Crud' => [],
    'SwaggerBake' => [
        'bootstrap' => true,
        'routes' => true,
    ],
];
