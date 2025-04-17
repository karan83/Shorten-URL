<?php

use Cake\Core\Configure;

return [
    'SwaggerBake' => [
        'prefix' => '/api',
        'yml' => CONFIG . 'swagger.yml',
        'json' => WWW_ROOT . 'swagger.json',
        'webPath' => '/swagger.json',
        'hotReload' => Configure::read('debug'),
        'jsonOptions' => Configure::read('debug') ? JSON_PRETTY_PRINT : JSON_UNESCAPED_UNICODE,
        'swaggerUI' => [
            'persistAuthorization' => true
        ],
        'requestAccepts' => [
            'application/json',
            'application/x-www-form-urlencoded',
        ],
        'responseContentTypes' => [
            'application/json',
        ],
        'namespaces' => [
            'controllers' => ['\App\\'],
            'entities' => ['\App\\'],
            'tables' => ['\App\\']
        ],
    ]
];
