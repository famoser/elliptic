<?php

namespace Famoser\Elliptic\Math;

use Famoser\Elliptic\Math\Traits\BirationalMapMathTrait;
use Famoser\Elliptic\Math\Traits\MathInfinityTrait;
use Famoser\Elliptic\Primitives\BirationalMap;
use Famoser\Elliptic\Primitives\Curve;

/**
 * Assumes a montgomery curve with a birational map to a twisted edwards curve a=-1.
 *
 * Some hardening against side-channels has been done.
 */
class MG_TwED_ANeg1_Math extends AbstractMath implements MathInfinityInterface
{
    use BirationalMapMathTrait;
    use MathInfinityTrait;

    private readonly TwED_ANeg1_Math $math;

    public function __construct(Curve $curve, private readonly BirationalMap $birationalMap, Curve $targetCurve)
    {
        parent::__construct($curve);

        $this->math = new TwED_ANeg1_Math($targetCurve);
    }
}
