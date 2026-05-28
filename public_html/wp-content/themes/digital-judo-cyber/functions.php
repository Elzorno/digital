<?php
if (!defined('ABSPATH')) {
    exit;
}

function djc_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('custom-logo', [
        'height' => 96,
        'width' => 320,
        'flex-height' => true,
        'flex-width' => true,
    ]);

    register_nav_menus([
        'primary' => __('Primary Navigation', 'digital-judo-cyber'),
        'footer' => __('Footer Navigation', 'digital-judo-cyber'),
    ]);
}
add_action('after_setup_theme', 'djc_setup');

function djc_assets() {
    wp_enqueue_style(
        'digital-judo-cyber-style',
        get_template_directory_uri() . '/assets/css/site.css',
        [],
        '1.0.0'
    );
}
add_action('wp_enqueue_scripts', 'djc_assets');

function djc_disable_pagelayer_theme_shell($template) {
    remove_action('get_header', 'pagelayer_get_header');
    remove_action('get_footer', 'pagelayer_get_footer');

    if (isset($GLOBALS['pagelayer'])) {
        $GLOBALS['pagelayer']->template_header = 0;
        $GLOBALS['pagelayer']->template_footer = 0;
        $GLOBALS['pagelayer']->template_post = '';
        $GLOBALS['pagelayer']->template_editor = '';
    }

    return $template;
}
add_filter('template_include', 'djc_disable_pagelayer_theme_shell', 999);
add_filter('template_include', 'djc_disable_pagelayer_theme_shell', 1001);

function djc_opt_out_of_pagelayer_templates() {
    remove_filter('template_include', 'pagelayer_template_include', 1000);

    if (isset($GLOBALS['pagelayer'])) {
        $GLOBALS['pagelayer']->template_header = 0;
        $GLOBALS['pagelayer']->template_footer = 0;
        $GLOBALS['pagelayer']->template_post = '';
        $GLOBALS['pagelayer']->template_editor = '';
    }
}
add_action('template_redirect', 'djc_opt_out_of_pagelayer_templates', 101);

function djc_excerpt_length($length) {
    return 24;
}
add_filter('excerpt_length', 'djc_excerpt_length');

function djc_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'djc_excerpt_more');

function djc_reading_time($post_id = null) {
    $post = get_post($post_id);
    if (!$post) {
        return '';
    }

    $word_count = str_word_count(wp_strip_all_tags($post->post_content));
    $minutes = max(1, (int) ceil($word_count / 220));

    return sprintf(_n('%s min read', '%s min read', $minutes, 'digital-judo-cyber'), number_format_i18n($minutes));
}

function djc_security_image_url() {
    $candidates = [
        '/wp-content/uploads/2025/11/security-protection-anti-virus-software-60504-2.jpeg',
        '/wp-content/uploads/2025/11/pexels-photo-1089438.jpeg',
        '/wp-content/uploads/2025/11/pexels-photo-546819.jpeg',
    ];

    foreach ($candidates as $candidate) {
        $path = ABSPATH . ltrim($candidate, '/');
        if (file_exists($path)) {
            return home_url($candidate);
        }
    }

    return '';
}

function djc_category_link($slug, $label) {
    $term = get_category_by_slug($slug);
    if ($term) {
        return sprintf('<a href="%s">%s</a>', esc_url(get_category_link($term)), esc_html($term->name));
    }

    return sprintf('<span>%s</span>', esc_html($label));
}
