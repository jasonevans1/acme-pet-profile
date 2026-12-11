<?php
/**
 * Copyright Acme Pet Supply. All rights reserved.
 */
declare(strict_types=1);

namespace Acme\PetProfile\Model\ResourceModel\Pet;

use Acme\PetProfile\Model\Pet;
use Acme\PetProfile\Model\ResourceModel\Pet as PetResource;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    /**
     * @var string
     */
    protected $_idFieldName = 'pet_id';

    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        $this->_init(Pet::class, PetResource::class);
    }
}
