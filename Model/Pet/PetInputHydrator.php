<?php
/**
 * Copyright Acme Pet Supply. All rights reserved.
 */
declare(strict_types=1);

namespace Acme\PetProfile\Model\Pet;

use Acme\PetProfile\Model\Pet;
use Acme\PetProfile\Model\ResourceModel\Breed\CollectionFactory as BreedCollectionFactory;
use Magento\Framework\GraphQl\Exception\GraphQlInputException;

/**
 * Validates mutation input and copies it onto a pet
 */
class PetInputHydrator
{
    private const MAX_NAME_LENGTH = 100;
    private const MAX_WEIGHT_KG = 150;

    /**
     * @param BreedCollectionFactory $breedCollectionFactory
     */
    public function __construct(
        private readonly BreedCollectionFactory $breedCollectionFactory
    ) {
    }

    /**
     * @param Pet $pet
     * @param array $input
     * @return void
     * @throws GraphQlInputException
     */
    public function hydrate(Pet $pet, array $input): void
    {
        if (array_key_exists('name', $input)) {
            $name = trim((string)$input['name']);
            if ($name === '' || mb_strlen($name) > self::MAX_NAME_LENGTH) {
                throw new GraphQlInputException(__('Enter a pet name of up to %1 characters.', self::MAX_NAME_LENGTH));
            }
            $pet->setData('name', $name);
        }
        if (array_key_exists('breed_code', $input)) {
            $pet->setData('breed_id', $this->getBreedId($input['breed_code'], $pet->getSpecies()));
        }
        if (array_key_exists('birth_date', $input)) {
            $pet->setData('birth_date', $this->validateBirthDate($input['birth_date']));
        }
        if (array_key_exists('weight_kg', $input)) {
            $weight = $input['weight_kg'];
            if ($weight !== null && ($weight <= 0 || $weight > self::MAX_WEIGHT_KG)) {
                throw new GraphQlInputException(__('Enter a weight between 0 and %1 kg.', self::MAX_WEIGHT_KG));
            }
            $pet->setData('weight_kg', $weight);
        }
        if (array_key_exists('health_notes', $input)) {
            $pet->setData('health_notes', $input['health_notes']);
        }
    }

    /**
     * @param string|null $breedCode
     * @param string $species
     * @return int|null
     * @throws GraphQlInputException
     */
    private function getBreedId(?string $breedCode, string $species): ?int
    {
        if ($breedCode === null || $breedCode === '') {
            return null;
        }
        $breed = $this->breedCollectionFactory->create()
            ->addFieldToFilter('code', $breedCode)
            ->addFieldToFilter('species', $species)
            ->getFirstItem();
        if (!$breed->getId()) {
            throw new GraphQlInputException(__('"%1" is not a valid breed for this pet.', $breedCode));
        }

        return (int)$breed->getId();
    }

    /**
     * @param string|null $birthDate
     * @return string|null
     * @throws GraphQlInputException
     */
    private function validateBirthDate(?string $birthDate): ?string
    {
        if ($birthDate === null || $birthDate === '') {
            return null;
        }
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $birthDate);
        if (!$date || $date->format('Y-m-d') !== $birthDate || $date > new \DateTimeImmutable('today')) {
            throw new GraphQlInputException(__('Enter the birth date as YYYY-MM-DD, not in the future.'));
        }

        return $birthDate;
    }
}
