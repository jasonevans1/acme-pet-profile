<?php
/**
 * Copyright Acme Pet Supply. All rights reserved.
 */
declare(strict_types=1);

namespace Acme\PetProfile\Model\Resolver;

use Acme\PetProfile\Api\PetRepositoryInterface;
use Acme\PetProfile\Model\Pet\PetFormatter;
use Acme\PetProfile\Model\ResourceModel\Pet as PetResource;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;

/**
 * Resolves Customer.pets
 */
class CustomerPets implements ResolverInterface
{
    /**
     * @param PetRepositoryInterface $petRepository
     * @param PetFormatter $petFormatter
     * @param PetResource $petResource
     */
    public function __construct(
        private readonly PetRepositoryInterface $petRepository,
        private readonly PetFormatter $petFormatter,
        private readonly PetResource $petResource
    ) {
    }

    /**
     * @inheritDoc
     */
    public function resolve(Field $field, $context, ResolveInfo $info, ?array $value = null, ?array $args = null)
    {
        if (!isset($value['model']) || !$value['model'] instanceof CustomerInterface) {
            throw new LocalizedException(__('"model" value should be specified'));
        }

        $pets = $this->petRepository->getListByCustomerId((int)$value['model']->getId());
        $this->petResource->touchLastAccessed(array_map(static fn ($pet) => (int)$pet->getId(), $pets));

        return array_map([$this->petFormatter, 'format'], $pets);
    }
}
