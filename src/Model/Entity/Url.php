<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;
use SwaggerBake\Lib\Annotation as Swagger;

/**
 * @Swagger\SwaggerSchema(
 *     title="URL",
 *     description="A shortened URL entity"
 * )
 */
class Url extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'original_url' => true,
        'short_url' => true,
        'user_id' => true,
        'clicks' => true,
        'expires_at' => true,
        'created' => true,
        'modified' => true,
        'user' => true,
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
     * Virtual properties for this entity
     *
     * @var array<string>
     */
    protected array $_virtual = [
        'full_short_url'
    ];

    
    protected ?string $original_url = null;

    protected ?string $short_url = null;

    protected ?int $user_id = null;


    protected ?int $clicks = null;

    
    protected ?\DateTimeInterface $expires_at = null;

    
    protected ?\DateTimeInterface $created = null;

    
    protected ?\DateTimeInterface $modified = null;


    /**
     * Get the full short URL including domain
     *
     * @return string|null
     */
    protected function _getFullShortUrl(): ?string
    {
        $shortUrl = $this->get('short_url');
        return $shortUrl ? env('APP_URL') . '/' . $shortUrl : null;
    }
} 