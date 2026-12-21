# Change Log
All notable changes to this project will be documented in this file.
This project adheres to [Semantic Versioning](http://semver.org/).

## Unreleased
### Changed
- The proposed 0.2.0 release requires PHP 8.0 or later. Keep 0.1.x on PHP 7.4.
- Read 0.1.x records and write modern PHP objects. [Coordinate upgrades](README.md#upgrading-stored-identifiers) before writing shared data. Keep JSON, direct payloads and Ramsey UUID 3.x.
- Require PHPUnit 9.6.33 or later in the 9.6 series for development.

### Fixed
- Reject non-string, non-stringable UUID inputs with `false`. Keep stringable identifiers valid.
- Preserve shared object references when subclasses store objects or arrays and inherit both payload hooks.

## [0.1.2] - 2017-07-05
### Added
- Usage instructions.

### Changed
- Declare strict types in every file.
- Imported namespace constants into `UUID` class.

## [0.1.1] - 2017-07-05
### Changed
- Adapt PHPUnit config namespace.

## [0.1.0] - 2017-07-04
### Added
- Initial release to GitHub.

[0.1.2]: https://github.com/brightnucleus/keys/compare/v0.1.1...v0.1.2
[0.1.1]: https://github.com/brightnucleus/keys/compare/v0.1.0...v0.1.1
[0.1.0]: https://github.com/brightnucleus/keys/compare/v0.0.0...v0.1.0
