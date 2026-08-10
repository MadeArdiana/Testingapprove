# AGENTS.md

## Commands
- Serve: `php artisan serve` (Laravel 12, PHP 8.2)
- Run tests: `php artisan test` (PHPUnit 11; tests use in-memory sqlite, not MySQL)
- Migrate + seed: `php artisan migrate --seed` (seed creates 4 test accounts + sample apps/sub-apps)
- Reset DB: `php artisan migrate:fresh --seed`
- Frontend assets: `npm run dev` (Vite 7) or `npm run build`
- Lint/format PHP: `vendor/bin/pint` (run `pint --test` first; always run after adding controllers/models/migrations — Pint enforces trailing newline, ordered imports, fully-qualified `User` etc.)

## App structure
- **4 roles** on `users.role` enum: `user`, `atasan`, `direktur`, `admin`. Helpers on `User` (`isAdmin()` etc.) + `pengajuans` / `pengajuansDiatasi` relations.
- **Approval flow** (model `Pengajuan`, table `pengajuans`): user submits one request with many `sub_app_ids` (checkboxes, grouped per app; select-all JS in `public/js/pengajuan.js`) **and many `atasan_ids`**. Atasan chosen from role `atasan` only. Pivot `pengajuan_atasan` tracks each atasan's `approved_at` (+ `rejected_at`). Status chain: `pending` → all chosen atasan approve → `awaiting_direksi` → direktur approves (final) → `approved`; any atasan or direktur reject (`catatan` is **optional**) → `rejected` (whole request, "reject 1 = cancel all"). User only sees "Disetujui" at final status.
- Model helpers: `Pengajuan::semuaAtasanSetuju()` (=false until every pivot `approved_at` is set) and `atasan()` belongsToMany via `pengajuan_atasan` (FK `atasan_id`); `User::pengajuansDiatasi()` is the inverse belongsToMany. Both use `withPivot('approved_at','rejected_at','created_at','updated_at')`.
- **Rejection semantics**: an atasan's reject writes `rejected_at` to their own pivot row (not `approved_at`) AND sets `pengajuans.status = rejected` with optional `catatan`. Atasan queue (`Atasan\PengajuanController@index`) filters `status = pending` so already-rejected/approved/awaiting requests never appear in anyone's "waiting for your action" list. Per-atasan badge in views: `rejected_at` → "Ditolak", else `approved_at` → "Setuju", else → "Menunggu".
- **Test gotcha**: `load('atasan')` reloads only the relation, NOT the base `status` column. After an HTTP action use `$pengajuan->fresh()` or `refresh()->load('atasan')` before asserting `status` — otherwise the cached `pending` still shows.
- Admin manages `App` → `SubApp` hierarchy (CRUD via `Admin\AppController`, `role:admin`).
- Tables: `apps`, `sub_apps` (belongsTo `apps`), `pengajuans` (user_id FK, no single atasan column), pivot `pengajuan_sub_app`, pivot `pengajuan_atasan` (pengajuan_id + atasan_id, `approved_at` + `rejected_at`).
- Controllers namespaced by role: `App\Http\Controllers\Admin|Atasan|Direktur|User`. Approve/reject share one `store` POST per controller reading `action=approve|reject`.
- **Role middleware** `EnsureRole` aliased as `role` in `bootstrap/app.php` — use `middleware(['auth','role:user'])`. Route prefixes: `/user`, `/atasan`, `/direktur`, `/admin` (each with `dashboard` route name, e.g. `user.dashboard`).
- Login redirect target per role in `AuthController::homeFor()` — keep in sync when adding role routes.
- Migrations: FK ordering matters on MySQL — pivot table migration must have a later timestamp than its parent (`create_pengajuan_sub_app_table` runs after `create_pengajuans_table`; earlier same-second naming failed with MySQL 1824).

## Environment / DB
- **MySQL 8.0.46** on `127.0.0.1:3306` (a MySQL 8 install, NOT XAMPP's MariaDB — detect via 33060 X-protocol port). XAMPP's `mysql.exe` client fails with `caching_sha2_password.dll` missing, so use PHP/mysqli, not the CLI, to run ad-hoc SQL.
- DB `approve`, user `root`, password `1234` (set in `.env`).
- `.env.example` copy + `php artisan key:generate`: the create-project hook can fail the `.env` copy step on Windows — verify `vendor/autoload.php` exists and `artisan key:generate` works before assuming setup is complete.
- Seeder accounts (password `password`): `admin@approve.test` (admin), `direktur@approve.test`, `atasan@approve.test` + `atasan2@approve.test` (two atasan, needed for multi-atasan flows), `user@approve.test`; sample apps: Accounting/HRIS/Digital Signature with sub-apps.

## Stack & views
- Blade views: `layouts/app.blade.php` (role-aware nav + flash), `auth/*`, `apps/*` (admin CRUD), `pengajuan/*` (user), `persetujuan/atasan/*` & `persetujuan/direktur/*`. CSS in `public/css/style.css` (no node build needed); JS in `public/js/pengajuan.js` (kept external per conventions).
- Vanilla Laravel skeleton; Tailwind v4 via Vite plugin (no `tailwind.config.js`, theme via CSS `@theme`).

## Conventions
- Mobile-first: viewport meta with `viewport-fit=cover` + light/dark `theme-color`, `html/body { overflow-x: hidden }`, touch targets ≥44px, input font-size ≥16px (see `public/css/style.css`).
- Do not embed `<style>`/`<script>` in Blade views unless required; keep CSS/JS in separate files.
- Running the HTTP flow manually with curl needs the full `name="_token" value="..."` regex to extract CSRF — a bare `_token` match yields no capture group and causes 419s.
- When re-checking checkbox `old()` values on failed validation, wrap with `(array)` (e.g. `in_array($id, (array) old('ids', []))`) — a scalar field re-submitted triggers `in_array` TypeError otherwise.