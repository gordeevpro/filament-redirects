# Changelog

All notable changes to `gordeevpro/filament-redirects` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added

- Added `CHANGELOG.md` and `.github/release.yml` changelog categories.

### Changed

- Updated `actions/checkout` to `v7.0.1` via Dependabot and switched `release.yml` to read notes from `CHANGELOG.md`.

## [1.0.2] - 2026-12-23

### Fixed

- Localized redirect form path placeholders (`from_path` and `to_path`) for English, Russian, and Simplified Chinese.

## [1.0.1] - 2026-12-23

### Changed

- Updated repository cover image, support links in `README.md` / `README.ru.md`, and bumped `actions/checkout` to `v7.0.1`.

## [1.0.0] - 2026-12-18

### Added

- Initial standalone Filament 5 HTTP 301/302/410 redirect manager (`gordeevpro/filament-redirects`).
- Bilingual documentation (`README.md`, `README.ru.md`), cover image, Apache-2.0 license, and Boosty funding metadata.

[Unreleased]: https://github.com/gordeevpro/filament-redirects/compare/v1.0.2...HEAD
[1.0.2]: https://github.com/gordeevpro/filament-redirects/compare/v1.0.1...v1.0.2
[1.0.1]: https://github.com/gordeevpro/filament-redirects/compare/v1.0.0...v1.0.1
[1.0.0]: https://github.com/gordeevpro/filament-redirects/releases/tag/v1.0.0
