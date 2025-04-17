<?php
declare(strict_types=1);

namespace App\Controller;

use App\Controller\AppController;
use Cake\View\JsonView;
use Cake\Utility\Security;

/**
 * Users Controller
 */
class UsersController extends AppController
{
    public function viewClasses(): array
    {
        return [JsonView::class];
    }

    public function createKey()
    {
        $this->request->allowMethod(['post']);
        
        // Get the authenticated user
        $user = $this->Authentication->getIdentity();
        
        if (!$user) {
            $this->set([
                'message' => 'Unauthorized',
            ]);
            $this->viewBuilder()->setOption('serialize', ['message']);
            return $this->response->withStatus(401);
        }

        // Generate new API key
        $newApiKey = Security::randomString(32);
        
        // Update user's API key
        $user->api_key = $newApiKey;
        if ($this->Users->save($user)) {
            $this->set([
                'message' => 'API key created successfully',
                'api_key' => $newApiKey
            ]);
            $this->viewBuilder()->setOption('serialize', ['message', 'api_key']);
            return $this->response->withStatus(200);
        }

        $this->set([
            'message' => 'Failed to create API key',
            'errors' => $user->getErrors()
        ]);
        $this->viewBuilder()->setOption('serialize', ['message', 'errors']);
        return $this->response->withStatus(400);
    }
} 