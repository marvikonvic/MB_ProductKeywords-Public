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

        self::assertContains('Hisense TELEVIZOR 50A6Q 50 inča', $values);
        self::assertNotContains('50"', $values);
        self::assertContains('50', $values);
        self::assertContains('4K', $values);
        self::assertContains('4 K', $values);
    }

    public function testAddsJoinedModelVariant(): void
    {
        $values = $this->normalizer->fromName('BEKO APARAT ZA KAFU CEP 5464 DX');

        self::assertContains('CEP5464DX', $values);
    }

    public function testConvertsSymbolsToKeywordSeparators(): void
    {
        self::assertSame(
            ['TV 50 inča', 'Brand', '90', 'C', 'Model', 'black'],
            $this->normalizer->deduplicate(['TV 50"', 'Brand®©', '90°ºC', 'Model(black)', 'Brand'])
        );
        self::assertSame([], $this->normalizer->splitCustom('()®°©º'));
        self::assertSame('43 inča, 109 cm', $this->normalizer->join(['43" (109 cm)', ',,', '109 cm'], 100));
        self::assertSame(['{category}'], $this->normalizer->splitCustom('{category}'));
        self::assertSame('TV 50 inča, Brand', $this->normalizer->join(['TV 50"', 'Brand®'], 100));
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
