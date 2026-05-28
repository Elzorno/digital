# Digital Judo WordPress Agent Guide

## Site
- Web root: `public_html`
- Site URL: `https://digitaljudo.org`
- WordPress core baseline: `7.0`
- Active theme baseline: `popularfx`
- Database table prefix: `wpdx_`

## Ground Rules
- Treat this as a live WordPress site.
- Do not print, copy, commit, or summarize secrets from `public_html/wp-config.php`.
- Do not edit WordPress core files in `public_html/wp-admin` or `public_html/wp-includes`.
- Prefer child themes, custom plugins, or narrowly scoped theme/plugin edits over direct core changes.
- Keep generated reports and operational notes under `_agent/`.
- Before behavioral changes, capture a fresh baseline with `_agent/scripts/site-inventory.php`.
- Before risky changes, create a file/database backup through the hosting backup tool or Backuply.

## Useful Commands
- Sanitized inventory: `php _agent/scripts/site-inventory.php`
- Local WP-CLI wrapper: `tools/wp <command>`
- Direct local WP-CLI: `php tools/wp-cli.phar --allow-root --path=public_html <command>`
- Active plugin/theme checks should use WordPress APIs or direct database reads, not ad hoc edits.

## Known Environment Notes
- PHP CLI reports an ionCube loader API mismatch before output. This is a server configuration warning, not caused by the repository files.
- WP-CLI was not available globally at baseline; a local `tools/wp-cli.phar` may be used for agent operations.
