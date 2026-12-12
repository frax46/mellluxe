<?php
/**
 * Template Name: Home Page
 */

$edit_uri = get_template_directory_uri();
define('MELLLUXE_JOURNEY', true);
add_action('wp_enqueue_scripts', static function () use ($edit_uri) {
    $dir = get_template_directory();
    wp_enqueue_style('ml-journey', $edit_uri . '/assets/css/journey.css', array('ml-garden'), filemtime($dir . '/assets/css/journey.css'));
    wp_enqueue_script('ml-chapters', $edit_uri . '/js/chapters.js', array('ml-garden'), filemtime($dir . '/js/chapters.js'), true);
    wp_enqueue_script('ml-journey', $edit_uri . '/js/journey.js', array('ml-garden'), filemtime($dir . '/js/journey.js'), true);
});
get_header();

$photos = $edit_uri . '/images/field/';
$shop = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
$gifts = home_url('/gift-card/');
$collections = array(
    array('Skincare', 'rose', $shop),
    array('Botanics', 'violets', home_url('/botanics/')),
    array('Gift sets', 'gifts', $gifts),
);
$arrow = '<svg width="25" height="18" viewBox="0 0 25 18" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><path d="M1 9h22m-7-7 7 7-7 7"/></svg>';
?>
<main id="primary">
<div class="me-home">

    <div class="journey-track">
    <section class="me-hero" aria-label="Mell Luxe botanical care">
        <div class="garden-gallery" aria-hidden="true">
            <img fetchpriority="high" class="current" src="<?php echo esc_url($edit_uri . '/images/field/wild.webp'); ?>" alt="Mell Luxe Beard Oil beside a stream of rippling water">
            <img aria-hidden="true" loading="lazy" src="<?php echo esc_url($photos . 'gifts.webp'); ?>" alt="Mell Luxe botanical skincare collection">
            <img aria-hidden="true" loading="lazy" src="<?php echo esc_url($photos . 'violets.webp'); ?>" alt="Dew on wild violets">
        </div>
        <div class="journey-art" aria-hidden="true">
            <canvas data-logo="<?php echo esc_url($edit_uri . '/images/System Images/new-logo.png'); ?>"
                    data-module="<?php echo esc_url($edit_uri . '/js/serum.js?v=' . filemtime(get_template_directory() . '/js/serum.js')); ?>"></canvas>
        </div>
        <div class="me-copy">
            <div class="journey-panel">
                <span class="me-label"><?php echo esc_html(get_theme_mod('ml_eyebrow', 'Handcrafted in Norfolk')); ?></span>
                <h1 id="me-title"><?php echo esc_html(get_theme_mod('ml_title', 'Botanical care.')); ?><br><em><?php echo esc_html(get_theme_mod('ml_italic', 'Everyday luxury.')); ?></em></h1>
                <p><?php echo esc_html(get_theme_mod('ml_intro', 'Discover small-batch vegan creams, botanical oils and gifts for a little time to yourself.')); ?></p>
            </div>
            <div class="journey-panel" hidden>
                <span class="me-label">Vegan &amp; cruelty-free</span>
                <h2>100% <em>natural.</em></h2>
                <p>Violet, raspberry, sage, bergamot and carefully selected plant oils bring texture and character to each formula.</p>
            </div>
            <div class="journey-panel" hidden>
                <span class="me-label">Palm oil-free</span>
                <h2>Handmade<br><em>in the UK.</em></h2>
                <p>At our Norfolk studio, we blend plant oils and botanical extracts into creams and oils for everyday use.</p>
            </div>
            <div class="me-actions">
                <a class="me-button" href="<?php echo esc_url($shop); ?>">Shop skincare <?php echo $arrow; ?></a>
                <a class="me-link" href="<?php echo esc_url($gifts); ?>">Explore gifts</a>
            </div>
        </div>
        <div class="garden-controls" role="group" aria-label="Our botanical journey">
            <span aria-live="polite">01</span><progress max="3" value="1" aria-label="Current scene"></progress><span>03</span>
            <button type="button" aria-label="Previous scene"><i data-lucide="arrow-left"></i></button>
            <button type="button" aria-label="Next scene"><i data-lucide="arrow-right"></i></button>
        </div>
        <a class="me-scroll" href="#me-collections">
            <svg width="18" height="27" viewBox="0 0 18 27" fill="none" stroke="currentColor" aria-hidden="true"><path d="M9 1v24m-7-8 7 8 7-8"/></svg>
            Explore collections
        </a>
    </section>
    </div>
    <div class="ml-announcement">
        <p><?php echo esc_html(get_theme_mod('ml_notice', 'Small-batch botanical care, made in the UK / Vegan and palm oil-free')); ?></p>
    </div>
    <section class="me-collections" id="me-collections" aria-labelledby="me-collection-title">
        <div class="me-heading">
            <h2 id="me-collection-title">Shop by collection</h2>
            <a class="me-link" href="<?php echo esc_url($shop); ?>">Shop all <?php echo $arrow; ?></a>
        </div>
        <div class="me-grid">
            <?php foreach ($collections as [$name, $photo, $url]) : ?>
                <a href="<?php echo esc_url($url); ?>">
                    <img loading="lazy" src="<?php echo esc_url($photos . $photo . '.webp'); ?>" alt="">
                    <span><?php echo esc_html($name); ?><?php echo $arrow; ?></span>
                </a>
            <?php endforeach; ?>
        </div>
        <?php get_template_part('home-lineup'); ?>
    </section>
    <section class="me-story" aria-labelledby="me-story-title">
        <figure class="field-workshop">
            <img loading="lazy" src="<?php echo esc_url($photos . 'craft.webp'); ?>" alt="Blending a bottle of golden botanical oil">
            <img loading="lazy" src="<?php echo esc_url($photos . 'drop.webp'); ?>" alt="">
        </figure>
        <div>
            <span class="me-label">Our story</span>
            <h2 id="me-story-title">Made in small batches,<br><em>by hand.</em></h2>
            <p>At our Norfolk studio, we blend plant oils and botanical extracts into creams and oils for everyday use. Every formula is vegan and free from palm oil.</p>
            <a class="me-link" href="<?php echo esc_url(home_url('/about/')); ?>">Meet Mell Luxe <?php echo $arrow; ?></a>
        </div>
    </section>
</div>
    <?php while (have_posts()) : the_post(); ?>
        <?php if (trim(get_the_content())) : ?><div class="ml-content-shell"><?php the_content(); ?></div><?php endif; ?>
    <?php endwhile; ?>
    <?php get_template_part('home-chapters'); ?>
</main>
<?php get_footer(); ?>
