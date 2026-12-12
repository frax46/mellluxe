<?php
defined('ABSPATH') || exit;
get_header();
?>
<main id="primary" class="site-main">
    <section class="ml-commerce-shell ml-single-product-shell">
        <?php woocommerce_breadcrumb(); ?>
        <?php while (have_posts()) : the_post(); ?>
            <?php wc_get_template_part('content', 'single-product'); ?>
        <?php endwhile; ?>
    </section>
</main>
<?php get_footer(); ?>
