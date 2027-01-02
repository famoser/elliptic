<?php

namespace Famoser\Elliptic\Math\Traits;

use Famoser\Elliptic\Primitives\Point;

trait MathAddTrait
{
    public function negate(Point $point): Point
    {
        return $this->math->negate($point);
    }

    public function add(Point $a, Point $b): Point
    {
        return $this->math->add($a, $b);
    }

    public function double(Point $a): Point
    {
        return $this->math->double($a);
    }
}
