<?php
/**
 * Copyright 2026 Adobe
 * All Rights Reserved.
 */

declare(strict_types=1);

namespace Magento\PageBuilder\Test\Unit\Plugin\Widget\Model;

use Magento\CatalogWidget\Block\Product\ProductsList;
use Magento\PageBuilder\Block\Catalog\Product\CategoryListing;
use Magento\PageBuilder\Plugin\Widget\Model\HideCategoryListingWidget;
use Magento\Widget\Model\Widget;
use PHPUnit\Framework\TestCase;

class HideCategoryListingWidgetTest extends TestCase
{
    public function testOnlyTheCategoryListingIsRemoved(): void
    {
        $categoryListing = ['code' => 'pagebuilder_category_listing', 'type' => CategoryListing::class];
        $productsList = ['code' => 'products_list', 'type' => ProductsList::class];

        $this->assertSame(
            [$productsList],
            (new HideCategoryListingWidget())->afterGetWidgetsArray(
                $this->createStub(Widget::class),
                [$categoryListing, $productsList]
            )
        );
    }
}
