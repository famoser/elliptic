<?php

namespace Famoser\Elliptic\Math\Calculator;

use Famoser\Elliptic\Math\Calculator\Adder\SWUnsafeAdder;
use Famoser\Elliptic\Math\Calculator\Coordinator\PointInfinityCoordinator;
use Famoser\Elliptic\Math\Calculator\Multiplicator\MultiplicationCalculator;
use Famoser\Elliptic\Math\Calculator\Swapper\PointSwapper;
use Famoser\Elliptic\Primitives\Curve;
use Famoser\Elliptic\Primitives\CurveType;
use Famoser\Elliptic\Primitives\Point;

/**
 * Calculator for short-weierstrass curves, with an unsafe (in particular non-constant-time) adder
 *
 * @extends AbstractCalculator<Point>
 */
class SWUnsafeCalculator extends AbstractCalculator
{
    use PointInfinityCoordinator; // The identity is equal to infinity, and the infinity is at (0,1)
    use SWUnsafeAdder;
    use PointSwapper;

    /** @use MultiplicationCalculator<Point> */
    use MultiplicationCalculator;

    public function __construct(Curve $curve)
    {
        parent::__construct($curve);

        // check allowed to use this calculator
        $check = $curve->getType() === CurveType::ShortWeierstrass;
        $check &= gmp_cmp($curve->getB(), 0) !== 0; // B cannot be zero else (0,0) would be a valid solution / cannot represent infinity
        if (!$check) {
            throw new \AssertionError('Cannot use this calculator with the chosen curve.');
        }
    }
}
