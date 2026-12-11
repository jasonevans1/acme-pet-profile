<?php
/**
 * Copyright Acme Pet Supply. All rights reserved.
 */
declare(strict_types=1);

namespace Acme\PetProfile\Model\Resolver;

use Acme\PetProfile\Api\PetRepositoryInterface;
use Acme\PetProfile\Model\Pet\PetFormatter;
use Acme\PetProfile\Model\Pet\PetInputHydrator;
use Acme\PetProfile\Model\PetOwnershipValidator;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Exception\GraphQlInputException;
use Magento\Framework\GraphQl\Exception\GraphQlNoSuchEntityException;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Psr\Log\LoggerInterface;

/**
 * Resolves the updatePet mutation
 */
class UpdatePet implements ResolverInterface
{
    /**
     * @param PetRepositoryInterface $petRepository
     * @param PetOwnershipValidator $petOwnershipValidator
     * @param PetInputHydrator $petInputHydrator
     * @param PetFormatter $petFormatter
     * @param LoggerInterface $logger
     */
    public function __construct(
        private readonly PetRepositoryInterface $petRepository,
        private readonly PetOwnershipValidator $petOwnershipValidator,
        private readonly PetInputHydrator $petInputHydrator,
        private readonly PetFormatter $petFormatter,
        private readonly LoggerInterface $logger
    ) {
    }

    /**
     * @inheritDoc
     */
    public function resolve(Field $field, $context, ResolveInfo $info, ?array $value = null, ?array $args = null)
    {
        $input = $args['input'];

        try {
            $pet = $this->petRepository->getByUid((string)$input['uid']);
        } catch (NoSuchEntityException $e) {
            throw new GraphQlNoSuchEntityException(__($e->getMessage()), $e);
        }
        $this->petOwnershipValidator->validate($pet, $context);
        $this->petInputHydrator->hydrate($pet, $input);

        try {
            $this->petRepository->save($pet);
        } catch (CouldNotSaveException $e) {
            $this->logger->error('Acme_PetProfile: updatePet failed', [
                'customer_id' => $context->getUserId(),
                'input' => $input,
                'exception' => $e->getPrevious() ?? $e,
            ]);
            throw new GraphQlInputException(__('Unable to save the pet.'), $e);
        }

        return ['pet' => $this->petFormatter->format($pet)];
    }
}
