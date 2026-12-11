<?php
/**
 * Copyright Acme Pet Supply. All rights reserved.
 */
declare(strict_types=1);

namespace Acme\PetProfile\Model\Resolver\Identity;

use Acme\PetProfile\Model\Breed;
use Magento\Framework\GraphQl\Query\Resolver\IdentityInterface;

/**
 * Cache tags for the petBreeds query, so breed changes purge it
 */
class PetBreeds implements IdentityInterface
{
    /**
     * @inheritDoc
     */
    public function getIdentities(array $resolvedData): array
    {
        return [Breed::CACHE_TAG];
    }
}
