<?php

namespace Famoser\Elliptic\Math\Calculator;

use Famoser\Elliptic\Math\Primitives\PrimeField;
use Famoser\Elliptic\Primitives\Curve;

/**
 * @template T
 *
 * @implements CalculatorInterface<T>
 */
abstract class AbstractCalculator implements CalculatorInterface
{
    protected readonly PrimeField $field;
    protected readonly PrimeField $nField;

    public function __construct(protected readonly Curve $curve)
    {
        $this->field = new PrimeField($curve->getP());

        /**
         * reducing the factor by N as this is the expected order of the group.
         *
         * this is dangerous in two cases:
         * - the group has a co-factor h > 1 (true for curve25519 and curve448). reducing by N but multiplying with a basepoint in the group hN will lead to wrong results. however, this should never happen as all points must be validated beforehand.
         * - the group order N is wrongly specified (true for curve448Edwards). clearly, this must be dealt with outside of the code.
         *
         * some standards propose reducing the factor by N*H (see NIST Cofactor Diffie-Hellman), to avoid problem #1
         * for curve25519, this is called "clamping" https://neilmadden.blog/2020/05/28/whats-the-curve25519-clamping-all-about/
         * but this leaks validation concerns into the multiplication procedure, and we intend to provide clean math here
         */
        $this->nField = new PrimeField($curve->getN());
    }
}
