<?php

use Famoser\Elliptic\Curves\BernsteinCurveFactory;
use Famoser\Elliptic\Math\Calculator\MGXCalculator;
use Famoser\Elliptic\Serializer\RFC7748Serializer;

require __DIR__ . '/../vendor/autoload.php';

// see RFC 7748 6.2 testvector
$privateAHex = '9a8f4925d1519f5775cf46b04b5800d4ee9ee8bae8bc5565d498c28dd9c9baf574a9419744897391006382a6f127ab1d9ac2d8c0a598726b';
$publicAHex = '9b08f7cc31b7e3e67d22d5aea121074a273bd2b83de09c63faa73d2c22c5d9bbc836647241d953d40c5b12da88120d53177f80e532c41fa0';
$publicBHex = '3eb7a829b0cd20f5bcfc0b599b6feccf6da4627107bdb0d4f345b43027d8b972fc3e34fb4232a13ca706dcb57aec3dae07bdc1c67bf33609';
$sharedABHex = '07fff4181ac6cc95ec1c16a94a0f74d12da232ce40a77552281d282bb60c0b56fd2464c335543936521c24403085d59a449a5037514a879d';

// decode the private key of A and the public key of B
$serializer = new RFC7748Serializer();
$privateA = $serializer->decodeScalar448($privateAHex);
$publicB = $serializer->decodeUCoordinate($publicBHex, 448);

// use the RFC's MGX calculator (only supports mul)
$curve = BernsteinCurveFactory::curve448();
$math = new MGXCalculator($curve);
$sharedAB = $math->mul($publicB, $privateA);
$publicA = $math->mul(gmp_init(5), $privateA);

// check matches the RFC's expected values
assert($serializer->encodeUCoordinate($sharedAB, 448) === $sharedABHex);
assert($serializer->encodeUCoordinate($publicA, 448) === $publicAHex);
