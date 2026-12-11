<?php
/**
 * Copyright Acme Pet Supply. All rights reserved.
 */
declare(strict_types=1);

namespace Acme\PetProfile\Model\Resolver;

use Acme\PetProfile\Model\Recommendation\RecommendationService;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;

/**
 * Resolves ProductInterface.recommended_for_my_pet
 */
class RecommendedForMyPet implements ResolverInterface
{
    /**
     * @param RecommendationService $recommendationService
     */
    public function __construct(
        private readonly RecommendationService $recommendationService
    ) {
    }

    /**
     * @inheritDoc
     */
    public function resolve(Field $field, $context, ResolveInfo $info, ?array $value = null, ?array $args = null)
    {
        if (false === $context->getExtensionAttributes()->getIsCustomer() || empty($value['sku'])) {
            return false;
        }
        $storeId = (int)$context->getExtensionAttributes()->getStore()->getId();
        $skus = $this->recommendationService->getSkusForCustomer((int)$context->getUserId(), $storeId);

        return in_array($value['sku'], $skus, true);
    }
}
