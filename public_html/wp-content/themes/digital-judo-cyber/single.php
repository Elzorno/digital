<?php get_header(); ?>
<main id="main">
    <?php while (have_posts()) : the_post(); ?>
        <article <?php post_class('article'); ?>>
            <header class="article-header">
                <div class="article-header__content">
                    <div class="post-meta">
                        <span><?php echo esc_html(get_the_date('M j, Y')); ?></span>
                        <span><?php echo esc_html(djc_reading_time(get_the_ID())); ?></span>
                    </div>
                    <h1><?php the_title(); ?></h1>
                    <?php if (has_excerpt()) : ?>
                        <p><?php echo esc_html(get_the_excerpt()); ?></p>
                    <?php endif; ?>
                </div>
                <?php if (has_post_thumbnail()) : ?>
                    <figure class="article-header__image">
                        <?php the_post_thumbnail('large'); ?>
                    </figure>
                <?php endif; ?>
            </header>

            <div class="article-layout">
                <aside class="article-aside" aria-label="<?php esc_attr_e('Article context', 'digital-judo-cyber'); ?>">
                    <div class="aside-block">
                        <strong><?php esc_html_e('Focus', 'digital-judo-cyber'); ?></strong>
                        <?php the_category(' '); ?>
                    </div>
                    <div class="aside-block">
                        <strong><?php esc_html_e('Good next step', 'digital-judo-cyber'); ?></strong>
                        <span><?php esc_html_e('Pick one habit from this guide and apply it today.', 'digital-judo-cyber'); ?></span>
                    </div>
                </aside>

                <div class="article-content">
                    <?php the_content(); ?>
                    <?php
                    wp_link_pages([
                        'before' => '<div class="page-links">',
                        'after' => '</div>',
                    ]);
                    ?>
                </div>
            </div>
        </article>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
