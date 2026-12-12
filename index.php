<?php get_header(); ?>
<main id="primary" class="site-main">
    <header class="ml-page-hero"><div class="ml-container ml-page-hero__content"><span class="ml-kicker">Mell Luxe journal</span><h1><?php echo esc_html(is_archive() ? get_the_archive_title() : __('Latest notes', 'mellluxe')); ?></h1></div></header>
    <section class="ml-commerce-shell">
        <div class="ml-journal__grid">
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <article class="ml-journal-card">
                    <a class="ml-journal-card__image" href="<?php the_permalink(); ?>"><img src="<?php echo esc_url(mellluxe_journal_art(get_the_ID())); ?>" alt="" loading="lazy"></a>
                    <p><?php echo esc_html(get_the_date('j M Y')); ?></p>
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <p class="ml-card-excerpt"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 22)); ?></p>
                </article>
            <?php endwhile; else : ?><p class="ml-empty-state">Nothing has been published here yet.</p><?php endif; ?>
        </div>
        <div class="ml-pagination"><?php the_posts_pagination(); ?></div>
    </section>
</main>
<?php get_footer(); ?>
