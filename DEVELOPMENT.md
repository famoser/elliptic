# Development

Notes for continued development.

Until full release:
- reexecute the hardening measure tests for all implementations. 
- recheck all ignored tests.

Correctness:
- In the Coordinators, especially `XYZCoordinatorTrait`, how to handle non-invertible Z properly? And is the identity mapping correct?
- In the bilinear mappings, is the identity correctly mapped? Also check that the bilinear reverse for curve25519 can never divide by 0?

Next major milestones:
- RFC7784: provide cofactor utils (detect non-canonical encoding, eliminate cofactor)
- add weil pairing
- add SEC deprecated curves (kobliz), as sometimes still used
- add ristretto
