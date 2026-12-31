<?php

namespace Famoser\Elliptic\Serializer;

use Famoser\Elliptic\Math\MathInterface;
use Famoser\Elliptic\Primitives\Point;
use Famoser\Elliptic\Serializer\PointDecoder\PointDecoderException;
use Famoser\Elliptic\Serializer\PointDecoder\PointDecoderFactory;
use Famoser\Elliptic\Serializer\PointDecoder\PointDecoderInterface;
use Famoser\Elliptic\Serializer\SEC\SECEncoding;

/**
 * implements serialization as described in https://www.secg.org/SEC1-Ver-1.0.pdf
 */
class SECSerializer
{
    private readonly int $pointOctetLength;

    public function __construct(private readonly MathInterface $math, private readonly PointDecoderInterface $pointDecoder, private readonly SECEncoding $encoding = SECEncoding::COMPRESSED)
    {
        $this->pointOctetLength = (int) ceil((float) strlen(gmp_strval($this->math->getCurve()->getP(), 2)) / 8);
    }

    public static function createFromMath(MathInterface $math, SECEncoding $encoding = SECEncoding::COMPRESSED): self
    {
        return new self($math, PointDecoderFactory::createPointDecoder($math), $encoding);
    }

    /**
     * implements https://secg.org/SEC1-Ver-1.0.pdf 2.3.4
     *
     * @throws PointDecoderException|SerializerException
     */
    public function deserialize(string $hex): Point
    {
        if ($hex === '00') {
            return $this->math->getIdentity();
        }

        $compressedFormatOctetLength = 1 + $this->pointOctetLength;
        if (strlen($hex) === 2 * $compressedFormatOctetLength && (str_starts_with($hex, '02') || str_starts_with($hex, '03'))) {
            $x = $this->deserializeFieldElement(substr($hex, 2));
            $isEvenY = str_starts_with($hex, '02');

            return $this->pointDecoder->fromXCoordinate($x, $isEvenY);
        }

        $uncompressedFormatOctetLength = 1 + 2 * $this->pointOctetLength;
        if (strlen($hex) === 2 * $uncompressedFormatOctetLength && str_starts_with($hex, '04')) {
            $pointHexLength = 2 * $this->pointOctetLength;
            $x = $this->deserializeFieldElement(substr($hex, 2, $pointHexLength));
            $y = $this->deserializeFieldElement(substr($hex, 2 + $pointHexLength));

            return $this->pointDecoder->fromCoordinates($x, $y);
        }

        throw new SerializerException('Unknown deserialization format.');
    }

    /**
     * implements https://www.secg.org/SEC1-Ver-1.0.pdf 2.3.1 and 2.3.6
     *
     * @throws PointDecoderException
     */
    private function deserializeFieldElement(string $hex): \GMP
    {
        $element = gmp_init($hex, 16);
        if (gmp_cmp($element, $this->math->getCurve()->getP()) >= 0) {
            throw new PointDecoderException('Coordinate not in [0, p-1].');
        }

        return $element;
    }

    /**
     * implements https://www.secg.org/SEC1-Ver-1.0.pdf 2.3.3
     */
    public function serialize(Point $point): string
    {
        if ($this->math->isIdentity($point)) {
            return '00';
        }

        return match ($this->encoding) {
            SECEncoding::COMPRESSED => $this->serializeCompressed($point),
            SECEncoding::UNCOMPRESSED => $this->serializeUncompressed($point)
        };
    }

    private function serializeCompressed(Point $point): string
    {
        $x = str_pad(gmp_strval($point->x, 16), $this->pointOctetLength * 2, '0', STR_PAD_LEFT);

        $isEven = gmp_cmp(gmp_mod($point->y, 2), 0) === 0;
        $prefix = $isEven ? '02' : '03';

        return $prefix . $x;
    }

    private function serializeUncompressed(Point $point): string
    {
        $x = str_pad(gmp_strval($point->x, 16), $this->pointOctetLength * 2, '0', STR_PAD_LEFT);
        $y = str_pad(gmp_strval($point->y, 16), $this->pointOctetLength * 2, '0', STR_PAD_LEFT);

        return '04' . $x . $y;
    }
}
