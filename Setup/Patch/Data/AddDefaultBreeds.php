<?php
/**
 * Copyright Acme Pet Supply. All rights reserved.
 */
declare(strict_types=1);

namespace Acme\PetProfile\Setup\Patch\Data;

use Acme\PetProfile\Model\ResourceModel\Breed as BreedResource;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

/**
 * Seeds the breed list used by the mobile app pickers
 */
class AddDefaultBreeds implements DataPatchInterface
{
    private const BREEDS = [
        ['code' => 'labrador_retriever', 'species' => 'dog', 'default_label' => 'Labrador Retriever'],
        ['code' => 'german_shepherd', 'species' => 'dog', 'default_label' => 'German Shepherd'],
        ['code' => 'golden_retriever', 'species' => 'dog', 'default_label' => 'Golden Retriever'],
        ['code' => 'french_bulldog', 'species' => 'dog', 'default_label' => 'French Bulldog'],
        ['code' => 'beagle', 'species' => 'dog', 'default_label' => 'Beagle'],
        ['code' => 'mixed_dog', 'species' => 'dog', 'default_label' => 'Mixed Breed Dog'],
        ['code' => 'domestic_shorthair', 'species' => 'cat', 'default_label' => 'Domestic Shorthair'],
        ['code' => 'maine_coon', 'species' => 'cat', 'default_label' => 'Maine Coon'],
        ['code' => 'siamese', 'species' => 'cat', 'default_label' => 'Siamese'],
        ['code' => 'persian', 'species' => 'cat', 'default_label' => 'Persian'],
        ['code' => 'mixed_cat', 'species' => 'cat', 'default_label' => 'Mixed Breed Cat'],
    ];

    /**
     * @param ModuleDataSetupInterface $moduleDataSetup
     */
    public function __construct(
        private readonly ModuleDataSetupInterface $moduleDataSetup
    ) {
    }

    /**
     * @inheritDoc
     */
    public function apply(): self
    {
        $connection = $this->moduleDataSetup->getConnection();
        $connection->insertOnDuplicate(
            $this->moduleDataSetup->getTable(BreedResource::TABLE),
            self::BREEDS,
            ['species', 'default_label']
        );

        return $this;
    }

    /**
     * @inheritDoc
     */
    public static function getDependencies(): array
    {
        return [];
    }

    /**
     * @inheritDoc
     */
    public function getAliases(): array
    {
        return [];
    }
}
