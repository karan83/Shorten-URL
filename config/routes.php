<?php
use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;
use App\Middleware\ApiKeyMiddleware;

$routes->setRouteClass(DashedRoute::class);


$routes->prefix('Api', function (RouteBuilder $routes): void {
    $routes->registerMiddleware('apiKey', new ApiKeyMiddleware());
    $routes->applyMiddleware('apiKey');
    // $routes->setExtensions(['json']);

   

    // Urls
    $routes->resources('Urls', [
        // 'only' => ['index', 'view', 'add', 'edit', 'delete'],
        'map' => [
            'shorten' => [
                'action' => 'shorten',
                'method' => 'POST'
            ]
        ],
        'path' => 'urls',
    ]);

    // CORS
    $routes->options('/*', ['controller' => 'Cors', 'action' => 'options']);
});


$routes->scope('/', function (RouteBuilder $builder): void {
    $builder->connect('/swagger', ['controller' => 'Swagger', 'action' => 'index']);
    $builder->connect('/swagger.json', ['controller' => 'Swagger', 'action' => 'json']);

     // Auth
     $builder->post('/auth/register', ['controller' => 'Auth', 'action' => 'register']);
     $builder->post('/auth/login', ['controller' => 'Auth', 'action' => 'login']);

    // Users
    $builder->post('/users/create-key', ['controller' => 'Users', 'action' => 'createKey']);

    $builder->connect('/{shortUrl}', [
        'controller' => 'Urls',
        'action' => 'redirectShortUrl'
    ])
    ->setPatterns(['shortUrl' => '[a-zA-Z0-9]+'])
    ->setPass(['shortUrl']);

    $builder->connect('/', ['controller' => 'Pages', 'action' => 'display', 'home']);
    $builder->connect('/pages/*', ['controller' => 'Pages', 'action' => 'display']);

    $builder->fallbacks();
});
