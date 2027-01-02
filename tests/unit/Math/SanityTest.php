<?php

namespace Famoser\Elliptic\Tests\Unit\Math;

use Famoser\Elliptic\Curves\BernsteinCurveFactory;
use Famoser\Elliptic\Curves\BrainpoolCurveFactory;
use Famoser\Elliptic\Curves\SEC2CurveFactory;
use Famoser\Elliptic\Math\EDMath;
use Famoser\Elliptic\Math\EDUnsafeMath;
use Famoser\Elliptic\Math\MathInfinityInterface;
use Famoser\Elliptic\Math\MathInterface;
use Famoser\Elliptic\Math\MG_ED_Math;
use Famoser\Elliptic\Math\MG_TwED_ANeg1_Math;
use Famoser\Elliptic\Math\MGUnsafeMath;
use Famoser\Elliptic\Math\SW_A0_Math;
use Famoser\Elliptic\Math\SW_ANeg3_Math;
use Famoser\Elliptic\Math\SW_QT_ANeg3_Math;
use Famoser\Elliptic\Math\SWUnsafeMath;
use Famoser\Elliptic\Math\TwED_ANeg1_Math;
use Famoser\Elliptic\Math\TwEDUnsafeMath;
use Famoser\Elliptic\Primitives\Point;
use Famoser\Elliptic\Tests\Math\ClampedMathTest;
use PHPUnit\Framework\TestCase;

class SanityTest extends TestCase
{
    public static function maths(): array
    {
        $secpCurves = [
            'secp192r1' => SEC2CurveFactory::secp192r1(),
            'secp224r1' => SEC2CurveFactory::secp224r1(),
            'secp256r1' => SEC2CurveFactory::secp256r1(),
            'secp384r1' => SEC2CurveFactory::secp384r1(),
            'secp521r1' => SEC2CurveFactory::secp521r1(),
        ];

        $secpKoblizCurves = [
            'secp192k1' => SEC2CurveFactory::secp192k1(),
            'secp224k1' => SEC2CurveFactory::secp224k1(),
            'secp256k1' => SEC2CurveFactory::secp256k1(),
        ];

        $brainpoolCurves = [
            'p160t1' => BrainpoolCurveFactory::p160t1(),
            'p192t1' => BrainpoolCurveFactory::p192t1(),
            'p224t1' => BrainpoolCurveFactory::p224t1(),
            'p256t1' => BrainpoolCurveFactory::p256t1(),
            'p320t1' => BrainpoolCurveFactory::p320t1(),
            'p384t1' => BrainpoolCurveFactory::p384t1(),
            'p512t1' => BrainpoolCurveFactory::p512t1(),
        ];

        $brainpoolTwistedCurves = [
            'p160r1' => [BrainpoolCurveFactory::p160r1(), BrainpoolCurveFactory::p160r1TwistToP160t1()],
            'p192r1' => [BrainpoolCurveFactory::p192r1(), BrainpoolCurveFactory::p192r1TwistToP192t1()],
            'p224r1' => [BrainpoolCurveFactory::p224r1(), BrainpoolCurveFactory::p224r1TwistToP224t1()],
            'p256r1' => [BrainpoolCurveFactory::p256r1(), BrainpoolCurveFactory::p256r1TwistToP256t1()],
            'p320r1' => [BrainpoolCurveFactory::p320r1(), BrainpoolCurveFactory::p320r1TwistToP320t1()],
            'p384r1' => [BrainpoolCurveFactory::p384r1(), BrainpoolCurveFactory::p384r1TwistToP384t1()],
            'p512r1' => [BrainpoolCurveFactory::p512r1(), BrainpoolCurveFactory::p512r1TwistToP512t1()],
        ];

        $bernsteinTwistedCurves = [
            'curve25519ToEdwards25519' => [BernsteinCurveFactory::curve25519(), BernsteinCurveFactory::curve25519ToEdwards25519(), BernsteinCurveFactory::edwards25519()]
        ];

        $bernsteinEdCurves = [
            'curve448ToEdwards' => [BernsteinCurveFactory::curve448(), BernsteinCurveFactory::curve448ToEdwardsNegated(), BernsteinCurveFactory::curve448EdwardsNegated()]
        ];

        $twistedEdwardsCurves = [
            'edwards25519' => BernsteinCurveFactory::edwards25519(),
        ];

        $edwardsCurves = [
            'edwards448' => BernsteinCurveFactory::edwards448(),
            'curve448EdwardsNegated' => BernsteinCurveFactory::curve448EdwardsNegated()
        ];

        $testsets = [];
        foreach (array_merge($secpCurves, $brainpoolCurves) as $name => $curve) {
            $testsets[$name . "_" . SW_ANeg3_Math::class] = [$name, new SW_ANeg3_Math($curve)];
            $testsets[$name . "_" . SWUnsafeMath::class] = [$name, new SWUnsafeMath($curve)];
        }
        foreach ($secpKoblizCurves as $name => $curve) {
            $testsets[$name . "_" . SW_A0_Math::class] = [$name, new SW_A0_Math($curve)];
            $testsets[$name . "_" . SWUnsafeMath::class] = [$name, new SWUnsafeMath($curve)];
        }
        foreach ($brainpoolTwistedCurves as $name => $curveAndTwist) {
            $testsets[$name . "_" . SW_QT_ANeg3_Math::class] = [$name, new SW_QT_ANeg3_Math(...$curveAndTwist)];
            $testsets[$name . "_" . SWUnsafeMath::class] = [$name, new SWUnsafeMath($curveAndTwist[0])];
        }
        foreach ($bernsteinTwistedCurves as $name => $curveAndMapping) {
            $testsets[$name . "_" . MG_TwED_ANeg1_Math::class] = [$name, new MG_TwED_ANeg1_Math(...$curveAndMapping)];
            $testsets[$name . "_" . MGUnsafeMath::class] = [$name, new MGUnsafeMath($curveAndMapping[0])];
        }
        foreach ($bernsteinEdCurves as $name => $curveAndMapping) {
            $testsets[$name . "_" . MG_ED_Math::class] = [$name, new MG_ED_Math(...$curveAndMapping)];
            $testsets[$name . "_" . MGUnsafeMath::class] = [$name, new MGUnsafeMath($curveAndMapping[0])];
        }
        foreach ($twistedEdwardsCurves as $name => $curve) {
            $testsets[$name . "_" . TwED_ANeg1_Math::class] = [$name, new TwED_ANeg1_Math($curve)];
            $testsets[$name . "_" . TwEDUnsafeMath::class] = [$name, new TwEDUnsafeMath($curve)];
        }
        foreach ($edwardsCurves as $name => $curve) {
            $testsets[$name . "_" . EDMath::class] = [$name, new EDMath($curve)];
            $testsets[$name . "_" . EDUnsafeMath::class] = [$name, new EDUnsafeMath($curve)];
        }
        foreach ($twistedEdwardsCurves as $name => $curve) {
            $testsets[$name . "_" . ClampedMathTest::class] = [$name, new TwED_ANeg1_Math($curve)];
        }

        return $testsets;
    }

