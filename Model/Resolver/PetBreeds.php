<?php
/**
 * Copyright Acme Pet Supply. All rights reserved.
 */
declare(strict_types=1);

namespace Acme\PetProfile\Model\Resolver;

use Acme\PetProfile\Model\Breed;
use Acme\PetProfile\Model\ResourceModel\Breed\CollectionFactory;
use Magento\Framework\App\CacheInterface;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Magento\Framework\Serialize\SerializerInterface;

/**
 * Resolves the petBreeds query
 */
class PetBreeds implements ResolverInterface
{
    private const CACHE_KEY_PREFIX = 'acme_pet_breeds_';
    private const CACHE_LIFETIME = 86400;

    /**
     * @param CollectionFactory $collectionFactory
     * @param CacheInterface $cache
     * @param SerializerInterface $serializer
     */
    public function __construct(
        private readonly CollectionFactory $collectionFactory,
        private readonly CacheInterface $cache,
        private readonly SerializerInterface $serializer
    ) {
    }

    /**
     * @inheritDoc
     */
    public function resolve(Field $field, $context, ResolveInfo $info, ?array $value = null, ?array $args = null)
    {
        $species = strtolower($args['species']);
        $cacheKey = self::CACHE_KEY_PREFIX . $species;

        $cached = $this->cache->load($cacheKey);
        if ($cached) {
            return $this->serializer->unserialize($cached);
        }

        $storeId = (int)$context->getExtensionAttributes()->getStore()->getId();
        $collection = $this->collectionFactory->create()
            ->addFieldToFilter('species', $species)
            ->addStoreLabel($storeId)
            ->setOrder('label', 'ASC');

        $breeds = [];
        foreach ($collection as $breed) {
            $breeds[] = [
                'code' => $breed->getCode(),
                'label' => $breed->getLabel(),
                'species' => strtoupper($breed->getSpecies()),
            ];
        }

        $this->cache->save(
            $this->serializer->serialize($breeds),
            $cacheKey,
            [Breed::CACHE_TAG],
            self::CACHE_LIFETIME
        );

        return $breeds;
    }
}
