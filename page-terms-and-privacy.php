<?php
/**
 * Terms and privacy policy page.
 */
get_header();
?>
<main id="primary" class="site-main ml-policy-page">
    <header class="ml-page-hero">
        <div class="ml-container ml-page-hero__content">
            <span class="ml-kicker">Mell Luxe Ltd</span>
            <h1><?php echo esc_html(mellluxe_banner_text('heading', 'Terms & Privacy')); ?></h1>
            <p><?php echo esc_html(mellluxe_banner_text('intro', 'How we protect your information, fulfil orders and set clear expectations for using Mell Luxe products and services.')); ?></p>
        </div>
    </header>
    <div class="ml-content-shell ml-policy-content">
        <?php while (have_posts()) : the_post(); the_content(); endwhile; ?>
        <p class="ml-policy-lead">Your trust matters to us. This policy explains the personal information we use, your UK GDPR rights and the terms that apply when you place an order.</p>

        <section>
            <span class="ml-kicker">01</span>
            <h2>Information we collect</h2>
            <p>When you visit the site, make a purchase, create an account, subscribe or contact us, we may collect:</p>
            <ul><li>Your name, contact details, shipping and billing addresses.</li><li>Account details, purchase history and product preferences.</li><li>Messages sent to customer service.</li><li>Device, browser, IP address, pages visited and cookie data.</li><li>Marketing preferences and consent choices.</li></ul>
            <p>Payment details are processed by secure third-party payment providers and are not stored directly by Mell Luxe.</p>
        </section>

        <section>
            <span class="ml-kicker">02</span>
            <h2>How we use and share information</h2>
            <p>We use personal information to process and deliver orders, provide customer support, improve the site and products, prevent fraud, meet legal obligations and send marketing only when you have opted in.</p>
            <p>We do not sell or rent personal data. Information is shared only with service providers such as payment processors, Royal Mail and IT platforms; with legal authorities where required; or as part of a legitimate business transfer. Providers must handle data in accordance with applicable data-protection law.</p>
        </section>

        <section>
            <span class="ml-kicker">03</span>
            <h2>Cookies and marketing</h2>
            <p>Essential cookies keep the cart and account working. Optional performance cookies help us understand site use, while optional marketing cookies may personalise promotions. You can change your choices through the cookie controls or browser settings, although blocking essential cookies can affect store functionality.</p>
            <p>You can unsubscribe from marketing emails at any time using the link in the message or by contacting us.</p>
        </section>

        <section>
            <span class="ml-kicker">04</span>
            <h2>Your UK GDPR rights</h2>
            <p>You may ask to access or correct your information, request deletion, restrict or object to processing, or receive eligible data in a portable format. We may need proof of identity before completing a request.</p>
            <p>We retain information only for as long as necessary for the stated purpose and for legal, accounting or reporting obligations, after which it is securely deleted or anonymised.</p>
        </section>

        <section>
            <span class="ml-kicker">05</span>
            <h2>Security and third-party links</h2>
            <p>Technical and organisational safeguards are used to protect information from unauthorised access or misuse. No internet transmission is completely secure, so absolute security cannot be guaranteed.</p>
            <p>The site may link to external services. Mell Luxe does not control their privacy practices, and you should review their policies before providing information.</p>
        </section>

        <section>
            <span class="ml-kicker">06</span>
            <h2>Products and handmade variation</h2>
            <p>Mell Luxe products are handmade in the UK, vegan, cruelty-free and ethically produced. Natural ingredients and hand-finishing mean colour, texture, label placement or appearance may vary slightly without affecting quality or safety.</p>
            <p>Cosmetic products are labelled with a legally registered Responsible Person in accordance with applicable UK and EU regulations.</p>
        </section>

        <section>
            <span class="ml-kicker">07</span>
            <h2>Pricing, payment and orders</h2>
            <p>Prices are shown in GBP and include applicable UK taxes. Payment is handled through secure third-party gateways. An order is accepted after payment is confirmed.</p>
            <p>Products are normally dispatched the same or next working day. Customers must provide accurate delivery details; Mell Luxe cannot be responsible for delivery problems caused by an incorrect address. Delivery timings are explained on the Shipping &amp; Returns page.</p>
        </section>

        <section>
            <span class="ml-kicker">08</span>
            <h2>Intellectual property and liability</h2>
            <p>Mell Luxe Ltd owns the site content, product imagery, logo and branding. These materials may not be reproduced or distributed without written permission.</p>
            <p>To the extent allowed by law, Mell Luxe is not liable for indirect or consequential loss arising from use of the site or products. Liability for a defective or damaged product is limited to an appropriate replacement or refund.</p>
        </section>

        <section>
            <span class="ml-kicker">09</span>
            <h2>Governing law and updates</h2>
            <p>These terms are governed by UK law, and disputes are subject to the jurisdiction of UK courts. We may update this policy when our services or legal obligations change; the revised version will be published on this page.</p>
        </section>

        <aside class="ml-policy-contact">
            <span class="ml-kicker">Privacy requests and questions</span>
            <h2>Contact Mell Luxe Ltd.</h2>
            <p>Email us to exercise a data right or ask about these terms.</p>
            <a class="ml-button ml-button--dark" href="mailto:mellluxe.info@gmail.com">Email Mell Luxe</a>
        </aside>
    </div>
</main>
<?php get_footer(); ?>
