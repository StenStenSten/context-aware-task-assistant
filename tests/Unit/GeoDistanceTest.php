<?php

namespace Tests\Unit;

use App\Support\GeoDistance;
use PHPUnit\Framework\TestCase;

class GeoDistanceTest extends TestCase
{
    public function test_distance_between_identical_points_is_zero(): void
    {
        $this->assertEqualsWithDelta(0.0, GeoDistance::metersBetween(59.437, 24.7536, 59.437, 24.7536), 0.01);
    }

    public function test_distance_between_known_points_is_in_expected_range(): void
    {
        $meters = GeoDistance::metersBetween(59.4370, 24.7536, 59.4380, 24.7536);

        $this->assertGreaterThan(100, $meters);
        $this->assertLessThan(130, $meters);
    }
}
