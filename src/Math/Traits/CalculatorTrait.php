<?php

namespace Famoser\Elliptic\Math\Traits;

use Famoser\Elliptic\Primitives\Point;

trait CalculatorTrait
{
    public function isIdentity(Point $point): bool
    {
        return $this->calculator->isIdentity($point);
    }

    public function getIdentity(): Point
    {
        return $this->calculator->getIdentity();
    }

    public function negate(Point $point): Point
    {
        return $this->calculator->negate($point);
    }

    public function add(Point $a, Point $b): Point
    {
        return $this->calculator->add($a, $b);
    }

    public function double(Point $a): Point
    {
        return $this->calculator->double($a);
    }

    public function mul(Point $point, \GMP $factor): Point
    {
        return $this->calculator->mul($point, $factor);
    }

    public function mulH(Point $point): Point
    {
        return $this->calculator->mulH($point);
    }
}
