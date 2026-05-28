<?php
get_header();
$hero_image = djc_security_image_url();
$featured = new WP_Query([
    'posts_per_page' => 1,
    'post_status' => 'publish',
    'ignore_sticky_posts' => true,
]);
$recent = new WP_Query([
    'posts_per_page' => 6,
    'post_status' => 'publish',
    'ignore_sticky_posts' => true,
    'offset' => $featured->have_posts() ? 1 : 0,
]);
?>
<main id="main">
    <section class="hero">
        <div class="hero__inner">
            <div class="hero__content">
                <p class="eyebrow"><?php esc_html_e('Beginner-friendly cybersecurity', 'digital-judo-cyber'); ?></p>
                <h1><?php esc_html_e('Digital Judo', 'digital-judo-cyber'); ?></h1>
                <p class="hero__lead"><?php esc_html_e('Clear, practical security habits for families, freelancers, and small teams who want safer digital lives without drowning in jargon.', 'digital-judo-cyber'); ?></p>
                <div class="hero__actions">
                    <a class="button button--primary" href="<?php echo esc_url(home_url('/blog/')); ?>"><?php esc_html_e('Start learning', 'digital-judo-cyber'); ?></a>
                    <a class="button button--secondary" href="#guides"><?php esc_html_e('Browse topics', 'digital-judo-cyber'); ?></a>
                </div>
            </div>
            <div class="hero__visual">
                <?php if ($hero_image) : ?>
                    <img src="<?php echo esc_url($hero_image); ?>" alt="<?php esc_attr_e('A laptop displaying cybersecurity protection visuals', 'digital-judo-cyber'); ?>">
                <?php endif; ?>
                <div class="signal-panel" aria-label="<?php esc_attr_e('Security learning topics', 'digital-judo-cyber'); ?>">
                    <span><?php esc_html_e('Passwords', 'digital-judo-cyber'); ?></span>
                    <span><?php esc_html_e('Phishing', 'digital-judo-cyber'); ?></span>
                    <span><?php esc_html_e('Backups', 'digital-judo-cyber'); ?></span>
                    <span><?php esc_html_e('Privacy', 'digital-judo-cyber'); ?></span>
                </div>
            </div>
        </div>
    </section>

    <section class="topic-strip" id="guides" aria-label="<?php esc_attr_e('Cybersecurity topic hubs', 'digital-judo-cyber'); ?>">
        <div class="topic-strip__inner">
            <?php echo djc_category_link('passwords', 'Passwords'); ?>
            <?php echo djc_category_link('phishing', 'Phishing'); ?>
            <?php echo djc_category_link('home-network', 'Home Network'); ?>
            <?php echo djc_category_link('privacy', 'Privacy'); ?>
            <?php echo djc_category_link('small-business', 'Small Business'); ?>
        </div>
    </section>

    <?php if ($featured->have_posts()) : ?>
        <section class="featured-section">
            <div class="section-heading">
                <p class="eyebrow"><?php esc_html_e('Featured guide', 'digital-judo-cyber'); ?></p>
                <h2><?php esc_html_e('Start with one useful habit', 'digital-judo-cyber'); ?></h2>
            </div>
            <?php while ($featured->have_posts()) : $featured->the_post(); ?>
                <article <?php post_class('featured-post'); ?>>
                    <div class="featured-post__content">
                        <div class="post-meta">
                            <span><?php echo esc_html(get_the_date('M j, Y')); ?></span>
                            <span><?php echo esc_html(djc_reading_time(get_the_ID())); ?></span>
                        </div>
                        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <p><?php echo esc_html(get_the_excerpt()); ?></p>
                        <a class="button button--primary" href="<?php the_permalink(); ?>"><?php esc_html_e('Read the guide', 'digital-judo-cyber'); ?></a>
                    </div>
                    <a class="featured-post__media" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('large'); ?>
                        <?php elseif ($hero_image) : ?>
                            <img src="<?php echo esc_url($hero_image); ?>" alt="">
                        <?php endif; ?>
                    </a>
                </article>
            <?php endwhile; wp_reset_postdata(); ?>
        </section>
    <?php endif; ?>

    <section class="learning-path">
        <div class="section-heading">
            <p class="eyebrow"><?php esc_html_e('Learning path', 'digital-judo-cyber'); ?></p>
            <h2><?php esc_html_e('A calmer way into cybersecurity', 'digital-judo-cyber'); ?></h2>
        </div>
        <div class="path-grid">
            <div class="path-step"><span>01</span><h3><?php esc_html_e('Lock down accounts', 'digital-judo-cyber'); ?></h3><p><?php esc_html_e('Passwords, MFA, recovery codes, and safer sign-in routines.', 'digital-judo-cyber'); ?></p></div>
            <div class="path-step"><span>02</span><h3><?php esc_html_e('Spot common scams', 'digital-judo-cyber'); ?></h3><p><?php esc_html_e('Email, text, invoice, and tech-support tricks explained plainly.', 'digital-judo-cyber'); ?></p></div>
            <div class="path-step"><span>03</span><h3><?php esc_html_e('Protect devices', 'digital-judo-cyber'); ?></h3><p><?php esc_html_e('Updates, backups, browser hygiene, and network basics.', 'digital-judo-cyber'); ?></p></div>
        </div>
    </section>

    <?php if ($recent->have_posts()) : ?>
        <section class="post-section">
            <div class="section-heading section-heading--row">
                <div>
                    <p class="eyebrow"><?php esc_html_e('Latest', 'digital-judo-cyber'); ?></p>
                    <h2><?php esc_html_e('Recent security notes', 'digital-judo-cyber'); ?></h2>
                </div>
                <a class="text-link" href="<?php echo esc_url(home_url('/blog/')); ?>"><?php esc_html_e('View all', 'digital-judo-cyber'); ?></a>
            </div>
            <div class="post-grid">
                <?php while ($recent->have_posts()) : $recent->the_post(); ?>
                    <?php get_template_part('template-parts/post-card'); ?>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
        </section>
    <?php endif; ?>
</main>
<?php get_footer(); ?>
