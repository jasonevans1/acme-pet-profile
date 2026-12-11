<?php
/**
 * Copyright Acme Pet Supply. All rights reserved.
 */
declare(strict_types=1);

namespace Acme\PetProfile\Model;

use Magento\Catalog\Model\Product;
use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\Model\AbstractModel;

/**
 * Customer pet profile
 */
class Pet extends AbstractModel implements IdentityInterface
{
    public const CACHE_TAG = 'acme_pet';

    /**
     * @var string
     */
    protected $_cacheTag = self::CACHE_TAG;

    /**
     * @var string
     */
    protected $_eventPrefix = 'acme_pet_profile';

    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        $this->_init(ResourceModel\Pet::class);
    }

    /**
     * Pet recommendations are shown on product responses, so those are refreshed when a pet changes
     *
     * @return string[]
     */
    public function getIdentities(): array
    {
        return [self::CACHE_TAG . '_' . $this->getId(), Product::CACHE_TAG];
    }

    /**
     * @return string
     */
    public function getUid(): string
    {
        return (string)$this->getData('uid');
    }

    /**
     * @return int
     */
    public function getCustomerId(): int
    {
        return (int)$this->getData('customer_id');
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return (string)$this->getData('name');
    }

    /**
     * @return string
     */
    public function getSpecies(): string
    {
        return (string)$this->getData('species');
    }

    /**
     * @return int|null
     */
    public function getBreedId(): ?int
    {
        $breedId = $this->getData('breed_id');
        return $breedId === null ? null : (int)$breedId;
    }

    /**
     * @return string|null
     */
    public function getBirthDate(): ?string
    {
        return $this->getData('birth_date');
    }

    /**
     * Age in whole months, or null when the birth date is unknown
     *
     * @return int|null
     */
    public function getAgeInMonths(): ?int
    {
        if (!$this->getBirthDate()) {
            return null;
        }
        $diff = (new \DateTimeImmutable($this->getBirthDate()))->diff(new \DateTimeImmutable('today'));

        return $diff->y * 12 + $diff->m;
    }

    /**
     * @return float|null
     */
    public function getWeightKg(): ?float
    {
        $weight = $this->getData('weight_kg');
        return $weight === null ? null : (float)$weight;
    }

    /**
     * @return string|null
     */
    public function getHealthNotes(): ?string
    {
        return $this->getData('health_notes');
    }
}
