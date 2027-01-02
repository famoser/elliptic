<?php

namespace Famoser\Elliptic\Math;

use Famoser\Elliptic\Math\Traits\MathAddTrait;
use Famoser\Elliptic\Math\Traits\MathIdentityTrait;
use Famoser\Elliptic\Primitives\Point;

/**
 * Co-factor-safe `mul` for `$factor` in the range [0, h*N].
 * Clears the last log2(h) bits of the $factor, then multiplies with the $factor.
 */
class ClampedMath extends AbstractMath
{
    use MathIdentityTrait;
    use MathAddTrait;

    private readonly MathInterface $math;

    public function __construct(MathInterface $math)
    {
        parent::__construct($math->getCurve());

        $this->math = $math;
    }

    public function mul(Point $point, \GMP $factor): Point
    {
        $clampedFactor = gmp_div($factor, $this->curve->getH());
        $clampedPoint = $this->math->mulH($point);

        return $this->math->mul($clampedPoint, $clampedFactor);
    }

    public function mulH(Point $point): Point
    {
        return $this->math->mulH($point);
    }
}
