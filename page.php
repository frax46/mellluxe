<?php get_header(); ?>
<main id="primary" class="site-main">
    <?php $account = function_exists('is_account_page') && is_account_page(); ?>
    <?php while (have_posts()) : the_post(); ?>
        <header class="ml-page-hero">
            <div class="ml-container ml-page-hero__content">
                <span class="ml-kicker"><?php echo $account ? 'Your Mell Luxe' : 'Mell Luxe'; ?></span>
                <h1><?php the_title(); ?></h1>
                <?php if ($account) : ?><p>Orders, addresses, downloads and account details in one place.</p><?php endif; ?>
            </div>
        </header>
        <article class="<?php echo $account ? 'ml-commerce-shell' : 'ml-content-shell'; ?>">
            <?php the_content(); ?>
        </article>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