    /**
     * @dataProvider maths
     */
    public function testMulEqualsDoubleAdd(string $curveName, MathInterface $math): void
    {
        $curve = $math->getCurve();

        // (1 + 1) * 2 + 1 = 5
        $onePlusOne = $math->add($curve->getG(), $curve->getG());
        $doubledOnePlusOne = $math->double($onePlusOne);
        $expected = $math->add($doubledOnePlusOne, $curve->getG());

        $factor = gmp_init(5);
        $actual = $math->mulG($factor);

        $this->assertObjectEquals($expected, $actual);
    }

    /**
     * @dataProvider maths
     */
    public function testNegate(string $curveName, MathInterface $math): void
    {
        $curve = $math->getCurve();

        // (G + -G) = O
        $negation = $math->negate($curve->getG());
        $expected = $math->add($negation, $curve->getG());

        $this->assertObjectEquals($expected, $math->getIdentity());
    }

    /**
     * @dataProvider maths
     */
    public function testMulHMultipliesByCofactor(string $curveName, MathInterface $math): void
    {
        $curve = $math->getCurve();

        $expected = $math->mul($curve->getG(), $curve->getH());
        $actual = $math->mulH($curve->getG());

        $this->assertObjectEquals($expected, $actual);
    }

    /**
     * @dataProvider maths
     */
    public function testOrder(string $curveName, MathInterface $math): void
    {
        $curve = $math->getCurve();

        $actual = $math->mulG(gmp_sub($curve->getN(), 1));
        $actual = $math->add($actual, $curve->getG());

        $this->assertTrue($math->isIdentity($actual));
    }

    /**
     * @dataProvider maths
     */
    public function testNegation(string $curveName, MathInterface $math): void
    {
        $curve = $math->getCurve();

        if (gmp_cmp($math->getIdentity()->y, gmp_init(0)) !== 0) {
            $this->markTestSkipped("Different infinity point representation as assumed for this test.");
        }

        $negativeG = new Point($curve->getG()->x, gmp_mod(gmp_neg($curve->getG()->y), $curve->getP()));
        $actual = $math->add($curve->getG(), $negativeG);

        $this->assertTrue($math->isIdentity($actual));
    }

    /**
     * @dataProvider maths
     */
    public function testInfinity(string $curveName, MathInterface $math): void
    {
        if (!$math instanceof MathInfinityInterface) {
            $this->markTestSkipped("No infinity for this curve type.");
        } else {
            $this->assertTrue($math->isIdentity($math->getInfinity()));
            $this->assertTrue($math->isInfinity($math->getIdentity()));
        }
    }
}
