<?php

namespace Famoser\Elliptic\Math;

use Famoser\Elliptic\Math\Calculator\EDUnsafeCalculator;
use Famoser\Elliptic\Math\Traits\CalculatorTrait;
use Famoser\Elliptic\Primitives\Curve;

/**
 * (Untwisted) Edwards math
 */
class EDUnsafeMath extends AbstractMath
{
    use CalculatorTrait;

    private readonly EDUnsafeCalculator $calculator;

    public function __construct(Curve $curve)
    {
        parent::__construct($curve);

        $this->calculator = new EDUnsafeCalculator($curve);
    }
}
