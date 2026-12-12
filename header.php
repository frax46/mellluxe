<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class('ml-site'); ?>>
<?php wp_body_open(); ?>

<?php $ml_shop_navigation = mellluxe_shop_navigation_items(); ?>

<a class="ml-skip-link" href="#primary"><?php esc_html_e('Skip to content', 'mellluxe'); ?></a>

<div id="page" class="site ml-page">
    <div class="ml-announcement" role="status">
        <p><?php echo esc_html(get_theme_mod('ml_notice', 'Small-batch botanical care, made in the UK / Vegan and palm oil-free')); ?></p>
    </div>

    <header class="ml-header" id="masthead">
        <span class="mx-progress" aria-hidden="true"></span>
        <div class="ml-header__inner">
            <button class="ml-icon-button ml-menu-toggle" type="button" aria-controls="ml-mobile-nav" aria-expanded="false" aria-label="<?php esc_attr_e('Open menu', 'mellluxe'); ?>">
                <i data-lucide="menu" aria-hidden="true"></i> Menu
            </button>

            <a class="ml-brand" href="<?php echo esc_url(home_url('/')); ?>" rel="home" aria-label="<?php esc_attr_e('Mell Luxe home', 'mellluxe'); ?>">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/images/System Images/new-logo.png'); ?>" alt="Mell Luxe" width="800" height="800">
            </a>

            <nav class="ml-nav" id="site-navigation" aria-label="<?php esc_attr_e('Primary navigation', 'mellluxe'); ?>">
                <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
                <div class="ml-nav-shop">
                    <button class="ml-nav-shop__toggle" type="button" aria-expanded="false" aria-controls="ml-shop-menu">
                        <span>Shop</span>
                        <i data-lucide="chevron-down" aria-hidden="true"></i>
                    </button>
                    <div class="ml-shop-menu" id="ml-shop-menu">
                        <?php foreach ($ml_shop_navigation as $ml_shop_item) : ?>
                            <a href="<?php echo esc_url($ml_shop_item['url']); ?>">
                                <span><?php echo esc_html($ml_shop_item['label']); ?></span>
                                <?php if (null !== $ml_shop_item['count']) : ?>
                                    <span class="ml-shop-menu__count" aria-label="<?php echo esc_attr(sprintf(_n('%d product', '%d products', $ml_shop_item['count'], 'mellluxe'), $ml_shop_item['count'])); ?>"><?php echo esc_html($ml_shop_item['count']); ?></span>
                                <?php endif; ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <a href="<?php echo esc_url(home_url('/gift-card/')); ?>">Gift sets</a>
                <a href="<?php echo esc_url(home_url('/botanics/')); ?>">Botanics</a>
                <a href="<?php echo esc_url(home_url('/about/')); ?>">Our story</a>
                <a href="<?php echo esc_url(home_url('/blog/')); ?>">Journal</a>
            </nav>

            <div class="ml-header__tools">
                <button class="ml-icon-button ml-search-toggle" type="button" aria-controls="ml-search-panel" aria-expanded="false" aria-label="<?php esc_attr_e('Search products', 'mellluxe'); ?>">
                    <i data-lucide="search" aria-hidden="true"></i>
                </button>
                <a class="ml-icon-button" href="<?php echo esc_url(is_user_logged_in() ? home_url('/my-account/') : home_url('/login/')); ?>" aria-label="<?php esc_attr_e('My account', 'mellluxe'); ?>">
                    <i data-lucide="user-round" aria-hidden="true"></i>
                </a>
                <?php if (class_exists('WooCommerce')) :
                    $ml_cart_count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
                ?>
                    <button class="ml-icon-button ml-cart-toggle cart-link" id="cart-toggle" type="button" aria-controls="cart-sidebar" aria-expanded="false" aria-label="<?php esc_attr_e('Open shopping bag', 'mellluxe'); ?>">
                        <i data-lucide="shopping-bag" aria-hidden="true"></i>
                        <span class="cart-count ml-cart-count" id="cart-count" <?php echo $ml_cart_count ? '' : 'hidden'; ?>><?php echo esc_html($ml_cart_count); ?></span>
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <div class="ml-search-panel" id="ml-search-panel" hidden>
            <div class="ml-search-panel__inner">
                <form role="search" method="get" class="ml-product-search woocommerce-product-search" action="<?php echo esc_url(home_url('/')); ?>">
                    <label class="screen-reader-text" for="ml-product-search-field"><?php esc_html_e('Search products', 'mellluxe'); ?></label>
                    <i data-lucide="search" aria-hidden="true"></i>
                    <input type="search" id="ml-product-search-field" class="search-field" placeholder="Search creams, oils, botanicals..." value="<?php echo esc_attr(get_search_query()); ?>" name="s">
                    <input type="hidden" name="post_type" value="product">
                    <button type="submit" class="ml-button ml-button--dark">Search</button>
                </form>
            </div>
        </div>
    </header>

    <aside class="ml-mobile-nav" id="ml-mobile-nav" aria-hidden="true">
        <div class="ml-mobile-nav__header">
            <span>Menu</span>
            <button class="ml-icon-button ml-menu-close" type="button" aria-label="<?php esc_attr_e('Close menu', 'mellluxe'); ?>">
                <i data-lucide="x" aria-hidden="true"></i>
            </button>
        </div>
        <nav aria-label="<?php esc_attr_e('Main navigation', 'mellluxe'); ?>">
            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
            <div class="ml-mobile-shop">
                <button class="ml-mobile-shop__toggle" type="button" aria-expanded="false" aria-controls="ml-mobile-shop-menu">
                    <span>Shop</span>
                    <i data-lucide="chevron-down" aria-hidden="true"></i>
                </button>
                <div class="ml-mobile-shop__menu" id="ml-mobile-shop-menu" hidden>
                    <?php foreach ($ml_shop_navigation as $ml_shop_item) : ?>
                        <a href="<?php echo esc_url($ml_shop_item['url']); ?>">
                            <span><?php echo esc_html($ml_shop_item['label']); ?></span>
                            <?php if (null !== $ml_shop_item['count']) : ?>
                                <span><?php echo esc_html($ml_shop_item['count']); ?></span>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <a href="<?php echo esc_url(home_url('/gift-card/')); ?>">Gift sets</a>
            <a href="<?php echo esc_url(home_url('/botanics/')); ?>">Botanics</a>
            <a href="<?php echo esc_url(home_url('/about/')); ?>">Our story</a>
            <a href="<?php echo esc_url(home_url('/blog/')); ?>">Journal</a>
            <a href="<?php echo esc_url(home_url('/faq/')); ?>">FAQ</a>
        </nav>
        <p>Botanical formulas. Tactile rituals. Thoughtfully made.</p>
    </aside>
    <button class="ml-panel-scrim" type="button" aria-label="<?php esc_attr_e('Close panel', 'mellluxe'); ?>" hidden></button>

    <?php if (class_exists('WooCommerce')) : ?>
        <aside class="cart-sidebar ml-cart-drawer" id="cart-sidebar" aria-hidden="true" aria-label="<?php esc_attr_e('Shopping bag', 'mellluxe'); ?>">
            <div class="ml-cart-drawer__header">
                <div>
                    <span class="ml-kicker">Your edit</span>
                    <h2>Shopping bag</h2>
                </div>
                <button class="ml-icon-button ml-cart-close" type="button" aria-label="<?php esc_attr_e('Close shopping bag', 'mellluxe'); ?>">
                    <i data-lucide="x" aria-hidden="true"></i>
                </button>
            </div>
            <div class="ml-cart-drawer__body widget_shopping_cart_content">
                <?php woocommerce_mini_cart(); ?>
            </div>
        </aside>
    <?php endif; ?>
