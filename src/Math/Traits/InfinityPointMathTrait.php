<?php

namespace Famoser\Elliptic\Math\Traits;

use Famoser\Elliptic\Primitives\Point;

trait InfinityPointMathTrait
{
    public function isIdentity(Point $a): bool
    {
        return $this->math->isIdentity($a);
    }

    public function getIdentity(): Point
    {
        return $this->math->getIdentity();
    }
}
