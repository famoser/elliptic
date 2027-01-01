<?php

use Famoser\Elliptic\Curves\CurveRepository;
use Famoser\Elliptic\Math\MathFactory;
use Famoser\Elliptic\Serializer\PointDecoder\TwEDPointDecoder;
use Famoser\Elliptic\Serializer\SECSerializer;
use Famoser\Elliptic\Validator\CofactorValidator;

require __DIR__ . '/../vendor/autoload.php';

// get curves from SEC, brainpool and bernstein
$repository = new CurveRepository();
$curve = $repository->findByName('secp384r1');

// hardened math (against side-channels)
$mathFactory = new MathFactory($repository);
$math = $mathFactory->createHardenedMath($curve);

// can double, add and mul
$G2 = $math->double($curve->getG());
$G3 = $math->add($curve->getG(), $G2);
$GA = $math->mul($curve->getG(), gmp_init(3));
assert($G3->equals($GA));

// serialize
$serializer = SECSerializer::createFromMath($math);
echo $serializer->serialize($GA);
