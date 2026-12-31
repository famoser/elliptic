# Development

Notes for continued development.

Until full release:
- provide mul over N (instead of NH). this gets rid of cofactor complexity for normal users. users that want to multiply f \in NH can use mulH() first, then mul(f/H). note that f % H != 0 is not a use-case.
- RFC7784: provide util to detect non-canonical encoding.
- add ristretto
- reexecute the hardening measure tests for all implementations. 
- recheck all ignored tests.
- check curve448 has big testset. check this catches the bug in math factory.

Correctness:
- In the JacobiCoordinator, how to handle a non-invertible Z properly? (and in the bilinear mappings)
- In the Coordinators, how to detect/handle infinity?
- Reducing factors before montgomery ladder; correct to reduce by N*h?
- When recovering a point, use jacobi symbol to check for square root (beforehand), or check x² = alpha (afterwards)?
- Measure power side channels by reading core voltage (e.g. `MSR_PERF_STATUS` on Intel); read from `/dev/cpu/0/msr` with `while true; do sleep 0.1; dd if=msr bs=8 count=1 status=none | xxd; done`

Next major milestone:
- add weil pairing
- add SEC deprecated curves (kobliz), as sometimes still used
