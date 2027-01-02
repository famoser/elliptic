<?php

namespace Famoser\Elliptic\Math\Calculator\Coordinator;

use Famoser\Elliptic\Math\Calculator\Coordinator\Traits\ProjectiveRecoverAffineTrait;
use Famoser\Elliptic\Math\Primitives\ProjectiveCoordinates;
use Famoser\Elliptic\Primitives\Point;

/**
 * Projective coordinates (X,Y,Z) chosen such that affine coordinates (x=X/Z, y=Y/Z).
 */
trait ProjectiveInfinityCoordinator
{
    use ProjectiveRecoverAffineTrait;

    public function affineToNative(Point $point): ProjectiveCoordinates
    {
        // for Z = 1, it holds that X = x and Y = y
        if (gmp_cmp($point->x, 0) === 0 && gmp_cmp($point->y, 0) === 0) {
            return $this->getInfinity();
        }

        return new ProjectiveCoordinates($point->x, $point->y, gmp_init(1));
    }

    public function nativeToAffine(ProjectiveCoordinates $nativePoint): Point
    {
        return $this->recoverAffinePoint($nativePoint->X, $nativePoint->Y, $nativePoint->Z);
    }

    public function getIdentity(): ProjectiveCoordinates
    {
        return $this->getInfinity();
    }

    public function isIdentity(ProjectiveCoordinates $point): bool
    {
        return $this->isInfinity($point);
    }

    public function getInfinity(): ProjectiveCoordinates
    {
        return new ProjectiveCoordinates(gmp_init(0), gmp_init(1), gmp_init(0));
    }

    public function isInfinity(ProjectiveCoordinates $point): bool
    {
        return gmp_cmp($point->Z, 0) === 0;
    }
}
