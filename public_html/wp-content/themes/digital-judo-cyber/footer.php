<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<footer class="site-footer">
    <div class="site-footer__inner">
        <div>
            <a class="brand brand--footer" href="<?php echo esc_url(home_url('/')); ?>">
                <span class="brand__mark" aria-hidden="true">DJ</span>
                <span class="brand__text">
                    <strong><?php bloginfo('name'); ?></strong>
                    <span><?php esc_html_e('Practical security for everyday teams.', 'digital-judo-cyber'); ?></span>
                </span>
            </a>
        </div>
        <nav class="footer-nav" aria-label="<?php esc_attr_e('Footer navigation', 'digital-judo-cyber'); ?>">
            <?php
            wp_nav_menu([
                'theme_location' => 'footer',
                'container' => false,
                'menu_class' => 'footer-nav__menu',
                'fallback_cb' => false,
                'depth' => 1,
            ]);
            ?>
        </nav>
        <p class="site-footer__small">&copy; <?php echo esc_html(gmdate('Y')); ?> <?php bloginfo('name'); ?>.</p>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
