<?php

namespace Famoser\Elliptic\Tests\Unit\Math\Calculator;

use Famoser\Elliptic\Curves\SEC2CurveFactory;
use Famoser\Elliptic\Math\Calculator\SW_A0_Calculator;
use Famoser\Elliptic\Math\Calculator\SW_ANeg3_Calculator;
use Famoser\Elliptic\Math\Primitives\ProjectiveCoordinates;
use Famoser\Elliptic\Math\SWUnsafeMath;
use Famoser\Elliptic\Primitives\Curve;
use Famoser\Elliptic\Primitives\Point;
use PHPUnit\Framework\TestCase;

class SW_A0_CalculatorTest extends TestCase
{
    public function testAddAffineSanity(): void
    {
        $curve = SEC2CurveFactory::secp192k1();
        $calculator = new SW_A0_Calculator($curve);

        $GNative = $calculator->affineToNative($curve->getG());
        $expectedResult = $calculator->add($GNative, $GNative);
        $actualResult = $calculator->addAffine($GNative, $curve->getG());

        $this->assertTrue($expectedResult->equals($actualResult));
    }
}
