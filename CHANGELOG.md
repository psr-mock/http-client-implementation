# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.2.0] - 2026-12-22

### Changed

-   The minimum PHP version is 8.5 and the oldest supported `psr/http-message` release is 2.0. Composer keeps projects on older PHP versions on 1.1.
-   The package requires [psr-components/http-client](https://github.com/psr-components/http-client), so its `Testing\FakeClient` is available for migration.
-   A response added for a URL also matches requests whose URI spells that URL in normalised form, such as percent-encoded brackets in the query or a default port left out, as psr-mock/http-message-implementation 1.2 and other PSR-7 libraries produce. An exact match still wins.

### Deprecated

-   `Client` is deprecated in favour of `PsrComponents\Http\Client\Testing\FakeClient`. Its behaviour is unchanged: it still accepts requests that stub only `getMethod()` and `getUri()`, which `FakeClient` rejects because it validates every request.

## [1.1.0] - 2026-12-12

### Added

-   Support for `psr/http-message` 2.

### Changed

-   The minimum PHP version is 8.2.

## [1.0.0] - 2023-27-03

### Added

-   First release.
