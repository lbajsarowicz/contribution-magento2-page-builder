<?php
/**
 * Copyright 2026 Adobe
 * All Rights Reserved.
 */

declare(strict_types=1);

namespace Magento\PageBuilder\Model\Catalog\CategoryListing;

use Magento\Framework\App\Area;
use Magento\Store\Model\App\Emulation;

/**
 * Counts the products of a category listing through the storefront catalog layer
 */
class Totals
{
    /**
     * @param CollectionBuilder $collectionBuilder
     * @param Emulation $emulation
     * @param StoreResolver $storeResolver
     */
    public function __construct(
        private readonly CollectionBuilder $collectionBuilder,
        private readonly Emulation $emulation,
        private readonly StoreResolver $storeResolver
    ) {
    }

    /**
     * Retrieve totals for a category; a listing never contains disabled or not visible products
     *
     * @param int $categoryId
     * @param int|null $storeId
     * @return array{total: int, disabled: int, notVisible: int}
     */
    public function getTotals(int $categoryId, ?int $storeId = null): array
    {
        $storeId = $this->storeResolver->resolve($storeId);
        $this->emulation->startEnvironmentEmulation($storeId, Area::AREA_FRONTEND, true);

        try {
            $total = $this->collectionBuilder->build($categoryId)->getSize();
        } finally {
            $this->emulation->stopEnvironmentEmulation();
        }

        return [
            'total' => (int)$total,
            'disabled' => 0,
            'notVisible' => 0,
        ];
    }
}
