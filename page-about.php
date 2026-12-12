<?php
/** Template Name: About Page */
get_header();
$ml_uri = get_template_directory_uri();
$ml_slides = $ml_uri . '/images/slides';
?>
<main id="primary" class="site-main ml-about-page">
    <header class="ml-page-hero ml-page-hero--image">
        <?php if (has_post_thumbnail()) : the_post_thumbnail('full'); else : ?>
        <img src="<?php echo esc_url($ml_uri . '/images/generated/mellluxe-2026/mellluxe-ritual-portrait.webp'); ?>" alt="Mell Luxe serum and cream with violet botanicals" width="960" height="1200">
        <?php endif; ?>
        <div class="ml-container ml-page-hero__content">
            <span class="ml-kicker">Get to know Mell's cause</span>
            <h1><?php echo esc_html(mellluxe_banner_text('heading', 'Luxury with nature at its heart.')); ?></h1>
            <p><?php echo esc_html(mellluxe_banner_text('intro', 'Handmade, vegan, palm-oil-free care created to feel exceptional without asking the planet to pay the price.')); ?></p>
        </div>
    </header>
    <section class="ml-content-shell">
        <span class="ml-kicker">Meet Mell Luxe</span>
        <h2>Natural care, made with conviction.</h2>
        <?php while (have_posts()) : the_post(); the_content(); endwhile; ?>
        <p>Mell Luxe began with a simple belief: genuine luxury should care for people and the planet. Every product is handcrafted in small batches using natural, vegan and cruelty-free ingredients, with materials selected to be reused, recycled or returned safely to nature.</p>
        <p>Beauty brands make many environmental promises. We choose to be specific about ours: no palm oil, no unnecessary synthetic fragrance, no disposable presentation for presentation's sake, and no hiding the character of a handmade product.</p>
        <h2>What guides every batch</h2>
        <div class="ml-editorial-columns">
            <div><h3>Handmade</h3><p>Small-batch production keeps attention on freshness, texture and the hands-on knowledge behind every formula.</p></div>
            <div><h3>Vegan</h3><p>Our formulas are plant-led, cruelty-free and made without palm oil or animal-derived ingredients.</p></div>
            <div><h3>Lower waste</h3><p>We favour glass, aluminium, paper and cellulose-based materials that can be reused, recycled or biodegraded.</p></div>
        </div>
    </section>
    <section class="ml-story-band ml-story-band--dark">
        <div class="ml-container ml-story-band__grid">
            <div><span class="ml-kicker">Why it matters</span><h2>We can make a difference.</h2></div>
            <div><p>The beauty industry creates vast quantities of plastic waste and sends avoidable chemicals into the environment. Fully plastic-free production is difficult, but difficulty is not a reason to stop improving.</p><p>Mell Luxe chooses recyclable and lower-waste formats wherever the formula allows. Each purchase supports a small business committed to reducing pollution, protecting wildlife and proving that beautiful care can be made more thoughtfully.</p></div>
        </div>
    </section>

    <section class="ml-cause-slider" data-ml-cause-slider aria-roledescription="carousel" aria-label="<?php echo esc_attr__('Our cause', 'mellluxe'); ?>">
        <div class="ml-cause-slider__viewport">
            <button type="button" class="ml-cause-slider__nav ml-cause-slider__nav--prev" data-ml-cause-prev aria-label="<?php echo esc_attr__('Previous slide', 'mellluxe'); ?>">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>

            <div class="ml-cause-slider__track" data-ml-cause-track>
                <article class="ml-cause-slide is-active" data-ml-cause-slide style="--ml-cause-bg: url('<?php echo esc_url($ml_slides . '/1.jpeg'); ?>')">
                    <div class="ml-cause-slide__overlay">
                        <div class="ml-cause-slide__inner">
                            <h2><?php echo esc_html__('We Can Make a Difference', 'mellluxe'); ?></h2>
                            <div class="ml-cause-slide__card">
                                <p><?php echo esc_html__('The beauty industry has a significant negative impact on nature, with millions of tons of plastic waste and harmful chemicals polluting our environment every year. Achieving fully plastic-free products is challenging due to higher production costs and complex manufacturing processes. Despite these challenges, our brand is dedicated to sustainability, offering recyclable, plastic-free products that leave no harmful footprint. By choosing us, you support eco-friendly practices that reduce pollution and protect the planet. Join us in making a positive impact and preserving our extraordinary Mother Nature.', 'mellluxe'); ?></p>
                            </div>
                        </div>
                    </div>
                </article>

                <article class="ml-cause-slide" data-ml-cause-slide style="--ml-cause-bg: url('<?php echo esc_url($ml_slides . '/2.jpeg'); ?>')" hidden>
                    <div class="ml-cause-slide__overlay">
                        <div class="ml-cause-slide__inner">
                            <h2><?php echo esc_html__('We Only Have One Home', 'mellluxe'); ?></h2>
                            <div class="ml-cause-slide__card">
                                <p><?php echo esc_html__("In the beauty industry, 'vegan' signifies products free from animal-derived ingredients and not tested on animals. Achieving high-quality vegan products is challenging due to limited ingredient options, formulation difficulties, and strict certification standards. Brands must invest in research and development to find effective plant-based alternatives and ensure sustainable, ethical sourcing. Transparent practices and rigorous testing are crucial to maintaining quality and consumer trust. Despite these challenges, creating luxurious and effective vegan skincare products is achievable with dedication to innovation and ethical standards.", 'mellluxe'); ?></p>
                            </div>
                        </div>
                    </div>
                </article>

                <article class="ml-cause-slide" data-ml-cause-slide style="--ml-cause-bg: url('<?php echo esc_url($ml_slides . '/3.jpeg'); ?>')" hidden>
                    <div class="ml-cause-slide__overlay">
                        <div class="ml-cause-slide__inner">
                            <h2><?php echo esc_html__('By Finding Ways to Work Together', 'mellluxe'); ?></h2>
                            <div class="ml-cause-slide__card">
                                <p><?php echo esc_html__("In the beauty industry, ensuring products are free from modern slavery and child labor involves strict ethical sourcing and transparent supply chains. This commitment requires rigorous vetting of suppliers, frequent audits, and adherence to fair trade practices. By prioritizing human rights and ethical labor standards, Mell Luxe's brand differentiates, ensuring that every product is made in the UK with integrity and respect for workers' dignity. Choose our products to support a beauty industry that champions ethical practices and stands firmly against exploitation and abuse.", 'mellluxe'); ?></p>
                            </div>
                        </div>
                    </div>
                </article>
            </div>

            <button type="button" class="ml-cause-slider__nav ml-cause-slider__nav--next" data-ml-cause-next aria-label="<?php echo esc_attr__('Next slide', 'mellluxe'); ?>">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9 18L15 12L9 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>

            <div class="ml-cause-slider__dots" data-ml-cause-dots role="tablist" aria-label="<?php echo esc_attr__('Slide navigation', 'mellluxe'); ?>">
                <button type="button" class="is-active" data-ml-cause-dot="0" aria-label="<?php echo esc_attr__('Go to slide 1', 'mellluxe'); ?>" aria-current="true"></button>
                <button type="button" data-ml-cause-dot="1" aria-label="<?php echo esc_attr__('Go to slide 2', 'mellluxe'); ?>"></button>
                <button type="button" data-ml-cause-dot="2" aria-label="<?php echo esc_attr__('Go to slide 3', 'mellluxe'); ?>"></button>
            </div>
        </div>
    </section>

    <section class="ml-story-cta">
        <img src="<?php echo esc_url($ml_uri . '/images/generated/mellluxe-2026/mellluxe-dark-collection.webp'); ?>" alt="Mell Luxe botanical skincare collection" width="1600" height="900">
        <div class="ml-container ml-story-cta__content"><span class="ml-kicker">Choose with purpose</span><h2>Ready to make a difference?</h2><p>Discover natural, vegan and ethically made rituals designed for skin, senses and a lighter footprint.</p><div class="ml-actions"><a class="ml-button ml-button--light" href="<?php echo esc_url(class_exists('WooCommerce') ? wc_get_page_permalink('shop') : home_url('/shop/')); ?>">Shop now</a><a class="ml-text-link ml-text-link--light" href="mailto:mellluxe.info@gmail.com">Get in touch <i data-lucide="arrow-up-right" aria-hidden="true"></i></a></div></div>
    </section>
</main>
<?php get_footer(); ?>
