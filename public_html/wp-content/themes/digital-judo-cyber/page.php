<?php get_header(); ?>
<main id="main">
    <?php while (have_posts()) : the_post(); ?>
        <article <?php post_class('page-shell'); ?>>
            <header class="page-header">
                <p class="eyebrow"><?php bloginfo('name'); ?></p>
                <h1><?php the_title(); ?></h1>
            </header>
            <div class="article-content">
                <?php the_content(); ?>
            </div>
        </article>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
