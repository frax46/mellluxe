<?php
/** Template Name: Faq */
get_header();
$ml_faqs = array(
    array('Are your products 100% natural and vegan?', 'Yes. Every Mell Luxe product uses natural, vegan and cruelty-free ingredients. We do not use parabens, sulphates, silicones, artificial fragrances or synthetic preservatives.'),
    array('Where are your products made?', 'All Mell Luxe products are handmade in Norfolk, UK, in small batches using responsibly sourced ingredients. We also distribute legally within the EU, including Bulgaria.'),
    array('What kind of packaging do you use?', 'Our packaging is recyclable, reusable or biodegradable wherever possible. We favour glass, aluminium, paper and cellulose-based materials and avoid plastic when the formula can be protected safely without it.'),
    array('Why do your labels look imperfect?', 'Our labels are hand-printed on recycled paper rather than gloss-finished by machine. Slight smudging, fading or uneven edges reflect the low-waste process and do not affect the product inside.'),
    array('Why are products more expensive in Bulgaria?', 'Bulgarian pricing reflects handmade production in Norfolk plus transport, customs and import costs. A small local margin also supports the salons that make Mell Luxe available there.'),
    array('How should I store my Mell Luxe products?', 'Keep products closed in a cool, dry place away from direct sunlight. Because formulas contain no synthetic preservatives, use them within six months of opening and ideally within three months.'),
    array('Are your products safe for sensitive skin?', 'Our formulas are plant-based and made without harsh chemicals, but skin is individual. Read the ingredient list and patch test before first use, especially if you have sensitive or allergy-prone skin.'),
    array('Do you offer gift sets, custom bundles or personalisation?', 'Yes. Choose a ready-made gift set or contact us to create a personalised bundle, handwritten or printed note, or initials stamping for a special occasion.'),
    array('How long does delivery take?', 'Orders are normally dispatched within one to two business days. UK delivery usually takes two to four working days and EU delivery five to ten working days. Tracking options are shown at checkout.'),
    array('Are Mell Luxe products tested on animals?', 'No. Mell Luxe is proudly cruelty-free. Products are only tried by people who love natural skincare.'),
    array('Do you accept returns or exchanges?', 'For hygiene reasons, opened skincare and cosmetic items cannot be returned unless damaged or incorrect. Contact us promptly after delivery and review the Shipping & Returns page for the full policy.'),
    array('Can I collaborate with Mell Luxe?', 'We welcome thoughtful collaborations with influencers, eco-advocates, salons and independent businesses. Email mellluxe.info@gmail.com with a short introduction.'),
    array('Do you donate to charity?', 'Yes. Selected sales support environmental and humanitarian causes focused on sustainability, conservation and wellbeing.'),
);
?>
<main id="primary" class="site-main">
    <header class="ml-page-hero"><div class="ml-container ml-page-hero__content"><span class="ml-kicker">Customer care</span><h1><?php echo esc_html(mellluxe_banner_text('heading', 'Questions, answered clearly.')); ?></h1><p><?php echo esc_html(mellluxe_banner_text('intro', 'Ingredients, packaging, delivery and the details behind our small-batch approach.')); ?></p></div></header>
    <section class="ml-content-shell ml-faq-list">
        <?php while (have_posts()) : the_post(); the_content(); endwhile; ?>
        <?php foreach ($ml_faqs as $ml_faq) : ?>
            <details>
                <summary><?php echo esc_html($ml_faq[0]); ?><i data-lucide="plus" aria-hidden="true"></i></summary>
                <div><p><?php echo esc_html($ml_faq[1]); ?></p></div>
            </details>
        <?php endforeach; ?>
        <section class="ml-impact-panel">
            <span class="ml-kicker">Our social and environmental impact</span>
            <h2>Every purchase can make a difference.</h2>
            <p>Mell Luxe supports local communities, food-waste reduction and wildlife conservation alongside its commitment to ethical, cruelty-free production.</p>
            <div class="ml-impact-grid">
                <article><strong>145 kg</strong><span>Food shared through a typical month of Olio collections</span></article>
                <article><strong>625 kg</strong><span>Estimated carbon dioxide saved, equivalent to 2,344 car miles</span></article>
                <article><strong>108,208 L</strong><span>Estimated water saved through monthly food-waste action</span></article>
                <article><strong>WWF</strong><span>Ongoing support for jaguar habitat and rainforest conservation</span></article>
            </div>
            <p>We also sell donated clothes and goods to support people in need and partner with community initiatives that keep useful items in circulation.</p>
        </section>
        <div class="ml-faq-contact"><h2>Still need a hand?</h2><p>Write to mellluxe.info@gmail.com and we will point you in the right direction.</p><a class="ml-button ml-button--dark" href="mailto:mellluxe.info@gmail.com">Email Mell Luxe</a></div>
    </section>
</main>
<?php get_footer(); ?>
