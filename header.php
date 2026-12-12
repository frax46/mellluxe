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
    <?php if (defined('MELLLUXE_JOURNEY')) : ?>
    <ul class="me-values" aria-label="Our commitments">
        <li><svg viewBox="0 0 32 32"><path d="M7 24C-2 6 19 10 27 3c2 18-7 25-18 21M4 29l16-16m-8 8v-6m3 3h6"/></svg>100% natural</li>
        <li><svg viewBox="0 0 32 32"><path d="M12 14C1 2 12-4 16 12 22-6 30 3 20 14c13 12-4 14-4 14S-1 26 12 14Z M12 19v1m8-1v1m-5 3h2"/></svg>Cruelty-free</li>
        <li><svg viewBox="0 0 32 32"><path d="M11 29q6-10 5-19m0 0Q9 4 3 14q5-3 13-4Q8 11 8 20q3-6 8-10 8 1 9 10-4-7-9-10 9-7 13 4-5-4-13-4 0-5 5-8M7 29h14"/></svg>Palm oil-free</li>
        <li><svg viewBox="0 0 32 32"><path d="M2 19h5l5 3h7c3 0 3-4 0-4h-4l-5-3H2m0 10h5l7 4 8-2 8-8q-1-3-4-1l-5 4M18 15V9Q8 9 9 2q9 0 9 7 1-7 10-6-1 7-10 7"/></svg>Handmade in the UK</li>
        <li><svg viewBox="0 0 32 32"><circle cx="16" cy="16" r="13"/><path d="M4 11h6l3 5-1 4 4 2 1 6M19 4l-4 5 3 4 4-2 6 1M18 18l3 3 5-6"/></svg>Proven sustainable sources</li>
    </ul>
    <?php else : ?>
    <div class="ml-announcement" role="status">
        <p><?php echo esc_html(get_theme_mod('ml_notice', 'Small-batch botanical care, made in the UK / Vegan and palm oil-free')); ?></p>
    </div>
    <?php endif; ?>

    <header class="ml-header" id="masthead">

        <div class="ml-header__inner">
            <button class="ml-icon-button ml-menu-toggle" type="button" aria-controls="ml-mobile-nav" aria-expanded="false" aria-label="<?php esc_attr_e('Open menu', 'mellluxe'); ?>">
                <i data-lucide="menu" aria-hidden="true"></i> Menu
            </button>

            <a class="ml-brand" href="<?php echo esc_url(home_url('/')); ?>" rel="home" aria-label="<?php esc_attr_e('Mell Luxe home', 'mellluxe'); ?>">
                <span>Mell Luxe</span>
            </a>

            <nav class="ml-nav" id="site-navigation" aria-label="<?php esc_attr_e('Primary navigation', 'mellluxe'); ?>">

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
            </nav>
            <nav class="garden-pages" aria-label="Discover">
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
