<?php

/** @noinspection DuplicatedCode */

namespace Famoser\Elliptic\Math\Calculator\Adder;

use Famoser\Elliptic\Math\Primitives\ProjectiveCoordinates;
use Famoser\Elliptic\Primitives\Point;

/**
 * Assumes Short Weierstrass curve with a=0
 * Hence of the form y^2 = x^3 + b
 *
 * Algorithms taken directly from original publication: https://eprint.iacr.org/2015/1060
 * The formulas are complete for curves of odd order (true for all secp*k1 curves):
 * They support points regardless of whether they are at infinity, are the same or different.
 *
 * Requires $this->b3 to be set to 3*b mod p.
 */
trait SW_A0_Adder
{
    public function negate(ProjectiveCoordinates $point): ProjectiveCoordinates
    {
        return new ProjectiveCoordinates($point->X, $this->field->neg($point->Y), $point->Z);
    }

    /**
     * Algorithm 7: Complete, projective point addition
     * Cost: 12M + 2m3b + 19a (for M multiplication, m3b multiplication by 3b, a additions)
     */
    public function add(ProjectiveCoordinates $a, ProjectiveCoordinates $b): ProjectiveCoordinates
    {
        $X1 = $a->X;
        $Y1 = $a->Y;
        $Z1 = $a->Z;
        $X2 = $b->X;
        $Y2 = $b->Y;
        $Z2 = $b->Z;

        $t0 = $this->field->mul($X1, $X2);
        $t1 = $this->field->mul($Y1, $Y2);
        $t2 = $this->field->mul($Z1, $Z2);
        $t3 = $this->field->add($X1, $Y1);
        $t4 = $this->field->add($X2, $Y2);
        $t3 = $this->field->mul($t3, $t4);
        $t4 = $this->field->add($t0, $t1);
        $t3 = $this->field->sub($t3, $t4);
        $t4 = $this->field->add($Y1, $Z1);
        $X3 = $this->field->add($Y2, $Z2);
        $t4 = $this->field->mul($t4, $X3);
        $X3 = $this->field->add($t1, $t2);
        $t4 = $this->field->sub($t4, $X3);
        $X3 = $this->field->add($X1, $Z1);
        $Y3 = $this->field->add($X2, $Z2);
        $X3 = $this->field->mul($X3, $Y3);
        $Y3 = $this->field->add($t0, $t2);
        $Y3 = $this->field->sub($X3, $Y3);
        $X3 = $this->field->add($t0, $t0);
        $t0 = $this->field->add($X3, $t0);
        $t2 = $this->field->mul($this->b3, $t2);
        $Z3 = $this->field->add($t1, $t2);
        $t1 = $this->field->sub($t1, $t2);
        $Y3 = $this->field->mul($this->b3, $Y3);
        $X3 = $this->field->mul($t4, $Y3);
        $t2 = $this->field->mul($t3, $t1);
        $X3 = $this->field->sub($t2, $X3);
        $Y3 = $this->field->mul($Y3, $t0);
        $t1 = $this->field->mul($t1, $Z3);
        $Y3 = $this->field->add($t1, $Y3);
        $t0 = $this->field->mul($t0, $t3);
        $Z3 = $this->field->mul($Z3, $t4);
        $Z3 = $this->field->add($Z3, $t0);

        return new ProjectiveCoordinates($X3, $Y3, $Z3);
    }

    /**
     * Algorithm 9: Exception-free point doubling
     * Cost: 6M + 2S + 1m3b + 9a (for M multiplication, S square, m3b multiplication by 3b, a additions)
     */
    public function double(ProjectiveCoordinates $a): ProjectiveCoordinates
    {
        $X = $a->X;
        $Y = $a->Y;
        $Z = $a->Z;

        $t0 = $this->field->sq($Y);
        $Z3 = $this->field->add($t0, $t0);
        $Z3 = $this->field->add($Z3, $Z3);
        $Z3 = $this->field->add($Z3, $Z3);
        $t1 = $this->field->mul($Y, $Z);
        $t2 = $this->field->sq($Z);
        $t2 = $this->field->mul($this->b3, $t2);
        $X3 = $this->field->mul($t2, $Z3);
        $Y3 = $this->field->add($t0, $t2);
        $Z3 = $this->field->mul($t1, $Z3);
        $t1 = $this->field->add($t2, $t2);
        $t2 = $this->field->add($t1, $t2);
        $t0 = $this->field->sub($t0, $t2);
        $Y3 = $this->field->mul($t0, $Y3);
        $Y3 = $this->field->add($X3, $Y3);
        $t1 = $this->field->mul($X, $Y);
        $X3 = $this->field->mul($t0, $t1);
        $X3 = $this->field->add($X3, $X3);

        return new ProjectiveCoordinates($X3, $Y3, $Z3);
    }

    /**
     * Algorithm 8: Complete, mixed point addition
     * Cost: 11M + 2m3b + 13a (for M multiplication, m3b multiplication by 3b, a additions)
     */
    public function addAffine(ProjectiveCoordinates $a, Point $b): ProjectiveCoordinates
    {
        $X1 = $a->X;
        $Y1 = $a->Y;
        $Z1 = $a->Z;
        $X2 = $b->x;
        $Y2 = $b->y;

        $t0 = $this->field->mul($X1, $X2);
        $t1 = $this->field->mul($Y1, $Y2);
        $t3 = $this->field->add($X2, $Y2);
        $t4 = $this->field->add($X1, $Y1);
        $t3 = $this->field->mul($t3, $t4);
        $t4 = $this->field->add($t0, $t1);
        $t3 = $this->field->sub($t3, $t4);
        $t4 = $this->field->mul($Y2, $Z1);
        $t4 = $this->field->add($t4, $Y1);
        $Y3 = $this->field->mul($X2, $Z1);
        $Y3 = $this->field->add($Y3, $X1);
        $X3 = $this->field->add($t0, $t0);
        $t0 = $this->field->add($X3, $t0);
        $t2 = $this->field->mul($this->b3, $Z1);
        $Z3 = $this->field->add($t1, $t2);
        $t1 = $this->field->sub($t1, $t2);
        $Y3 = $this->field->mul($this->b3, $Y3);
        $X3 = $this->field->mul($t4, $Y3);
        $t2 = $this->field->mul($t3, $t1);
        $X3 = $this->field->sub($t2, $X3);
        $Y3 = $this->field->mul($Y3, $t0);
        $t1 = $this->field->mul($t1, $Z3);
        $Y3 = $this->field->add($t1, $Y3);
        $t0 = $this->field->mul($t0, $t3);
        $Z3 = $this->field->mul($Z3, $t4);
        $Z3 = $this->field->add($Z3, $t0);

        return new ProjectiveCoordinates($X3, $Y3, $Z3);
    }
}
