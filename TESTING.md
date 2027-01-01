# Testing

The testing is done across multiple dimensions:
- Correctness: Check whether the implementation is correct, notably in relation to math sanity checks and third-party test vectors.
- Hardened: Check whether the implementation might leak the private key to an adversary over side-channels, notably by assessing constant-time execution.
- Runtime: Check how fast the essential operations are executed on the curve.

The implementation is in PHP, using the GMP extension for the big-number-math. This inherently limits what is possible in terms of hardening and performance. If these are of prime concern, switch to a mature implementation closer to the metal (e.g. `openssl`).



## Correctness

Overview:
- 100% branch coverage (some exceptions apply around string functions and match statements)
- Math soundness tests (e.g. G*order = 0)
- Math baseline tests (i.e. comparing hardened math output to baseline math)
- Third-party integration tests 

Result:
- Over every curve and on every math, all these tests are executed successfully
- Exception: Math soundness tests of `TwED_ANeg1_Math` and `MG_TwED_ANeg1_Math` fail (but integration tests succeed)


### Third-Party Integration tests

There are two kinds of integration tests at the moment:
- The `WycheProof` integration tests from [C2SP/wycheproof](https://github.com/C2SP/wycheproof). It aims to explore edge cases in implementations, both on the crypto primitive layer (which we do not care about), but also on the elliptic curve math layer (which we do care about). The project seems to be [abandoned)(https://github.com/C2SP/wycheproof/issues/113#issuecomment-2610184843), and the original maintainer started a new project called [Rooterberg](https://github.com/bleichenbacher-daniel/Rooterberg).
- The `Rooterberg` integration tests from [bleichenbacher-daniel/Rooterberg](https://github.com/bleichenbacher-daniel/Rooterberg). Same target as `WycheProof` by the same original maintainer.

We choose which testset to execute as follows, mainly to ease maintenance:
- We prefer `WycheProof` over `Rooterberg`, as the latter is still experimental, and its file format might change. 
- We prefer the testset as closest to the elliptic curve as possible (i.e. we prefer `ecdh_ecpoint` over `ecdh` over `ecdsa`)

It holds that:
- Over every curve and on every math, at least one full testset is executed
- Exception: The `curve448Edwards` remains untested as the order from the RFC is wrong.

| Curve            | Math                 | WycheProof        | Rooterberg |
|------------------|----------------------|-------------------|------------|
| `secp192k1`      | `SWUnsafeMath`       | ecdsa(190)        |            |
| `secp192k1`      | `SW_ANeg3_Math`       | ecdsa(190)        |            |
| `secp192r1`      | `SW_ANeg3_Math`      | ecdsa(192)        |            |
| `secp224k1`      | `SW_ANeg3_Math`       |                   | ecdsa(384) |
| `secp224r1`      | `SW_ANeg3_Math`      |                   | ecdsa(384) |
| `secp256k1`      | `SW_ANeg3_Math`       | ecdh(184)         |            |
| `secp256r1`      | `SW_ANeg3_Math`      | ecdh_ecpoint(216) |            |
| `secp384r1`      | `SW_ANeg3_Math`      | ecdh_ecpoint(182) |            |
| `secp521r1`      | `SW_ANeg3_Math`      | ecdh_ecpoint(237) |            |
| `brainpool192r1` | `SW_QT_ANeg3_Math`   |                   | ecdsa(375) |
| `brainpool192t1` | `SW_ANeg3_Math`      |                   | ecdsa(377) |
| `brainpool224r1` | `SW_QT_ANeg3_Math`   | ecdh(241)         |            |
| `brainpool224t1` | `SW_ANeg3_Math`      |                   | ecdsa(406) |
| `brainpool256r1` | `SW_QT_ANeg3_Math`   | ecdh(288)         |            |
| `brainpool256t1` | `SW_ANeg3_Math`      |                   | ecdsa(534) |
| `brainpool320r1` | `SW_QT_ANeg3_Math`   | ecdh(189)         |            |
| `brainpool320t1` | `SW_ANeg3_Math`      |                   | ecdsa(431) |
| `brainpool384r1` | `SW_QT_ANeg3_Math`   | ecdh(128)         |            |
| `brainpool384t1` | `SW_ANeg3_Math`      |                   | ecdsa(428) |
| `brainpool512r1` | `SW_QT_ANeg3_Math`   | ecdh(184)         |            |
| `brainpool512t1` | `SW_ANeg3_Math`      |                   | ecdsa(741) |
| `curve25519`     | `MG_TwED_ANeg1_Math` | x25519(294)       |            |
| `curve25519`     | `MGUnsafeMath`       | x25519(294)       |            |
| `curve25519`     | `MGXCalculator`      | x25519(518)       |            |
| `curve448`       | `MG_ED_Math`         | x448(263)         |            |
| `curve448`       | `MGUnsafeMath`       | x448(263)         |            |
| `curve448`       | `MGXCalculator`      | x448(510)         |            |
| `ed25519`        | `TwEDUnsafeMath`     | eddsa(145)        |            |
| `ed25519`        | `TwED_ANeg1_Math`    | eddsa(145)        |            |
| `ed448`          | `EDUnsafeMath`       | 448(86)           |            |
| `ed448`          | `EDMath`             | 448(86)           |            |



## Constant-time analysis

Results:
- `UnsafeMath` shows clear and multiple clusters for 0-points, small factors, 2^n factors.
- `HardenedMath` shows different clusters for small factors, these clusters are much closer to the main cluster compared to `UnsafeMath`. Inside the main cluster, there are smaller clusters (i.e. the main cluster is also not fully const-time).
- Overall, the adversary needs more accurate measurements to detect const-time violations for `HardenedMath`.
- We note that neither PHP nor GMP give any side-channel-free guarantees.

Measurement method:
- For each math, we choose one of the smaller curves available.
- Corresponding to the curve, we find suitable third-party test-cases (as used in the integration tests). We extract their math operations (e.g. we do not measure hashing, point decoding, etc). All test-cases form a run.
- We then measure multiple runs, discarding the 50% slowest runs (we either keep all test-cases of a run, or discard it in its entirety).

Assessment method:
- We cluster the test-cases according to their measured time.
- We find reasons for the different clusters using the explanation inside the third-party test-cases.
- We assess the clusters visually, and document the variance inside the cluster (the slowest from the fastest run inside the cluster).

### Hardened Maths

`SW_ANeg3_Math`
- 19.5 - 20 main cluster with variance of 0.1
- 19.4 for point = 0
- 19 for factor = smallish
- 18 for factor = 0

`SW_A0_Math`
- 13.2 - 13.6 main cluster with variance of 0.1
- 12.8 for point = smallish
- 12.2 for factor = 0

`SW_QT_ANeg3_Math`:
- 19.6 - 20.1 main cluster with variance of 0.1
- 19.4 for point with lots of zeros (e.g. 2^128)
- 18.5 for factor = 32 bits
- 17.8 for factor = 0

`MGXCalculator`:
- 6.3 - 6.6 main cluster with variance of 0.03
- 5.5 for low order u

`MG_TwED_ANeg1_Math`:
- 17.5 - 17.8 main cluster with variance of 0.2
- 17.3 for public key with low order / many zeros

`TwED_ANeg3_Math`:
- 17.4 - 17.7 main cluster with variance of 0.1
- No other clusters, but likely because testset is too small / has no special cases

`EDMath`:
- 28.1 - 28.5 main cluster with variance of 0.3
- No other clusters, but likely because testset is too small / has no special cases


### Unsafe maths

`SWUnsafeMath`:
- 7.5 - 8 main cluster with variance 0.1
- 6 for factor = smallish
- 4.5 for factor = 1

`MGUnsafeMath`:
- variance is very low
- 12.5 main cluster
- 5.2, 7, 9 clear clusters for low order u

`TwEDUnsafeMath`:
- 15 - 15.4 main cluster with variance of 0.1
- No other clusters, but likely because testset is too small / has no special cases

`EDUnsafeMath`:
- 30.5 - 31 main cluster with variance of 0.1
- No other clusters, but likely because testset is too small / has no special cases


### `paragonie/phpecc`

`EDUnsafeMath`:
- 2405 - 2424 main cluster, with clusters within with variance of 5
- 2395 - 2405 outliers below, "point with coordinate x = 1 in left to right addition chain", with variance of 5  

Hence `paragonie/phpecc` is also not const-time. While it does not leak specifically 0's, it leaks when points in the addition chain are of a specific form. These leaks are much more pronounced as variances observed for `SW_ANeg3_Math`. 


## Performance

Method:
- The measurement is done on a ThinkPad X1 Gen11 (no turbo boost, CPU at 1900 Mhz).
- Performed is `mul` over the basepoint using a random factor.
- Outliers are removed (i.e. 25% of the slowest, and 25% of the fastest runs).

Results:
- The Montgomery curves are 2x faster than the Short Weierstrass at the same security level.
- The `MGXCalculator` (only supports `mul` but no `add` or `double`) is 4x faster.
- For Short Weierstrass, the hardened math is around 2x slower, worse for big curves.
- For Montgomery and Twisted Edwards, the hardened maths is around 20% slower.
- For Edwards, the hardened math is around 20% faster.

Note: 
Compared to `paragonie/phpecc`, the performance is around 100x [sic!] faster. 
The implementation strategy chosen by `phpecc` is more complex, and requires much more managing on the PHP side, and more GMP invocations.
There is a slight positive effect towards hardening (see section before), but `phpecc` can still not be shown to be const-time.


### Short Weierstrass with A=-3

|   |`SWUnsafeMath` |`SW_ANeg3_Math` |
|---|---|---|
|`brainpoolP160t1`|3ms|7ms|
|`brainpoolP192t1`|4ms|9ms|
|`brainpoolP224t1`|4ms|10ms|
|`brainpoolP256t1`|5ms|12ms|
|`brainpoolP320t1`|7ms|15ms|
|`brainpoolP384t1`|8ms|18ms|
|`brainpoolP512t1`|12ms|25ms|
|`secp192r1`|4ms|9ms|
|`secp224r1`|4ms|10ms|
|`secp256r1`|5ms|12ms|
|`secp384r1`|8ms|18ms|
|`secp521r1`|13ms|27ms|


### Quadratic Twist to Short Weierstrass with A=-3

|   |`SWUnsafeMath` |`SW_QT_ANeg3_Math` |
|---|---|---|
|`brainpoolP160r1`|3ms|7ms|
|`brainpoolP192r1`|4ms|9ms|
|`brainpoolP224r1`|4ms|10ms|
|`brainpoolP256r1`|5ms|12ms|
|`brainpoolP320r1`|7ms|15ms|
|`brainpoolP384r1`|8ms|18ms|
|`brainpoolP512r1`|12ms|25ms|


### Short Weierstrass with A=0

|   |`SWUnsafeMath` |`SW_A0_Math` |
|---|---|---|
|`secp192k1`|7ms|13ms|
|`secp224k1`|8ms|16ms|
|`secp256k1`|10ms|18ms|


### Montgomery with birational mapping to Twisted Edwards (A=-1)

|   |`MGUnsafeMath` |`MGXCalculator` |`MG_TwED_ANeg1_Math` |
|---|---|---|---|
|`curve25519`|6ms|3ms|8ms|


### Montgomery with birational mapping to Edwards (A=1)

|   |`MGUnsafeMath` |`MGXCalculator` |`MG_ED_Math` |
|---|---|---|---|
|`curve448`|12ms|6ms|13ms|


### Twisted Edwards (A=-1)

|   |`TwEDUnsafeMath` |`TwED_ANeg1_Math` |
|---|---|---|
|`edwards25519`|7ms|8ms|


### Edwards

|   |`EDUnsafeMath` |`EDMath` |
|---|---|---|
|`curve448EdwardsNegated`|14ms|13ms|
|`edwards448`|14ms|13ms|


### paragonie/phpecc

|   |`PhpeccMath` |
|---|---|
|`nistp256` (=`secp256r1`) |568ms|
|`brainpoolP256r1`|711ms|
