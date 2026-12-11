<?php
/**
 * Copyright Acme Pet Supply. All rights reserved.
 */
declare(strict_types=1);

namespace Acme\PetProfile\Model;

use Acme\PetProfile\Api\PetRepositoryInterface;
use Acme\PetProfile\Model\ResourceModel\Pet as PetResource;
use Acme\PetProfile\Model\ResourceModel\Pet\CollectionFactory;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;

class PetRepository implements PetRepositoryInterface
{
    /**
     * @param PetFactory $petFactory
     * @param PetResource $petResource
     * @param CollectionFactory $collectionFactory
     */
    public function __construct(
        private readonly PetFactory $petFactory,
        private readonly PetResource $petResource,
        private readonly CollectionFactory $collectionFactory
    ) {
    }

    /**
     * @inheritDoc
     */
    public function getByUid(string $uid): Pet
    {
        $pet = $this->petFactory->create();
        $this->petResource->load($pet, $uid, 'uid');
        if (!$pet->getId()) {
            throw new NoSuchEntityException(__('Could not find a pet with UID "%1".', $uid));
        }

        return $pet;
    }

    /**
     * @inheritDoc
     */
    public function getListByCustomerId(int $customerId): array
    {
        $collection = $this->collectionFactory->create();
        $collection->addFieldToFilter('customer_id', $customerId)
            ->setOrder('created_at', 'ASC');

        return array_values($collection->getItems());
    }

    /**
     * @inheritDoc
     */
    public function save(Pet $pet): Pet
    {
        try {
            $this->petResource->save($pet);
        } catch (\Exception $e) {
            throw new CouldNotSaveException(__('Could not save the pet.'), $e);
        }

        return $pet;
    }

    /**
     * @inheritDoc
     */
    public function delete(Pet $pet): void
    {
        try {
            $this->petResource->delete($pet);
        } catch (\Exception $e) {
            throw new CouldNotDeleteException(__('Could not delete the pet.'), $e);
        }
    }
}
