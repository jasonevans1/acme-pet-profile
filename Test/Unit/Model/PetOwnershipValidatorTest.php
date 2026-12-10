<?php
/**
 * Copyright Acme Pet Supply. All rights reserved.
 */
declare(strict_types=1);

namespace Acme\PetProfile\Test\Unit\Model;

use Acme\PetProfile\Model\Pet;
use Acme\PetProfile\Model\PetOwnershipValidator;
use Magento\Framework\GraphQl\Exception\GraphQlAuthorizationException;
use Magento\Framework\GraphQl\Exception\GraphQlNoSuchEntityException;
use Magento\GraphQl\Model\Query\ContextInterface;
use PHPUnit\Framework\TestCase;

class PetOwnershipValidatorTest extends TestCase
{
    private PetOwnershipValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new PetOwnershipValidator();
    }

    public function testOwnerIsAllowed(): void
    {
        $this->validator->validate($this->createPet(42), $this->createContext(42));
        $this->addToAssertionCount(1);
    }

    public function testOtherCustomerGetsNotFound(): void
    {
        $this->expectException(GraphQlNoSuchEntityException::class);
        $this->expectExceptionMessage('Could not find a pet with UID "pet-uid".');

        $this->validator->validate($this->createPet(42), $this->createContext(7));
    }

    public function testGuestIsNotAuthorized(): void
    {
        $this->expectException(GraphQlAuthorizationException::class);

        $this->validator->validate($this->createPet(42), $this->createContext(null));
    }

    private function createPet(int $customerId): Pet
    {
        $pet = $this->createStub(Pet::class);
        $pet->method('getCustomerId')->willReturn($customerId);
        $pet->method('getUid')->willReturn('pet-uid');

        return $pet;
    }

    private function createContext(?int $userId): ContextInterface
    {
        $context = $this->createStub(ContextInterface::class);
        $context->method('getUserId')->willReturn($userId);

        return $context;
    }
}
