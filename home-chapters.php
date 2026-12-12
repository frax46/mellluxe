<?php
defined("ABSPATH") || exit;
$ml_theme_uri = get_template_directory_uri();
$ml_assets = $ml_theme_uri . '/images/field';
$ml_shop_url = class_exists('WooCommerce') ? wc_get_page_permalink('shop') : home_url('/shop/');
$ml_about_url = home_url('/about/');
$ml_number = 0;
$ml_featured_products = array();
$ml_categories = array();

if (class_exists('WooCommerce')) {
    $ml_featured_products = wc_get_products(array(
        'status'  => 'publish',
        'limit'   => 4,
        'visibility' => 'catalog',
        'orderby' => 'popularity',
        'order'   => 'DESC',
    ));

    $ml_categories = get_terms(array(
        'taxonomy'   => 'product_cat',
        'hide_empty' => true,
        'number'     => 4,
        'exclude'    => array((int) get_option('default_product_cat')),
    ));
}


$ml_spotlight_backgrounds = array_map(static function ($file) use ($ml_assets) {
    return $ml_assets . '/' . $file . '.webp';
}, array('rose', 'cleanse', 'drop', 'pinkcream', 'violets'));

$ml_spotlight_titles = array(
    __('Ritual', 'mellluxe'),
    __('Cleanse', 'mellluxe'),
    __('Nourish', 'mellluxe'),
    __('Seal', 'mellluxe'),
    __('Glow', 'mellluxe'),
);
?>
<div class="ml-home ml-journey ml-atelier" data-ml-journey>
    <details class="mx-index">
        <summary>Explore Mell Luxe</summary>
            <nav class="mx-chapters" aria-label="<?php echo esc_attr__('Homepage chapters', 'mellluxe'); ?>" >
        <a href="#chapter-invite" data-ml-chapter-link="01"><span>01</span><em><?php echo esc_html__('Invite', 'mellluxe'); ?></em></a>
        <a href="#chapter-approach" data-ml-chapter-link="02"><span>02</span><em><?php echo esc_html__('Approach', 'mellluxe'); ?></em></a>
        <a href="#chapter-collection" data-ml-chapter-link="03"><span>03</span><em><?php echo esc_html__('Collection', 'mellluxe'); ?></em></a>
        <a href="#chapter-spotlight" data-ml-chapter-link="04"><span>04</span><em><?php echo esc_html__('Journey', 'mellluxe'); ?></em></a>
        <a href="#chapter-ingredients" data-ml-chapter-link="05"><span>05</span><em><?php echo esc_html__('Ingredients', 'mellluxe'); ?></em></a>
        <a href="#chapter-create" data-ml-chapter-link="06"><span>06</span><em><?php echo esc_html__('Create', 'mellluxe'); ?></em></a>
        <a href="#chapter-pillars" data-ml-chapter-link="07"><span>07</span><em><?php echo esc_html__('Pillars', 'mellluxe'); ?></em></a>
        <a href="#chapter-evening" data-ml-chapter-link="08"><span>08</span><em><?php echo esc_html__('Evening', 'mellluxe'); ?></em></a>
        <a href="#chapter-values" data-ml-chapter-link="09"><span>09</span><em><?php echo esc_html__('Values', 'mellluxe'); ?></em></a>
        <a href="#chapter-voices" data-ml-chapter-link="10"><span>10</span><em><?php echo esc_html__('Voices', 'mellluxe'); ?></em></a>
        <a href="#chapter-journal" data-ml-chapter-link="11"><span>11</span><em><?php echo esc_html__('Journal', 'mellluxe'); ?></em></a>
        <a href="#chapter-finale" data-ml-chapter-link="12"><span>12</span><em><?php echo esc_html__('Finale', 'mellluxe'); ?></em></a>
    </nav>
    </details>
        <section class="ml-chapter ml-chapter--invite ml-chapter--open" id="chapter-invite" data-ml-chapter="01" aria-labelledby="ml-invite-title">
        <div class="mx-promise">
                            <span class="ml-kicker" data-ml-reveal><?php echo esc_html__('Handcrafted botanical skincare', 'mellluxe'); ?></span>
            <h2>Mell <em>Luxe</em></h2>
                            <p class="ml-atelier-hero__promise" data-ml-reveal><?php echo esc_html__('A little nature.', 'mellluxe'); ?><br> <em><?php echo esc_html__('A daily luxury.', 'mellluxe'); ?></em></p>
                <p class="ml-atelier-hero__description" data-ml-reveal><?php echo esc_html__('Discover small-batch vegan creams, botanical oils and thoughtful gifts. Made with care for your skin, and the world around it.', 'mellluxe'); ?></p>
            <div class="ml-button-row">
                <a class="ml-text-link" href="<?php echo esc_url(home_url('/gift-card/')); ?>">Find a gift</a>
                <a class="ml-text-link" href="#chapter-collection">Explore the collection</a>
            </div>
        </div>
        <div class="ml-invite" id="ml-invitation">
            <div class="ml-container ml-invite__inner">
                <span class="ml-chapter-label" data-ml-reveal><?php echo esc_html__('Chapter 01 — Invite', 'mellluxe'); ?></span>
                <h2 id="ml-invite-title" class="ml-invite__question" data-ml-reveal><?php echo esc_html__('Are you ready to begin a ritual that restores the balance between nature and beauty?', 'mellluxe'); ?></h2>
                <div class="ml-button-row" data-ml-reveal>
                    <a class="ml-button ml-button--dark" href="<?php echo esc_url($ml_about_url); ?>"><?php echo esc_html__('Discover Mell Luxe', 'mellluxe'); ?> <i data-lucide="arrow-right" aria-hidden="true"></i></a>
                    <a class="ml-text-link ml-text-link--dark" href="#chapter-spotlight"><?php echo esc_html__('Enter the ritual', 'mellluxe'); ?></a>
                </div>
            </div>
        </div>
    </section>

    <!-- 02 Approach -->
    <section class="ml-chapter ml-intro ml-section" id="chapter-approach" data-ml-chapter="02" aria-labelledby="ml-intro-title">
        <div class="ml-container ml-intro__grid">
            <figure class="field-specimen" aria-hidden="true">
                <img loading="lazy" src="<?php echo esc_url($ml_assets . '/violets.webp'); ?>" alt="">
                <canvas data-sculpture="bloom"></canvas>
            </figure>
            <div>
                <span class="ml-chapter-label" data-ml-reveal><?php echo esc_html__('Chapter 02 — Approach', 'mellluxe'); ?></span>
                <span class="ml-kicker" data-ml-reveal><?php echo esc_html__('The Mell Luxe approach', 'mellluxe'); ?></span>
                <h2 id="ml-intro-title" data-ml-reveal><?php echo esc_html__('Skincare should earn its place in your ritual.', 'mellluxe'); ?></h2>
            </div>
            <div data-ml-reveal>
                <p class="ml-lead"><?php echo esc_html__('We make tactile botanical care with thoughtful ingredients, sensorial textures and packaging that feels special before the lid even opens.', 'mellluxe'); ?></p>
                <a class="ml-text-link ml-text-link--dark" href="<?php echo esc_url($ml_about_url); ?>"><?php echo esc_html__('Meet Mell Luxe', 'mellluxe'); ?> <i data-lucide="arrow-right" aria-hidden="true"></i></a>
            </div>
        </div>
    </section>

    <!-- 03 Collection -->
    <section class="ml-chapter ml-products ml-section" id="chapter-collection" data-ml-chapter="03" aria-labelledby="ml-products-title">
        <div class="ml-container">
            <header class="ml-section-heading">
                <div>
                    <span class="ml-chapter-label" data-ml-reveal><?php echo esc_html__('Chapter 03 — Collection', 'mellluxe'); ?></span>
                    <span class="ml-kicker" data-ml-reveal><?php echo esc_html__('The current edit', 'mellluxe'); ?></span>
                    <h2 id="ml-products-title" data-ml-reveal><?php echo esc_html__('Products worth lingering over.', 'mellluxe'); ?></h2>
                </div>
                <a class="ml-text-link ml-text-link--dark" href="<?php echo esc_url($ml_shop_url); ?>"><?php echo esc_html__('View all products', 'mellluxe'); ?> <i data-lucide="arrow-right" aria-hidden="true"></i></a>
            </header>

            <div class="field-product-index">
            <figure><img src="<?php echo esc_url($ml_assets . '/cleanse.webp'); ?>" alt="Mell Luxe cleansing dough with fresh herbs" loading="lazy"></figure>
            <div class="ml-product-grid">
                <?php if ($ml_featured_products) : ?>
                    <?php foreach ($ml_featured_products as $ml_product) :
                        $ml_product_id = $ml_product->get_id();

                        ?>
                        <article class="ml-product-card" data-ml-reveal>
                            <span class="field-number" aria-hidden="true"><?php echo esc_html(sprintf('%02d', ++$ml_number)); ?></span>
                            <?php if ($ml_product->is_on_sale()) : ?><span class="field-sale"><?php echo esc_html__('Sale', 'mellluxe'); ?></span><?php endif; ?>
                            <div class="ml-product-card__body">
                                <div>
                                    <p><?php echo esc_html(wc_get_product_category_list($ml_product_id, ', ', '', '') ? wp_strip_all_tags(wc_get_product_category_list($ml_product_id, ', ')) : __('Botanical care', 'mellluxe')); ?></p>
                                    <h3><a href="<?php echo esc_url($ml_product->get_permalink()); ?>"><?php echo esc_html($ml_product->get_name()); ?></a></h3>
                                </div>
                                <span class="ml-product-card__price"><?php echo wp_kses_post($ml_product->get_price_html()); ?></span>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else : ?>
                    <p class="ml-empty-state"><?php echo esc_html__('The next small batch is being prepared.', 'mellluxe'); ?></p>
                <?php endif; ?>
            </div>
            </div>
        </div>
    </section>

    <!-- 04 Spotlight scrub journey -->
    <section class="ml-chapter ml-spotlight" id="chapter-spotlight" data-ml-chapter="04" data-ml-spotlight aria-labelledby="ml-spotlight-heading">
        <div class="ml-spotlight__stage">
            <div class="ml-spotlight__backgrounds" aria-hidden="true">
                <?php foreach ($ml_spotlight_backgrounds as $ml_index => $ml_bg) : ?>
                    <img src="<?php echo esc_url($ml_bg); ?>" alt="" data-ml-spotlight-background <?php echo 0 === $ml_index ? 'class="is-active"' : ''; ?> loading="<?php echo 0 === $ml_index ? 'eager' : 'lazy'; ?>">
                <?php endforeach; ?>
            </div>
            <div class="ml-spotlight__veil" aria-hidden="true"></div>

            <div class="ml-spotlight__topline">
                <span><?php echo esc_html__('Chapter 04 — Nature meets luxury', 'mellluxe'); ?></span>
                <span data-ml-spotlight-status>01 / 05</span>
            </div>

            <h2 id="ml-spotlight-heading" class="screen-reader-text"><?php echo esc_html__('The Mell Luxe ritual journey', 'mellluxe'); ?></h2>

            <div class="ml-spotlight__titles">
                <?php foreach ($ml_spotlight_titles as $ml_index => $ml_title) : ?>
                    <div class="ml-spotlight__title<?php echo 4 === $ml_index ? ' ml-spotlight__title--final' : ''; ?><?php echo 0 === $ml_index ? ' is-active' : ''; ?>" data-ml-spotlight-title aria-hidden="<?php echo 0 === $ml_index ? 'false' : 'true'; ?>">
                        <span><?php echo esc_html($ml_title); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>


            <div class="ml-spotlight__copy" aria-live="polite">
                <p data-ml-spotlight-description><?php echo esc_html__('Small-batch vegan care, composed as a daily ritual for skin and senses.', 'mellluxe'); ?></p>
                <a class="ml-button ml-button--gold" href="<?php echo esc_url($ml_shop_url); ?>"><?php echo esc_html__('Shop skincare', 'mellluxe'); ?> <i data-lucide="arrow-right" aria-hidden="true"></i></a>
            </div>

            <div class="ml-atelier-ritual__steps" role="group" aria-label="<?php echo esc_attr__('Ritual steps', 'mellluxe'); ?>">
                <?php foreach ($ml_spotlight_titles as $ml_index => $ml_title) : ?>
                    <button type="button" data-ml-ritual-step="<?php echo esc_attr($ml_index); ?>" aria-pressed="<?php echo 0 === $ml_index ? 'true' : 'false'; ?>"><span aria-hidden="true">0<?php echo esc_html($ml_index + 1); ?></span><?php echo esc_html($ml_title); ?></button>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 05 Ingredients -->
    <section class="ml-chapter ml-ingredients ml-section" id="chapter-ingredients" data-ml-chapter="05" aria-labelledby="ml-ingredients-title">
        <div class="ml-ingredients__media" data-ml-parallax>
            <img src="<?php echo esc_url($ml_assets . '/herbs.webp'); ?>" alt="<?php echo esc_attr__('Violet flowers, raspberries, mint, lavender and botanical oil', 'mellluxe'); ?>" width="1440" height="960" loading="lazy">
        </div>
        <div class="ml-ingredients__content">
            <span class="ml-chapter-label" data-ml-reveal><?php echo esc_html__('Chapter 05 — Ingredients', 'mellluxe'); ?></span>
            <span class="ml-kicker" data-ml-reveal><?php echo esc_html__('Ingredient intelligence', 'mellluxe'); ?></span>
            <h2 id="ml-ingredients-title" data-ml-reveal><?php echo esc_html__('Botanicals chosen for feel, function and pleasure.', 'mellluxe'); ?></h2>
            <p data-ml-reveal><?php echo esc_html__('Violet, raspberry, sage, bergamot and carefully selected plant oils bring texture and character to each formula. Nothing is added merely to fill the label.', 'mellluxe'); ?></p>
            <dl class="ml-ingredient-list" data-ml-reveal>
                <div><dt><?php echo esc_html__('Violet', 'mellluxe'); ?></dt><dd><?php echo esc_html__('Comforting and antioxidant-rich', 'mellluxe'); ?></dd></div>
                <div><dt><?php echo esc_html__('Raspberry oil', 'mellluxe'); ?></dt><dd><?php echo esc_html__('Lightweight essential fatty acids', 'mellluxe'); ?></dd></div>
                <div><dt><?php echo esc_html__('Botanical butters', 'mellluxe'); ?></dt><dd><?php echo esc_html__('Softness without the heavy finish', 'mellluxe'); ?></dd></div>
            </dl>
            <a class="ml-button ml-button--dark" href="<?php echo esc_url($ml_shop_url); ?>"><?php echo esc_html__('Explore botanical skincare', 'mellluxe'); ?></a>
        </div>
    </section>

    <!-- 06 Create -->
    <section class="ml-chapter ml-create ml-section" id="chapter-create" data-ml-chapter="06" aria-labelledby="ml-create-title">
        <div class="ml-container">
            <header class="ml-section-heading">
                <div>
                    <span class="ml-chapter-label" data-ml-reveal><?php echo esc_html__('Chapter 06 — Create', 'mellluxe'); ?></span>
                    <span class="ml-kicker" data-ml-reveal><?php echo esc_html__('What We Create', 'mellluxe'); ?></span>
                    <h2 id="ml-create-title" data-ml-reveal><?php echo esc_html__('What We Create', 'mellluxe'); ?></h2>
                </div>
            </header>

            <div class="ml-create__trio">
                <article class="ml-create-card" data-ml-reveal>
                    <span class="ml-create-card__index">01</span>
                    <h3><?php echo esc_html__('Bath & Body', 'mellluxe'); ?></h3>
                    <p><?php echo esc_html__('Indulge in moments of pure relaxation. Our bath salts and body oils transform ordinary evenings into spa-like experiences, leaving your skin silky smooth and your mind completely at ease.', 'mellluxe'); ?></p>
                    <a class="ml-text-link ml-text-link--dark" href="<?php echo esc_url($ml_shop_url); ?>"><?php echo esc_html__('Shop bath & body', 'mellluxe'); ?> <i data-lucide="arrow-right" aria-hidden="true"></i></a>
                </article>
                <article class="ml-create-card" data-ml-reveal>
                    <span class="ml-create-card__index">02</span>
                    <h3><?php echo esc_html__('Facial Care', 'mellluxe'); ?></h3>
                    <p><?php echo esc_html__("Your skin tells a story, and we're here to help you write the best chapters. From gentle cleansers to powerful serums, each product works in harmony to reveal your most radiant self.", 'mellluxe'); ?></p>
                    <a class="ml-text-link ml-text-link--dark" href="<?php echo esc_url($ml_shop_url); ?>"><?php echo esc_html__('Shop facial care', 'mellluxe'); ?> <i data-lucide="arrow-right" aria-hidden="true"></i></a>
                </article>
                <article class="ml-create-card" data-ml-reveal>
                    <span class="ml-create-card__index">03</span>
                    <h3><?php echo esc_html__('Wellness Rituals', 'mellluxe'); ?></h3>
                    <p><?php echo esc_html__("Sometimes the greatest luxury is taking time for yourself. Our wellness collection helps you create meaningful moments of self-care, whether it's a five-minute meditation or an hour-long pampering session.", 'mellluxe'); ?></p>
                    <a class="ml-text-link ml-text-link--dark" href="<?php echo esc_url(home_url('/gift-card/')); ?>"><?php echo esc_html__('Explore rituals', 'mellluxe'); ?> <i data-lucide="arrow-right" aria-hidden="true"></i></a>
                </article>
            </div>

            <?php if ($ml_categories && ! is_wp_error($ml_categories)) : ?>
                <div class="ml-create__categories">
                    <header class="ml-section-heading ml-section-heading--compact">
                        <div>
                            <span class="ml-kicker" data-ml-reveal><?php echo esc_html__('Find your texture', 'mellluxe'); ?></span>
                            <h3 id="ml-categories-title" data-ml-reveal><?php echo esc_html__('Build a ritual that suits you.', 'mellluxe'); ?></h3>
                        </div>
                    </header>
                    <div class="ml-category-list">
                        <?php foreach (array_values($ml_categories) as $ml_index => $ml_category) :
                            ?>
                            <a class="ml-category-row" href="<?php echo esc_url(get_term_link($ml_category)); ?>" data-ml-reveal>
                                <span class="ml-category-row__number">0<?php echo esc_html((string) ($ml_index + 1)); ?></span>
                                <span class="ml-category-row__title"><?php echo esc_html($ml_category->name); ?></span>
                                <span class="ml-category-row__count"><?php echo esc_html((string) $ml_category->count); ?> <?php echo esc_html__('products', 'mellluxe'); ?></span>

                                <i data-lucide="arrow-up-right" aria-hidden="true"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- 07 Pillars -->
    <section class="ml-chapter ml-pillars ml-section" id="chapter-pillars" data-ml-chapter="07" aria-labelledby="ml-pillars-title">
        <div class="ml-container">
            <span class="ml-chapter-label ml-chapter-label--light" data-ml-reveal><?php echo esc_html__('Chapter 07 — Pillars', 'mellluxe'); ?></span>
            <h2 id="ml-pillars-title" class="screen-reader-text"><?php echo esc_html__('Rituals and science', 'mellluxe'); ?></h2>
            <div class="ml-pillars__grid">
                <article class="ml-pillar" data-ml-reveal>
                    <div class="ml-pillar__media" aria-hidden="true"><img src="<?php echo esc_url($ml_assets . '/bath.webp'); ?>" alt="" loading="lazy"></div>
                    <span class="ml-kicker"><?php echo esc_html__('Mind · Body · Soul', 'mellluxe'); ?></span>
                    <h3><?php echo esc_html__('Rituals for Mind, Body & Soul', 'mellluxe'); ?></h3>
                    <p><?php echo esc_html__("At Mell Luxe, self-care isn't just a routine—it's a sacred pause. Our bath salts, body oils and scrubs are infused with natural botanicals and calming aromatherapy to relax your mind, nourish your skin and uplift your spirit. Each blend transforms ordinary moments into luxurious rituals of peace, grounding and renewal.", 'mellluxe'); ?></p>
                    <a class="ml-button ml-button--gold" href="<?php echo esc_url($ml_shop_url); ?>"><?php echo esc_html__('Shop skincare', 'mellluxe'); ?></a>
                </article>
                <article class="ml-pillar ml-pillar--alt" data-ml-reveal>
                    <div class="ml-pillar__media" aria-hidden="true"><img src="<?php echo esc_url($ml_assets . '/drop.webp'); ?>" alt="" loading="lazy"></div>
                    <span class="ml-kicker"><?php echo esc_html__('Botanical science', 'mellluxe'); ?></span>
                    <h3><?php echo esc_html__('Where Nature Becomes Science', 'mellluxe'); ?></h3>
                    <p><?php echo esc_html__("True beauty is harmony. Our serums and facial oils unite plant-powered ingredients with clinically tested formulations to deliver visible, lasting results. Each product works in rhythm with your skin's natural balance restoring hydration, boosting radiance and revealing a healthier, more confident glow with every application.", 'mellluxe'); ?></p>
                    <a class="ml-text-link" href="<?php echo esc_url($ml_about_url); ?>"><?php echo esc_html__('Discover Mell Luxe', 'mellluxe'); ?> <i data-lucide="arrow-right" aria-hidden="true"></i></a>
                </article>
            </div>
        </div>
    </section>

    <!-- 08 Evening ritual -->
    <section class="ml-chapter ml-ritual ml-section" id="chapter-evening" data-ml-chapter="08" aria-labelledby="ml-ritual-title">
        <img class="ml-ritual__media" src="<?php echo esc_url($ml_assets . '/salt.webp'); ?>" alt="<?php echo esc_attr__('A scoop of blue mineral bath salts', 'mellluxe'); ?>" width="1600" height="900" loading="lazy">
        <div class="field-minerals" aria-hidden="true">
            <img loading="lazy" src="<?php echo esc_url($ml_assets . '/bath.webp'); ?>" alt="">
            <canvas data-sculpture="minerals"></canvas>
        </div>
        <div class="ml-ritual__content">
            <span class="ml-chapter-label ml-chapter-label--light" data-ml-reveal><?php echo esc_html__('Chapter 08 — Evening', 'mellluxe'); ?></span>
            <span class="ml-kicker" data-ml-reveal><?php echo esc_html__('Evening edit', 'mellluxe'); ?></span>
            <h2 id="ml-ritual-title" data-ml-reveal><?php echo esc_html__('A slower close to the day.', 'mellluxe'); ?></h2>
            <p data-ml-reveal><?php echo esc_html__('Cleanse, replenish and seal in comfort. Three considered steps, no complicated choreography.', 'mellluxe'); ?></p>
            <a class="ml-button ml-button--gold" href="<?php echo esc_url(home_url('/gift-card/')); ?>"><?php echo esc_html__('Explore ritual sets', 'mellluxe'); ?></a>
        </div>
    </section>

    <!-- 09 Values + stats -->
    <section class="ml-chapter ml-values ml-section" id="chapter-values" data-ml-chapter="09" aria-labelledby="ml-values-title">
        <div class="ml-container">
            <span class="ml-chapter-label" data-ml-reveal><?php echo esc_html__('Chapter 09 — Values', 'mellluxe'); ?></span>
            <span class="ml-kicker" data-ml-reveal><?php echo esc_html__('Care, considered', 'mellluxe'); ?></span>
            <h2 id="ml-values-title" data-ml-reveal><?php echo esc_html__('Luxury with a lighter footprint.', 'mellluxe'); ?></h2>
            <div class="ml-values__grid">
                <article data-ml-reveal><span>01</span><h3><?php echo esc_html__('Vegan formulas', 'mellluxe'); ?></h3><p><?php echo esc_html__('Plant-led care made without animal-derived ingredients.', 'mellluxe'); ?></p></article>
                <article data-ml-reveal><span>02</span><h3><?php echo esc_html__('Small batches', 'mellluxe'); ?></h3><p><?php echo esc_html__('Made with close attention to texture, freshness and finish.', 'mellluxe'); ?></p></article>
                <article data-ml-reveal><span>03</span><h3><?php echo esc_html__('Thoughtful materials', 'mellluxe'); ?></h3><p><?php echo esc_html__('Glass, aluminium and packaging selected with reuse in mind.', 'mellluxe'); ?></p></article>
                <article data-ml-reveal><span>04</span><h3><?php echo esc_html__('Skin-first sensoriality', 'mellluxe'); ?></h3><p><?php echo esc_html__('Beautiful fragrance and texture without losing sight of function.', 'mellluxe'); ?></p></article>
            </div>

            <div class="ml-trust-stats" data-ml-reveal>
                <article>
                    <strong>100%</strong>
                    <span><?php echo esc_html__('Natural Ingredients', 'mellluxe'); ?></span>
                </article>
                <article>
                    <strong><?php echo esc_html__('Vegan', 'mellluxe'); ?></strong>
                    <span><?php echo esc_html__('& Cruelty-Free', 'mellluxe'); ?></span>
                </article>
                <article>
                    <strong><?php echo esc_html__('Eco', 'mellluxe'); ?></strong>
                    <span><?php echo esc_html__('Friendly Packaging', 'mellluxe'); ?></span>
                </article>
            </div>
        </div>
    </section>

    <!-- 10 Voices -->
    <section class="ml-chapter ml-testimonials ml-section" id="chapter-voices" data-ml-chapter="10" aria-labelledby="ml-testimonials-title">
        <div class="ml-container">
            <span class="ml-chapter-label" data-ml-reveal><?php echo esc_html__('Chapter 10 — Voices', 'mellluxe'); ?></span>
            <span class="ml-kicker" data-ml-reveal><?php echo esc_html__('What our customers say', 'mellluxe'); ?></span>
            <h2 id="ml-testimonials-title" data-ml-reveal><?php echo esc_html__('Rituals people return to.', 'mellluxe'); ?></h2>
            <div class="field-quote-controls" hidden>
                <button type="button" aria-label="Previous review"><i data-lucide="arrow-left"></i></button>
                <span aria-live="polite">01 / 03</span>
                <button type="button" aria-label="Next review"><i data-lucide="arrow-right"></i></button>
            </div>
            <div class="ml-testimonials__grid">
                <figure data-ml-reveal>
                    <div aria-label="<?php echo esc_attr__('Five out of five stars', 'mellluxe'); ?>">★★★★★</div>
                    <blockquote><?php echo esc_html__("I've tried countless vegan creams over the years, but nothing comes close to this one! It's incredibly smooth, absorbs quickly, and leaves my skin feeling hydrated all day. Plus, knowing it's cruelty-free and made with natural ingredients makes it even better.", 'mellluxe'); ?></blockquote>
                    <figcaption><strong>Bethany Gilford</strong><span><?php echo esc_html__('Customer review', 'mellluxe'); ?></span></figcaption>
                </figure>
                <figure data-ml-reveal>
                    <div aria-label="<?php echo esc_attr__('Five out of five stars', 'mellluxe'); ?>">★★★★★</div>
                    <blockquote><?php echo esc_html__('The 24k Gold Facial Elixir is pure luxury! My skin has never looked better. The packaging is beautiful and the results are immediate. Worth every penny for this premium skincare experience.', 'mellluxe'); ?></blockquote>
                    <figcaption><strong>Sarah Mitchell</strong><span><?php echo esc_html__('Customer review', 'mellluxe'); ?></span></figcaption>
                </figure>
                <figure data-ml-reveal>
                    <div aria-label="<?php echo esc_attr__('Five out of five stars', 'mellluxe'); ?>">★★★★★</div>
                    <blockquote><?php echo esc_html__('Absolutely love the bath salts! They transform my evening routine into a spa-like experience. The scent is divine and my skin feels so soft afterwards. Highly recommend for anyone looking to treat themselves.', 'mellluxe'); ?></blockquote>
                    <figcaption><strong>Emma Robinson</strong><span><?php echo esc_html__('Customer review', 'mellluxe'); ?></span></figcaption>
                </figure>
            </div>
        </div>
    </section>

    <!-- 11 Journal -->
    <section class="ml-chapter ml-journal ml-section" id="chapter-journal" data-ml-chapter="11" aria-labelledby="ml-journal-title">
        <div class="ml-container">
            <header class="ml-section-heading">
                <div>
                    <span class="ml-chapter-label" data-ml-reveal><?php echo esc_html__('Chapter 11 — Journal', 'mellluxe'); ?></span>
                    <span class="ml-kicker" data-ml-reveal><?php echo esc_html__('The journal', 'mellluxe'); ?></span>
                    <h2 id="ml-journal-title" data-ml-reveal><?php echo esc_html__('Ingredients, rituals and useful detail.', 'mellluxe'); ?></h2>
                </div>
                <a class="ml-text-link ml-text-link--dark" href="<?php echo esc_url(home_url('/blog/')); ?>"><?php echo esc_html__('Read the journal', 'mellluxe'); ?> <i data-lucide="arrow-right" aria-hidden="true"></i></a>
            </header>
            <div class="ml-journal__grid">
                <?php
                $ml_posts = new WP_Query(array(
                    'post_type'      => 'post',
                    'posts_per_page' => 3,
                    'post_status'    => 'publish',
                ));
                if ($ml_posts->have_posts()) :
                    while ($ml_posts->have_posts()) :
                        $ml_posts->the_post();
                        ?>
                        <article class="ml-journal-card" data-ml-reveal>
                            <a href="<?php the_permalink(); ?>" class="ml-journal-card__image">
                                <img src="<?php echo esc_url(mellluxe_journal_art(get_the_ID())); ?>" alt="" loading="lazy">
                            </a>
                            <p><?php echo esc_html(get_the_date('j M Y')); ?></p>
                            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        </article>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    ?>
                    <article class="ml-journal-card ml-journal-card--placeholder" data-ml-reveal>
                        <img src="<?php echo esc_url($ml_assets . '/paper.webp'); ?>" alt="" loading="lazy">
                        <p><?php echo esc_html__('Ingredient note', 'mellluxe'); ?></p>
                        <h3><?php echo esc_html__('Why texture matters in a daily ritual', 'mellluxe'); ?></h3>
                    </article>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- 12 Finale CTA -->
    <section class="ml-chapter ml-finale ml-section" id="chapter-finale" data-ml-chapter="12" aria-labelledby="ml-finale-title">
        <div class="ml-finale__bg" aria-hidden="true"><img src="<?php echo esc_url($ml_assets . '/moon.webp'); ?>" alt="" loading="lazy"></div>
        <div class="ml-container ml-finale__inner">
            <span class="ml-chapter-label ml-chapter-label--light" data-ml-reveal><?php echo esc_html__('Chapter 12 — Begin', 'mellluxe'); ?></span>
            <h2 id="ml-finale-title" data-ml-reveal><?php echo esc_html__('Are you ready to begin a ritual that restores the balance between nature and beauty?', 'mellluxe'); ?></h2>
            <p class="ml-finale__lede" data-ml-reveal><?php echo esc_html__('Experience the difference your skin deserves — quiet luxury, botanical science, and a daily ritual worth returning to.', 'mellluxe'); ?></p>
            <div class="ml-button-row" data-ml-reveal>
                <a class="ml-button ml-button--gold" href="<?php echo esc_url($ml_about_url); ?>"><?php echo esc_html__('Discover Mell Luxe', 'mellluxe'); ?> <i data-lucide="arrow-right" aria-hidden="true"></i></a>
                <a class="ml-button ml-button--light" href="<?php echo esc_url($ml_shop_url); ?>"><?php echo esc_html__('Shop skincare', 'mellluxe'); ?></a>
            </div>
        </div>
    </section>
</div>
