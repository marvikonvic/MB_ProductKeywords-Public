<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Test\Unit\Model;

use MB\ProductKeywords\Model\KeywordNormalizer;
use PHPUnit\Framework\TestCase;

class KeywordNormalizerTest extends TestCase
{
    private KeywordNormalizer $normalizer;

    protected function setUp(): void
    {
        $this->normalizer = new KeywordNormalizer();
    }

    public function testBuildsNameTermsAndNormalizedVariants(): void
    {
        $values = $this->normalizer->fromName('Hisense TELEVIZOR 50A6Q 50" LED 4K SMART TV');

        self::assertContains('Hisense TELEVIZOR 50A6Q 50" LED 4K SMART TV', $values);
        self::assertContains('50"', $values);
        self::assertContains('50', $values);
        self::assertContains('4K', $values);
        self::assertContains('4 K', $values);
    }

    public function testAddsJoinedModelVariant(): void
    {
        $values = $this->normalizer->fromName('BEKO APARAT ZA KAFU CEP 5464 DX');

        self::assertContains('CEP5464DX', $values);
    }

    public function testDeduplicatesCaseInsensitively(): void
    {
        self::assertSame(['Samsung'], $this->normalizer->deduplicate(['Samsung', 'SAMSUNG', ' samsung ']));
    }

    public function testJoinRespectsMaximumLengthWithoutCuttingTerms(): void
    {
        self::assertSame('Alpha, Beta', $this->normalizer->join(['Alpha', 'Beta', 'LongValue'], 11));
    }
}
