<?php
declare(strict_types=1);

namespace App\Controller\Api;

use App\Controller\AppController;
use Cake\Event\EventInterface;
use Crud\Controller\ControllerTrait;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Exception\BadRequestException;
use Cake\Http\Exception\UnauthorizedException;
use Cake\Http\Response;
use Cake\View\JsonView;

class UrlsController extends AppController
{
    use ControllerTrait;

    public function viewClasses(): array
    {
        return [JsonView::class];
    }

    public function initialize(): void
    {
        parent::initialize();
        
        // Configure CRUD
        $this->loadComponent('Crud.Crud', [
            'actions' => [
                'Crud.Index',
                'Crud.View',
                'Crud.Add',
                'Crud.Edit',
                'Crud.Delete'
            ],
            'listeners' => [
                'Crud.Api',
                'Crud.ApiPagination',
            ]
        ]);

        // Configure API listener
        $this->Crud->listener('api')->setConfig([
            'detectors' => ['api' => ['ext' => 'json']],
            'exceptionRenderer' => 'Crud.Api',
            'exceptionRendererConfig' => [
                'exception' => [
                    'type' => 'validate',
                    'class' => 'Cake\Http\Exception\BadRequestException',
                    'message' => 'Validation error',
                    'code' => 400
                ]
            ]
        ]);

        // Set JSON response type
        $this->response = $this->response->withType('application/json');
    }

    public function beforeFilter(EventInterface $event)
    {
        parent::beforeFilter($event);
        
        // Ensure JSON response type is maintained
        $this->response = $this->response->withType('application/json');
    }

    public function index()
    {
        return $this->Crud->execute();
    }

    public function view($id)
    {
        return $this->Crud->execute();
    }

    public function add()
    {
        $this->Crud->on('beforeSave', function(\Cake\Event\EventInterface $event) {
            $entity = $event->getSubject()->entity;
            $user = $this->getRequest()->getAttribute('apiUser');
            $entity->user_id = $user->id;
        });
        
        return $this->Crud->execute();
    }

    public function edit($id)
    {
        return $this->Crud->execute();
    }

    public function delete($id)
    {
        return $this->Crud->execute();
    }

    public function redirectShortUrl($shortUrl): ?Response
    {
        $url = $this->Urls->find()
            ->where(['short_url' => $shortUrl])
            ->first();

        if (!$url) {
            throw new NotFoundException(__('URL not found'));
        }

        return $this->redirect($url->original_url);
    }

    public function shorten()
    {
        if (!$this->request->is('post')) {
            throw new BadRequestException('Only POST method is allowed');
        }

        $data = $this->request->getData();
        if (empty($data['original_url'])) {
            throw new BadRequestException('Original URL is required');
        }

        $user = $this->getRequest()->getAttribute('apiUser');

        $url = $this->Urls->newEntity([
            'original_url' => $data['original_url'],
            'user_id' => $user->id,
            'expires_at' => $data['expires_at'] ?? null
        ]);

        if ($this->Urls->save($url)) {
            $this->set([
                'success' => true,
                'data' => $url
            ]);
        } else {
            $this->set([
                'success' => false,
                'errors' => $url->getErrors()
            ]);
        }
        
        $this->viewBuilder()->setOption('serialize', ['success', 'data', 'errors']);
    }
} 