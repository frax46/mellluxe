<?php
/**
 * Template Name: Home Page
 */

$edit_uri = get_template_directory_uri();
get_header();

$photos = $edit_uri . '/images/home-edit/';
$shop = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
$gifts = home_url('/gift-card/');
$collections = array(
    array('Skincare', 'ml-hero-primary', $shop),
    array('Botanics', 'ml-chapter-botanical', home_url('/botanics/')),
    array('Gift sets', 'mellluxe-dark-collection', $gifts),
);
$arrow = '<svg width="25" height="18" viewBox="0 0 25 18" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><path d="M1 9h22m-7-7 7 7-7 7"/></svg>';
?>
<main id="primary">
<div class="me-home">

    <section class="me-hero" aria-labelledby="me-title">
        <div class="garden-gallery">
            <img fetchpriority="high" class="current" src="<?php echo esc_url($edit_uri . '/images/garden.webp'); ?>" alt="Mell Luxe Beard Oil among wildflowers in the morning sun">
            <img aria-hidden="true" loading="lazy" src="<?php echo esc_url($photos . 'mellluxe-dark-collection.webp'); ?>" alt="Mell Luxe botanical skincare collection">
            <img aria-hidden="true" loading="lazy" src="<?php echo esc_url($photos . 'ml-chapter-botanical.webp'); ?>" alt="Violets, raspberries and sage">
        </div>
        <div class="me-copy">
            <span class="me-label"><?php echo esc_html(get_theme_mod('ml_eyebrow', 'Handcrafted in Norfolk')); ?></span>
            <h1 id="me-title"><?php echo esc_html(get_theme_mod('ml_title', 'Botanical care.')); ?><br><em><?php echo esc_html(get_theme_mod('ml_italic', 'Everyday luxury.')); ?></em></h1>
            <p><?php echo esc_html(get_theme_mod('ml_intro', 'Discover small-batch vegan creams, botanical oils and gifts for a little time to yourself.')); ?></p>
            <div class="me-actions">
                <a class="me-button" href="<?php echo esc_url($shop); ?>">Shop skincare <?php echo $arrow; ?></a>
                <a class="me-link" href="<?php echo esc_url($gifts); ?>">Explore gifts</a>
            </div>
        </div>
        <div class="garden-controls" role="group" aria-label="Campaign photographs">
            <span aria-live="polite">01</span><progress max="3" value="1" aria-label="Current image"></progress><span>03</span>
            <button type="button" aria-label="Previous photo"><i data-lucide="arrow-left"></i></button>
            <button type="button" aria-label="Next photo"><i data-lucide="arrow-right"></i></button>
        </div>
        <a class="me-scroll" href="#me-collections">
            <svg width="18" height="27" viewBox="0 0 18 27" fill="none" stroke="currentColor" aria-hidden="true"><path d="M9 1v24m-7-8 7 8 7-8"/></svg>
            Explore collections
        </a>
    </section>
    <ul class="me-values" aria-label="Our commitments">
        <li><svg viewBox="0 0 32 32"><path d="M7 24C-2 6 19 10 27 3c2 18-7 25-18 21M4 29l16-16m-8 8v-6m3 3h6"/></svg>Vegan</li>
        <li><svg viewBox="0 0 32 32"><path d="M12 14C1 2 12-4 16 12 22-6 30 3 20 14c13 12-4 14-4 14S-1 26 12 14Z M12 19v1m8-1v1m-5 3h2"/></svg>Cruelty-free</li>
        <li><svg viewBox="0 0 32 32"><path d="M11 29q6-10 5-19m0 0Q9 4 3 14q5-3 13-4Q8 11 8 20q3-6 8-10 8 1 9 10-4-7-9-10 9-7 13 4-5-4-13-4 0-5 5-8M7 29h14"/></svg>Palm oil-free</li>
        <li><svg viewBox="0 0 32 32"><path d="M2 19h5l5 3h7c3 0 3-4 0-4h-4l-5-3H2m0 10h5l7 4 8-2 8-8q-1-3-4-1l-5 4M18 15V9Q8 9 9 2q9 0 9 7 1-7 10-6-1 7-10 7"/></svg>Handmade in the UK</li>
    </ul>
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
        <img loading="lazy" src="<?php echo esc_url($photos . 'ml-pillar-science.webp'); ?>" alt="Botanical oils in glass vessels in warm sunlight">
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
