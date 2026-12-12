<?php get_header(); ?>
<main id="primary" class="site-main">
    <section class="ml-not-found">
        <div class="ml-container"><span class="ml-kicker">404 / page not found</span><h1>This ritual has wandered off.</h1><p>The page may have moved, but the collection is close by.</p><div class="ml-button-row"><a class="ml-button ml-button--gold" href="<?php echo esc_url(home_url('/')); ?>">Return home</a><a class="ml-text-link" href="<?php echo esc_url(class_exists('WooCommerce') ? wc_get_page_permalink('shop') : home_url('/shop/')); ?>">Browse the shop</a></div></div>
    </section>
</main>
<?php get_footer(); ?>
