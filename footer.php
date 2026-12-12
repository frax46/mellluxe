    <footer class="ml-footer site-footer">
        <section id="enquiries" class="ml-footer__contact" aria-labelledby="ml-contact-title">
            <div class="ml-footer__contact-copy">
                <span class="ml-kicker">Get in touch</span>
                <h2 id="ml-contact-title">Personal guidance, from Mell Luxe.</h2>
                <p>Ask about a formula, a personalised gift or the right ritual for you. We reply from our UK studio.</p>
                <a href="mailto:<?php echo esc_attr(antispambot(get_theme_mod('contact_email', 'mellluxe.info@gmail.com'))); ?>"><?php echo esc_html(antispambot(get_theme_mod('contact_email', 'mellluxe.info@gmail.com'))); ?></a>
                <span>Handcrafted in Norfolk, United Kingdom</span>
            </div>
            <form class="ml-contact-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <input type="hidden" name="action" value="mellluxe_contact">
                <?php wp_nonce_field('mellluxe_contact', 'mellluxe_contact_nonce'); ?>
                <div class="ml-contact-field"><label for="ml-contact-name">Name</label>
                <input id="ml-contact-name" type="text" name="name" autocomplete="name" maxlength="120" required></div>
                <div class="ml-contact-field"><label for="ml-contact-email">Email</label>
                <input id="ml-contact-email" type="email" name="email" autocomplete="email" maxlength="254" required></div>
                <div class="ml-form-trap" aria-hidden="true"><label for="ml-contact-website">Leave this field empty</label><input id="ml-contact-website" name="website" type="text" tabindex="-1" autocomplete="off"></div>
                <label for="ml-contact-message">Message</label>
                <textarea id="ml-contact-message" name="message" rows="4" maxlength="5000" required></textarea>
                <button class="ml-button ml-button--light" type="submit">Send message <i data-lucide="arrow-right" aria-hidden="true"></i></button>
                <?php if (isset($_GET['contact']) && 'thanks' === $_GET['contact']) : ?>
                    <p class="ml-form-note" role="status">Thank you. Your message is on its way.</p>
                <?php elseif (isset($_GET['contact']) && 'invalid' === $_GET['contact']) : ?>
                    <p class="ml-form-note" role="alert">Please complete every field with a valid email address.</p>
                <?php elseif (isset($_GET['contact']) && 'failed' === $_GET['contact']) : ?>
                    <p class="ml-form-note" role="alert">The message could not be sent. Please email us directly.</p>
                <?php elseif (isset($_GET['contact']) && 'limited' === $_GET['contact']) : ?>
                    <p class="ml-form-note" role="alert">Please wait a minute before sending another message.</p>
                <?php endif; ?>
            </form>
        </section>


        <div class="ml-footer__main">
            <div class="ml-footer__brand">
                <a href="<?php echo esc_url(home_url('/')); ?>" aria-label="Mell Luxe home">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/images/System Images/new-logo.png'); ?>" alt="Mell Luxe" width="800" height="800">
                </a>
                <p>Small-batch skincare made for slower, richer everyday rituals.</p>
                <p>Luxury vegan beauty products, handcrafted with love and sustainable practices.</p>
                <nav class="range-social" aria-label="Find Mell Luxe">
                    <a href="https://www.instagram.com/mell_luxe/">Instagram</a>
                    <a href="https://facebook.com/61563792317066">Facebook</a>
                    <a href="https://www.tiktok.com/@mell.luxe">TikTok</a>
                    <a href="https://www.ebay.co.uk/sch/i.html?_ssn=mell_luxe">eBay</a>
                    <a href="https://mellluxe.etsy.com/">Etsy</a>
                </nav>
            </div>

            <nav class="ml-footer__links" aria-label="Shop links">
                <h3>Shop</h3>
                <a href="<?php echo esc_url(class_exists('WooCommerce') ? wc_get_page_permalink('shop') : home_url('/shop/')); ?>">All products</a>
                <a href="<?php echo esc_url(home_url('/gift-card/')); ?>">Gift sets</a>
                <a href="<?php echo esc_url(home_url('/botanics/')); ?>">Botanics</a>
                <a href="<?php echo esc_url(home_url('/cart/')); ?>">Shopping bag</a>
            </nav>

            <nav class="ml-footer__links" aria-label="Company links">
                <h3>Mell Luxe</h3>
                <a href="<?php echo esc_url(home_url('/about/')); ?>">Our story</a>
                <a href="<?php echo esc_url(home_url('/blog/')); ?>">Journal</a>
                <a href="<?php echo esc_url(home_url('/faq/')); ?>">FAQ</a>
                <a href="<?php echo esc_url(home_url('/my-account/')); ?>">My account</a>
            </nav>

            <nav class="ml-footer__links" aria-label="Customer care links">
                <h3>Customer care</h3>
                <a href="<?php echo esc_url(home_url('/shipping-and-returns/')); ?>">Shipping &amp; returns</a>
                <a href="<?php echo esc_url(home_url('/terms-and-privacy/')); ?>">Terms &amp; privacy</a>
                <a href="<?php echo esc_url(home_url('/cookie-policy/')); ?>">Cookie policy</a>
                <a href="mailto:<?php echo esc_attr(antispambot(get_theme_mod('contact_email', 'mellluxe.info@gmail.com'))); ?>"><?php echo esc_html(antispambot(get_theme_mod('contact_email', 'mellluxe.info@gmail.com'))); ?></a>
            </nav>
        </div>

        <div class="ml-footer__bottom">
            <p>&copy; <?php echo esc_html(wp_date('Y')); ?> Mell Luxe. All rights reserved.</p>
            <p>Vegan botanical skincare, thoughtfully made in the UK.</p>
        </div>
    </footer>
</div>

<?php wp_footer(); ?>
</body>
</html>
