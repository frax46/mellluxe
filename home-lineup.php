<?php
defined('ABSPATH') || exit;
$media = get_template_directory_uri() . '/images/field/';
$cards = $enquiries = array();
foreach (mellluxe_lineup() as list($name, $photo, $store_slug, $default_slug)) {
    $slug = get_theme_mod('ml_range_' . $photo, $default_slug);
    $url = '';
    // Prefer this site's WooCommerce entry, including custom product permalinks.
    $entry = $slug ? get_page_by_path($slug, OBJECT, 'product') : null;
    if (!$entry && $slug === $default_slug && $store_slug && $store_slug !== $slug) {
        $entry = get_page_by_path($store_slug, OBJECT, 'product');
    }
    if ($entry && 'publish' === $entry->post_status && function_exists('wc_get_product')) {
        $item = wc_get_product($entry->ID);
        if ($item && $item->is_visible()) {
            $url = $item->get_permalink();
        }
    } elseif (!$entry && $store_slug && $slug === $default_slug && 'radi-web.local' === wp_parse_url(home_url(), PHP_URL_HOST)) {
        // Local has a partial catalogue. Only link to verified public listings.
        $url = 'https://mellluxe.com/product/' . $store_slug . '/';
    }
    if ($url) {
        $cards[] = compact('name', 'photo', 'url');
    } else {
        $enquiries[] = $name;
    }
}
?>
<section class="garden-shelf" id="product-range" aria-label="Explore the Mell Luxe range">
    <?php if ($cards) : ?>
    <div class="shelf-controls">
        <h3><?php esc_html_e('Shop the range', 'mellluxe'); ?></h3>
        <span class="shelf-count" aria-live="polite"></span>
        <?php if (count($cards) > 1) : ?>
        <button type="button" aria-label="Previous product" aria-controls="range-list"><i data-lucide="arrow-left"></i></button>
        <button type="button" aria-label="Next product" aria-controls="range-list"><i data-lucide="arrow-right"></i></button>
        <?php endif; ?>
    </div>
    <div class="range" id="range-list">
        <?php foreach ($cards as $card) : ?>
            <a class="range-item" href="<?php echo esc_url($card['url']); ?>">
                <span class="range-stage">
                    <img src="<?php echo esc_url($media . $card['photo'] . '.webp'); ?>" width="502" height="502" alt="" loading="lazy">
                </span>
                <span class="range-link">
                    <span><?php echo esc_html($card['name']); ?></span>
                    <i data-lucide="arrow-up-right" aria-hidden="true"></i>
                </span>
            </a>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php foreach ($enquiries as $name) : ?>
        <a class="range-enquiry" href="#enquiries" data-product="<?php echo esc_attr($name); ?>"><?php printf(esc_html__('Ask about %s', 'mellluxe'), esc_html($name)); ?></a>
    <?php endforeach; ?>
</section>
