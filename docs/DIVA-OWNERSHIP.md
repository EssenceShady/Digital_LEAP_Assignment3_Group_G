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

## If you want to use the paid OpenAI account

A paid OpenAI account can make DIVA more fluent, but it should be an optional
enhancement outside the marked build, not a silent dependency. The safe shape:

1. **Separate branch or deployment.** Keep the submitted `main` build offline.
   The cloud tier is an add-on, never a requirement for the demo.
2. **Server-side key only.** Store the key in `config/` or the server
   environment, never in the repository, JavaScript or the database.
3. **Explicit opt-in per installation.** A setting that defaults to off, with a
   visible "Cloud-assisted" badge whenever an answer comes from the model.
4. **Minimum data.** Send the question and the retrieved guidebook passages,
   not the student's placement, marks, logbook or identity, unless the user
   explicitly chooses to include a record. Redact email addresses and phone
   numbers before sending.
5. **Grounded answers.** Keep the existing retrieval step: the model may
   paraphrase or organise retrieved evidence, but it must return the citations
   DIVA already uses. Reject an answer with no source.
6. **Fallback.** On timeout, error, quota exhaustion or offline state, answer
   with the local engine and say so.
7. **Controls.** Timeout, rate limit, token budget, model name and latency
   written to the audit log. A per-role monthly ceiling avoids surprise cost.
8. **Re-evaluate.** Run `php bin/diva-eval.php` and the golden set in
   `docs/diva-golden-set.md` before enabling the tier for any user.

What this brings: noticeably better paraphrasing, summarising of long
guidebook passages, and more natural explanations. It does not give DIVA new
access to records, and it does not replace the offline rules for deadlines,
weights or permissions. The offline DIVA remains the authoritative answer
engine; the model is a writing and explanation layer in front of it.