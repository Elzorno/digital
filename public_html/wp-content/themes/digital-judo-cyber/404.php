<?php get_header(); ?>
<main id="main">
    <section class="archive-hero">
        <div>
            <p class="eyebrow"><?php esc_html_e('404', 'digital-judo-cyber'); ?></p>
            <h1><?php esc_html_e('That page slipped past the perimeter', 'digital-judo-cyber'); ?></h1>
            <p><?php esc_html_e('The link may have moved. Search the guide library or return home.', 'digital-judo-cyber'); ?></p>
        </div>
        <?php get_search_form(); ?>
    </section>
</main>
<?php get_footer(); ?>
