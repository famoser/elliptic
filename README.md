# Elliptic: Low-level Elliptic Curve Library

[![MIT licensed](https://img.shields.io/badge/license-MIT-blue.svg)](./LICENSE)
[![Test](https://github.com/famoser/elliptic/actions/workflows/integration.yml/badge.svg)](https://github.com/famoser/elliptic/actions/workflows/integration.yml)
[![Coverage Status](https://coveralls.io/repos/github/famoser/elliptic/badge.svg?branch=main)](https://coveralls.io/github/famoser/elliptic)

This library provides low-level access to elliptic curve group computations.
Extensively tested (100% branch coverage, 9k third-party integration tests) and hardened against side-channels. 100x faster than `paragonie/phpecc`.

## Overview

```php
// get curves from SEC, brainpool and bernstein
$repository = new CurveRepository();
$curve = $repository->findByName('secp256r1');

// hardened (against side-channels) math for most curves
$mathFactory = new MathFactory($repository);
$math = $mathFactory->createHardenedMath($curve);

// can do double, add and mul
$G2 = $math->double($curve->getG());
$G3 = $math->add($curve->getG(), $G2);
$GA = $math->mul($curve->getG(), gmp_init(3));
assert($G3->equals($GA));

// serialize
$serializer = SECSerializer::createFromMath($math);
echo $serializer->serialize($GA);
```

Main functionality:
- Curves: Use `SEC2`, `brainpool` and the bernstein curves (`curve25519` and `curve448`).
- Math: Operate on the curves using `add`, `double` and `mul`.
- Serializer: Serialize from and to hex with the `SECSerializer` or `RFC7784Serializer` (for bernstein curves).


 ## Performance

| Curves          | `mul` | Math                |
|---------------------------|---------|------------------------------|
| `secp*r1`, `brainpool*t1` | 12ms    | `SW_ANeg3_Math`              |
| `brainpool*r1`            | 12ms    | `SW_QT_ANeg3_Math`           |
| `curve25519`              | 8ms     | `MG_TwED_ANeg1_Math`         |
| `edwards25519`            | 8ms     | `TwED_ANeg1_Math`            |
| `edwards448`              | 13ms     | `EDMath`                     |
| `curve448`                | 13ms    | `MG_ED_Math`                 |

Measured on a 1900 Mhz i7-1370P (13th gen, 2023).

Compared to the popular `paragonie/phpecc`, this library focuses on the math on the elliptic curves directly, and does not implement any cryptographic primitives. For this task, this library is around 100x [sic!] faster, while not performing significantly worse in terms of side-channels.

## Advanced


### RFC7784 Multiplication

The multiplication procedure as specified in RFC 7784 is implemented in `MGXCalculator`.


Note that `MGXCalculator` is not a full math implementation, and provides only `mul`. For this task it is however `2x` faster than the full math implementation, with a runtime of `3ms` per `mul`. 

### Hardened vs Unsafe Math

Recommended is to use the hardened implementations (`$repository->createHardenedMath($curve)`). These follow specifications and RFCs that notably aim to reduce the effectiveness of side-channels. Side-channels may allow an adversary to recover the input to the algorithms, e.g. private key material, by observing the environment, e.g. time and power usage of the CPU. All curves, except the `secp*k1` and the `brainpool*r1` variants, have hardened implementations available.

The hardened implementations are not fully constant-time, and other side-channels are not quantitively assessed. In general, implementations finish faster with adversarial input (points and factors close to 0) vs random input. This is due to GMP, the underlying library used for large number math, and cannot be fixed. However, while unsafe math shows up to `50%` variance in execution time, hardened math shows below `3%` with a resolution of `0.3ms` (differences the adversary needs to be able to detect). Even lower resolution has `MGXCalculator`, where the adversary would need to measure differences of `0.03ms`.

The hardened implementations are however slower than their unsafe equivalents (`$repository->createUnsafeMath($curve)`). For Short Weierstrass, the difference is `2x`, and for Montgomery it is `1.5x`. For (Twisted) Edwards curves, the performance is roughly the same for hardened and unsafe.

