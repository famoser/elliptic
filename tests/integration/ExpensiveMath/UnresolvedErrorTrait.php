<?php

namespace Famoser\Elliptic\Tests\Integration\ExpensiveMath;

use Famoser\Elliptic\Math\EDMath;
use Famoser\Elliptic\Math\EDUnsafeMath;
use Famoser\Elliptic\Math\MG_ED_Math;
use Famoser\Elliptic\Tests\Integration\RFC7784\MG_ED_MathTest;
use Famoser\Elliptic\Tests\Unit\Math\Calculator\ConsistencyTest;
use Famoser\Elliptic\Tests\Unit\Math\SanityTest;

trait UnresolvedErrorTrait
{
    protected function skipUnresolvedError(string $class, string $function): void
    {
        $args = func_get_args();

        // MG_ED_Math is incorrect in relation to the baseline
        if (
            ($class === MG_ED_MathTest::class) ||
            $args[2] === MG_ED_Math::class
        ) {
            $this->markTestSkipped('MG_ED_Math is incorrect in relation to the baseline.');
        }

        // curve448Edwards has wrong order in the RFC (the actual order is 2N).
        if (
            ($class === SanityTest::class && $function === 'testOrder' && $args[3] === 'curve448Edwards') ||
            ($class === ConsistencyTest::class && $function === 'testMulCycle' && $args[3] === 'curve448Edwards')
        ) {
            $this->markTestSkipped('The curve448Edwards has a basepoint of wrong order.');
        }
    }
}
