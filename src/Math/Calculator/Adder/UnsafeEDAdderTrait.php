<?php

namespace Famoser\Elliptic\Math\Calculator\Adder;

use Famoser\Elliptic\Primitives\Point;

/**
 * Rules inspired by https://www.secg.org/SEC1-Ver-1.0.pdf (2.2.1), formulated for short weiherstrass
 * But rule 3 is excluded, as the negation rule is different for edwards curves (twisted edwards, edwards)
 */
trait UnsafeEDAdderTrait
{
    public function negate(Point $point): Point
    {
        return new Point($this->field->neg($point->x), $point->y);
    }

    public function add(Point $a, Point $b): Point
    {
        // rule 1 & 2
        if ($this->isIdentity($a)) {
            return clone $b;
        } elseif ($this->isIdentity($b)) {
            return clone $a;
        }

        return $this->addRule4($a, $b);
    }

    public function double(Point $a): Point
    {
        return $this->doubleRule5($a);
    }
}
