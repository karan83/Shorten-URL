<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;
use Cake\Event\EventInterface;
use Cake\Datasource\EntityInterface;
use ArrayObject;


class UrlsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('urls');
        $this->setDisplayField('short_url');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->url('original_url')
            ->requirePresence('original_url', 'create')
            ->notEmptyString('original_url');

        $validator
            ->scalar('short_url')
            ->maxLength('short_url', 10)
            ->allowEmptyString('short_url')
            ->add('short_url', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->integer('clicks')
            ->allowEmptyString('clicks');

            $validator
            ->dateTime('expires_at') // actual date check
            ->add('expires_at', 'customFormat', [
                'rule' => ['custom', '/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/'],
                'message' => 'Date must be in YYYY-MM-DD HH:MM:SS format'
            ])
            ->allowEmptyString('expires_at');

        return $validator;
    }

    public function beforeSave(EventInterface $event, EntityInterface $entity, ArrayObject $options): void
    {
        if ($entity->isNew() && empty($entity->short_url)) {
            $entity->short_url = $this->generateShortUrl();
        }
    }

    /**
     * Generate a unique short URL
     *
     * @param int $length The length of the short URL
     * @return string
     */
    public function generateShortUrl(int $length = 6): string
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $max = strlen($characters) - 1;
        
        do {
            $shortUrl = '';
            for ($i = 0; $i < $length; $i++) {
                $shortUrl .= $characters[random_int(0, $max)];
            }
        } while ($this->exists(['short_url' => $shortUrl]));
        
        return $shortUrl;
    }
} 