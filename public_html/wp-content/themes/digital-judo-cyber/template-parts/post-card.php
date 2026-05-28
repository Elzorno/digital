<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<article <?php post_class('post-card'); ?>>
    <a class="post-card__media" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
        <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('large'); ?>
        <?php else : ?>
            <span class="post-card__fallback" aria-hidden="true"></span>
        <?php endif; ?>
    </a>
    <div class="post-card__body">
        <div class="post-meta">
            <span><?php echo esc_html(get_the_date('M j, Y')); ?></span>
            <span><?php echo esc_html(djc_reading_time(get_the_ID())); ?></span>
        </div>
        <h2 class="post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <p><?php echo esc_html(get_the_excerpt()); ?></p>
        <a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e('Read guide', 'digital-judo-cyber'); ?></a>
    </div>
</article>
