# 2027 Regional Expansion — Phased Implementation Plan

Source: `Downloads/2027 Website Content Master Document THE_MORGANS.docx` (content/business-model master doc, not a visual redesign).
Architecture decision locked in by client: **Option A — keep per-region databases, add 2 more** (Middle East & Asia-Pacific, Americas), alongside today's `mysql` (Africa, default) and `grcawards_uk` (Europe).

Backup of the pre-rewrite codebase taken: `C:\Users\USER\Desktop\JOE_DEV\WORK\GRC_AWARDS_backup_20261204_131557.zip`.

---

## Phase 0 — Decision & Discovery Gate (no code)

Resolve/track the items the source document itself flags as undecided, before the phases that depend on them start:

| Open item | Blocks |
|---|---|
| Founding year (2020 vs 2021 dispute), founder bio, drafted personal message | Phase 7 (content) only — can proceed on placeholder copy meanwhile |
| Actual 2027 dates/fees/deadlines per region | Phase 8 (cutover) |
| SME <250-employee definition, 5-year Rising Star / 20-year Lifetime Achievement cutoffs | Phase 2 (catalogue eligibility text), Phase 5 (wizard eligibility display) |
| Public-vote normalisation formula | Phase 3 (rubric rollup) and Phase 4 (70% threshold math) |
| Exact per-award-code weight percentages, if they vary from the typical 25/20/25/20/10 | Phase 3 seeding |
| Max-3-awards-per-nominee scope: per edition or lifetime? | Phase 4 / Phase 5 validation |

Region architecture itself is now decided (Option A) — no longer a blocker.

---

## Phase 1 — Region Database Expansion

> **Progress (2026-12-08):** Done — 2 new databases created and migrated (`grcawards_me_apac`, `grcawards_americas`), `config/database.php`/`.env`/`.env.example` updated, `config/regions.php` created, `php artisan regions:migrate` command built, `LandingPageController` (`showAllWinners`/`showTopNominees`/`liveWinners`) and `VoteSummaryController` generalized from hardcoded 2-region arrays to loop over `config('regions')` — verified end-to-end, all 4 regions now render on the public All Winners/Top 3 Finalists pages and the admin Vote Summary tabs with zero errors. `SetAdminRegionConnection` middleware built and functionally tested standalone (confirmed it correctly switches the default DB connection for all 4 regions, and 404s on an unknown region key).
>
> **Also fixed along the way (blocking prerequisite, not originally scoped):** discovered `database/migrations/saved/` held 38 of the original 56 migrations, excluded from Laravel's default migration path — meaning fresh databases couldn't be built at all. Verified both live databases already had these recorded as run (safe, no re-execution risk), then moved all files back into the active `database/migrations/` directory.
>
> **Design change from the original plan, and now also done:** rather than a `{region}` URL segment (which would have touched every route definition and every `route('admin.*', $award_program)` call across admin Blade views — dozens of routes, ~100+ view call sites), wired region selection through **session**, matching a convention this codebase already had (`VoteSummaryController`'s `?region=` query param). `SetAdminRegionConnection` now reads `session('admin_region', 'africa')`. Added `AdminRegionController::switch()` + `GET admin/region/{region}` route, and a region-switcher dropdown in `partials/admin/topbar.blade.php`. The middleware is applied to the whole `award-programs` route group (confirmed via `route:list` — `admin.winners`, ticket-sales, judges, audit-logs, everything nested all carry it automatically) and to the `award.programs` listing — **zero existing route signatures or view links changed**. End-to-end verified: inserted a marker row in each new region's DB, simulated full HTTP requests with different session regions, confirmed each only sees its own region's data (Africa sees neither marker; Middle East/APAC sees only its own; Americas sees only its own); the switch route itself correctly sets/redirects and silently ignores an invalid region key without corrupting the session.
>
> Phase 1 is now functionally complete. What's deliberately NOT done: `CategoryController`/`SectorController`/`AwardController` still have no `updateSector`/`updateAward` methods (that's Phase 6, already scoped) — Phase 1 only needed to make them region-*capable*, which the middleware now does for free without touching their code at all.

**Goal:** Add Middle East & Asia-Pacific and Americas as two more physical databases, and make the admin side region-aware **without** rewriting every controller method.

**Today's pattern** (`config/database.php:43-92`): `mysql` = Africa (default), `grcawards_uk` = Europe — same host/credentials, different schema via `DB_UK_DATABASE`. The *enumeration* of regions is hardcoded as a 2-element array only inside `LandingPageController::showAllWinners()/showTopNominees()/liveWinners()` (~lines 393-500) and `VoteSummaryController`. Everything else (`AwardResultsCalculator`, `AwardWinnerController`, the Category/Sector/Award/Nominee models) is already generically connection-agnostic via `Model::on($connection)`.

