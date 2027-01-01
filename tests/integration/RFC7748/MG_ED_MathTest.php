<?php

namespace Famoser\Elliptic\Tests\Integration\RFC7748;

use Famoser\Elliptic\Curves\BernsteinCurveFactory;
use Famoser\Elliptic\Math\MG_ED_Math;
use Famoser\Elliptic\Serializer\PointDecoder\MGPointDecoder;
use Famoser\Elliptic\Serializer\PointDecoder\PointDecoderException;
use Famoser\Elliptic\Serializer\RFC7748Serializer;
use PHPUnit\Framework\TestCase;

class MG_ED_MathTest extends TestCase
{
    use RFC7748TestVectorsTrait;

    /**
     * @dataProvider vectors448
     */
    public function testTestVectors448OnEd(string $scalar, string $u, string $expectedResult): void
    {
        $curve = BernsteinCurveFactory::curve448();
        $birationalMapping = BernsteinCurveFactory::curve448ToEdwardsNegated();
        $edwardsCurve = BernsteinCurveFactory::curve448EdwardsNegated();
        $calculator = new MG_ED_Math($curve, $birationalMapping, $edwardsCurve);

        $decoder = new RFC7748Serializer();
        $scalar = $decoder->decodeScalar448($scalar);
        $u = $decoder->decodeUCoordinate($u, 448);

        try {
            $pointDecoder = new MGPointDecoder($curve);
            $uPoint = $pointDecoder->fromXCoordinate($u, true);
        } catch (PointDecoderException) {
            $this->markTestSkipped();
        }

        $result = $calculator->mul($uPoint, $scalar);
        $encodedResult = $decoder->encodeUCoordinate($result->x, 448);
        $this->assertEquals($expectedResult, $encodedResult);
    }
}
