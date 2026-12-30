# Development

Notes for continued development.

Until full release:
- provide mul over N (instead of NH). this gets rid of cofactor complexity for normal users. users that want to multiply f \in NH can use mulH() first, then mul(f/H). note that f % H != 0 is not a use-case.
- RFC7784: provide util to detect non-canonical encoding.
- add ristretto
- reexecute the hardening measure tests for all implementations. 
- recheck all ignored tests.
- check curve448 has big testset. check this catches the bug in math factory.

Next major milestone:
- add weil pairing
- add SEC deprecated curves (kobliz), as sometimes still used
