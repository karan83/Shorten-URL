<?php
declare(strict_types=1);

namespace App\Middleware;

use Cake\Http\Exception\UnauthorizedException;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Cake\Http\Response;

class ApiKeyMiddleware implements MiddlewareInterface
{
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        // Skip authentication for redirect action
        if ($request->getAttribute('params')['action'] === 'redirect') {
            return $handler->handle($request);
        }

        $apiKey = $request->getHeaderLine('X-API-Key');
        
        if (empty($apiKey)) {
            $response = new Response();
            $data = [
                'errors' => [
                    'message' => 'API key is required'
                ],
                'meta' => [
                    'message' => 'Authentication failed'
                ]
            ];
            return $response->withType('application/json')
                ->withStatus(401)
                ->withStringBody(json_encode($data));
        }

        // Load Users model to validate API key
        $users = \Cake\ORM\TableRegistry::getTableLocator()->get('Users');
        $user = $users->find()
            ->where(['api_key' => $apiKey])
            ->first();

        if (!$user) {
            $response = new Response();
            $data = [
                'errors' => [
                    'message' => 'Invalid API key'
                ],
                'meta' => [
                    'message' => 'Authentication failed'
                ]
            ];
            return $response->withType('application/json')
                ->withStatus(401)
                ->withStringBody(json_encode($data));
        }

        // Add user to request attributes for use in controllers
        $request = $request->withAttribute('apiUser', $user);

        return $handler->handle($request);
    }
} 