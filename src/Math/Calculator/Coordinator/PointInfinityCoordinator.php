<?php

namespace Famoser\Elliptic\Math\Calculator\Coordinator;

use Famoser\Elliptic\Primitives\Point;

trait PointInfinityCoordinator
{
    public function getIdentity(): Point
    {
        return $this->getInfinity();
    }

    public function isIdentity(Point $point): bool
    {
        return $this->isInfinity($point);
    }

    public function getInfinity(): Point
    {
        return new Point(gmp_init(0), gmp_init(0));
    }

    public function isInfinity(Point $point): bool
    {
        return gmp_cmp($point->x, 0) === 0 && gmp_cmp($point->y, 0) === 0;
    }
}
