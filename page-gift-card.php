<?php
/** Template Name: Gift Card Page */
get_header();
$ml_uri = get_template_directory_uri();
?>
<main id="primary" class="site-main">
    <header class="ml-page-hero ml-page-hero--image">
        <?php if (has_post_thumbnail()) : the_post_thumbnail('full'); else : ?>
        <img src="<?php echo esc_url($ml_uri . '/images/generated/mellluxe-2026/mellluxe-dark-collection.webp'); ?>" alt="Mell Luxe gift collection on aubergine pedestals" width="1600" height="900">
        <?php endif; ?>
        <div class="ml-container ml-page-hero__content">
            <span class="ml-kicker">Thoughtful gift sets</span>
            <h1><?php echo esc_html(mellluxe_banner_text('heading', 'Natural rituals, beautifully bundled.')); ?></h1>
            <p><?php echo esc_html(mellluxe_banner_text('intro', 'Curated vegan and cruelty-free sets for birthdays, thank-yous and every occasion worth marking.')); ?></p>
        </div>
    </header>
    <section class="ml-commerce-shell">
        <div class="ml-section-heading"><div><span class="ml-kicker">The gift edit</span><h2>Give a complete Mell Luxe ritual.</h2></div></div>
        <?php while (have_posts()) : the_post(); the_content(); endwhile; ?>
        <?php echo do_shortcode('[products category="gift-card" limit="12" columns="4" orderby="menu_order"]'); ?>
    </section>
</main>
<?php get_footer(); ?>
