<?php get_header(); ?>
<main id="primary" class="site-main">
    <header class="ml-page-hero"><div class="ml-container ml-page-hero__content"><span class="ml-kicker">Search</span><h1><?php printf(esc_html__('Results for “%s”', 'mellluxe'), esc_html(get_search_query())); ?></h1></div></header>
    <section class="ml-commerce-shell">
        <form role="search" method="get" class="ml-inline-search" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="ml-results-search">Search again</label>
            <input id="ml-results-search" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="Search Mell Luxe">
            <?php if (isset($_GET['post_type'])) : ?><input type="hidden" name="post_type" value="<?php echo esc_attr(sanitize_key(wp_unslash($_GET['post_type']))); ?>"><?php endif; ?>
            <button class="ml-button ml-button--dark" type="submit">Search</button>
        </form>
        <?php if (have_posts()) : ?>
            <div class="ml-search-results">
                <?php while (have_posts()) : the_post(); ?>
                    <article>
                        <span><?php echo esc_html(get_post_type_object(get_post_type())->labels->singular_name ?? __('Result', 'mellluxe')); ?></span>
                        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 28)); ?></p>
                        <a class="ml-text-link ml-text-link--dark" href="<?php the_permalink(); ?>">View <i data-lucide="arrow-right" aria-hidden="true"></i></a>
                    </article>
                <?php endwhile; ?>
            </div>
            <div class="ml-pagination"><?php the_posts_pagination(); ?></div>
        <?php else : ?>
            <div class="ml-empty-state"><h2>No exact matches.</h2><p>Try a broader term or browse the full botanical collection.</p><a class="ml-button ml-button--dark" href="<?php echo esc_url(class_exists('WooCommerce') ? wc_get_page_permalink('shop') : home_url('/shop/')); ?>">Browse all products</a></div>
        <?php endif; ?>
    </section>
</main>
<?php get_footer(); ?>
