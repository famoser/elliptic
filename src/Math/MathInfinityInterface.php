<?php

namespace Famoser\Elliptic\Math;

use Famoser\Elliptic\Primitives\Curve;
use Famoser\Elliptic\Primitives\Point;

interface MathInfinityInterface extends MathInterface
{
    public function isInfinity(Point $point): bool;
    public function getInfinity(): Point;
}
