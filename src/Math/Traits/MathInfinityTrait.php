<?php

namespace Famoser\Elliptic\Math\Traits;

use Famoser\Elliptic\Primitives\Point;

/**
 * This treats only the special case where infinity = identity.
 *
 * The formulation here is somewhat "inverse", as strictly speaking the identity is the infinity.
 * But this avoids us to write duplicated code, which is in this case worth more than pedantry.
 */
trait MathInfinityTrait
{
    public function isInfinity(Point $a): bool
    {
        return $this->isIdentity($a);
    }

    public function getInfinity(): Point
    {
        return $this->getIdentity();
    }
}
