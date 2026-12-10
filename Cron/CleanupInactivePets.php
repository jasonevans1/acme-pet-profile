<?php
/**
 * Copyright Acme Pet Supply. All rights reserved.
 */
declare(strict_types=1);

namespace Acme\PetProfile\Cron;

use Acme\PetProfile\Api\PetRepositoryInterface;
use Acme\PetProfile\Model\ResourceModel\Pet\CollectionFactory;
use Magento\Framework\Stdlib\DateTime\DateTime;
use Psr\Log\LoggerInterface;

/**
 * Removes pet profiles nobody has viewed for two years, per the data retention policy
 */
class CleanupInactivePets
{
    private const RETENTION_MONTHS = 24;

    /**
     * @param CollectionFactory $collectionFactory
     * @param PetRepositoryInterface $petRepository
     * @param DateTime $dateTime
     * @param LoggerInterface $logger
     */
    public function __construct(
        private readonly CollectionFactory $collectionFactory,
        private readonly PetRepositoryInterface $petRepository,
        private readonly DateTime $dateTime,
        private readonly LoggerInterface $logger
    ) {
    }

    /**
     * @return void
     */
    public function execute(): void
    {
        $cutoff = $this->dateTime->gmtDate(
            'Y-m-d H:i:s',
            strtotime(sprintf('-%d months', self::RETENTION_MONTHS))
        );

        $collection = $this->collectionFactory->create();
        $collection->getSelect()->where(
            'COALESCE(main_table.last_accessed_at, main_table.created_at) < ?',
            $cutoff
        );

        $deleted = 0;
        foreach ($collection->getItems() as $pet) {
            try {
                $this->petRepository->delete($pet);
                $deleted++;
            } catch (\Exception $e) {
                $this->logger->error('Acme_PetProfile: could not delete inactive pet', [
                    'pet_id' => $pet->getId(),
                    'exception' => $e,
                ]);
            }
        }

        $this->logger->info(sprintf('Acme_PetProfile: deleted %d inactive pet profiles.', $deleted));
    }
}
