<?php
/** Template Name: Botanics Page */
get_header();
$ml_uri = get_template_directory_uri();
?>
<main id="primary" class="site-main">
    <header class="ml-page-hero ml-page-hero--image ml-page-hero--botanics">
        <?php if (has_post_thumbnail()) : the_post_thumbnail('full'); else : ?>
        <img src="<?php echo esc_url($ml_uri . '/images/generated/mellluxe-2026/mellluxe-ingredients-flatlay.webp'); ?>" alt="Mell Luxe botanical ingredients including violet, raspberry, sage and bergamot" width="1440" height="960">
        <?php endif; ?>
        <div class="ml-container ml-page-hero__content">
            <span class="ml-kicker">Botanics collection</span>
            <h1><?php echo esc_html(mellluxe_banner_text('heading', 'Nature, gathered with care.')); ?></h1>
            <p><?php echo esc_html(mellluxe_banner_text('intro', 'Living plants and handmade natural pieces created without glue, glitter, paint or toxic chemicals.')); ?></p>
        </div>
    </header>
    <section class="ml-content-shell">
        <?php while (have_posts()) : the_post(); the_content(); endwhile; ?>
        <span class="ml-kicker">A natural extension of Mell Luxe</span>
        <h2>Simple, honest gifts and home pieces.</h2>
        <p>Everything in Botanics begins in nature: a sprout, a seed or a wild pinecone. Each piece is gathered or crafted with the same care as our skincare, preserving the texture and character of its natural materials.</p>
        <p>The collection brings together living plants ready to grow, seasonal ornaments made from real materials and small creations that add warmth to the home. Every item reflects our belief that nature gives us what we need when we treat it with respect.</p>
        <div class="ml-editorial-columns">
            <div><h3>No toxic finishes</h3><p>No glue, glitter, artificial paint or chemical coating that could harm people, pets or wildlife.</p></div>
            <div><h3>Made by hand</h3><p>Natural variation is part of every piece, making each object quietly individual.</p></div>
            <div><h3>Ready to live on</h3><p>Choose pieces that can grow, biodegrade, be reused or return gently to nature.</p></div>
        </div>
    </section>
    <section class="ml-commerce-shell">
        <div class="ml-section-heading"><div><span class="ml-kicker">Shop Botanics</span><h2>Natural pieces with a story.</h2></div></div>
        <?php echo do_shortcode('[products category="botanics" limit="12" columns="4" orderby="popularity"]'); ?>
    </section>
</main>
<?php get_footer(); ?>