**What changes:**

1. **Two new connections** in `config/database.php`, copy-pasted from the `grcawards_uk` block exactly, just swapping the database env key:
   - `grcawards_me_apac` → `env('DB_ME_APAC_DATABASE', 'grcawards_me_apac')`
   - `grcawards_americas` → `env('DB_AMERICAS_DATABASE', 'grcawards_americas')`
   - Add the two new `DB_*_DATABASE` keys to `.env` (and document in `.env.example`, which currently doesn't even list `DB_UK_DATABASE` — fix that gap too).

2. **Provision the databases**: create the two empty schemas on the server, then run the full existing migration set against each:
   ```
   php artisan migrate --database=grcawards_me_apac
   php artisan migrate --database=grcawards_americas
   ```
   Build a small wrapper Artisan command (`php artisan regions:migrate`) that loops this across all configured regions, so every *future* migration (Phase 3's new rubric tables, Phase 5's nomination tables, etc.) gets applied to all 4 databases in one step instead of being manually repeated and risking schema drift.

3. **`config/regions.php`** — single source of truth:
   ```php
   return [
       ['key' => 'africa', 'label' => 'Africa', 'connection' => null],
       ['key' => 'europe', 'label' => 'Europe', 'connection' => 'grcawards_uk'],
       ['key' => 'middle_east_apac', 'label' => 'Middle East & Asia-Pacific', 'connection' => 'grcawards_me_apac'],
       ['key' => 'americas', 'label' => 'Americas', 'connection' => 'grcawards_americas'],
   ];
   ```
   Replace the hardcoded 2-element arrays in `LandingPageController` and `VoteSummaryController` with a loop over this config — same fan-out-and-merge pattern already used for 2 regions, just generalized to 4.

4. **Admin region-awareness via middleware, not per-method rewrites.** Add `{region}` as a route segment in the admin group (`admin/{region}/award-programs/{award_program}/...`), and a new `SetAdminRegionConnection` middleware that resolves `{region}` against `config('regions')` and sets the connection Eloquent uses by default for that request (e.g. `DB::setDefaultConnection($connection)` early in the middleware stack). This means `CategoryController`, `SectorController`, `AwardController`, `AwardProgramsController` need **no internal code changes** to become region-aware — their existing bare `Category::where(...)` etc. calls transparently hit the right database.
   - The real diff surface of this step is every admin Blade view/route call that currently generates URLs like `route('admin.show_categories', $award_program)` — these all need a `{region}` parameter added. Treat this as the main work item, not the middleware itself.

**Why this is actually simpler than it sounds for the rules in later phases:** under per-region databases, "max 3 awards per nominee per region" (Phase 4) and nomination data isolation are automatic — a nominee row can only ever exist in one region's database, so there's no cross-region collision risk to code around. Phase 8's cutover is also safer: a bad migration or bad query against one region's database structurally cannot touch another region's data.

**Key risks:**
- Operational surface: 4 databases to back up, migrate, and monitor instead of 2 — the `regions:migrate` wrapper command is the mitigation, make it mandatory in the deploy checklist.
- Breaking existing admin bookmarks/links once `{region}` is added to the URL structure — acceptable since admins navigate from the dashboard, but flag it.
- Audit for any stray `DB::connection('mysql')`/hardcoded-connection calls that would bypass the dynamic default-connection middleware (none found in this session's research, but re-check before shipping).

**Verification:**
- `DB::connection('grcawards_me_apac')->getPdo()` doesn't throw once the DB exists.
- `php artisan regions:migrate` runs clean against fresh empty DBs for both new regions.
- Seed one distinct dummy `Category` row per region DB; simulate an admin request with each `{region}` segment via `app()->handle($request)` in tinker and confirm each returns only its own region's row (isolation check).
- Regression-check Africa/Europe admin flows still work unchanged after the route-segment change.

---

## Phase 2 — Standardized Award Catalogue (30 awards × 4 regions)

**Goal:** Seed the fixed 8-category / 30-award catalogue (codes `OE01`–`IN03`) into all 4 region databases.

**What changes:**
- Migration: add `code` (string, e.g. `OE01`) and `is_judges_only` (boolean, default false) to `awards` (today's schema — `database/migrations/saved/2021_10_01_210829_create_awards_table.php:17-27` — has no such columns). `is_judges_only` implements "PS02/PS03/IN03 are 100%-judges" — this is a new **award-level** flag, distinct from the existing **category-level** `Category.is_non_voting_category`; don't conflate them.
- `Award` model: add `code`, `is_judges_only` to `$fillable`.
- `AwardCatalogueSeeder`, idempotent (upsert on `(award_program_id, code)`), run once per connection via the Phase 1 `regions:migrate`-style loop (or a parallel `regions:seed`).
- **Do not retrofit codes onto the live 2026 Nairobi awards** — today's awards are free-text names with no code. Treat 2026 as a legacy edition displayed by name only in the Hall of Fame; only 2027+ editions use the coded catalogue.

**Blocking open questions:** final confirmed award text per code if the source doc isn't the final version; eligibility cutoffs for Rising Star/Lifetime Achievement (Phase 0).

**Verification:** `php -l`; per-region tinker check that `Award::on($connection)->count()` per program equals 30 and codes are unique within `(award_program_id, code)`.

> **Progress (2026-12-09):** Done. Migration `2026_12_09_064016_add_code_and_is_judges_only_to_awards_table` adds `code` (nullable) and `is_judges_only` (bool, default false) to `awards`. `Award::$fillable` extended. `AwardCatalogueSeeder` (`database/seeders/AwardCatalogueSeeder.php`) seeds the full 30-award / 8-category catalogue verbatim from the source doc's section 4, upserting a dedicated `GRCFinCrimeAwards2027` `AwardProgram` per region (status `false` — not activated; that's Phase 8) so it never touches the live 2026 program. Idempotent on `(award_program_id, name)` for categories and `(award_program_id, code)` for awards — re-ran twice, zero duplicates both times. `PS02`/`PS03`/`IN03` correctly flagged `is_judges_only`. New wrapper command `php artisan regions:seed-catalogue` (mirrors `regions:migrate`'s loop). Verified: all 4 region DBs now have 8 categories / 30 awards / 30 unique codes each; live 2026 awards in Africa (35) and Europe (38) confirmed to still have zero codes.
>
> **Pre-existing landmines hit and worked around (not caused by this session, flagged for awareness):**
> 1. Africa's and Europe's *default/live* databases both have migrations recorded as "No" (never run) for tables that physically already exist (e.g. `judges`, `judgings`, `awards_criterias`) — schema and migration-tracking have drifted apart on production. Worked around by migrating only this phase's specific new file via `--path=`, never touching the broader unrelated pending set.
> 2. Europe's `awards` table has a row with an invalid `created_at` of `0000-00-00 00:00:00`, which blocks any `ALTER TABLE` under strict SQL mode. Worked around with a session-scoped `SET SESSION sql_mode=''` for that one DDL statement only (no data was modified) and manually recorded the migration row so `migrate:status` stays accurate.
> 3. Africa's and Europe's `awards` tables also have a `has_nominees` column with no corresponding migration anywhere in the codebase (likely applied by hand directly on production) and no default value. `AwardCatalogueSeeder` detects it via `Schema::hasColumn()` and supplies `0` only where present, via `forceFill` (not added to `$fillable`, since it's outside this catalogue's data model).
> 4. Separately (not a landmine, a real bug from Phase 1's migration replay): the historical `CreateAwardProgramsTable` migration's inline data seed had marked a placeholder 2022 program as `status = true` in the two brand-new regions (Middle East/APAC, Americas) — meaning their public/admin pages would have shown legacy Nigeria-specific placeholder data as "the live program." Deactivated both before seeding the 2027 catalogue.

---

## Phase 3 — 5-Criteria Weighted Judging Rubric

**Goal:** Replace today's single aggregate judge score with 5 weighted criteria (typically 25/20/25/20/10%, 0–5 rated) rolling into the existing 0–100 scale `AwardResultsCalculator` expects.

**Today:** `judges_votes` stores one `votes` value per `(judge, award, nominee)` — no per-criterion breakdown (confirmed; the old `awards_criterias`/`judges_criterias` scaffolding is vestigial/unused — leave it alone, don't extend it).

**What changes:**
- New tables (created in **every** region database via the Phase 1 migration wrapper): `award_rubric_criteria` (`award_id, label, weight_pct, sort_order`) and `judge_criterion_scores` (`judge_id, award_id, nominee_id, criterion_id, score[0-5], comment, timestamps`).
- Keep `judges_votes.votes` as a cached rollup (recomputed whenever criterion scores are saved) so `AwardResultsCalculator` keeps a cheap read path.
- **`AwardResultsCalculator::computeAwardResults()`** (`app/Services/AwardResultsCalculator.php:28-70`): the `/10` normalisation (`$judgesPct = round(($judgesAvg / 10) * 100, 2)`) assumed a 0–10 score. This divisor must change to match whatever scale the new rollup actually writes — this single line silently determines every ranking and podium on the site, so it needs an explicit before/after parity test, not just code review.
- `is_judges_only` awards (Phase 2's flag) must make the calculator use 100%-judges / 0%-public weighting explicitly — not just rely on "zero votes happened to be cast," which today defaults `publicPct` to 0 anyway but isn't the same as "this award type never counts public votes."
- Judge-facing voting UI (under `routes/judges.php:29-30`, `TopNomineesController`, `StoreNominessVotesController`) needs a 5-row scoring form instead of one field — the largest UI change in this phase.

**Blocking open questions:** exact weights if any award deviates from 25/20/25/20/10; the public-vote normalisation formula (ties into the same rollup design).

**Verification:** tinker — seed one award with 3 nominees and known per-criterion scores, call `computeAwardResults()`, assert `overall` matches a hand-calculated expected value; repeat for a judges-only award and confirm 100% judges weighting.

> **Progress (2026-12-09):** Done. `award_rubric_criteria` (award_id, label, weight_pct, sort_order) and `judge_criterion_scores` (judge_id, award_id, nominee_id, criterion_id, score 0-5, comment) added via migration, applied to all 4 regions. `AwardCatalogueSeeder` extended with each of the 30 awards' real 5-criterion rubric (verbatim from the source doc's "Judging criteria" tables) and now seeds `award_rubric_criteria` too — verified 150 rows per region (30 x 5), every award's weights sum to exactly 100%.
>
> `AwardResultsCalculator::computeAwardResults()` now takes `is_judges_only` explicitly: those awards (PS02/PS03/IN03) score 100% on judges and ignore public votes even if some exist, rather than happening to default to 0% public share. The `/10` normalisation was deliberately **not** changed — instead, `TopNomineesController`'s new rubric path rescales its 0-100 weighted rollup back down to the legacy 0-10 scale before caching it onto `judges_votes.votes`, specifically so the calculator's single highest-blast-radius line needs no change and no new failure mode for either scoring path. Documented as an explicit invariant in the calculator's own doc comment.
>
> `TopNomineesController::SubmitVote` branches on whether the award has rubric criteria: awards from the 2027 catalogue get a new `submitRubricVote()` path (score every criterion 0-5 or comment instead — same semantics as the legacy path, just per-criterion); awards with no rubric (the live 2026 edition) hit the **original, unmodified** single 1-10 code path. `top_nominees.blade.php` conditionally renders a "Score Nominee" modal (5 criteria, live weighted-% preview) instead of the 1-10 select, reusing the existing Comment/Criteria modal pattern already in that file; the Comment column itself is untouched and shared by both paths.
>
> **Verified three ways:** (1) the plan's own required parity test — seeded 3 nominees with known uniform criterion scores (5, 3, 0) on OE01, hand-calculated expected overalls of 75/45/25 (including a public-vote nominee to confirm the 75/25 blend), got exactly 75/45/25 back from `computeAwardResults()`. (2) Same test on judges-only PS02 with one nominee holding 100% of all public votes — confirmed `overall` equals `judges_pct` exactly, public share fully ignored. (3) Rendered the real `top_nominees.blade.php` through the actual controller (with a temporary nominee/vote fixture, cleaned up after) for both a 2027 rubric award (rubric UI present) and the live 2026 program (zero rubric elements, all 192 legacy selects intact, unchanged) — both render cleanly with no Blade errors.
>
> **Pre-existing landmines hit and worked around (not caused by this session):**
> 1. Africa's and Europe's `awards` table is MyISAM (no FK support at all), while the 2 newer regions are InnoDB — discovered when adding a real FK from `award_rubric_criteria.award_id` to `awards.id` failed with "Failed to open the referenced table" on Africa. Fixed by dropping the FK and keeping a plain indexed column everywhere, matching how `awards` itself already references `sectors`/`award_programs` without enforcement on the live databases. Converting Africa/Europe's `awards` engine to InnoDB would resolve this properly but is a live-table operation outside this phase's scope — flagged for a dedicated future migration.
> 2. `votes` has 3 more NOT NULL, no-default legacy columns than the `Vote` model's `$fillable` suggested up front (`ip_address`, `award_program_id`, plus `voter` is a string) — not a bug in anything this phase touched, just a trap for any future direct `Vote::create()` call; now documented here for Phase 4/5's benefit.

---

## Phase 4 — New Business Rules

**Goal:** Enforce what nothing checks today: 70% minimum judging score to win, minimum 3 qualified nominees per competitive award, max 3 awards per nominee **per region**, documented tie-break order, award-withholding.

**What changes:**
- Extend `AwardResultsCalculator` (or a thin wrapping `AwardEligibilityEvaluator`) to flag `meets_threshold` per nominee and `withheld` on the award when <3 qualified nominees or nobody clears 70%.
- Tie-break: codify "higher judging score wins" as a secondary sort key after `overall`; the doc's second step ("documented moderation") is inherently manual — surface flagged ties in the existing `AwardWinnerController` podium UI for admin attention rather than auto-resolving.
- Max-3-per-nominee: enforce primarily at nomination submission time (Phase 5). **This rule is structurally simpler under per-region databases** — a nominee can only exist in one region's database at all, so there's no cross-region query needed, just a count within that region's connection.
- Model "withheld" the same way `AwardDemotion` already models admin overrides: an append-only flag/event, not a silent mutation — consistent with the pattern already in this codebase.
- Public pages that assume a winner always exists (`show_top_nominees`, `show_all_winners`) need an explicit "Award Withheld This Cycle" state.

**Blocking open questions:** vote-normalisation formula (affects what "70%" means); confirm the 3-award cap is per-edition, not lifetime.

**Verification:** tinker fixtures — an award with only 2 nominees (expect withheld), an award where the top scorer is under 70% (expect withheld despite 3+ nominees), a 4th-award attempt by one nominee in one region (expect rejection).

> **Progress (2026-12-10):** Done. New `AwardEligibilityEvaluator` service wraps `AwardResultsCalculator::computeAwardResults()` without touching ranking: flags `meets_threshold` per nominee (judges_pct >= 70%) and `withheld`/`withheld_reason` on the award (`insufficient_nominees` if fewer than 3 nominees total, `below_judging_threshold` if nobody clears 70%). "Qualified nominees" is deliberately simplified to "every nominee the award currently has" — there's no eligibility-screening/moderation flag on a nominee yet (that's Phase 5's nomination moderation queue), so this will need narrowing once that exists. Tie-break implemented inside `AwardResultsCalculator` itself (not the evaluator) since `applyDemotions()` depends on a pre-demotion ranking that's already tie-broken: secondary sort key is `judges_pct` desc; any tie that survives both keys gets every tied nominee flagged `flagged_for_moderation` (surfaced as a "Tied — needs moderation" badge in the admin podium UI, next to the existing "Demoted" badge) rather than auto-resolved. Max-3-per-nominee is enforced live today in `LandingPageController::AddNewNominee()` (the one existing nomination endpoint) by checking `count($award_ids) >= 3` before appending a 4th award id — naturally per-region already, since `Nominee::award_ids` is one JSON array per nominee row and each nominee row is scoped to one `award_program_id`/region database. Admin Award Winners pages (`AwardWinnerController::sectorsAwards()`/`winners()`) and public pages (`LandingPageController::liveWinners()`/`topThreeFinalists()`/`buildRegionData()`) all switched from the raw calculator to the evaluator and surface `withheld` state: admin podium partial shows a withheld banner + reason; public "Top 3 Finalists" page shows "Award Withheld This Cycle" in place of the top-3 list; public "All Winners" page shows a visually distinct withheld winner-chip instead of a nominee name. Verified via tinker fixtures (all created rows tracked by ID and deleted afterward — zero leftover): 2-nominee award → withheld/insufficient_nominees; 3-nominee award with top scorer at 65% → withheld/below_judging_threshold; engineered resolved tie (equal overall, 80% vs 70% judges_pct) → higher judges_pct wins, neither flagged; engineered unresolved tie (equal overall AND judges_pct) → both flagged, third nominee not flagged; 4 sequential `AddNewNominee()` calls for one nominee across 4 different awards → 4th rejected with "already nominated for the maximum of 3 awards", `award_ids` capped at exactly 3.

---

## Phase 5 — Public Nomination Portal (4-step wizard)

**Goal:** Replace today's single-field, unvalidated "add nominee" with: region → category → award (with description/eligibility/criteria shown) → full submission + moderation queue.

**Today, to extend not replace:** `POST add/new/nominee` → `LandingPageController::AddNewNominee()` (`:101-153`) is genuinely public (outside all auth middleware, confirmed via `routes/web.php:251`), takes only a hashid-encoded award id + bare `nominee_name`, dedupes case-insensitively by name within the sector, and writes straight into the live `Nominee` table — no nominator identity, no consent, no evidence, no moderation.

**What changes:**
- Give the public wizard routes the **same `{region}` + connection-switching middleware pattern** as admin (Phase 1), e.g. `nominate/{region}/category/{category}/...` — so this controller also needs no manual `::on()` calls; the session carries the chosen region through steps 2–4.
- New tables (per region database): `nomination_submissions` (status pending/under_review/approved/rejected; nominee identity/type/org/sector/country; nominator contact; 150-word profile; 500–800 word statement; award/category refs), `nomination_achievements` (≥3 rows), `nomination_documents` (≤3 files), `nomination_consents` (third-party consent + accuracy/privacy declarations, timestamped).
- File uploads: reuse the **only** upload convention in this codebase — Cloudinary (`AdminController::UploadFiles()`, `:23-39`, `cloudinary()->upload(...)->getSecurePath()`), storing URLs on `nomination_documents`, matching the existing `Gallery` model's `path/type` shape. No `Storage::disk`/S3 usage exists anywhere to extend instead.
- Moderation queue: new admin screen listing pending `nomination_submissions`; approval is what *then* creates/updates the real `Nominee` row (reusing `AddNewNominee`'s existing dedupe logic) — this staging step is the moderation gate that's entirely missing today.
- Third-party consent: if nominator ≠ nominee, hold the submission in a pending-consent sub-state with an emailed consent link to the nominee, before it reaches the moderation queue at all.

**Recommend sub-phasing** given this is the largest net-new feature: 5a (schema + steps 1–3 picker UI) → 5b (step 4 form + validation) → 5c (moderation queue + approval pipeline) → 5d (third-party consent flow).

**Blocking open questions:** 3-award cap enforcement details (Phase 4); SME definition for SME-scoped award eligibility text; nominee-type taxonomy if not fully specified.

**Verification:** tinker end-to-end simulation through all 4 steps for one happy-path submission; explicit word-count boundary tests (149/150/151, 499/500/800/801 words).

> **Progress 5a (2026-12-10):** Done — schema + steps 1–3 picker. Four tables (`nomination_submissions`, `nomination_achievements`, `nomination_documents`, `nomination_consents`) applied to all 4 regions, with models. Public wizard at `/nominate` → `/nominate/{region}` → `.../category/{category}` → `.../award/{award}` (`NominationController`, `SetNominationRegionConnection` middleware; region comes from the URL). Reads the inactive `GRCFinCrimeAwards2027` program by name; not linked from navigation yet. Step 4 is a "not open yet" placeholder until 5b. Verified over HTTP: all 4 regions show 8 categories / 30 awards / 150 criteria / 3 judges-only, every page 200, invalid region/category/award 404.
> - **Decisions:** nominee types are individual / team / organisation (inferred; the source doc doesn't list them). SME = fewer than 250 employees globally including controlled entities (doc's proposed definition).
> - **Landmine:** `php artisan regions:migrate` fails on Africa, and Europe has the same kind of unrecorded old migrations (e.g. `create_judges_table`, whose table already exists). The 5a migrations were applied with `migrate --database=<connection> --path=<file>` instead.
> - **Open Phase 4 issues:** (1) the withholding rules also apply to the live 2026 program — 38/38 Europe awards (unjudged) and 5 Africa awards publicly show "Award Withheld This Cycle"; (2) the 3-award cap counts one sector's nominee row, so a nominee entered in several sectors can exceed 3 per region.
>
> **Progress 5b (2026-12-10):** Done — step 4 form, validation and storage. `StoreNominationRequest` + `WordCount` rule; submissions save as `pending`, or `pending_consent` when nominating someone else. Added `nominee_email`, `conduct_disclosure` and `due_diligence_consent` (migration `2026_12_10_100000`, all 4 regions). Includes CSRF, rate limit, spam trap and duplicate check. Verified: 32 tests in rolled-back transactions (word-count boundaries 149/150/151 and 499/500/800/801, all 4 regions, file limits, consent rules) plus one real HTTP submission, cleaned up.
> - **Closed by default:** set `NOMINATIONS_OPEN=true` to accept submissions. Don't open before 5c and 5d: third-party submissions stay in `pending_consent` until the consent email exists.
> - **Changed from plan:** documents go to the private `local` disk (`storage/app/nominations/{region}`), not Cloudinary, because Cloudinary URLs are public and submissions are confidential. 5c needs an admin-only download route.
> - **Phase 4 issue (1) fixed:** withholding rules now apply only to programs from 2027 (`AwardEligibilityEvaluator::RULES_FROM_YEAR`). Issue (2) is still open, for 5c.
>
> **Progress 5c (2026-12-10):** Done — moderation queue at Admin → Nominations, per region, super admins only (`super_admin` middleware, since judges share the `auth:admin` guard). `NominationModerator` handles review / approve / reject / reopen; approval publishes the `Nominee` row. `pending_consent` submissions can't be approved. Documents download through an admin-only route. Migration `2026_12_10_110000` adds review fields in all 4 regions. Verified: 14 tests covering access, all 4 regions, transitions, consent and downloads.
> - **Phase 4 issue (2) fixed:** the 3-award cap is now checked at approval, across every sector in the region. It matches on exact name, so admins can correct the spelling when approving. The old check in `AddNewNominee()` was removed: it only affected 2026.
> - **Bypass closed:** `AddNewNominee()` refuses awards from 2027 onwards, so nothing skips moderation.
> - **Security gaps fixed (2026-12-10):** admin routes are super-admin only by default; judges keep the dashboard, scoring and survey through `withoutMiddleware('super_admin')`. Any new page judges need must opt out the same way. Image upload now needs a super admin and only accepts images; voter emails are hidden from judges.
>
> **Progress 5d (2026-12-10):** Done, which completes Phase 5. Nominating someone else emails the nominee a private link to accept or decline (`NominationConsentFlow`, `/nominate/{region}/consent/{token}`). Accepting moves the submission to `pending`; declining rejects it. Opening the link records nothing, only the first answer counts, and only the token's hash is stored. Admins can correct the address and resend, which cancels the old link. If sending fails the nomination is kept. Verified: 25 tests (includes the 5c suite), all 4 regions.
> - The consent page leaves out `partials.voter.scripts`, because its Facebook pixel would send the private link to Facebook.
> - **Before opening nominations:** confirm email works on the live server (local uses `MAIL_MAILER=log`, so nothing real has been sent), then set `NOMINATIONS_OPEN=true`.

---

## Phase 6 — Admin CRUD Completion

**Goal:** Close gaps that block Phases 2–5 from being manageable day-to-day. (Region-awareness itself is already solved structurally by Phase 1's middleware — this phase is smaller than it would otherwise be.)

**What changes:**
- `SectorController` has no `updateSector` (only create/read/delete — the update slot exists only as commented-out dead code around line 90). Add it.
- `AwardController` has the identical gap (dead code around line 98) — add `updateAward`, including the new `code`/`is_judges_only` fields.
- Fix the confirmed bug in `AwardProgramsController::getAwardProgramDashboard()` (lines 29-37): three queries hardcode `award_program_id = 6` instead of using the resolved `$awp_id` — only "works" today by coincidence because 6 happens to be the current active program.
- Award-activation versioning: `activateAwardProgram()/deactivateAwardProgram()` (lines ~97-127) just flip `status` in place with no history. Model this the same way `AwardDemotion` already models overrides — a new append-only `AwardActivationHistory` table (`award_program_id, action, admin_id, reason, created_at`) layered **alongside** the existing boolean flip (keep the flip for cheap "is this active" reads; add the log for "what happened and when"). Lives per-region-database, same as everything else under Option A.

**Verification:** `php -l`; tinker-call `updateSector`/`updateAward` directly and confirm persistence; hit activate/deactivate via simulated request and confirm both the status flip and a new history row land.

> **Progress (2026-12-10):** Done. Sectors and awards can be edited from their admin pages (award edit includes `code` and `is_judges_only`; codes are unique per program). An award with nominees/nominations can't change sector, and a sector with nominations can't change category, because those records store the old ids. Dashboard counts now use the selected program (except Total Voters, which has no program column and stays region-wide). Activate/deactivate are now POST with a required reason, logged to `award_activation_history` (new migration `2026_12_10_120000`, run in all 4 regions locally) and shown on a history page; super admins can open inactive programs.
>
> Also fixed: adding an award failed in Africa/Europe (`has_nominees` has no default), creating a program failed everywhere (`status` has no default), and the program list loaded its script from a wrong path.
>
> **For Phase 8:** `VoteController` still saves every vote with `award_program_id = 6`; and activating 2027 while 2026 is active is ambiguous, because several pages take the first active program.

---

## Phase 7 — Content, Navigation, and SEO Rewrite

**Goal:** Rewrite About/History/Founder/Advisory Council/Vision-Mission-Values copy, FAQs, add Hall of Fame, restructure nav, add per-page SEO.

**What changes:**
- Nav (`resources/views/partials/voter/topbar_new_theme.blade.php`, currently 9 top-level items) → target IA: Home | About Us | Regional Editions | The Awards | Judges & Assessment | Nominees & Voting | Summits & Exhibitions | Sponsors & Partners | Hall of Fame | Media Centre | Contact Us. "Nairobi 2026" as a standalone item stops making sense once there are 4 parallel editions — "Regional Editions" becomes a landing page fanning out to each region (reading `config('regions')` from Phase 1).
- Extend, don't rebuild: `about_the_award.blade.php`, `board_members.blade.php`, `past_winners.blade.php`, and this session's `all_winners.blade.php` (already has a working multi-region tab pattern — generalize from 2 tabs to 4, this is the natural base for "Hall of Fame & Historical Archive"), `top_nominees.blade.php`, `faqs.blade.php`.
- SEO: check existing `resources/views/partials/voter/head.blade.php` (or layout) for current meta scaffolding before adding a new mechanism; add per-page-type title/description per the doc's table.

**Blocking open questions:** founding year dispute and founder bio (Phase 0) — block only this phase's About/History copy, not nav mechanics; can proceed on placeholder copy.

**Verification:** render each rewritten page via `app()->handle($request)` tinker simulation, confirm 200 + no blade errors; manually diff nav hrefs against the target IA.

> **Progress (2026-12-10):** Done. The 11-item menu, About, History, regional editions (landing + 4 pages), 2027 award categories, nomination guidelines, judging process, exhibition, FAQs, Hall of Fame, Media Centre and homepage now follow the content master. SEO titles/descriptions live in `config/seo.php` (read by `partials/voter/head`), keyed by route name; region pages set theirs in `SiteContentController`. `/hall-of-fame` and the old vision page redirect.
>
> **Held back:** the founder biography and message are built but hidden (404, no menu link) until `FOUNDER_PAGE_PUBLISHED=true`, because the source doc requires the founder's approval. The public copy makes no founding-year or edition-number claim on the pages rewritten here. The 70% threshold and assessment dates are not published (still marked proposed). No Global Organising Committee page: the doc has no content for it.
>
> **Not rewritten:** Nairobi 2026, tickets, summit, sponsors and contact pages still carry 2026 copy; tickets is no longer in the menu. `the-award/sectors-and-categories` still shows the active (2026) program and is out of the menu.

---

## Phase 8 — Cycle Reopening & Cutover

**Goal:** Open voting/nomination for 2027 per region, without reintroducing an unconditionally-open state.

> **Progress (2026-12-10):** Built and tested with placeholder dates; real dates are still needed before go-live. Each 2027 program has its own nomination, judging and voting dates per region, set at Admin > program menu > Dates. Nothing opens, and no dates are shown publicly, until "These dates are confirmed" is ticked; unticking closes that region at once. Placeholders (UTC, same in every region): nominations 1 Feb-31 Mar 2027, judging 12 Apr-16 May, voting 24 May-30 Jun. Migration `2026_12_10_130000` must run in all four databases; `NOMINATIONS_OPEN` is no longer used.
>
> Editions before 2027 can never open, and the old voting, media-vote and add-nominee routes are gone (add-nominee let anyone add a 2026 nominee). Public results pages are pinned to `RESULTS_YEAR` (2026), so activating 2027 doesn't hide the 2026 winners or publish interim 2027 scores; change it once 2027 results are final.
>
> Voting is now per region at `/vote`: voters confirm their email by link, then vote once per award. Judges score every approved 2027 nominee (there are no public votes yet at that stage) and can read the nomination text; uploaded documents are not shown to judges yet. Verified in all four regions before, at and after every opening and closing time, plus full voting and judging runs.
>
> **Still open:** real dates, and the public-vote normalisation and zero-vote rules, which must be published before voting opens.

**Today:** `VotingClosed` and `JudgeVotingClosed` middleware (both added this session) are **unconditional hard redirects with no reopen flag**, covering public register/login/vote and the full judge-voting route group.

**What changes:**
- Replace the unconditional redirect with a per-`award_program` date-window or boolean flag (`voting_opens_at`/`voting_closes_at`, toggleable from Phase 6's admin screens), so 2026 stays permanently closed while each 2027 region opens independently on its own calendar.
- Nominations get their own independent open/close window (nominate → judge → public-vote are sequential, not simultaneous, per the rubric).
- Under Option A, this is naturally safer: 2026's closed state lives entirely in its own database and is structurally incapable of being affected by another region's window logic.
- Confirm 2026 stays fully **readable** (Hall of Fame, All Winners) throughout — the middleware only ever gated writes.

**Blocking open questions:** actual per-region 2027 dates/deadlines (Phase 0) — code can be written and tested against placeholder dates earlier, but can't go live without real ones.

**Verification:** tinker-simulate both middleware paths before/at/after a configured window boundary, per region independently; confirm 2026 remains closed and readable throughout.

---

## Sequencing

```
Phase 0 (decisions, ongoing)
   └─ Phase 1 (region DB expansion — blocks everything below)
        ├─ Phase 2 (catalogue) ─┐
        ├─ Phase 3 (rubric)     ├─→ Phase 4 (business rules) ─→ Phase 5 (nomination portal)
        └─ Phase 6 (admin CRUD) ┘         (can mostly run parallel to 2/3/6)
   Phase 7 (content/nav/SEO) — largely parallel to all of the above once nav targets agreed
   Phase 8 (cutover) — last, needs real dates from Phase 0
```

## Critical files referenced throughout

- `app/config/database.php` — region connections
- `app/app/Services/AwardResultsCalculator.php` — scoring engine
- `app/app/Http/Controllers/LandingPageController.php` — public region fan-out pages
- `app/app/Http/Controllers/{Category,Sector,Award,AwardPrograms}Controller.php` — admin CRUD
- `app/app/Models/{AwardProgram,Award,Nominee,JudgesVotes,AwardDemotion}.php`
- `app/routes/web.php`, `app/routes/judges.php`
- `app/resources/views/partials/voter/topbar_new_theme.blade.php` — nav
- `app/resources/views/contents/voter/all_winners.blade.php` — Hall of Fame base
