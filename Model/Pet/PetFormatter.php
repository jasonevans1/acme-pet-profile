<?php
/**
 * Copyright Acme Pet Supply. All rights reserved.
 */
declare(strict_types=1);

namespace Acme\PetProfile\Model\Pet;

use Acme\PetProfile\Model\Pet;

/**
 * Converts a pet model to the AcmePet GraphQL shape
 */
class PetFormatter
{
    /**
     * @param Pet $pet
     * @return array
     */
    public function format(Pet $pet): array
    {
        return [
            'uid' => $pet->getUid(),
            'name' => $pet->getName(),
            'species' => strtoupper($pet->getSpecies()),
            'breed_id' => $pet->getBreedId(),
            'birth_date' => $pet->getBirthDate(),
            'weight_kg' => $pet->getWeightKg(),
            'health_notes' => $pet->getHealthNotes(),
            'model' => $pet,
        ];
    }
}
