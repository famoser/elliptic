<?php

namespace Famoser\Elliptic\Math;

use Famoser\Elliptic\Math\Calculator\SWUnsafeCalculator;
use Famoser\Elliptic\Math\Traits\CalculatorTrait;
use Famoser\Elliptic\Math\Traits\MathInfinityTrait;
use Famoser\Elliptic\Primitives\Curve;

/**
 * Supports all Short Weierstrass curves by implementing their default calculation rules.
 *
 * This is in general unsafe, as not hardened against side-channels.
 */
class SWUnsafeMath extends AbstractMath implements MathInfinityInterface
{
    use CalculatorTrait;
    use MathInfinityTrait;

    private readonly SWUnsafeCalculator $calculator;

    public function __construct(Curve $curve)
    {
        parent::__construct($curve);

        $this->calculator = new SWUnsafeCalculator($curve);
    }
}
