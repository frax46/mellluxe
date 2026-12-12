<?php
defined('ABSPATH') || exit;
global $product;
if (!$product || !$product->is_visible()) return;
?>
<li <?php wc_product_class('ml-wc-product', $product); ?>>
    <?php
    do_action('woocommerce_before_shop_loop_item');
    do_action('woocommerce_before_shop_loop_item_title');
    ?>
    <div class="ml-wc-product__meta">
        <span><?php echo esc_html(wc_get_product_category_list($product->get_id(), ', ', '', '') ? wp_strip_all_tags(wc_get_product_category_list($product->get_id(), ', ')) : __('Botanical care', 'mellluxe')); ?></span>
    </div>
    <?php
    do_action('woocommerce_shop_loop_item_title');
    do_action('woocommerce_after_shop_loop_item_title');
    do_action('woocommerce_after_shop_loop_item');
    ?>
</li>
