<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Test\Unit\Model;

use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\Product\Visibility;
use MB\ProductKeywords\Model\Config;
use MB\ProductKeywords\Model\Data\AttributeValueResult;
use MB\ProductKeywords\Model\ProfileResolver;
use MB\ProductKeywords\Model\ReadinessChecker;
use PHPUnit\Framework\TestCase;

class ReadinessCheckerTest extends TestCase
{
    public function testWaitsWhenDescriptionAndImageAreMissing(): void
    {
        $config = $this->createMock(Config::class);
        $config->method('enabledOnly')->willReturn(true);
        $config->method('visibleOnly')->willReturn(true);
        $config->method('requireDescription')->willReturn(true);
        $config->method('requireBaseImage')->willReturn(true);
        $profileResolver = $this->createMock(ProfileResolver::class);
        $product = $this->createMock(Product::class);
        $product->method('getStatus')->willReturn(Status::STATUS_ENABLED);
        $product->method('getVisibility')->willReturn(Visibility::VISIBILITY_BOTH);
        $product->method('getDescription')->willReturn('');
        $product->method('getData')->with('image')->willReturn('no_selection');

        $result = (new ReadinessChecker($config, $profileResolver))->check(
            $product,
            new AttributeValueResult([], ['vrsta_all'], [], ['vrsta_all'])
        );

        self::assertFalse($result->isReady());
        self::assertSame('waiting_for_product_data', $result->getStatus());
    }

    public function testAllowsProductWhenAttributeSetHasNoEligibleAttributes(): void
    {
        $config = $this->createMock(Config::class);
        $config->method('enabledOnly')->willReturn(false);
        $config->method('visibleOnly')->willReturn(false);
        $config->method('requireDescription')->willReturn(false);
        $config->method('requireBaseImage')->willReturn(false);
        $profileResolver = $this->createMock(ProfileResolver::class);
        $profileResolver->method('resolve')->willReturn(['mode' => 'use_when_available', 'required_codes' => []]);
        $product = $this->createMock(Product::class);
        $product->method('getAttributeSetId')->willReturn(4);

        $result = (new ReadinessChecker($config, $profileResolver))->check(
            $product,
            new AttributeValueResult([], [], [], [])
        );

        self::assertTrue($result->isReady());
        self::assertSame('pending', $result->getStatus());
    }

    public function testStrictProfileWaitsForRequiredAttribute(): void
    {
        $config = $this->createMock(Config::class);
        $config->method('enabledOnly')->willReturn(false);
        $config->method('visibleOnly')->willReturn(false);
        $config->method('requireDescription')->willReturn(false);
        $config->method('requireBaseImage')->willReturn(false);
        $profileResolver = $this->createMock(ProfileResolver::class);
        $profileResolver->method('resolve')->willReturn([
            'mode' => 'require_filterable',
            'required_codes' => ['vrsta_all'],
        ]);
        $product = $this->createMock(Product::class);
        $product->method('getAttributeSetId')->willReturn(11);

        $result = (new ReadinessChecker($config, $profileResolver))->check(
            $product,
            new AttributeValueResult([], ['vrsta_all'], [], ['vrsta_all'])
        );

        self::assertFalse($result->isReady());
        self::assertSame('waiting_for_product_attributes', $result->getStatus());
    }
}
