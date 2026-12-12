<?php
/** Template Name: Shipping and returns */
get_header();
?>
<main id="primary" class="site-main ml-policy-page">
    <header class="ml-page-hero">
        <div class="ml-container ml-page-hero__content">
            <span class="ml-kicker">Customer care</span>
            <h1><?php echo esc_html(mellluxe_banner_text('heading', 'Shipping & Returns')); ?></h1>
            <p><?php echo esc_html(mellluxe_banner_text('intro', 'Fast, reliable delivery from the United Kingdom, careful low-waste packaging and a clear returns process.')); ?></p>
        </div>
    </header>
    <div class="ml-content-shell ml-policy-content">
        <?php while (have_posts()) : the_post(); the_content(); endwhile; ?>
        <p class="ml-policy-lead">Orders are processed the same or next working day after payment and dispatched from the United Kingdom. You will receive confirmation when your order leaves us.</p>

        <section>
            <span class="ml-kicker">01</span>
            <h2>Shipping methods and delivery times</h2>
            <p>We use Royal Mail for domestic and international deliveries. Available services depend on your destination.</p>
            <div class="ml-policy-timeline">
                <div><strong>United Kingdom</strong><span>1–3 working days</span></div>
                <div><strong>Europe</strong><span>5–10 working days</span></div>
                <div><strong>Worldwide</strong><span>7–14 working days</span></div>
            </div>
            <p>Shipping is calculated at checkout from the destination, parcel weight and selected service. Prices include packaging, handling and applicable UK taxes.</p>
        </section>

        <section>
            <span class="ml-kicker">02</span>
            <h2>Packaging and international orders</h2>
            <p>Orders are packed using eco-friendly, recyclable materials, with hand-printed labels on recycled paper. The presentation is designed to feel special while keeping waste low.</p>
            <p>For international deliveries, customers are responsible for customs duties, local taxes and import fees. Customs or postal delays are outside Mell Luxe's control, but we will assist wherever possible.</p>
        </section>

        <section>
            <span class="ml-kicker">03</span>
            <h2>Lost, damaged or incorrect parcels</h2>
            <p>Contact us within 48 hours of delivery if a parcel or product arrives damaged or incorrect, and include clear photographs. We will work with Royal Mail to investigate and arrange a replacement or refund where appropriate.</p>
        </section>

        <section>
            <span class="ml-kicker">04</span>
            <h2>Returns</h2>
            <p>Contact us within 14 days of delivery if there is a problem with your order. Returns are accepted for unused, unopened products in their original packaging. For hygiene and safety, opened skincare, body care and bath products cannot be returned unless they are damaged or incorrect.</p>
            <ol>
                <li>Email mellluxe.info@gmail.com with your order number and reason for return.</li>
                <li>Pack the item securely in its original packaging.</li>
                <li>Return it to the address supplied by our team.</li>
                <li>A refund or replacement is issued after the item has been received and inspected.</li>
            </ol>
            <p>Customers pay return postage unless the product was faulty, damaged or incorrect on arrival.</p>
        </section>

        <aside class="ml-policy-contact">
            <span class="ml-kicker">Need help?</span>
            <h2>Talk to Mell Luxe.</h2>
            <p>Include your order number so we can help quickly.</p>
            <a class="ml-button ml-button--dark" href="mailto:mellluxe.info@gmail.com">Email Mell Luxe</a>
        </aside>
    </div>
</main>
<?php get_footer(); ?>
