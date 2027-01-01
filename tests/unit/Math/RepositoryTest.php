<?php

namespace Famoser\Elliptic\Tests\Unit\Math;

use Famoser\Elliptic\Curves\CurveRepository;
use Famoser\Elliptic\Math\AbstractMath;
use Famoser\Elliptic\Math\MathFactory;
use Famoser\Elliptic\Primitives\Curve;
use PHPUnit\Framework\TestCase;

use function PHPUnit\Framework\returnArgument;

class RepositoryTest extends TestCase
{
    public static function provideCurves(): array
    {
        $curveRepository = new CurveRepository();
        $testSets = [];
        foreach ($curveRepository->getNames() as $knownName) {
            $curve = $curveRepository->findByName($knownName);
            $canonicalName = $curveRepository->getCanonicalName($curve);

            $testSets[] = [$curveRepository, $curve, $canonicalName];
        }

        return $testSets;
    }

    /**
     * @dataProvider provideCurves
     */
    public function testAllCurvesHaveUnsafeMath(CurveRepository $curveRepository, Curve $curve): void
    {
        $mathFactory = new MathFactory($curveRepository);

        $math = $mathFactory->createUnsafeMath($curve);
        $this->assertInstanceOf(AbstractMath::class, $math);
    }

    /**
     * @dataProvider provideCurves
     */
    public function testAllCurvesHaveHardenedMath(CurveRepository $curveRepository, Curve $curve, string $canonicalName): void
    {
        $mathFactory = new MathFactory($curveRepository);

        $math = $mathFactory->createHardenedMath($curve);
        $this->assertInstanceOf(AbstractMath::class, $math, 'hardened math for curve ' . $canonicalName . ' is missing.');
    }
}
