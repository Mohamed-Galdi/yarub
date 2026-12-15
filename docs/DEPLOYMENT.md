# YARUB deployment runbook

Use this guide for every manual deployment. Updated 2026-10-24 using the owner's recorded server commands, repository source, and the earlier “Plan Qudrat Phase 1” chat. No production operation was performed to prepare this guide.

## Recorded server setup

| Item | Value |
| --- | --- |
| Host checkout | `/var/www/yarub` |
| Branch / remote | `main` / `origin` |
| Application owner | `www-data` |
| PHP container | `yarub-php` |
| Container working directory | `/var/www/yarub` |
| Artisan execution user | `www-data` |
| Database target | `db:3306/yarubapp` |
| Node/npm | On the host; Node 22 was used for the earlier build |
| Writable npm cache | `/var/cache/yarub-npm` |

Run Git and npm on the **host**, and Artisan in the **PHP container**. Reconfirm these values if infrastructure changes. Keep production credentials outside Git and this document.

## 1. Decide which steps apply

Review every commit between the deployed version and the release, and run relevant checks locally or in staging.

| Change | Deployment work |
| --- | --- |
| Documentation only | Pull only. |
| PHP code | Pull; use the existing OPcache refresh procedure if needed. |
| Routes | Clear route cache after prerequisites are ready. |
| Blade views | Clear compiled views; build if Tailwind classes changed. |
| JS, CSS, Tailwind, Vite | Build assets; `public/build` is ignored, so pulling alone does not publish them. |
| npm lockfile or missing Node dependencies | Run `npm ci`, then build. |
| Composer lockfile/configuration | Review PHP/extensions, hooks and the actual Composer installation procedure before release. Install dependencies before dependent migrations/builds. |
| New migrations | Backup, inspect history, apply only reviewed missing migrations. |
| Initial question banks or reviewed source content update | Run the relevant guarded importer after its migrations. Ordinary code/UI changes do not need imports. |
| Environment/configuration | Provision securely and follow the established config-cache policy. |
| Docker configuration/image | Review the actual infrastructure procedure; ordinary code changes do not imply an image rebuild. |

Before schema/content changes, retain a restorable database backup and the previous code/assets. Use the established maintenance procedure while schema, assets or content are incomplete. Production backup/restore and maintenance commands have not yet been recorded here; resolve them before a release that needs them.

Run commands separately and stop on failure. Do not continue after an unsuccessful pull, install, migration, validation or build.

## 2. Inspect and pull

After SSH:

```bash
cd /var/www/yarub
sudo -u www-data git status --short
sudo -u www-data git branch --show-current
sudo -u www-data git log -1 --oneline
sudo -u www-data git fetch origin
sudo -u www-data git diff --stat HEAD..origin/main
```

Confirm `main`, inspect the release diff and investigate unexpected server changes. Preserve uploads, runtime data and `.env`/`.env.save`.

```bash
sudo -u www-data git pull --ff-only origin main
sudo -u www-data git log -1 --oneline
```

Stop on divergence or conflicts; do not substitute forced resets or unreviewed merges.

## 3. Install dependencies only when needed

For a changed npm lockfile or missing dependencies, run on the host:

```bash
sudo -u www-data npm ci --cache=/var/cache/yarub-npm --include=dev
```

Development dependencies are required for building. The dedicated cache avoids the earlier `/var/www/.npm` permission failure. If this directory is missing, an operator with permission can recreate just the cache:

```bash
install -d -o www-data -g www-data -m 0750 /var/cache/yarub-npm
```

Do not run dependency upgrades, `npm audit fix`, or `composer update` during routine deployment. A production Composer executable/install command has not yet been verified; establish it in the actual PHP runtime if Composer dependencies change. Vite also requires existing Composer vendor assets.

## 4. Apply reviewed missing migrations

Skip when there are no new migrations. First inspect history:

```bash
docker exec --user www-data --workdir /var/www/yarub yarub-php \
  php artisan migrate:status
```

Replace the placeholder below with each exact reviewed pending migration filename:

```bash
docker exec --user www-data --workdir /var/www/yarub yarub-php \
  php artisan migrate --path=database/migrations/REVIEWED_MIGRATION.php --force
```

Do not execute the placeholder literally. Current feature migrations:

