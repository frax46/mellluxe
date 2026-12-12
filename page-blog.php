<?php
/** Template Name: Blog Page */
get_header();
$ml_uri = get_template_directory_uri();
$ml_query = new WP_Query(array('post_type' => 'post', 'post_status' => 'publish', 'paged' => max(1, get_query_var('paged')), 'posts_per_page' => 9));
?>
<main id="primary" class="site-main">
    <header class="ml-page-hero ml-page-hero--image">
        <?php if (has_post_thumbnail()) : the_post_thumbnail('full'); else : ?>
        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/generated/journey/ml-chapter-botanical.webp'); ?>" alt="">
        <?php endif; ?>
        <div class="ml-container ml-page-hero__content">
            <span class="ml-kicker">The journal</span>
            <h1><?php echo esc_html(mellluxe_banner_text('heading', 'Beauty, wellness & sustainability.')); ?></h1>
            <p><?php echo esc_html(mellluxe_banner_text('intro', 'Natural beauty secrets, practical skincare rituals, sustainable living ideas and wellness stories that nurture both you and the planet.')); ?></p>
            <form class="ml-journal-search" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
                <input type="hidden" name="post_type" value="post">
                <label class="screen-reader-text" for="ml-journal-search-field">Search the journal</label>
                <input id="ml-journal-search-field" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="Search stories and ingredients">
                <button class="ml-button ml-button--gold" type="submit">Discover</button>
            </form>
        </div>
    </header>
    <section class="ml-commerce-shell">
        <?php while (have_posts()) : the_post(); the_content(); endwhile; ?>
        <div class="ml-section-heading"><div><span class="ml-kicker">Latest stories</span><h2>Natural beauty and wellness.</h2></div></div>
        <div class="ml-journal__grid">
            <?php if ($ml_query->have_posts()) : while ($ml_query->have_posts()) : $ml_query->the_post(); ?>
                <article class="ml-journal-card">
                    <a class="ml-journal-card__image" href="<?php the_permalink(); ?>">
                        <?php if (has_post_thumbnail()) { the_post_thumbnail('large', array('loading' => 'lazy')); } else { ?><img src="<?php echo esc_url($ml_uri . '/images/generated/mellluxe-2026/mellluxe-pearl-texture.webp'); ?>" alt="" loading="lazy"><?php } ?>
                    </a>
                    <p><?php echo esc_html(get_the_date('j M Y')); ?></p>
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <p class="ml-card-excerpt"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 22)); ?></p>
                </article>
            <?php endwhile; else : ?>
                <div class="ml-empty-state"><h2>The journal is taking shape.</h2><p>New ingredient notes will appear here soon.</p></div>
            <?php endif; wp_reset_postdata(); ?>
        </div>
        <div class="ml-pagination"><?php echo wp_kses_post(paginate_links(array('total' => $ml_query->max_num_pages))); ?></div>
    </section>
</main>
<?php get_footer(); ?>
