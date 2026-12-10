<?php
/**
 * Copyright Acme Pet Supply. All rights reserved.
 */
declare(strict_types=1);

namespace Acme\PetProfile\Model;

use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\Model\AbstractModel;

/**
 * Pet breed reference data
 */
class Breed extends AbstractModel implements IdentityInterface
{
    public const CACHE_TAG = 'acme_pet_breed';

    /**
     * @var string
     */
    protected $_cacheTag = self::CACHE_TAG;

    /**
     * @var string
     */
    protected $_eventPrefix = 'acme_pet_breed';

    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        $this->_init(ResourceModel\Breed::class);
    }

    /**
     * @inheritDoc
     */
    public function getIdentities(): array
    {
        return [self::CACHE_TAG . '_' . $this->getId(), self::CACHE_TAG];
    }

    /**
     * Breed code, for example "labrador_retriever"
     *
     * @return string
     */
    public function getCode(): string
    {
        return (string)$this->getData('code');
    }

    /**
     * Species code, "dog" or "cat"
     *
     * @return string
     */
    public function getSpecies(): string
    {
        return (string)$this->getData('species');
    }

    /**
     * Store label when loaded through the collection, otherwise the default label
     *
     * @return string
     */
    public function getLabel(): string
    {
        return (string)($this->getData('label') ?: $this->getData('default_label'));
    }
}