| Feature | Migration path |
| --- | --- |
| Qudrat tables | `database/migrations/2026_10_21_000001_create_qudrat_tables.php` |
| Qudrat automatic publication | `database/migrations/2026_10_21_000002_publish_qudrat_content_by_default.php` |
| Arabic Skills tables | `database/migrations/2026_10_23_000001_create_arabic_skill_tables.php` |
| Video library foundation | `database/migrations/2026_10_26_000001_create_library_videos_tables.php` |
| Video media lifecycle | `database/migrations/2026_10_26_000002_add_video_media_lifecycle.php` |
| Video seed import identities | `database/migrations/2026_10_27_000001_create_video_seed_imports_table.php` |
| Qudrat practice set identity | `database/migrations/2026_10_29_000001_add_set_identity_to_qudrat_sessions.php` |
| Arabic Skills practice set identity | `database/migrations/2026_10_29_000002_add_set_identity_to_arabic_skill_sessions.php` |
| Google student authentication | `database/migrations/2026_11_06_000001_create_social_identities_table.php` |

Before deploying video media endpoints, complete the private storage, media-tool, upload-limit and cleanup prerequisites in [VIDEO_LIBRARY_MEDIA.md](VIDEO_LIBRARY_MEDIA.md), then follow the [Phase 6 release and recovery handoff](VIDEO_LIBRARY_RELEASE.md) and [QA evidence](VIDEO_LIBRARY_QA.md). These migrations were verified only on isolated development MySQL; no video deployment has been performed.

For the supplied paired video/thumbnail collection, use the [private archive transfer and idempotent import procedure](VIDEO_LIBRARY_IMPORT.md). Importing media is a separate explicit release step, not part of ordinary migrations or seeding.

Both Qudrat migrations succeeded in the earlier recorded deployment. Check current history rather than assuming another environment has them. Stop if existing tables disagree with migration history. Editing applied migrations does not apply those edits on production.

Avoid unrelated migration batches. Never use `migrate:fresh`, `migrate:refresh`, demo seeders or automatic rollback for deployment. MySQL schema changes are not an all-or-nothing recovery mechanism.

## 5. Import content only when needed

Import for initial feature setup or an explicitly reviewed source-content update, not after every pull. Run only the relevant validation:

```bash
docker exec --user www-data --workdir /var/www/yarub yarub-php \
  php artisan qudrat:import --dry-run

docker exec --user www-data --workdir /var/www/yarub yarub-php \
  php artisan arabic-skills:import --dry-run
```

Dry-runs do not connect to the database. Compare the digest with the locally reviewed package:

| Package | Original inventory | Reviewed SHA-256 as of 2026-10-24 |
| --- | --- | --- |
| `qudrat_content/` | 6 categories, 1,200 questions, 4,800 options, 40 passages | `53630957f5c66ad73874feb7adad614cdd536f016a3ae049b5f91cbeac8446da` |
| `arabic_skills_content/` | 5 banks, 50 models, 1,500 questions, 3,000 points | `bd92f3d973ac169cfb04d28a162cee238d7b9d7c5f89b89b7e017bd40b4b6b33` |

These describe the original packages, not live administrator-managed totals. If source files change, review and validate them locally and update the approved digest. Do not approve unexpected server content simply by copying its digest.

For the matching reviewed Qudrat package:

```bash
docker exec -it \
  --user www-data \
  --workdir /var/www/yarub \
  --env QUDRAT_ALLOW_PRODUCTION_IMPORT=true \
  yarub-php php artisan qudrat:import \
  --production --database=yarubapp \
  --sha256=53630957f5c66ad73874feb7adad614cdd536f016a3ae049b5f91cbeac8446da
```

For the matching reviewed Arabic Skills package:

```bash
docker exec -it \
  --user www-data \
  --workdir /var/www/yarub \
  --env ARABIC_SKILLS_ALLOW_PRODUCTION_IMPORT=true \
  yarub-php php artisan arabic-skills:import \
  --production --database=yarubapp \
  --sha256=bd92f3d973ac169cfb04d28a162cee238d7b9d7c5f89b89b7e017bd40b4b6b33
```

Confirm the intended target `db:3306/yarubapp`, then answer **yes**. Use the actual reviewed database name if infrastructure changed. Keep `APP_ENV=production`; the process-only opt-in works with cached config and should not be added permanently to `.env`.

Both importers preserve administrator edits, additions, archives and learner history/snapshots, and reject production overwrite flags. Exit code **0** means success; **1** means validation, authorization, cancellation or runtime failure; **2** means non-conflicting records committed while conflicts were skipped. Save and inspect the report, and resolve conflicts deliberately. Repeat the same approved import to verify unchanged records without duplicates. For separately approved automation only, `--force --no-interaction` replaces the prompt while retaining the other guards.

