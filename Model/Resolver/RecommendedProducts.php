<?php
/**
 * Copyright Acme Pet Supply. All rights reserved.
 */
declare(strict_types=1);

namespace Acme\PetProfile\Model\Resolver;

use Acme\PetProfile\Model\Pet;
use Acme\PetProfile\Model\Recommendation\RecommendationService;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;

/**
 * Resolves AcmePet.recommended_products
 */
class RecommendedProducts implements ResolverInterface
{
    private const MAX_PRODUCTS = 6;

    /**
     * @param RecommendationService $recommendationService
     * @param ProductRepositoryInterface $productRepository
     */
    public function __construct(
        private readonly RecommendationService $recommendationService,
        private readonly ProductRepositoryInterface $productRepository
    ) {
    }

    /**
     * @inheritDoc
     */
    public function resolve(Field $field, $context, ResolveInfo $info, ?array $value = null, ?array $args = null)
    {
        $pet = $value['model'] ?? null;
        if (!$pet instanceof Pet) {
            return [];
        }
        $storeId = (int)$context->getExtensionAttributes()->getStore()->getId();

        $products = [];
        foreach ($this->recommendationService->getSkusForPet($pet, $storeId) as $sku) {
            try {
                $product = $this->productRepository->get($sku, false, $storeId);
            } catch (NoSuchEntityException) {
                continue;
            }
            if ((int)$product->getStatus() !== Status::STATUS_ENABLED || !$product->isSalable()) {
                continue;
            }
            $products[] = $product->getData() + ['model' => $product];
            if (count($products) >= self::MAX_PRODUCTS) {
                break;
            }
        }

        return $products;
    }
}
