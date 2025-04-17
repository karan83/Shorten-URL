<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\ORM\Entity;

/**
 * User Entity
 */
class User extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'email' => true,
        'password' => true,
        'name' => true,
        'role' => true,
        'api_key' => true,
        'created' => true,
        'modified' => true,
        'urls' => true,
    ];

    /**
     * Fields that are excluded from JSON versions of the entity.
     *
     * @var array<string>
     */
    protected array $_hidden = [
        'password',
    ];

    /**
     * @var string|null
     */
    protected ?string $email = null;

    /**
     * @var string|null
     */
    protected ?string $password = null;

    /**
     * @var string|null
     */
    protected ?string $name = null;

    /**
     * @var string|null
     */
    protected ?string $role = null;

    /**
     * @var \DateTimeInterface|null
     */
    protected ?\DateTimeInterface $created = null;

    /**
     * @var \DateTimeInterface|null
     */
    protected ?\DateTimeInterface $modified = null;

    /**
     * Hash the password before saving
     *
     * @param string $password The plain text password
     * @return string|null
     */
    protected function _setPassword(string $password): ?string
    {
        if (strlen($password) > 0) {
            return (new DefaultPasswordHasher())->hash($password);
        }
        return null;
    }

    public function generateApiKey(): void
    {
        $this->api_key = bin2hex(random_bytes(32));
        $this->api_key_created = new \Cake\I18n\DateTime();
    }
} 