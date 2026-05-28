<?php get_header(); ?>
<main id="main">
    <section class="archive-hero">
        <div>
            <p class="eyebrow"><?php esc_html_e('Digital Judo Library', 'digital-judo-cyber'); ?></p>
            <h1><?php esc_html_e('Cybersecurity guides without the panic', 'digital-judo-cyber'); ?></h1>
            <p><?php esc_html_e('Short, practical articles for building safer habits one decision at a time.', 'digital-judo-cyber'); ?></p>
        </div>
        <?php get_search_form(); ?>
    </section>

    <section class="post-section">
        <?php if (have_posts()) : ?>
            <div class="post-grid">
                <?php while (have_posts()) : the_post(); ?>
                    <?php get_template_part('template-parts/post-card'); ?>
                <?php endwhile; ?>
            </div>
            <div class="pagination">
                <?php the_posts_pagination(['mid_size' => 1]); ?>
            </div>
        <?php else : ?>
            <?php get_template_part('template-parts/content-none'); ?>
        <?php endif; ?>
    </section>
</main>
<?php get_footer(); ?>
