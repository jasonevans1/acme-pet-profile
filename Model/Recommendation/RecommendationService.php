<?php
/**
 * Copyright Acme Pet Supply. All rights reserved.
 */
declare(strict_types=1);

namespace Acme\PetProfile\Model\Recommendation;

use Acme\PetProfile\Api\PetRepositoryInterface;
use Acme\PetProfile\Model\Breed;
use Acme\PetProfile\Model\BreedFactory;
use Acme\PetProfile\Model\Pet;
use Acme\PetProfile\Model\ResourceModel\Breed as BreedResource;

/**
 * Product recommendations for pets
 */
class RecommendationService
{
    /**
     * @var array<string, string[]>
     */
    private array $customerSkus = [];

    /**
     * @param Client $client
     * @param PetRepositoryInterface $petRepository
     * @param BreedFactory $breedFactory
     * @param BreedResource $breedResource
     */
    public function __construct(
        private readonly Client $client,
        private readonly PetRepositoryInterface $petRepository,
        private readonly BreedFactory $breedFactory,
        private readonly BreedResource $breedResource
    ) {
    }

    /**
     * @param Pet $pet
     * @param int $storeId
     * @return string[]
     */
    public function getSkusForPet(Pet $pet, int $storeId): array
    {
        return $this->client->getRecommendedSkus(
            $pet->getSpecies(),
            $this->getBreedCode($pet),
            $pet->getAgeInMonths(),
            $storeId
        );
    }

    /**
     * Recommended SKUs across all of a customer's pets, looked up once per request
     *
     * @param int $customerId
     * @param int $storeId
     * @return string[]
     */
    public function getSkusForCustomer(int $customerId, int $storeId): array
    {
        $key = $customerId . '_' . $storeId;
        if (!isset($this->customerSkus[$key])) {
            $skus = [];
            foreach ($this->petRepository->getListByCustomerId($customerId) as $pet) {
                $skus[] = $this->getSkusForPet($pet, $storeId);
            }
            $this->customerSkus[$key] = array_values(array_unique(array_merge([], ...$skus)));
        }

        return $this->customerSkus[$key];
    }

    /**
     * @param Pet $pet
     * @return string|null
     */
    private function getBreedCode(Pet $pet): ?string
    {
        if (!$pet->getBreedId()) {
            return null;
        }
        /** @var Breed $breed */
        $breed = $this->breedFactory->create();
        $this->breedResource->load($breed, $pet->getBreedId());

        return $breed->getId() ? $breed->getCode() : null;
    }
}
