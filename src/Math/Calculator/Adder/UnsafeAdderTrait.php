<?php

namespace Famoser\Elliptic\Math\Calculator\Adder;

use Famoser\Elliptic\Primitives\Point;

/**
 * Rules from https://www.secg.org/SEC1-Ver-1.0.pdf (2.2.1), formulated for short weiherstrass
 * They also apply to montgomery curves, as negation works the same.
 */
trait UnsafeAdderTrait
{
    public function negate(Point $point): Point
    {
        return new Point($point->x, $this->field->neg($point->y));
    }

    public function add(Point $a, Point $b): Point
    {
        // rule 1 & 2
        if ($this->isIdentity($a)) {
            return clone $b;
        } elseif ($this->isIdentity($b)) {
            return clone $a;
        }

        if (gmp_cmp($a->x, $b->x) === 0) {
            // rule 3
            if (gmp_cmp($b->y, $a->y) !== 0 || gmp_cmp($a->y, 0) === 0) {
                return $this->getIdentity();
            }

            // rule 5
            return $this->double($a);
        }

        return $this->addRule4($a, $b);
    }

    public function double(Point $a): Point
    {
        return $this->doubleRule5($a);
    }
}
