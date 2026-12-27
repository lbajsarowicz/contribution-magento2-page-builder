<?php
/**
 * Copyright 2026 Adobe
 * All Rights Reserved.
 */

declare(strict_types=1);

namespace Magento\PageBuilder\Plugin\Widget\Model;

use Magento\PageBuilder\Block\Catalog\Product\CategoryListing;
use Magento\Widget\Model\Widget;

/**
 * Keeps the category listing block out of the widget pickers; the Products content type inserts it
 */
class HideCategoryListingWidget
{
    /**
     * Remove the category listing from the widgets offered to the admin user
     *
     * @param Widget $subject
     * @param array $result
     * @return array
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function afterGetWidgetsArray(Widget $subject, array $result): array
    {
        return array_values(
            array_filter($result, static fn (array $widget): bool => $widget['type'] !== CategoryListing::class)
        );
    }
}