## 6. Build assets when needed

After required dependency installation, run on the host:

```bash
sudo -u www-data npm --cache=/var/cache/yarub-npm run build
```

Require a successful build and matching Vite manifest/assets. Do not use `npm run dev` in production. Existing Browserslist and Tailwind safelist notices were non-blocking in earlier builds; actual errors must be resolved.

## 7. Refresh affected caches

For route changes:

```bash
docker exec --user www-data --workdir /var/www/yarub yarub-php \
  php artisan route:clear
```

For Blade changes:

```bash
docker exec --user www-data --workdir /var/www/yarub yarub-php \
  php artisan view:clear
```

Do not introduce `route:cache` or `config:cache` routinely: known duplicate route names and direct `env()` integration reads require separate verification. Follow the established configuration-cache policy for environment changes. Follow the existing OPcache refresh procedure if PHP retains old code; service/container restart commands have not yet been verified here. Avoid blanket cache clearing and container restarts for every release.

## 8. Verify and record

- Confirm the deployed commit and successful build/migration/import reports.
- Check affected public, student and admin journeys with planned test accounts, including mobile layouts and asset loading.
- For training changes, check banks, starting/resuming practice, feedback and results. For discovery changes, check `/qudrat`, `/arabic-skills`, their previews/login destinations and the `/lessons` redirect.
- Inspect relevant logs without sharing secrets. Avoid live purchases, broadcasts or uploads as casual checks.
- Reopen access after required checks pass; record the commit, commands, reports and follow-up work.

If verification fails, stop and use the agreed recovery plan. A Git reversal alone does not restore database changes, uploads, payments or cached state. Record backup locations/tested production restores, maintenance handling, OPcache refresh, service management, Composer runtime and worker/scheduler procedures when confirmed. Do not invent rollback, restart, storage-link or permission-reset commands.

See [project overview](PROJECT_OVERVIEW.md), [Qudrat](QUDRAT.md), [Arabic Skills](ARABIC_SKILLS.md), and [repository safeguards](../AGENTS.md).

## Authentication and design release — 2026-11-08

This release includes student Google authentication, redesigned authentication pages, global border-only input focus, shared course/lesson cards and student navigation alignment. No npm dependency changes, content imports or seeders are needed. See [AUTHENTICATION.md](AUTHENTICATION.md) for Google account behavior.

After pulling, run the following on the host, one command at a time; stop on failure. Use the established maintenance procedure while dependencies/schema/assets are incomplete, and retain a restorable DB backup before the migration. Do not replace the production environment with the local one.

1. In `/var/www/yarub/.env`, set `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` and `GOOGLE_REDIRECT_URI`. Use the credentials belonging to the Google client on which you registered the production callback, and copy that callback exactly. Keep `APP_URL` on the real HTTPS production origin, `APP_DEBUG=false`, and the existing `APP_KEY`. Retain the working persistent session settings; do not copy local `SESSION_SECURE_COOKIE=false` to production.

2. Confirm the PHP runtime and Composer availability inside the existing PHP container:

```bash
cd /var/www/yarub
docker exec --user www-data --workdir /var/www/yarub yarub-php php -v
docker exec --user www-data --workdir /var/www/yarub yarub-php composer --version
```

The lockfile needs a compatible PHP 8.2/8.3 runtime and its required extensions. The Composer command above is a prerequisite check, not evidence that the binary is installed. If Composer is not found, stop and establish the existing server dependency-install method; do not improvise a PHP/Composer image or run an incompatible host Composer against this checkout.

3. If that Composer check succeeds, install the exact locked production dependencies:

```bash
docker exec --user www-data --workdir /var/www/yarub yarub-php \
  composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
```

Do not use `composer update` or ignore platform requirements. Composer hooks may bootstrap Laravel, so provision production environment values first. Clear stale configuration after the install:

```bash
docker exec --user www-data --workdir /var/www/yarub yarub-php php artisan config:clear
```

4. Check migration history, then apply this release's migration if pending:

```bash
docker exec --user www-data --workdir /var/www/yarub yarub-php php artisan migrate:status
docker exec --user www-data --workdir /var/www/yarub yarub-php \
  php artisan migrate --path=database/migrations/2026_11_06_000001_create_social_identities_table.php --force
```

It adds `users.has_local_password` (true for existing users) and the social identity table. Existing passwords, roles, enrollments and users are preserved. If other migrations are pending, review them separately rather than running an unrestricted batch.

5. Build on the host with the existing Node dependencies:

