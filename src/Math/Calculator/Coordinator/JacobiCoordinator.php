<?php

namespace Famoser\Elliptic\Math\Calculator\Coordinator;

use Famoser\Elliptic\Math\Calculator\Coordinator\Traits\ProjectiveRecoverAffineTrait;
use Famoser\Elliptic\Math\Primitives\ProjectiveCoordinates;
use Famoser\Elliptic\Primitives\Point;

/**
 * Jacobi coordinates (X,Y,Z) chosen such that affine coordinates (x=X/Z^2, y=Y/Z^3).
 */
trait JacobiCoordinator
{
    public function affineToNative(Point $point): ProjectiveCoordinates
    {
    }

    public function nativeToAffine(ProjectiveCoordinates $nativePoint): Point
    {
    }

    public function getIdentity(): ProjectiveCoordinates
    {
    }

    public function isIdentity(ProjectiveCoordinates $point): bool
    {
    }
}
