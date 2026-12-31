# Development

Notes for continued development.

Until full release:
- reexecute the hardening measure tests for all implementations. 
- recheck all ignored tests.

Correctness:
- In the JacobiCoordinator, how to handle a non-invertible Z properly? (and in the bilinear mappings)
- bilinear reverse for curve25519: why does it not divide by 0?

Next major milestones:
- add weil pairing
- add SEC deprecated curves (kobliz), as sometimes still used
- add ristretto
- RFC7784: provide cofactor utils (detect non-canonical encoding, eliminate cofactor)