```bash
sudo -u www-data npm --cache=/var/cache/yarub-npm run build
```

If `node_modules` is absent, first use the `npm ci` command from section 3. There is no npm lockfile change in this release.

6. Clear changed route and Blade caches:

```bash
docker exec --user www-data --workdir /var/www/yarub yarub-php php artisan route:clear
docker exec --user www-data --workdir /var/www/yarub yarub-php php artisan view:clear
```

Do not add blanket cache flushing, session clearing, `route:cache`, `config:cache`, or a container restart. Follow the established OPcache refresh procedure if PHP retains old code.

7. Check login/registration and a new Google student, repeat Google login, an existing student's password login and Google linking, admin password login, course/lesson pages, and mobile input focus. Verify browser redirects remain on the production origin. Reopen access through the established maintenance procedure after checks pass. Google working locally does not verify production cookie/proxy/credential settings.

## Learning dashboard and video-open tracking — 2026-11-09

This release replaces the admin overview and adds simple student library video-open
tracking. It changes routes, Blade, JS/CSS and adds one table. No dependencies,
environment values, content imports or seeders change.

After pulling, keep the application in the established maintenance procedure until
schema and assets are ready. Have a restorable database backup before migrating.
Run commands separately from the host; stop on any failure.

```bash
cd /var/www/yarub

docker exec --user www-data --workdir /var/www/yarub yarub-php php artisan migrate:status
```

Confirm the existing users, training and video-library tables are already deployed.
If the new migration is pending, apply only this reviewed file:

```bash
docker exec --user www-data --workdir /var/www/yarub yarub-php \
  php artisan migrate --path=database/migrations/2026_11_09_000001_create_video_views_table.php --force
```

The dashboard requires `video_views`; apply schema before serving the new code.
This migration creates the table and indexes without backfilling old views.

Build on the host with the existing Node dependencies:

```bash
sudo -u www-data npm --cache=/var/cache/yarub-npm run build
```

If `node_modules` is absent, run the documented `npm ci` command first. No lockfile
change requires reinstalling existing dependencies.

Clear the affected route and compiled-view caches:

```bash
docker exec --user www-data --workdir /var/www/yarub yarub-php php artisan route:clear

docker exec --user www-data --workdir /var/www/yarub yarub-php php artisan view:clear
```

No blanket cache clearing, configuration cache operation, Composer install, import,
seeder or container restart is needed by this change. Use the existing OPcache
refresh procedure if PHP retains old code. Dashboard snapshots expire in two minutes
and this release uses a new snapshot key.

Verify using a designated student account: opening an available library video sends
one `POST /student-dashboard/videos/{id}/views` with a 204 response; closing and
reopening adds another. Pause/resume does not add views. Admin previews and guest
examples do not send tracking requests. Check the dashboard's 7/30/90-day filters,
video-open totals, unique viewers and category detail, allowing two minutes for the
cached snapshot to expire. Video opens do not measure playback duration. These
checks intentionally create analytics records for the designated account. Check
normal playback and a mobile layout, then reopen access through the established
maintenance procedure.

## ARRIB links, home training section and student top bar — 2026-12-15

This release adds an ARRIB (عَرِّب) sister-platform section to the home page,
replaces the home training section (Qudrat and Arabic Skills), and rebuilds the
student top bar with an account menu and an ARRIB link. It changes Blade, CSS,
`config/services.php` (new `services.arrib.url`, hard-coded to
`https://www.arrib.net/`) and adds static images under `public/assets/arrib/`.
No routes, migrations, dependencies, environment values, imports or seeders change.

After pulling, run from the host, one command at a time; stop on failure:

```bash
cd /var/www/yarub

sudo -u www-data npm --cache=/var/cache/yarub-npm run build
```

If `node_modules` is absent, run the documented `npm ci` command first.

```bash
docker exec --user www-data --workdir /var/www/yarub yarub-php php artisan view:clear

docker exec --user www-data --workdir /var/www/yarub yarub-php php artisan config:clear
```

`config:clear` only matters if configuration was cached; without it a cached
configuration lacks `services.arrib.url` and the ARRIB links render with an empty
address. Do not add `config:cache`, route caching or a container restart.

Verify on desktop and mobile: the home page shows the ARRIB card after
«أبرز الدورات» and its button opens arrib.net in a new tab; the training cards open
`/qudrat` and `/arabic-skills`. With a designated student account, check the top bar
on a course page and on `/student-dashboard/qudrat`: links, the ARRIB pill, the
account menu (حسابي, الدعم, تسجيل الخروج) and the mobile menu button.
