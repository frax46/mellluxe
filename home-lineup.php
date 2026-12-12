<?php
defined('ABSPATH') || exit;
$media = get_template_directory_uri() . '/images/field/';
$range = mellluxe_lineup();
?>
<section class="garden-shelf">
<div class="shelf-controls">
    <span class="shelf-count" aria-live="polite">01 / 06</span>
    <button type="button" aria-label="Previous product"><i data-lucide="arrow-left"></i></button>
    <button type="button" aria-label="Next product"><i data-lucide="arrow-right"></i></button>
</div>
<div class="range" role="group" aria-label="Explore the Mell Luxe range">
    <?php foreach ($range as $index => list($name, $photo, $detail, $slug)) :
        $slug = get_theme_mod('ml_range_' . $photo, $slug);
        $entry = $slug ? get_page_by_path($slug, OBJECT, 'product') : null;
        $item = $entry && 'publish' === $entry->post_status && function_exists('wc_get_product') ? wc_get_product($entry->ID) : false;
        $listed = $item && $item->is_visible();
    ?>
        <div class="range-item range-<?php echo esc_attr($photo); ?>">
            <div class="range-stage">
                <img src="<?php echo esc_url($media . $photo . '.webp'); ?>" alt="" loading="lazy">
            </div>
            <a class="range-link" href="<?php echo esc_url($listed ? $item->get_permalink() : '#enquiries'); ?>" data-detail="<?php echo esc_url($media . $detail . '.webp'); ?>">
                <span><?php echo esc_html($name); ?></span><b aria-hidden="true">+</b>
            </a>
        </div>
    <?php endforeach; ?>
</div>
<dialog class="range-view" aria-labelledby="range-name">
    <form method="dialog"><button aria-label="Close product photo">&times;</button></form>
    <img alt="">
    <h2 id="range-name"></h2>
    <a class="me-button"></a>
</dialog>
</section>
