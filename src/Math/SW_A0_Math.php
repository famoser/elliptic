<?php

namespace Famoser\Elliptic\Math;

use Famoser\Elliptic\Math\Calculator\SW_A0_Calculator;
use Famoser\Elliptic\Math\Traits\MathInfinityTrait;
use Famoser\Elliptic\Math\Traits\NativeCalculatorTrait;
use Famoser\Elliptic\Primitives\Curve;

/**
 * Assumes Short Weierstrass curve with a=0
 *
 * Some hardening against side-channels has been done.
 */
class SW_A0_Math extends AbstractMath implements MathInfinityInterface
{
    use NativeCalculatorTrait;
    use MathInfinityTrait;

    private readonly SW_A0_Calculator $calculator;

    public function __construct(Curve $curve)
    {
        parent::__construct($curve);

        $this->calculator = new SW_A0_Calculator($curve);
    }
}
