<?php
/**
 * Copyright Acme Pet Supply. All rights reserved.
 */
declare(strict_types=1);

namespace Acme\PetProfile\Model\Resolver;

use Acme\PetProfile\Api\PetRepositoryInterface;
use Acme\PetProfile\Model\Pet\PetFormatter;
use Acme\PetProfile\Model\Pet\PetInputHydrator;
use Acme\PetProfile\Model\PetFactory;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Exception\GraphQlAuthorizationException;
use Magento\Framework\GraphQl\Exception\GraphQlInputException;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;

/**
 * Resolves the createPet mutation
 */
class CreatePet implements ResolverInterface
{
    private const MAX_PETS_PER_CUSTOMER = 20;

    /**
     * @param PetFactory $petFactory
     * @param PetRepositoryInterface $petRepository
     * @param PetInputHydrator $petInputHydrator
     * @param PetFormatter $petFormatter
     */
    public function __construct(
        private readonly PetFactory $petFactory,
        private readonly PetRepositoryInterface $petRepository,
        private readonly PetInputHydrator $petInputHydrator,
        private readonly PetFormatter $petFormatter
    ) {
    }

    /**
     * @inheritDoc
     */
    public function resolve(Field $field, $context, ResolveInfo $info, ?array $value = null, ?array $args = null)
    {
        if (false === $context->getExtensionAttributes()->getIsCustomer()) {
            throw new GraphQlAuthorizationException(__('The current customer isn\'t authorized.'));
        }
        $customerId = (int)$context->getUserId();
        $input = $args['input'];

        if (count($this->petRepository->getListByCustomerId($customerId)) >= self::MAX_PETS_PER_CUSTOMER) {
            throw new GraphQlInputException(__('You can add up to %1 pets.', self::MAX_PETS_PER_CUSTOMER));
        }

        $pet = $this->petFactory->create();
        $pet->setData('customer_id', $customerId);
        $pet->setData('species', strtolower($input['species']));
        $this->petInputHydrator->hydrate($pet, $input);

        try {
            $this->petRepository->save($pet);
        } catch (CouldNotSaveException $e) {
            throw new GraphQlInputException(__('Unable to save the pet.'), $e);
        }

        return ['pet' => $this->petFormatter->format($pet)];
    }
}
