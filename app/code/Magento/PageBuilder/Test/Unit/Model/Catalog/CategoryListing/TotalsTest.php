<?php
/**
 * Copyright 2026 Adobe
 * All Rights Reserved.
 */

declare(strict_types=1);

namespace Magento\PageBuilder\Test\Unit\Model\Catalog\CategoryListing;

use Magento\Catalog\Model\ResourceModel\Product\Collection;
use Magento\PageBuilder\Model\Catalog\CategoryListing\CollectionBuilder;
use Magento\PageBuilder\Model\Catalog\CategoryListing\StoreResolver;
use Magento\PageBuilder\Model\Catalog\CategoryListing\Totals;
use Magento\Store\Model\App\Emulation;
use PHPUnit\Framework\TestCase;

class TotalsTest extends TestCase
{
    public function testTotalsAreCountedInTheResolvedStorefront(): void
    {
        $calls = [];
        $collection = $this->createStub(Collection::class);
        $collection->method('getSize')->willReturn(7);

        $storeResolver = $this->createMock(StoreResolver::class);
        $storeResolver->expects($this->once())->method('resolve')->with(3)->willReturn(3);

        $collectionBuilder = $this->createMock(CollectionBuilder::class);
        $collectionBuilder->expects($this->once())
            ->method('build')
            ->with(42)
            ->willReturnCallback(function () use (&$calls, $collection) {
                $calls[] = 'build';
                return $collection;
            });

        $emulation = $this->createMock(Emulation::class);
        $emulation->expects($this->once())
            ->method('startEnvironmentEmulation')
            ->with(3, 'frontend', true)
            ->willReturnCallback(function () use (&$calls) {
                $calls[] = 'start';
            });
        $emulation->expects($this->once())
            ->method('stopEnvironmentEmulation')
            ->willReturnCallback(function () use (&$calls, $emulation) {
                $calls[] = 'stop';
                return $emulation;
            });

        $this->assertSame(
            ['total' => 7, 'disabled' => 0, 'notVisible' => 0],
            (new Totals($collectionBuilder, $emulation, $storeResolver))->getTotals(42, 3)
        );
        $this->assertSame(['start', 'build', 'stop'], $calls);
    }

    public function testEmulationIsStoppedWhenCountingFails(): void
    {
        $storeResolver = $this->createStub(StoreResolver::class);
        $storeResolver->method('resolve')->willReturn(1);

        $collectionBuilder = $this->createStub(CollectionBuilder::class);
        $collectionBuilder->method('build')->willThrowException(new \RuntimeException('Search failed'));

        $emulation = $this->createMock(Emulation::class);
        $emulation->expects($this->once())->method('startEnvironmentEmulation')->with(1, 'frontend', true);
        $emulation->expects($this->once())->method('stopEnvironmentEmulation')->willReturnSelf();

        $this->expectExceptionMessage('Search failed');
        (new Totals($collectionBuilder, $emulation, $storeResolver))->getTotals(42);
    }
}
