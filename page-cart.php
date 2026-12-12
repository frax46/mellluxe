<?php get_header(); ?>
<main id="primary" class="site-main">
    <header class="ml-page-hero"><div class="ml-container ml-page-hero__content"><span class="ml-kicker">Your edit</span><h1>Shopping bag</h1></div></header>
    <section class="ml-commerce-shell"><?php
        while (have_posts()) : the_post();
            if (trim(get_the_content())) {
                the_content();
            } else {
                echo do_shortcode('[woocommerce_cart]');
            }
        endwhile;
        ?></section>
</main>
<?php get_footer(); ?>
