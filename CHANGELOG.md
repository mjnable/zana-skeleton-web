# Changelog

All Zana packages share one version number and are released together. A release that did
not change this project is not listed.

## 2.43.0 — 2026-12-13

### Added

- A theme switch: the site follows the system setting, and the visitor can choose Light or Dark from the menu
  (System, Light, Dark), kept in the browser. `public/assets/theme.js` applies a saved choice in `<head>`, before
  the stylesheets, so the page never flashes the other theme; `public/assets/theme-switch.js` runs the menu (arrows,
  Escape, a click outside) and keeps other tabs in step. Hidden without JavaScript. `tests/SiteTest.php` checks it.

## 2.42.1 — 2026-12-13

### Added

- `tests/StylesTest.php` follows the UI/UX standard's new Decoration rule: it fails on a one-sided border wider than
  1px, an inset shadow that draws a stripe, gradient text, and a gradient outside brand artwork (`.art`). It also
  checks the `admin.css` that `make:crud` adds.

## 2.42.0 — 2026-12-13

### Added

- The Zana UI/UX standard (FE-88): `AGENTS.md` has a User interface section linking the standard of the installed
  version, and `tests/AgentsFileTest.php` checks it. `public/assets/tokens.css` holds the design tokens (colour roles
  in light and dark, WCAG 2.2 AA; type, spacing, radii, motion); the layout loads it before `site.css`, which now
  takes every value from it. `tests/StylesTest.php` keeps raw colours and other sites out of the stylesheets.

## 2.22.0 — 2026-11-14

### Added

- `AGENTS.md` for Zana 2.22: `tests/SecurityTest.php` attacks every route.
- Requires the Zana packages at ^2.22.
- `tests/SecurityTest.php` attacks every route in memory with `assertRoutesWithstandAttacks()` (mj-zana/testing 2.22,
  FE-68): a new route is attacked as soon as it exists, and CI fails when one does not withstand it.

## 2.21.0 — 2026-11-14

### Changed

- `AGENTS.md` for Zana 2.21: every route says who may reach it.
- Requires the Zana packages at ^2.21.
- `security.strict` is on (FE-68): the security rules of `check` are errors, so a route that does not say who may
  reach it fails `check`, CI and `release:build`. The pages, and the token endpoint of the API, say why they are
  public with `#[PublicRoute]`.
- CI runs `composer audit`, and fails on a known vulnerability in a dependency.

## 2.20.0 — 2026-11-14

### Changed

- `AGENTS.md` for Zana 2.20: users' URLs through `safe_url()`, forms through `only()`, and request input
  in queries through the allow-list methods.
- Requires the Zana packages at ^2.20.
- `composer serve` keeps running past Composer's 300-second limit, and listens on `127.0.0.1:8080`, which answers on IPv4
  everywhere and leaves 8000 to the API skeleton, so the two run side by side (FE-71). `app.url` follows.
- The container cache line says that it is used in production only (FE-70).
- The CI workflow says how to run `check` on a migrated database once `mj-zana/database` is installed (FE-69).

## 2.19.2 — 2026-11-07

### Security

- `AGENTS.md` for Zana 2.19.2: templates do not escape objects, a URL from users needs its scheme checked, and
  uploads go through `UploadedFileStore`.

## 2.19.0 — 2026-11-07

### Changed

- `AGENTS.md` for Zana 2.19.
- Requires the Zana packages at ^2.19.

## 2.18.0 — 2026-11-07

### Changed

- `AGENTS.md` for Zana 2.18.
- Requires the Zana packages at ^2.18.

## 2.17.0 — 2026-11-06

### Changed

- `AGENTS.md` for Zana 2.17.
- Requires the Zana packages at ^2.17.

## 2.16.0 — 2026-11-06

### Changed

- `AGENTS.md` for Zana 2.16.
- Requires the Zana packages at ^2.16.

## 2.15.0 — 2026-11-06

### Changed

- `AGENTS.md` for Zana 2.15.
- Requires the Zana packages at ^2.15.

## 2.14.0 — 2026-11-05

### Changed

- `AGENTS.md` for Zana 2.14.
- Requires the Zana packages at ^2.14.

## 2.13.0 — 2026-11-05

### Changed

- `AGENTS.md` for Zana 2.13.
- Requires the Zana packages at ^2.13.

## 2.12.0 — 2026-11-04

### Changed

- `AGENTS.md` for Zana 2.12.
- Requires the Zana packages at ^2.12.

## 2.11.0 — 2026-11-01

### Changed

- `AGENTS.md` for Zana 2.11, which names `make:plan`.
- Requires the Zana packages at ^2.11.

## 2.10.0 — 2026-11-01

### Changed

- `AGENTS.md` for Zana 2.10.
- Requires the Zana packages at ^2.10.

## 2.9.0 — 2026-11-01

### Changed

- The CI workflow runs `check` after the tests.
- `AGENTS.md` for Zana 2.9.
- Requires the Zana packages at ^2.9.

## 2.8.0 — 2026-11-01

### Added

- `composer test` also runs the tests in `modules/*/Tests`, where the maker writes them.
- `config/testing/security.php`: a secret for the `testing` environment, so that tests, generated
  module tests included, run without `.env` (in CI, for example).

### Changed

- `AGENTS.md` for Zana 2.8, which names the use-case generators (FE-47, FE-49).
- Requires the Zana packages at ^2.8.

## 2.7.0 — 2026-10-31

### Added

- `AGENTS.md`, the rules and workflow for AI coding agents, written by `make:agents` for this Zana
  version, with `CLAUDE.md` and `.github/copilot-instructions.md` pointing to it, and
  `tests/AgentsFileTest.php`, which fails when `AGENTS.md` names another Zana version (FE-44).
- `mj-zana/maker` and `mj-zana/testing` in `require-dev`; the `make:` commands are registered when
  the maker is installed, and `check` applies the architecture rules to `modules/`.

### Changed

- `bin/console` uses `ConsoleKernel::runBuilder()`, so `php bin/console check` reports a container
  that does not build.
- Requires the Zana packages at ^2.7.

## 2.6.0 — 2026-10-31

### Changed

- Installs `mj-zana/logging` and writes warnings and errors to `var/log/app.log`, rotated at 10 MB with
  5 old files kept (`config/logging.php`, FE-43).
- Requires the Zana packages at ^2.6.
## 2.5.0 — 2026-10-27

### Changed

- `release:build` comes from `mj-zana/console` (ADR-021), which fixes it on Windows (FE-41). The
  skeleton's own `src/Release/` and `ReleaseBuildCommand` are removed. Projects created from 2.3 or
  2.4 should delete them and their registration in `Bootstrap`.
- Requires `mj-zana/console` ^2.5.

## 2.4.0 — 2026-10-26

### Changed

- Uses the configuration cache in production (`var/cache/config.php`).

## 2.3.0 — 2026-10-26

First release (FE-17). A website in two languages with page metadata, versioned assets, a language
switcher, security headers and translated error pages; `.htaccess` files for hosting with a fixed
document root; a front controller for the split layout of shared hosting; and `release:build`, which
writes the upload archives from a commit.
