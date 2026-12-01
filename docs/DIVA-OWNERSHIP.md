# DIVA ownership and the optional online model

Status: 29 November 2026.

## Ownership

DIVA, the Digital Internship Virtual Assistant, is an independent system
designed and owned by **Shadrach Saidu Saccoh Sesay**, founder of DIVA. It is
used inside Digital LEAP as an external feature at his direction.

DIVA is **not** group work. It is not part of the COMP217 Assignment 3, Group G
submission, and it must not be attributed to the group in the report,
presentation, handover notes or any future reuse of this repository.

The attribution appears in the product itself:

- the landing page DIVA section (`app/Views/auth/landing.php`, `.home-credit`);
- the DIVA conversation sidebar (`app/Views/diva/index.php`, `.diva-credit`).

The DIVA implementation lives in:

- `app/Core/Diva.php`
- `app/Controllers/DivaController.php` and the `diva` action of `app/Controllers/ApiController.php`
- `app/Views/diva/`
- `public/assets/js/diva*.js`
- `public/assets/data/diva-index.json`
- `bin/diva-eval.php` and `docs/diva-golden-set.md`

## What the marked build runs

The submitted application runs DIVA entirely offline: deterministic rules, a
guidebook index built from the supplied PDF, live recorded data the signed-in
member is allowed to see, and a local answer contract. There are no external
API calls, no API keys and nothing leaves the machine or the campus network.
This is what the demo and the marker see.

