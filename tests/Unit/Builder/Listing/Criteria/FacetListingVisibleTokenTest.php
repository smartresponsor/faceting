<?php

declare(strict_types=1);

namespace App\Faceting\Tests\Unit\Builder\Listing\Criteria;

use App\Faceting\Builder\Listing\Criteria\FacetListingCriteriaBuilder;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;

final class FacetListingVisibleTokenTest extends TestCase
{
    public function testUnrecognizedVisibleTokenStaysNullWhileKnownTokensMap(): void
    {
        $builder = new FacetListingCriteriaBuilder();

        self::assertNull($builder->buildFromRequest(new Request(['visible' => 'maybe']))->visible);
        self::assertTrue($builder->buildFromRequest(new Request(['visible' => 'yes']))->visible);
        self::assertFalse($builder->buildFromRequest(new Request(['visible' => '0']))->visible);
    }
}
