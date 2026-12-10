<?php
/**
 * Copyright Acme Pet Supply. All rights reserved.
 */
declare(strict_types=1);

namespace Acme\PetProfile\Test\Unit\Model\Pet;

use Acme\PetProfile\Model\Pet;
use Acme\PetProfile\Model\Pet\PetInputHydrator;
use Acme\PetProfile\Model\ResourceModel\Breed\CollectionFactory;
use Magento\Framework\GraphQl\Exception\GraphQlInputException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class PetInputHydratorTest extends TestCase
{
    private PetInputHydrator $hydrator;

    protected function setUp(): void
    {
        $this->hydrator = new PetInputHydrator($this->createStub(CollectionFactory::class));
    }

    public function testCopiesValidInput(): void
    {
        $pet = $this->createPet();
        $this->hydrator->hydrate($pet, [
            'name' => '  Biscuit ',
            'birth_date' => '2022-04-01',
            'weight_kg' => 11.5,
            'health_notes' => 'Chicken allergy',
        ]);

        $this->assertSame('Biscuit', $pet->getData('name'));
        $this->assertSame('2022-04-01', $pet->getData('birth_date'));
        $this->assertSame(11.5, $pet->getData('weight_kg'));
        $this->assertSame('Chicken allergy', $pet->getData('health_notes'));
    }

    public function testLeavesMissingFieldsUnchanged(): void
    {
        $pet = $this->createPet();
        $pet->setData('name', 'Biscuit');
        $this->hydrator->hydrate($pet, ['weight_kg' => 12.0]);

        $this->assertSame('Biscuit', $pet->getData('name'));
        $this->assertSame(12.0, $pet->getData('weight_kg'));
    }

    #[DataProvider('invalidInputProvider')]
    public function testRejectsInvalidInput(array $input): void
    {
        $this->expectException(GraphQlInputException::class);
        $this->hydrator->hydrate($this->createPet(), $input);
    }

    public static function invalidInputProvider(): array
    {
        return [
            'empty name' => [['name' => '   ']],
            'long name' => [['name' => str_repeat('a', 101)]],
            'bad date format' => [['birth_date' => '01/04/2022']],
            'impossible date' => [['birth_date' => '2022-02-31']],
            'future date' => [['birth_date' => (new \DateTimeImmutable('+1 day'))->format('Y-m-d')]],
            'zero weight' => [['weight_kg' => 0]],
            'heavy weight' => [['weight_kg' => 151]],
        ];
    }

    private function createPet(): Pet
    {
        return new class extends Pet {
            public function __construct()
            {
            }

            public function getSpecies(): string
            {
                return 'dog';
            }
        };
    }
}
