<?php

namespace Famoser\Elliptic\Serializer\PointDecoder;

use Famoser\Elliptic\Curves\BernsteinCurveFactory;
use Famoser\Elliptic\Curves\BrainpoolCurveFactory;
use Famoser\Elliptic\Curves\CurveRepository;
use Famoser\Elliptic\Math\EDMath;
use Famoser\Elliptic\Math\EDUnsafeMath;
use Famoser\Elliptic\Math\MathInterface;
use Famoser\Elliptic\Math\MG_ED_Math;
use Famoser\Elliptic\Math\MG_TwED_ANeg1_Math;
use Famoser\Elliptic\Math\MGUnsafeMath;
use Famoser\Elliptic\Math\SW_ANeg3_Math;
use Famoser\Elliptic\Math\SW_QT_ANeg3_Math;
use Famoser\Elliptic\Math\SWUnsafeMath;
use Famoser\Elliptic\Math\TwED_ANeg1_Math;
use Famoser\Elliptic\Math\TwEDUnsafeMath;
use Famoser\Elliptic\Primitives\Curve;
use Famoser\Elliptic\Primitives\CurveType;

class PointDecoderFactory
{
    /**
     * Reconstruct a point on the curve given the x or (x,y) coordinates.
     */
    public static function createPointDecoder(MathInterface $math): PointDecoderInterface
    {
        $curve = $math->getCurve();
        return match ($curve->getType()) {
            CurveType::ShortWeierstrass => new SWPointDecoder($curve),
            CurveType::Montgomery => new MGPointDecoder($curve),
            CurveType::TwistedEdwards => new TwEDPointDecoder($curve),
            CurveType::Edwards => new EDPointDecoder($curve)
        };
    }

    /**
     * Reconstruct a point on the curve given the y coordinate.
     *
     * Only implemented for Edwards and Twisted Edwards curves.
     */
    public static function createPointYDecoder(MathInterface $math): ?PointYDecoderInterface
    {
        $curve = $math->getCurve();
        return match ($curve->getType()) {
            CurveType::TwistedEdwards => new TwEDPointDecoder($curve),
            CurveType::Edwards => new EDPointDecoder($curve),
            default => null
        };
    }
}
