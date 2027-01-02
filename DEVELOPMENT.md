# Development

Notes for continued development.

Next major milestones:
- add weil pairing
- add ristretto
- add randomness generation

Design decision proposals:
- Add canonical name to the `Curve`, and `equals` that considers this name. This would remove the dependency on CurveRepository from the MathFactory. However, curves are no longer unique.
