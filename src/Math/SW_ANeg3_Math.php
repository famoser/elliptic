<?php

namespace Famoser\Elliptic\Math;

use Famoser\Elliptic\Math\Calculator\SW_ANeg3_Calculator;
use Famoser\Elliptic\Math\Traits\MathInfinityTrait;
use Famoser\Elliptic\Math\Traits\NativeCalculatorTrait;
use Famoser\Elliptic\Primitives\Curve;

/**
 * Assumes Short Weierstrass curve with a=-3
 *
 * Some hardening against side-channels has been done.
 */
class SW_ANeg3_Math extends AbstractMath implements MathInfinityInterface
{
    use NativeCalculatorTrait;
    use MathInfinityTrait;

    private readonly SW_ANeg3_Calculator $calculator;

    public function __construct(Curve $curve)
    {
        parent::__construct($curve);

        $this->calculator = new SW_ANeg3_Calculator($curve);
    }
}
