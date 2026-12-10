<?php
/**
 * Copyright Acme Pet Supply. All rights reserved.
 */
declare(strict_types=1);

namespace Acme\PetProfile\Test\Unit\Model\Recommendation;

use Acme\PetProfile\Api\PetRepositoryInterface;
use Acme\PetProfile\Model\BreedFactory;
use Acme\PetProfile\Model\Pet;
use Acme\PetProfile\Model\Recommendation\Client;
use Acme\PetProfile\Model\Recommendation\RecommendationService;
use Acme\PetProfile\Model\ResourceModel\Breed as BreedResource;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

#[AllowMockObjectsWithoutExpectations]
class RecommendationServiceTest extends TestCase
{
    private Client&MockObject $client;
    private PetRepositoryInterface&MockObject $petRepository;
    private RecommendationService $service;

    protected function setUp(): void
    {
        $this->client = $this->createMock(Client::class);
        $this->petRepository = $this->createMock(PetRepositoryInterface::class);
        $this->service = new RecommendationService(
            $this->client,
            $this->petRepository,
            $this->createStub(BreedFactory::class),
            $this->createStub(BreedResource::class)
        );
    }

    public function testMergesSkusForAllPetsWithoutDuplicates(): void
    {
        $this->petRepository->method('getListByCustomerId')->with(42)->willReturn([
            $this->createPet('dog', 30),
            $this->createPet('cat', 6),
        ]);
        $this->client->method('getRecommendedSkus')->willReturnMap([
            ['dog', null, 30, 1, ['DOG-FOOD', 'TREATS']],
            ['cat', null, 6, 1, ['KITTEN-FOOD', 'TREATS']],
        ]);

        $this->assertSame(['DOG-FOOD', 'TREATS', 'KITTEN-FOOD'], $this->service->getSkusForCustomer(42, 1));
    }

    public function testLooksUpEachCustomerOncePerRequest(): void
    {
        $this->petRepository->expects($this->once())
            ->method('getListByCustomerId')
            ->willReturn([$this->createPet('dog', 30)]);
        $this->client->expects($this->once())
            ->method('getRecommendedSkus')
            ->willReturn(['DOG-FOOD']);

        $this->service->getSkusForCustomer(42, 1);
        $this->service->getSkusForCustomer(42, 1);
    }

    public function testCustomerWithoutPetsGetsNoSkus(): void
    {
        $this->petRepository->method('getListByCustomerId')->willReturn([]);
        $this->client->expects($this->never())->method('getRecommendedSkus');

        $this->assertSame([], $this->service->getSkusForCustomer(42, 1));
    }

    private function createPet(string $species, ?int $ageInMonths): Pet
    {
        $pet = $this->createStub(Pet::class);
        $pet->method('getSpecies')->willReturn($species);
        $pet->method('getBreedId')->willReturn(null);
        $pet->method('getAgeInMonths')->willReturn($ageInMonths);

        return $pet;
    }
}
