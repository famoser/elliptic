<?php

namespace Famoser\Elliptic\Tests\Unit\Serializer\PointDecoder;

use Famoser\Elliptic\Curves\BernsteinCurveFactory;
use Famoser\Elliptic\Curves\CurveRepository;
use Famoser\Elliptic\Curves\SEC2CurveFactory;
use Famoser\Elliptic\Math\MathFactory;
use Famoser\Elliptic\Primitives\Curve;
use Famoser\Elliptic\Primitives\CurveType;
use Famoser\Elliptic\Primitives\Point;
use Famoser\Elliptic\Serializer\PointDecoder\EDPointDecoder;
use Famoser\Elliptic\Serializer\PointDecoder\MGPointDecoder;
use Famoser\Elliptic\Serializer\PointDecoder\PointDecoderFactory;
use Famoser\Elliptic\Serializer\PointDecoder\PointYDecoderInterface;
use Famoser\Elliptic\Serializer\PointDecoder\SWPointDecoder;
use Famoser\Elliptic\Serializer\PointDecoder\TwEDPointDecoder;
use Famoser\Elliptic\Tests\Unit\Math\Traits\InvalidCurveProviderTrait;
use PHPUnit\Framework\TestCase;

class PointDecoderFactoryTest extends TestCase
{
    use InvalidCurveProviderTrait;

    public static function curves(): array
    {
        $curve = new CurveRepository();
        $math = new MathFactory($curve);

        return [
            [$math, SEC2CurveFactory::secp256r1()],
            [$math, BernsteinCurveFactory::curve25519()],
            [$math, BernsteinCurveFactory::edwards25519()],
            [$math, BernsteinCurveFactory::edwards448()],
        ];
    }
    /**
     * @dataProvider curves
     */
    public function testCreatePointDecoder(MathFactory $factory, Curve $curve): void
    {
        $math = $factory->createUnsafeMath($curve);
        $pointDecoder = PointDecoderFactory::createPointDecoder($math);

        $point = $pointDecoder->fromCoordinates($curve->getG()->x, $curve->getG()->y);
        $this->assertTrue($curve->getG()->equals($point));
    }

    /**
     * @dataProvider curves
     */
    public function testCreatePointYDecoder(MathFactory $factory, Curve $curve): void
    {
        $math = $factory->createUnsafeMath($curve);
        $pointDecoder = PointDecoderFactory::createPointYDecoder($math);

        if (in_array($curve->getType(), [CurveType::Edwards, CurveType::TwistedEdwards], true)) {
            $this->assertInstanceOf(PointYDecoderInterface::class, $pointDecoder);
        } else {
            $this->assertNull($pointDecoder);
        }
    }

    /**
     * @dataProvider invalid_MG_Curves
     */
    public function testMGPointDecoder(Curve $curve): void
    {
        $this->expectException(\AssertionError::class);

        new MGPointDecoder($curve);
    }

    /**
     * @dataProvider invalid_SW_Curves
     */
    public function testSWPointDecoder(Curve $curve): void
    {
        $this->expectException(\AssertionError::class);

        new SWPointDecoder($curve);
    }

    /**
     * @dataProvider invalid_ED_Curves
     */
    public function testEDPointDecoder(Curve $curve): void
    {
        $this->expectException(\AssertionError::class);

        new EDPointDecoder($curve);
    }

    /**
     * @dataProvider invalid_TwED_Curves
     */
    public function testTwEDPointDecoder(Curve $curve): void
    {
        $this->expectException(\AssertionError::class);

        new TwEDPointDecoder($curve);
    }
}
