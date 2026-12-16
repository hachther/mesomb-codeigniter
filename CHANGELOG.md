# Changelog

## 1.0.0 - 2026-12-16

### Added

- Add a discoverable MeSomb service for CodeIgniter 4.5+ and a manual library adapter for CodeIgniter 3.
- Expose the official payment and checkout operations, including async deposits, idempotency keys, and transaction lookups.

### Changed

- Require PHP 8.2 or newer and MeSomb PHP SDK 3.2.1 or newer within the 3.x series. The SDK handles API signing, including batch lookups and bodyless DELETE requests.
- Replace the old sample controller and bootstrap with documented integration examples. Account credentials use MeSomb's application, access, and secret keys.
