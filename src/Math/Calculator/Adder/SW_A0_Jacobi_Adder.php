<?php

/** @noinspection DuplicatedCode */

namespace Famoser\Elliptic\Math\Calculator\Adder;

use Famoser\Elliptic\Math\Primitives\ProjectiveCoordinates;
use Famoser\Elliptic\Primitives\Point;

/**
 * Assumes Short Weierstrass curve with a=0
 * Hence of the form y^2 = x^3 + b
 *
 * Chosen as it is the best general variant (no conditions on Z1/Z2) from https://www.hyperelliptic.org/EFD/g1p/auto-shortw-jacobian-0.html
 */
trait SW_A0_Jacobi_Adder
{
    /**
     * https://www.hyperelliptic.org/EFD/g1p/auto-shortw-jacobian-0.html#addition-add-2007-bl
     * Cost: 11M + 5S + 9a (for M multiplication, S square, a additions)
     */
    public function add(ProjectiveCoordinates $a, ProjectiveCoordinates $b): ProjectiveCoordinates
    {
        $X1 = $a->X;
        $Y1 = $a->Y;
        $Z1 = $a->Z;
        $X2 = $b->X;
        $Y2 = $b->Y;
        $Z2 = $b->Z;

        $b = $this->curve->getB();

        $Z1Z1 = $this->field->sq($Z1);
        /*
         * implement:
         * Z1Z1 = Z1^2
Z2Z2 = Z2^2
U1 = X1*Z2Z2
U2 = X2*Z1Z1
t0 = Z2*Z2Z2
S1 = Y1*t0
t1 = Z1*Z1Z1
S2 = Y2*t1
H = U2-U1
t2 = 2*H
I = t2^2
J = H*I
t3 = S2-S1
r = 2*t3
V = U1*I
t4 = r^2
t5 = 2*V
t6 = t4-J
X3 = t6-t5
t7 = V-X3
t8 = S1*J
t9 = 2*t8
t10 = r*t7
Y3 = t10-t9
t11 = Z1+Z2
t12 = t11^2
t13 = t12-Z1Z1
t14 = t13-Z2Z2
Z3 = t14*H

         */

        return new ProjectiveCoordinates($X3, $Y3, $Z3);
    }

    /**
     * https://www.hyperelliptic.org/EFD/g1p/auto-shortw-jacobian-0.html#doubling-dbl-2009-l
     * Cost: 2M + 5S + 2mb + 4s + 1a (for M multiplication, S square, mb multiplication by b, s subtractions, a additions)
     */
    public function double(ProjectiveCoordinates $a): ProjectiveCoordinates
    {
        $X = $a->X;
        $Y = $a->Y;
        $Z = $a->Z;

        $b = $this->curve->getB();

        /*
         *       A = X12
      B = Y12
      C = B2
      D = 2*((X1+B)2-A-C)
      E = 3*A
      F = E2
      X3 = F-2*D
      Y3 = E*(D-X3)-8*C
      Z3 = 2*Y1*Z1
         */

        return new ProjectiveCoordinates($X3, $Y3, $Z3);
    }
}
