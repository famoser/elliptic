<?php

namespace Famoser\Elliptic\Math;

use Famoser\Elliptic\Math\Calculator\TwEDUnsafeCalculator;
use Famoser\Elliptic\Math\Traits\CalculatorTrait;
use Famoser\Elliptic\Primitives\Curve;

/**
 * Twisted Edwards math
 */
class TwEDUnsafeMath extends AbstractMath
{
    use CalculatorTrait;

    private readonly TwEDUnsafeCalculator $calculator;

    public function __construct(Curve $curve)
    {
        parent::__construct($curve);

        $this->calculator = new TwEDUnsafeCalculator($curve);
    }
}
