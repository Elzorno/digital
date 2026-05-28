<?php
/**
 * Sanitized WordPress inventory for agent work.
 *
 * This script reads WordPress and database metadata without printing secrets
 * from wp-config.php.
 */

$root = dirname(__DIR__, 2);
$wpLoad = $root . '/public_html/wp-load.php';

if (!file_exists($wpLoad)) {
    fwrite(STDERR, "Could not find public_html/wp-load.php\n");
    exit(1);
}

define('SHORTINIT', true);
require $wpLoad;

global $wpdb;

function option_value($name) {
    global $wpdb;

    return $wpdb->get_var(
        $wpdb->prepare(
            "SELECT option_value FROM {$wpdb->options} WHERE option_name = %s",
            $name
        )
    );
}

function header_value($file, $field) {
    if (!is_readable($file)) {
        return '';
    }

    $handle = fopen($file, 'r');
    if (!$handle) {
        return '';
    }

    $value = '';
    $pattern = '/^[\s\*]*' . preg_quote($field, '/') . ':\s*(.+?)\s*$/i';
    $lines = 0;

    while (($line = fgets($handle)) !== false && $lines < 80) {
        if (preg_match($pattern, $line, $matches)) {
            $value = trim($matches[1]);
            break;
        }
        $lines++;
    }

    fclose($handle);
    return $value;
}

require $root . '/public_html/wp-includes/version.php';

$activePluginsRaw = option_value('active_plugins');
$activePlugins = @unserialize($activePluginsRaw);
if (!is_array($activePlugins)) {
    $activePlugins = [];
}

$themes = [];
foreach (glob($root . '/public_html/wp-content/themes/*/style.css') as $styleFile) {
    $slug = basename(dirname($styleFile));
    $themes[$slug] = [
        'name' => header_value($styleFile, 'Theme Name'),
        'version' => header_value($styleFile, 'Version'),
    ];
}

$plugins = [];
foreach (glob($root . '/public_html/wp-content/plugins/*/*.php') as $pluginFile) {
    $name = header_value($pluginFile, 'Plugin Name');
    if ($name === '') {
        continue;
    }

    $relative = substr($pluginFile, strlen($root . '/public_html/wp-content/plugins/'));
    $plugins[$relative] = [
        'name' => $name,
        'version' => header_value($pluginFile, 'Version'),
        'active' => in_array($relative, $activePlugins, true),
    ];
}

foreach (glob($root . '/public_html/wp-content/plugins/*.php') as $pluginFile) {
    $name = header_value($pluginFile, 'Plugin Name');
    if ($name === '') {
        continue;
    }

    $relative = basename($pluginFile);
    $plugins[$relative] = [
        'name' => $name,
        'version' => header_value($pluginFile, 'Version'),
        'active' => in_array($relative, $activePlugins, true),
    ];
}

ksort($themes);
ksort($plugins);

$inventory = [
    'generated_at' => gmdate('c'),
    'site' => [
        'url' => option_value('siteurl'),
        'home' => option_value('home'),
        'name' => option_value('blogname'),
        'wp_version' => $wp_version,
        'php_version' => PHP_VERSION,
        'table_prefix' => $wpdb->prefix,
    ],
    'database' => [
        'tables' => count($wpdb->get_col("SHOW TABLES LIKE '{$wpdb->prefix}%'")),
        'posts' => (int) $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->posts}"),
        'published_pages' => (int) $wpdb->get_var(
            $wpdb->prepare(
                "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = %s AND post_status = %s",
                'page',
                'publish'
            )
        ),
        'users' => (int) $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->users}"),
    ],
    'theme' => [
        'template' => option_value('template'),
        'stylesheet' => option_value('stylesheet'),
    ],
    'themes' => $themes,
    'plugins' => $plugins,
];

echo json_encode($inventory, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL;
