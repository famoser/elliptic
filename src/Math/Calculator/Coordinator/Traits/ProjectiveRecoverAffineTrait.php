<?php

/** @noinspection DuplicatedCode */

namespace Famoser\Elliptic\Math\Calculator\Coordinator\Traits;

use Famoser\Elliptic\Primitives\Point;

/**
 * Recover affine point (x,y) given projective coordinates (x=X/Z,y=Y/Z).
 */
trait ProjectiveRecoverAffineTrait
{
    public function recoverAffinePoint(\GMP $X, \GMP $Y, \GMP $Z): Point
    {
        // to get x, need to calculate X/Z; same for y
        $zInverse = $this->field->invert($Z);

        // SW might be able to reach non-invertible $Z, return 0 in that case
        // for edwards, $Z=0 is never produced by the addition formulas
        $zInverse = $zInverse === false ? gmp_init(0) : $zInverse;

        $x = $this->field->mul($X, $zInverse);
        $y = $this->field->mul($Y, $zInverse);

        return new Point($x, $y);
    }
}
