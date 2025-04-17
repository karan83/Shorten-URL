<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\User;
use Cake\Event\EventInterface;
use Cake\Http\Response;
use Cake\Utility\Security;
use Cake\View\JsonView;

/**
 * Auth Controller
 */
class AuthController extends AppController
{
    public function viewClasses(): array
    {
        return [JsonView::class];
    }

    public function beforeFilter(EventInterface $event)
    {
        parent::beforeFilter($event);
        $this->Authentication->allowUnauthenticated(['register', 'login']);
    }

    /**
     * Register action
     * 
     * @OA\Post(
     *     path="/api/auth/register",
     *     summary="Register a new user",
     *     tags={"Auth"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email", "password", "name"},
     *             @OA\Property(property="email", type="string", format="email"),
     *             @OA\Property(property="password", type="string", format="password"),
     *             @OA\Property(property="name", type="string")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="User registered successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", ref="#/components/schemas/User"),
     *             @OA\Property(property="meta", type="object", 
     *                 @OA\Property(property="message", type="string")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Invalid input",
     *         @OA\JsonContent(
     *             @OA\Property(property="errors", type="object"),
     *             @OA\Property(property="meta", type="object",
     *                 @OA\Property(property="message", type="string")
     *             )
     *         )
     *     )
     * )
     */
    public function register(): ?Response
    {
        $this->request->allowMethod(['post']);
        $user = $this->Users->newEmptyEntity();

        $data = $this->request->getData();
        $data['api_key'] = Security::randomString(32);

        $user = $this->Users->patchEntity($user, $data);
        
        if ($this->Users->save($user)) {
            $this->set([
                'data' => $user,
                'meta' => [
                    'message' => 'User registered successfully'
                ]
            ]);
            $this->viewBuilder()->setOption('serialize', ['data', 'meta']);
            return $this->response->withStatus(201);
        }

        $this->set([
            'errors' => $user->getErrors(),
            'meta' => [
                'message' => 'Registration failed'
            ]
        ]);
        $this->viewBuilder()->setOption('serialize', ['errors', 'meta']);
        return $this->response->withStatus(400);
    }

    /**
     * Login action
     * 
     * @OA\Post(
     *     path="/api/auth/login",
     *     summary="Login user",
     *     tags={"Auth"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email", "password"},
     *             @OA\Property(property="email", type="string", format="email"),
     *             @OA\Property(property="password", type="string", format="password")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Login successful",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", ref="#/components/schemas/User"),
     *             @OA\Property(property="meta", type="object",
     *                 @OA\Property(property="message", type="string"),
     *                 @OA\Property(property="token", type="string")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Invalid credentials",
     *         @OA\JsonContent(
     *             @OA\Property(property="errors", type="object",
     *                 @OA\Property(property="message", type="string")
     *             ),
     *             @OA\Property(property="meta", type="object",
     *                 @OA\Property(property="message", type="string")
     *             )
     *         )
     *     )
     * )
     */
    public function login(): ?Response
    {
        $this->request->allowMethod(['post']);
        $result = $this->Authentication->getResult();

        if ($result->isValid()) {
            $user = $this->Authentication->getIdentity();
            $this->set([
                'data' => $user,
                'meta' => [
                    'message' => 'Login successful',
                    'token' => $user->api_key
                ]
            ]);
            $this->viewBuilder()->setOption('serialize', ['data', 'meta']);
            return $this->response->withStatus(200);
        }

        $this->set([
            'errors' => [
                'message' => 'Invalid credentials'
            ],
            'meta' => [
                'message' => 'Authentication failed'
            ]
        ]);
        $this->viewBuilder()->setOption('serialize', ['errors', 'meta']);
        return $this->response->withStatus(401);
    }
} 