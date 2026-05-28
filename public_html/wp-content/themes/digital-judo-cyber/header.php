<?php
if (!defined('ABSPATH')) {
    exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e('Skip to content', 'digital-judo-cyber'); ?></a>
<header class="site-header">
    <div class="site-header__inner">
        <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php bloginfo('name'); ?>">
            <span class="brand__mark" aria-hidden="true">DJ</span>
            <span class="brand__text">
                <strong><?php bloginfo('name'); ?></strong>
                <span><?php bloginfo('description'); ?></span>
            </span>
        </a>

        <nav class="primary-nav" aria-label="<?php esc_attr_e('Primary navigation', 'digital-judo-cyber'); ?>">
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'container' => false,
                'menu_class' => 'primary-nav__menu',
                'fallback_cb' => 'djc_fallback_menu',
                'depth' => 1,
            ]);
            ?>
        </nav>
    </div>
</header>
<?php
function djc_fallback_menu() {
    echo '<ul class="primary-nav__menu">';
    echo '<li><a href="' . esc_url(home_url('/')) . '">Home</a></li>';
    echo '<li><a href="' . esc_url(home_url('/blog/')) . '">Blog</a></li>';
    echo '<li><a href="' . esc_url(home_url('/about/')) . '">About</a></li>';
    echo '<li><a href="' . esc_url(home_url('/contact/')) . '">Contact</a></li>';
    echo '</ul>';
}
?>
