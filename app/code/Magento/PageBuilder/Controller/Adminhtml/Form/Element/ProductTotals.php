<?php
/**
 * Copyright 2019 Adobe
 * All Rights Reserved.
 */

declare(strict_types=1);

namespace Magento\PageBuilder\Controller\Adminhtml\Form\Element;

use Exception;
use Magento\Backend\App\Action\Context;
use Magento\CatalogWidget\Controller\Adminhtml\Product\Widget;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\PageBuilder\Model\Catalog\CategoryListing\Totals as CategoryListingTotals;

/**
 * Returns the number of products that match the provided conditions
 */
class ProductTotals extends Widget implements HttpPostActionInterface
{
    private const CONDITION_OPTION_CATEGORY_LISTING = 'category_listing';

    /**
     * @var \Magento\PageBuilder\Model\Catalog\ProductTotals
     */
    private $productTotals;

    /**
     * @var JsonFactory
     */
    private $jsonFactory;

    /**
     * @var CategoryListingTotals
     */
    private readonly CategoryListingTotals $categoryListingTotals;

    /**
     * @param Context $context
     * @param \Magento\PageBuilder\Model\Catalog\ProductTotals $productTotals
     * @param JsonFactory $jsonFactory
     * @param CategoryListingTotals|null $categoryListingTotals
     */
    public function __construct(
        Context $context,
        \Magento\PageBuilder\Model\Catalog\ProductTotals $productTotals,
        JsonFactory $jsonFactory,
        ?CategoryListingTotals $categoryListingTotals = null
    ) {
        $this->jsonFactory = $jsonFactory;
        $this->productTotals = $productTotals;
        $this->categoryListingTotals = $categoryListingTotals
            ?: ObjectManager::getInstance()->get(CategoryListingTotals::class);
        parent::__construct($context);
    }

    /**
     * @inheritdoc
     */
    public function execute()
    {
        $request = $this->getRequest();

        try {
            if ($request->getParam('conditionOption') === self::CONDITION_OPTION_CATEGORY_LISTING) {
                $storeId = $request->getParam('storeId');
                $response = $this->categoryListingTotals->getTotals(
                    (int)$request->getParam('categoryId'),
                    $storeId === null || $storeId === '' ? null : (int)$storeId
                );
            } else {
                $response = $this->productTotals->getProductTotals((string)$request->getParam('conditionValue'));
            }
        } catch (Exception $e) {
            $response = [
                'total' => 0,
                'disabled' => 0,
                'notVisible' => 0,
            ];
        }

        return $this->jsonFactory->create()->setData($response);
    }
}
