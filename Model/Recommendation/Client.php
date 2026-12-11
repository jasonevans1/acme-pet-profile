<?php
/**
 * Copyright Acme Pet Supply. All rights reserved.
 */
declare(strict_types=1);

namespace Acme\PetProfile\Model\Recommendation;

use Acme\PetProfile\Model\Config;
use GuzzleHttp\ClientFactory;
use GuzzleHttp\Exception\GuzzleException;
use Magento\Framework\Serialize\Serializer\Json;
use Psr\Log\LoggerInterface;

/**
 * Client for the Acme recommendations service
 */
class Client
{
    /**
     * @param ClientFactory $clientFactory
     * @param Config $config
     * @param Json $json
     * @param LoggerInterface $logger
     */
    public function __construct(
        private readonly ClientFactory $clientFactory,
        private readonly Config $config,
        private readonly Json $json,
        private readonly LoggerInterface $logger
    ) {
    }

    /**
     * Recommended SKUs for a pet profile, best match first
     *
     * Returns an empty list if the service is disabled or the request fails.
     *
     * @param string $species
     * @param string|null $breedCode
     * @param int|null $ageInMonths
     * @param int $storeId
     * @return string[]
     */
    public function getRecommendedSkus(string $species, ?string $breedCode, ?int $ageInMonths, int $storeId): array
    {
        if (!$this->config->isRecommendationsEnabled($storeId)) {
            return [];
        }

        $client = $this->clientFactory->create([
            'config' => [
                'base_uri' => $this->config->getRecommendationsBaseUrl($storeId) . '/',
                'headers' => [
                    'Accept' => 'application/json',
                    'X-Api-Key' => $this->config->getRecommendationsApiKey($storeId),
                ],
            ],
        ]);

        try {
            $response = $client->request('GET', 'v1/recommendations', [
                'query' => array_filter([
                    'species' => $species,
                    'breed' => $breedCode,
                    'age_months' => $ageInMonths,
                ], static fn ($value) => $value !== null),
            ]);
            $body = $this->json->unserialize((string)$response->getBody());
        } catch (GuzzleException | \InvalidArgumentException $e) {
            $this->logger->warning('Acme_PetProfile: recommendations request failed', ['exception' => $e]);
            return [];
        }

        return array_values(array_filter(array_map('strval', $body['skus'] ?? [])));
    }
}
