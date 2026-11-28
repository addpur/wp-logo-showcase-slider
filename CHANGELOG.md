# Changelog

All notable changes to **Logo Showcase Slider** will be documented in this file.

## [1.0.1] - 2026-11-28

### Changed
- **Code Optimization & Cleanup:**
  - Removed all Pro/Premium upgrade menus (`Overview`, `Upgrade To PRO`), Pro license upsell notices, and Pro metabox sections.
  - Removed unused upsell templates (`solution-features/`, `premium.php`, `solutions-features-old.php`, `wpls-post-setting-metabox-pro.php`) and external EssentialPlugin/WP.org links.
  - Replaced the plugin admin menu icon with a custom inline SVG logo icon and updated the Gutenberg block icon to `slides` and block category title to `Logo Showcase Blocks`.
  - Simplified `How It Works` page layout to a clean single-column view.

## [1.0.0] - 2026-11-28

### Added
- Integrated `plugin-update-checker` v5.5 for automatic updates via GitHub Releases (`https://github.com/addpur/wp-logo-showcase-responsive-slider`).
- Added `LICENSE`, `CHANGELOG.md`, `README.md`, and `.gitignore` for standalone repository management.
- Added CSRF nonce verification (`wp_nonce_field` / `wp_verify_nonce`) and capability checks (`current_user_can( 'edit_post' )`) on metabox save.
- Added `rel="noopener noreferrer"` on external logo links opened in a new tab (`target="_blank"`).
- Hardened shortcode attribute sanitization (`absint`, `intval`, `sanitize_key`, `orderby` allowlist, `wp_json_encode`) and fixed output buffer handling when no logos exist.
- Hardened admin tab parameter handling (`$_GET['tab']`) against DOM XSS.
- Guarded `$post->ID` access in script enqueueing for PHP 8+ compatibility.