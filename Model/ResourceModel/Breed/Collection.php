<?php
/**
 * Copyright Acme Pet Supply. All rights reserved.
 */
declare(strict_types=1);

namespace Acme\PetProfile\Model\ResourceModel\Breed;

use Acme\PetProfile\Model\Breed;
use Acme\PetProfile\Model\ResourceModel\Breed as BreedResource;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    /**
     * @var string
     */
    protected $_idFieldName = 'breed_id';

    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        $this->_init(Breed::class, BreedResource::class);
    }

    /**
     * Add the store label, falling back to the default label
     *
     * @param int $storeId
     * @return $this
     */
    public function addStoreLabel(int $storeId): self
    {
        $connection = $this->getConnection();
        $this->getSelect()->joinLeft(
            ['label' => $this->getTable(BreedResource::LABEL_TABLE)],
            $connection->quoteInto(
                'label.breed_id = main_table.breed_id AND label.store_id = ?',
                $storeId
            ),
            ['label' => $connection->getIfNullSql('label.label', 'main_table.default_label')]
        );

        return $this;
    }
}
