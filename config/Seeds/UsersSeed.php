<?php
declare(strict_types=1);

use Cake\Datasource\ConnectionManager;
use Cake\ORM\TableRegistry;
use Migrations\AbstractSeed;

class UsersSeed extends AbstractSeed
{
    public function run(): void
    {
        $users = [
            [
                'email' => 'admin@example.com',
                'password' => 'admin123',
                'name' => 'Admin User',
                'role' => 'admin',
                'api_key' => 'test_api_key_1234567890abcdef',
                'created' => date('Y-m-d H:i:s'),
                'modified' => date('Y-m-d H:i:s')
            ],
            [
                'email' => 'user@example.com',
                'password' => 'user123',
                'name' => 'Regular User',
                'role' => 'user',
                'api_key' => 'user_api_key_9876543210fedcba',
                'created' => date('Y-m-d H:i:s'),
                'modified' => date('Y-m-d H:i:s')
            ]
        ];

        $table = TableRegistry::getTableLocator()->get('Users');
        foreach ($users as $user) {
            $entity = $table->newEntity($user);
            $table->save($entity);
        }
    }
} 