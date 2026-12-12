<?php
defined('ABSPATH') || exit;
wp_enqueue_script('ml-range', get_template_directory_uri() . '/js/lineup.js', array(), filemtime(get_template_directory() . '/js/lineup.js'), true);
$media = get_template_directory_uri() . '/images/range/';
$range = mellluxe_lineup();
?>
<div class="range" role="group" aria-label="Explore the Mell Luxe range">
    <?php foreach ($range as $index => list($name, $photo, $detail, $slug)) :
        $slug = get_theme_mod('ml_range_' . $photo, $slug);
        $entry = $slug ? get_page_by_path($slug, OBJECT, 'product') : null;
        $item = $entry && 'publish' === $entry->post_status && function_exists('wc_get_product') ? wc_get_product($entry->ID) : false;
        $listed = $item && $item->is_visible();
    ?>
        <div class="range-item range-<?php echo esc_attr($photo); ?>">
            <div class="range-stage">
                <img src="<?php echo esc_url($media . $photo . '.webp'); ?>" alt="" loading="<?php echo $index < 3 ? 'eager' : 'lazy'; ?>">
                <?php if ('oil' === $photo) : ?>
                    <div class="me-studio" aria-hidden="true">
                        <canvas data-logo="<?php echo esc_url(get_template_directory_uri() . '/images/System Images/new-logo.png'); ?>"></canvas>
                    </div>
                    <button class="me-pause" type="button" aria-label="Pause animation">
                        <svg viewBox="0 0 20 20" width="18" height="18" fill="currentColor" aria-hidden="true">
                            <path d="M5 4h3v12H5zm7 0h3v12h-3z"/>
                            <path d="M5 3l12 7-12 7z"/>
                        </svg>
                    </button>
                <?php endif; ?>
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
