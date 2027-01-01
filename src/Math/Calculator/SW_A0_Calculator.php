<?php

namespace Famoser\Elliptic\Math\Calculator;

use Famoser\Elliptic\Math\Calculator\Adder\SW_A0_Jacobi_Adder;
use Famoser\Elliptic\Math\Calculator\Adder\SW_ANeg3_Jacobi_Adder;
use Famoser\Elliptic\Math\Calculator\Coordinator\JacobiCoordinator;
use Famoser\Elliptic\Math\Calculator\Coordinator\ProjectiveZ0Coordinator;
use Famoser\Elliptic\Math\Calculator\Multiplicator\MultiplicationCalculator;
use Famoser\Elliptic\Math\Calculator\Swapper\ProjectiveSwapper;
use Famoser\Elliptic\Math\Primitives\ProjectiveCoordinates;
use Famoser\Elliptic\Primitives\Curve;
use Famoser\Elliptic\Primitives\CurveType;

/**
 * Calculator for short weierstrass curves with A = 0
 *
 * @extends AbstractCalculator<ProjectiveCoordinates>
 */
class SW_A0_Calculator extends AbstractCalculator
{
    use JacobiCoordinator;
    use SW_A0_Jacobi_Adder;
    use ProjectiveSwapper;

    /** @use MultiplicationCalculator<ProjectiveCoordinates> */
    use MultiplicationCalculator;

    public function __construct(Curve $curve)
    {
        parent::__construct($curve);

        // check allowed to use this calculator
        $check = $curve->getType() === CurveType::ShortWeierstrass;
        $check &= gmp_cmp($curve->getA(), gmp_init(0)) === 0;
        if (!$check) {
            throw new \AssertionError('Cannot use this calculator with the chosen curve.');
        }
    }
}
