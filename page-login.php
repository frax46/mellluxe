<?php
/** Template Name: Login Page */
if (is_user_logged_in()) { wp_safe_redirect(home_url('/my-account/')); exit; }
get_header();
?>
<main id="primary" class="site-main ml-auth-page">
    <section class="ml-auth-layout">
        <div class="ml-auth-layout__media"><img src="<?php echo esc_url(get_template_directory_uri() . '/images/generated/mellluxe-2026/mellluxe-ritual-portrait.webp'); ?>" alt="Mell Luxe serum and cream ritual" width="960" height="1200"></div>
        <div class="ml-auth-layout__form">
            <span class="ml-kicker">Your account</span><h1>Welcome back.</h1><p>Sign in to your Mell Luxe account to see orders and manage your details.</p>
            <?php
            $member_login = false;
            while (have_posts()) : the_post();
                $member_login = has_shortcode(get_the_content(), 'ultimatemember') && shortcode_exists('ultimatemember');
                if ($member_login || has_shortcode(get_the_content(), 'woocommerce_my_account')) {
                    the_content();
                } else {
                    if (!has_shortcode(get_the_content(), 'ultimatemember')) {
                        the_content();
                    }
                    wp_login_form(array('redirect' => home_url('/my-account/'), 'label_username' => __('Email or username', 'mellluxe'), 'label_log_in' => __('Sign in', 'mellluxe'), 'remember' => true));
                }
            endwhile;
            ?>
            <?php if (!$member_login) : ?>
            <div class="ml-auth-links"><a href="<?php echo esc_url(wp_lostpassword_url()); ?>">Forgotten password?</a><a href="<?php echo esc_url(home_url('/register/')); ?>">Create an account</a></div>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php get_footer(); ?>
