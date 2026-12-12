<?php get_header(); ?>
<main id="primary" class="site-main">
    <header class="ml-page-hero"><div class="ml-container ml-page-hero__content"><span class="ml-kicker">Secure checkout</span><h1>Complete your order</h1><p>Review your details and choose delivery. No order is placed until you confirm.</p></div></header>
    <section class="ml-commerce-shell"><?php
        while (have_posts()) : the_post();
            if (trim(get_the_content())) {
                the_content();
            } else {
                echo do_shortcode('[woocommerce_checkout]');
            }
        endwhile;
        ?></section>
</main>
<?php get_footer(); ?>
