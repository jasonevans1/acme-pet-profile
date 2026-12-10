<?php
/**
 * Copyright Acme Pet Supply. All rights reserved.
 */
declare(strict_types=1);

namespace Acme\PetProfile\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Encryption\EncryptorInterface;
use Magento\Store\Model\ScopeInterface;

/**
 * Pet profile configuration
 */
class Config
{
    private const XML_PATH_RECOMMENDATIONS_ENABLED = 'acme_pet_profile/recommendations/enabled';
    private const XML_PATH_RECOMMENDATIONS_BASE_URL = 'acme_pet_profile/recommendations/base_url';
    private const XML_PATH_RECOMMENDATIONS_API_KEY = 'acme_pet_profile/recommendations/api_key';

    /**
     * @param ScopeConfigInterface $scopeConfig
     * @param EncryptorInterface $encryptor
     */
    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig,
        private readonly EncryptorInterface $encryptor
    ) {
    }

    /**
     * @param int|null $storeId
     * @return bool
     */
    public function isRecommendationsEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_RECOMMENDATIONS_ENABLED,
            ScopeInterface::SCOPE_STORE,
            $storeId
        ) && $this->getRecommendationsBaseUrl($storeId) !== '';
    }

    /**
     * @param int|null $storeId
     * @return string
     */
    public function getRecommendationsBaseUrl(?int $storeId = null): string
    {
        return rtrim((string)$this->scopeConfig->getValue(
            self::XML_PATH_RECOMMENDATIONS_BASE_URL,
            ScopeInterface::SCOPE_STORE,
            $storeId
        ), '/');
    }

    /**
     * @param int|null $storeId
     * @return string
     */
    public function getRecommendationsApiKey(?int $storeId = null): string
    {
        return $this->encryptor->decrypt((string)$this->scopeConfig->getValue(
            self::XML_PATH_RECOMMENDATIONS_API_KEY,
            ScopeInterface::SCOPE_STORE,
            $storeId
        ));
    }
}
