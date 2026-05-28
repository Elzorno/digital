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
- Active custom theme: `public_html/wp-content/themes/digital-judo-cyber`
- SpeedyCache WP-CLI purge errored during the 2026-05-28 theme work, so generated cache files under `public_html/wp-content/cache/speedycache` were cleared directly.
- Active plugin/theme checks should use WordPress APIs or direct database reads, not ad hoc edits.

## Known Environment Notes
- PHP CLI ionCube was repaired on 2026-05-28 by installing the official loader bundle and pointing `/usr/local/php/php.d/ioncube.ini` at `/usr/local/ioncube/ioncube_loader_lin_8.3.so`.
- The CWP PHP 8.3 ionCube module script currently points at the PHP 8.2 loader, so rerunning that CWP script may reintroduce the mismatch.
- The PHP 8.3 Snuffleupagus warning was repaired on 2026-05-28 by disabling the incompatible `extension=snuffleupagus.so` line in `/opt/alt/php-fpm83/usr/php/php.d/snuffleupagus.ini`.
- Re-enable Snuffleupagus only after installing a module compiled for PHP API `20230831`.
- WP-CLI was not available globally at baseline; a local `tools/wp-cli.phar` may be used for agent operations.
