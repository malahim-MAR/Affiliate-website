<?php
if (!defined('ABSPATH')) exit;

// Keep the classic product editor, without changing the editor for normal posts/pages.
add_filter('use_block_editor_for_post_type', function($enabled, $type) {
    return $type === 'ews_product' ? false : $enabled;
}, 20, 2);

add_action('add_meta_boxes_ews_product', function() {
    add_meta_box('ews_affiliate', 'Product data — Affiliate product', 'ews_fields', 'ews_product', 'normal', 'high');
    add_meta_box('ews_store_summary', 'Affiliate store', 'ews_store_summary', 'ews_product', 'side', 'high');
});

add_action('admin_enqueue_scripts', function($hook) {
    $screen = get_current_screen();
    if (!$screen || $screen->post_type !== 'ews_product') return;
    wp_enqueue_style('ews-product-admin', get_theme_file_uri('assets/product-admin.css'), array(), '1.1.0');
    if (in_array($hook, array('post.php','post-new.php'), true)) {
        wp_enqueue_script('ews-product-admin', get_theme_file_uri('assets/product-admin.js'), array(), '1.1.0', true);
    }
});

function ews_admin_field($id, $key, $label, $type, $help, $attributes = array()) {
    $field_id = 'ews_' . $key;
    ?>
    <div class="ews-admin-field">
        <label for="<?php echo esc_attr($field_id); ?>"><?php echo esc_html($label); ?></label>
        <div class="ews-admin-input">
            <input class="regular-text" id="<?php echo esc_attr($field_id); ?>" name="<?php echo esc_attr($field_id); ?>" type="<?php echo esc_attr($type); ?>" value="<?php echo esc_attr(ews_meta($id, $key)); ?>" <?php foreach ($attributes as $attr => $value) { echo esc_attr($attr) . '="' . esc_attr($value) . '" '; } ?>>
            <p class="description"><?php echo esc_html($help); ?></p>
        </div>
    </div>
    <?php
}

function ews_fields($post) {
    wp_nonce_field('ews_save','ews_nonce');
    $id = $post->ID;
    $store = ews_store($id);
    ?>
    <div class="ews-admin-product" id="ews-product-data">
        <div class="ews-admin-type"><span class="dashicons dashicons-external" aria-hidden="true"></span> External / affiliate product <span class="description">No local checkout</span></div>
        <div class="ews-admin-layout">
            <div class="ews-admin-tabs" role="tablist" aria-label="Product data" hidden>
                <button type="button" role="tab" id="ews-tab-general" aria-controls="ews-panel-general" aria-selected="true"><span class="dashicons dashicons-admin-generic" aria-hidden="true"></span> General</button>
                <button type="button" role="tab" id="ews-tab-images" aria-controls="ews-panel-images" aria-selected="false" tabindex="-1"><span class="dashicons dashicons-format-image" aria-hidden="true"></span> Images</button>
                <button type="button" role="tab" id="ews-tab-display" aria-controls="ews-panel-display" aria-selected="false" tabindex="-1"><span class="dashicons dashicons-visibility" aria-hidden="true"></span> Display</button>
            </div>
            <div class="ews-admin-panels">
                <section class="ews-admin-panel" id="ews-panel-general" aria-labelledby="ews-tab-general">
                    <h3>General</h3>
                    <fieldset class="ews-admin-field ews-admin-retailer"><legend>Affiliate store</legend>
                        <div class="ews-store-options">
                            <label><input type="radio" name="ews_store" value="A" <?php checked($store,'A'); ?>> <strong>Amazon</strong></label>
                            <label><input type="radio" name="ews_store" value="W" <?php checked($store,'W'); ?>> <strong>Walmart</strong></label>
                            <?php foreach(array('T'=>'TikTok','E'=>'eBay') as $code=>$name){ ?><label><input type="radio" name="ews_store" value="<?php echo esc_attr($code); ?>" <?php checked($store,$code); ?>> <strong><?php echo esc_html($name); ?></strong></label><?php } ?><p class="description">Choose one retailer. This controls the store badge, collection and purchase button.</p>
                        </div>
                    </fieldset>
                    <?php ews_admin_field($id,'url','Affiliate product URL','url','Paste the full retailer or affiliate tracking URL. The purchase button opens this link in a new tab.'); ?>
                    <?php ews_admin_field($id,'price','Display price ($)','number','Optional. Leave blank to display Check retailer price.',array('min'=>'0','step'=>'0.01')); ?>
                    <div class="ews-admin-field"><label for="ews_stock">Availability</label><select id="ews_stock" name="ews_stock"><option value="in" <?php selected(ews_meta($id,'stock'),'in'); ?>>In stock</option><option value="out" <?php selected(ews_meta($id,'stock'),'out'); ?>>Out of stock</option></select></div>
                    <?php ews_admin_field($id,'rating' ,'Verified rating (0–5)','number','Optional. Enter only a verified rating.',array('min'=>'0','max'=>'5','step'=>'0.01')); ?>
                    <div class="ews-admin-field"><span>Button preview</span><div><span class="ews-retailer-preview <?php echo esc_attr($store); ?>" data-ews-preview>Buy on <?php echo esc_html(ews_store_name($store)); ?> <span class="dashicons dashicons-external" aria-hidden="true"></span></span></div></div>
                </section>
                <section class="ews-admin-panel" id="ews-panel-images" aria-labelledby="ews-tab-images">
                    <h3>Images</h3>
                    <p>Use the standard Featured Image panel to upload or replace your main product image. It takes priority over the external image URL.</p>
                    <?php ews_admin_field($id,'image','External image URL','url','Optional fallback image when no Featured Image is set.'); ?>
                    <?php ews_admin_field($id,'color','Fallback background','text','Optional hexadecimal color, e.g. #f4f7f5.'); ?>
                    <?php ews_admin_field($id,'emoji','Fallback emoji','text','Optional placeholder when no image is available.'); ?>
                </section>
                <section class="ews-admin-panel" id="ews-panel-display" aria-labelledby="ews-tab-display">
                    <h3>Display</h3>
                    <div class="ews-admin-field"><span>Homepage spotlight</span><label><input type="checkbox" name="ews_featured" value="1" <?php checked(ews_meta($id,'featured'),'1'); ?>> Feature this product on the homepage</label></div>
                    <p>Use Product Categories to organize the catalog, the Excerpt box for your short description, and the Order field under Page Attributes to change product order.</p>
                </section>
            </div>
        </div>
    </div>
    <?php
}

