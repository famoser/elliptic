<?php

namespace Famoser\Elliptic\Tests\Math;

use Famoser\Elliptic\Curves\BernsteinCurveFactory;
use Famoser\Elliptic\Math\ClampedMath;
use Famoser\Elliptic\Math\MGUnsafeMath;
use PHPUnit\Framework\TestCase;

class ClampedMathTest extends TestCase
{
    public function testMulIgnoresFactorBelowCofactor(): void
    {
        $math = new MGUnsafeMath(BernsteinCurveFactory::curve25519());
        $clamped = new ClampedMath($math);

        $withinClamp0 = [
            $clamped->getIdentity(),
            $clamped->mulG(gmp_init(0)),
            $clamped->mulG(gmp_init(1)),
            $clamped->mulG(gmp_init(3)),
            $clamped->mulG(gmp_init(7)),
        ];

        for ($i = 1; $i < count($withinClamp0); $i++) {
            $this->assertTrue($withinClamp0[$i - 1]->equals($withinClamp0[$i]));
        }

        $withinClamp1 = [
            $clamped->mulH($clamped->getCurve()->getG()),
            $clamped->mulG(gmp_init(8)),
            $clamped->mulG(gmp_init(9)),
            $clamped->mulG(gmp_init(11)),
            $clamped->mulG(gmp_init(15)),
        ];

        for ($i = 1; $i < count($withinClamp1); $i++) {
            $this->assertTrue($withinClamp1[$i - 1]->equals($withinClamp1[$i]));
        }
    }

    public function testWrapsMath(): void
    {
        $curve = BernsteinCurveFactory::curve25519();
        $G = $curve->getG();

        $math = new MGUnsafeMath($curve);
        $clamped = new ClampedMath($math);

        $this->assertTrue($clamped->add($G, $G)->equals($math->add($G, $G)));
        $this->assertTrue($clamped->double($G)->equals($math->double($G)));
        $this->assertTrue($clamped->getIdentity()->equals($math->getIdentity()));
        $this->assertEquals($clamped->isIdentity($G), $math->isIdentity($G));
        $this->assertEquals($clamped->isIdentity($clamped->getIdentity()), $math->isIdentity($math->getIdentity()));
    }
}
