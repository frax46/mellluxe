<?php
defined('ABSPATH') || exit;
get_header();
?>
<main id="primary" class="site-main ml-shop-page">
    <header class="ml-page-hero ml-page-hero--image">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/generated/mellluxe-2026/mellluxe-hero-branded.webp'); ?>" alt="">
        <div class="ml-container ml-page-hero__content">
            <span class="ml-kicker"><?php echo is_product_category() ? esc_html__('Collection', 'mellluxe') : esc_html__('Mell Luxe shop', 'mellluxe'); ?></span>
            <h1><?php woocommerce_page_title(); ?></h1>
            <?php if (is_product_category() && term_description()) : ?><div class="ml-shop-description"><?php echo wp_kses_post(term_description()); ?></div><?php else : ?><p>Small-batch creams, oils, mineral rituals and gift-ready botanical care.</p><?php endif; ?>
        </div>
    </header>
    <section class="ml-commerce-shell">
        <?php
        if (is_shop() && !is_search()) {
            woocommerce_product_archive_description();
        }
        ?>
        <nav aria-label="Filter by collection" class="mx-categories">
            <?php foreach (mellluxe_shop_navigation_items() as $entry) : ?>
                <a href="<?php echo esc_url($entry['url']); ?>" <?php if (is_product_category($entry['slug']) || (is_shop() && $entry['slug'] === 'all-products')) echo 'aria-current="page"'; ?>><?php echo esc_html($entry['label']); ?></a>
            <?php endforeach; ?>
        </nav>
        <?php
        if (woocommerce_product_loop()) {
            do_action('woocommerce_before_shop_loop');
            woocommerce_product_loop_start();
            if (wc_get_loop_prop('total')) {
                while (have_posts()) {
                    the_post();
                    do_action('woocommerce_shop_loop');
                    wc_get_template_part('content', 'product');
                }
            }
            woocommerce_product_loop_end();
            do_action('woocommerce_after_shop_loop');
        } else {
            do_action('woocommerce_no_products_found');
        }
        ?>
    </section>
</main>
<?php get_footer(); ?>
