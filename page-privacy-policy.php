<?php
/**
 * Template Name: Privacy Policy
 * 
 * This is a custom template for the Privacy Policy page
 * that users can access from the cookie consent banner.
 */

get_header(); ?>

<main id="primary" class="site-main ml-policy-page">
    <header class="ml-page-hero">
        <div class="ml-container ml-page-hero__content">
            <span class="ml-kicker">Customer care</span>
            <h1><?php the_title(); ?></h1>
            <p>Last updated <?php echo esc_html(get_the_modified_date('F j, Y')); ?></p>
        </div>
    </header>
    <article class="ml-content-shell ml-policy-content">
        <?php while (have_posts()) : the_post(); the_content(); endwhile; ?>
    </article>
</main>
<?php get_footer(); ?>
