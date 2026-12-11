<?php
/**
 * Copyright Acme Pet Supply. All rights reserved.
 */
declare(strict_types=1);

namespace Acme\PetProfile\Api;

use Acme\PetProfile\Model\Pet;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Pet profile persistence
 */
interface PetRepositoryInterface
{
    /**
     * @param string $uid
     * @return Pet
     * @throws NoSuchEntityException
     */
    public function getByUid(string $uid): Pet;

    /**
     * @param int $customerId
     * @return Pet[]
     */
    public function getListByCustomerId(int $customerId): array;

    /**
     * @param Pet $pet
     * @return Pet
     * @throws CouldNotSaveException
     */
    public function save(Pet $pet): Pet;

    /**
     * @param Pet $pet
     * @return void
     * @throws CouldNotDeleteException
     */
    public function delete(Pet $pet): void;
}
