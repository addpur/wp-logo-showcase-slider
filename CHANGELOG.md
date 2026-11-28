# Changelog

All notable changes to **Logo Showcase Slider** will be documented in this file.

## [1.0.0] - 2026-11-28

### Added
- Integrated `plugin-update-checker` v5.5 for automatic updates via GitHub Releases (`https://github.com/addpur/wp-logo-showcase-responsive-slider`).
- Added `LICENSE`, `CHANGELOG.md`, `README.md`, and `.gitignore` for standalone repository management.
- Added CSRF nonce verification (`wp_nonce_field` / `wp_verify_nonce`) and capability checks (`current_user_can( 'edit_post' )`) on metabox save.
- Added `rel="noopener noreferrer"` on external logo links opened in a new tab (`target="_blank"`).

### Changed
- Renamed plugin to **Logo Showcase Slider** and reset version to `1.0.0`.
- Configured `Update URI` to point to the custom GitHub repository instead of WordPress.org.
- Hardened shortcode attribute sanitization (`absint`, `intval`, `sanitize_key`, `orderby` allowlist, `wp_json_encode`) and fixed output buffer handling when no logos exist.
- Hardened admin tab parameter handling (`$_GET['tab']`) against DOM XSS.
- Guarded `$post->ID` access in script enqueueing for PHP 8+ compatibility.

### Removed
- Completely removed `wpos-analytics` telemetry module and all external phone-home references.
- Removed temporary WordPress.org incident notice code.
