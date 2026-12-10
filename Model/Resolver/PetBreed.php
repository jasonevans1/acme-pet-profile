<?php
/**
 * Copyright Acme Pet Supply. All rights reserved.
 */
declare(strict_types=1);

namespace Acme\PetProfile\Model\Resolver;

use Acme\PetProfile\Model\ResourceModel\Breed\CollectionFactory;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Query\Resolver\BatchResolverInterface;
use Magento\Framework\GraphQl\Query\Resolver\BatchResponse;
use Magento\Framework\GraphQl\Query\Resolver\ContextInterface;

/**
 * Resolves AcmePet.breed for all pets in the response with one query
 */
class PetBreed implements BatchResolverInterface
{
    /**
     * @param CollectionFactory $collectionFactory
     */
    public function __construct(
        private readonly CollectionFactory $collectionFactory
    ) {
    }

    /**
     * @inheritDoc
     */
    public function resolve(ContextInterface $context, Field $field, array $requests): BatchResponse
    {
        $breedIds = [];
        foreach ($requests as $request) {
            $breedId = $request->getValue()['breed_id'] ?? null;
            if ($breedId) {
                $breedIds[$breedId] = $breedId;
            }
        }

        $breeds = [];
        if ($breedIds) {
            $storeId = (int)$context->getExtensionAttributes()->getStore()->getId();
            $collection = $this->collectionFactory->create()
                ->addFieldToFilter('main_table.breed_id', ['in' => array_values($breedIds)])
                ->addStoreLabel($storeId);
            foreach ($collection as $breed) {
                $breeds[(int)$breed->getId()] = [
                    'code' => $breed->getCode(),
                    'label' => $breed->getLabel(),
                    'species' => strtoupper($breed->getSpecies()),
                ];
            }
        }

        $response = new BatchResponse();
        foreach ($requests as $request) {
            $breedId = (int)($request->getValue()['breed_id'] ?? 0);
            $response->addResponse($request, $breeds[$breedId] ?? null);
        }

        return $response;
    }
}
