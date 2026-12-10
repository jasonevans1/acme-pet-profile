<?php
/**
 * Copyright Acme Pet Supply. All rights reserved.
 */
declare(strict_types=1);

namespace Acme\PetProfile\Model\ResourceModel;

use Magento\Framework\DataObject\IdentityGeneratorInterface;
use Magento\Framework\Model\AbstractModel;
use Magento\Framework\Model\ResourceModel\Db\AbstractDb;
use Magento\Framework\Model\ResourceModel\Db\Context;

class Pet extends AbstractDb
{
    public const TABLE = 'acme_pet_profile';

    /**
     * @param Context $context
     * @param IdentityGeneratorInterface $identityGenerator
     * @param string|null $connectionName
     */
    public function __construct(
        Context $context,
        private readonly IdentityGeneratorInterface $identityGenerator,
        ?string $connectionName = null
    ) {
        parent::__construct($context, $connectionName);
    }

    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        $this->_init(self::TABLE, 'pet_id');
    }

    /**
     * Assign a public UID to new pets
     *
     * @param AbstractModel $object
     * @return $this
     */
    protected function _beforeSave(AbstractModel $object)
    {
        if (!$object->getData('uid')) {
            $object->setData('uid', $this->identityGenerator->generateId());
        }

        return parent::_beforeSave($object);
    }

    /**
     * Record when pets were last viewed, used by the inactive pet cleanup
     *
     * @param int[] $petIds
     * @return void
     */
    public function touchLastAccessed(array $petIds): void
    {
        if (!$petIds) {
            return;
        }
        $this->getConnection()->update(
            $this->getMainTable(),
            ['last_accessed_at' => new \Zend_Db_Expr('NOW()')],
            ['pet_id IN (?)' => $petIds]
        );
    }
}
