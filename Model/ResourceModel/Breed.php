<?php
/**
 * Copyright Acme Pet Supply. All rights reserved.
 */
declare(strict_types=1);

namespace Acme\PetProfile\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Breed extends AbstractDb
{
    public const TABLE = 'acme_pet_breed';
    public const LABEL_TABLE = 'acme_pet_breed_label';

    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        $this->_init(self::TABLE, 'breed_id');
    }
}