function ews_store_summary($post) {
    $store = ews_store($post->ID);
    ?><p><strong>Selected store:</strong> <span class="ews-store-pill <?php echo esc_attr($store); ?>" data-ews-store-label><?php echo esc_html(ews_store_name($store)); ?></span></p><p class="description">Change this under Product data → General, then click Update or Publish.</p><?php
}

add_filter('manage_ews_product_posts_columns', function($columns) {
    $out = array();
    foreach ($columns as $key => $label) {
        $out[$key] = $label;
        if ($key === 'title') { $out['ews_store'] = 'Retailer'; $out['ews_price'] = 'Display price'; }
    }
    return $out;
});
add_action('manage_ews_product_posts_custom_column', function($column,$id) {
    if ($column === 'ews_store') {
        $s = ews_store($id);
        echo '<span class="ews-store-pill '.esc_attr($s).'">'.esc_html(ews_store_name($s)).'</span>';
    } elseif ($column === 'ews_price') {
        $price = ews_meta($id,'price');
        echo $price === '' ? '—' : '$'.esc_html(number_format((float)$price,2));
    }
},10,2);
add_action('restrict_manage_posts', function($type,$which) {
    if ($type !== 'ews_product' || $which !== 'top') return;
    $selected = ews_param('ews_admin_store');
    ?><label class="screen-reader-text" for="ews_admin_store">Filter by retailer</label><select id="ews_admin_store" name="ews_admin_store"><option value="">All retailers</option><option value="A" <?php selected($selected,'A'); ?>>Amazon</option><option value="W" <?php selected($selected,'W'); ?>>Walmart</option><?php foreach(array('T'=>'TikTok','E'=>'eBay') as $code=>$name){ ?><option value="<?php echo esc_attr($code); ?>" <?php selected($selected,$code); ?>><?php echo esc_html($name); ?></option><?php } ?></select><?php
},10,2);
add_action('pre_get_posts',function($query) {
    if (!is_admin() || !$query->is_main_query() || $query->get('post_type') !== 'ews_product') return;
    $store = ews_param('ews_admin_store');
    if (!in_array($store,array('A','W','T','E'),true)) return;
    $filter = array('key'=>'_ews_store','value'=>$store);
    $existing = $query->get('meta_query');
    $query->set('meta_query', $existing ? array('relation'=>'AND',$existing,$filter) : array($filter));
});
