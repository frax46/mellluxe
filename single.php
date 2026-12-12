<?php get_header(); ?>
<main id="primary" class="site-main">
    <?php while (have_posts()) : the_post(); ?>
        <header class="ml-page-hero <?php echo has_post_thumbnail() ? 'ml-page-hero--image' : ''; ?>">
            <?php if (has_post_thumbnail()) the_post_thumbnail('full'); ?>
            <div class="ml-container ml-page-hero__content"><span class="ml-kicker"><?php echo esc_html(get_the_date('j M Y')); ?></span><h1><?php the_title(); ?></h1><p><?php echo esc_html(get_the_author()); ?></p></div>
        </header>
        <article class="ml-content-shell ml-article-content"><?php the_content(); ?></article>
        <nav class="ml-post-nav ml-container" aria-label="Post navigation"><?php the_post_navigation(array('prev_text' => 'Previous: %title', 'next_text' => 'Next: %title')); ?></nav>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
