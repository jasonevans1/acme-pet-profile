<?php
/**
 * Copyright Acme Pet Supply. All rights reserved.
 */
declare(strict_types=1);

namespace Acme\PetProfile\Model;

use Magento\Framework\GraphQl\Exception\GraphQlAuthorizationException;
use Magento\Framework\GraphQl\Exception\GraphQlNoSuchEntityException;
use Magento\GraphQl\Model\Query\ContextInterface;

/**
 * Makes sure the current API user owns the pet
 */
class PetOwnershipValidator
{
    /**
     * Pets owned by someone else are reported as not found, so UIDs can't be probed
     *
     * @param Pet $pet
     * @param ContextInterface $context
     * @return void
     * @throws GraphQlAuthorizationException
     * @throws GraphQlNoSuchEntityException
     */
    public function validate(Pet $pet, ContextInterface $context): void
    {
        $userId = (int)$context->getUserId();
        if ($userId === 0) {
            throw new GraphQlAuthorizationException(__('The current customer isn\'t authorized.'));
        }
        if ($pet->getCustomerId() !== $userId) {
            throw new GraphQlNoSuchEntityException(__('Could not find a pet with UID "%1".', $pet->getUid()));
        }
    }
}
