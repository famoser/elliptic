<?php

namespace Famoser\Elliptic\Tests\Unit\Serializer;

use Famoser\Elliptic\Curves\BernsteinCurveFactory;
use Famoser\Elliptic\Curves\CurveRepository;
use Famoser\Elliptic\Curves\SEC2CurveFactory;
use Famoser\Elliptic\Math\MathFactory;
use Famoser\Elliptic\Math\SWUnsafeMath;
use Famoser\Elliptic\Primitives\Curve;
use Famoser\Elliptic\Primitives\Point;
use Famoser\Elliptic\Serializer\PointDecoder\PointDecoderException;
use Famoser\Elliptic\Serializer\PointDecoder\SWPointDecoder;
use Famoser\Elliptic\Serializer\SEC\SECEncoding;
use Famoser\Elliptic\Serializer\SECSerializer;
use Famoser\Elliptic\Serializer\SerializerException;
use PHPUnit\Framework\TestCase;

class SECSerializerTest extends TestCase
{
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
    public function testCreateSerializer(MathFactory $factory, Curve $curve): void
    {
        $math = $factory->createUnsafeMath($curve);
        $serializer = SECSerializer::createFromMath($math);

        $this->assertTrue(strlen($serializer->serialize($curve->getG())) > 0);
    }

    public function testCompressedPoint(): void
    {
        $curve = SEC2CurveFactory::secp192r1();
        $math = new SWUnsafeMath($curve);
        $serializer = SECSerializer::createFromMath($math, SECEncoding::COMPRESSED);

        $expectedPoint = $curve->getG();
        $serializedPoint = $serializer->serialize($expectedPoint);
        $actualPoint = $serializer->deserialize($serializedPoint);
        $this->assertTrue($expectedPoint->equals($actualPoint));

        $this->assertTrue(str_starts_with($serializedPoint, "03"));
        $evenSerializedPoint = "02" . substr($serializedPoint, 2);
        $evenPoint = $serializer->deserialize($evenSerializedPoint);
        $actualEvenSerializedPoint = $serializer->serialize($evenPoint);
        $this->assertEquals($evenSerializedPoint, $actualEvenSerializedPoint);
    }

    public function testUncompressedPoint(): void
    {
        $curve = SEC2CurveFactory::secp192r1();
        $math = new SWUnsafeMath($curve);
        $serializer = SECSerializer::createFromMath($math, SECEncoding::UNCOMPRESSED);

        $expectedPoint = $curve->getG();
        $serializedPoint = $serializer->serialize($expectedPoint);
        $actualPoint = $serializer->deserialize($serializedPoint);

        $this->assertTrue($expectedPoint->equals($actualPoint));
    }

    public function testInfinityPoint(): void
    {
        $curve = SEC2CurveFactory::secp192r1();
        $math = new SWUnsafeMath($curve);
        $serializer = SECSerializer::createFromMath($math);

        $infinity = $math->getIdentity();
        $serializedPoint = $serializer->serialize($infinity);
        $actualPoint = $serializer->deserialize($serializedPoint);

        $this->assertTrue($math->isIdentity($actualPoint));
    }

    public static function invalidPoints(): array
    {
        $curve = SEC2CurveFactory::secp192r1();
        $math = new SWUnsafeMath($curve);
        $serializer = SECSerializer::createFromMath($math, SECEncoding::UNCOMPRESSED);
        $compressedSerializer = SECSerializer::createFromMath($math, SECEncoding::COMPRESSED);

        $expectedPoint = $curve->getG();
        $serializedPoint = $serializer->serialize($expectedPoint);
        $compressedSerializedPoint = $compressedSerializer->serialize($expectedPoint);

        return [
            [$serializer, ""], // empty
            [$serializer, "05" . substr($serializedPoint, 2)], // incorrect suffix
            [$serializer, "05" . substr($compressedSerializedPoint, 2)], // incorrect suffix
        ];
    }

    /**
     * @dataProvider invalidPoints
     */
    public function testInvalidInput(SECSerializer $serializer, string $hex): void
    {
        $this->expectException(SerializerException::class);
        $serializer->deserialize($hex);
    }

    public static function unreducedCoordinates(): array
    {
        // secp521r1 has 7 unused bits, hence x + p and y + p still fit
        $curve521 = SEC2CurveFactory::secp521r1();
        $math = new SWUnsafeMath($curve521);
        $x = $curve521->getG()->x;
        $y = $curve521->getG()->y;
        $p = $curve521->getP();

        $uncompressedSerializer = SECSerializer::createFromMath($math, SECEncoding::UNCOMPRESSED);
        $compressedSerializer = SECSerializer::createFromMath($math, SECEncoding::COMPRESSED);
        return [
            [$uncompressedSerializer, gmp_add($x, $p), $y], // x not reduced
            [$uncompressedSerializer, $p, $y], // x = p
            [$uncompressedSerializer, $x, gmp_add($y, $p)], // y not reduced
            [$uncompressedSerializer, $x, $p], // y = p
            [$compressedSerializer, gmp_add($x, $p), $y], // x not reduced
            [$compressedSerializer, $p, $y], // x = p
        ];
    }

    /**
     * @dataProvider unreducedCoordinates
     */
    public function testRejectsUnreducedCoordinates(SECSerializer $serializer, \GMP $x, \GMP $y): void
    {
        $this->expectException(PointDecoderException::class);
        $this->expectExceptionMessage('Coordinate not in [0, p-1].');
        $point = new Point($x, $y);
        $value = $serializer->serialize($point);
        $serializer->deserialize($value);
    }
}
