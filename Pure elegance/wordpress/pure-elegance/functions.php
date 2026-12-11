<?php
if (!defined('ABSPATH')) exit;

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form','gallery','caption','style','script'));
});
function ews_register() {
    register_post_type('ews_product', array('labels'=>array('name'=>'Products','singular_name'=>'Product','add_new_item'=>'Add New Product','edit_item'=>'Edit Product'), 'public'=>true,'show_in_rest'=>true,'has_archive'=>'collection','rewrite'=>array('slug'=>'product','with_front'=>false),'menu_icon'=>'dashicons-cart','supports'=>array('title','editor','excerpt','thumbnail','page-attributes')));
    register_taxonomy('ews_category','ews_product',array('labels'=>array('name'=>'Product Categories','singular_name'=>'Product Category'),'public'=>true,'hierarchical'=>true,'show_in_rest'=>true,'show_admin_column'=>true,'rewrite'=>array('slug'=>'product-category','with_front'=>false)));
}
add_action('init','ews_register');
add_action('after_switch_theme',function(){ ews_register(); flush_rewrite_rules(); });
function pe_stores(){ return array('A'=>'Amazon','T'=>'TikTok','E'=>'eBay','W'=>'Walmart'); }
function ews_param($key){return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : '';}
function ews_meta($id,$key){return get_post_meta($id,'_ews_'.$key,true);}
function ews_store($id){$s=ews_meta($id,'store');return isset(pe_stores()[$s])?$s:'A';}
function ews_store_name($s){return pe_stores()[$s]??'Store';}
function ews_collection($args=array()){return add_query_arg($args,get_post_type_archive_link('ews_product'));}
function ews_products($args=array(),$limit=-1){return get_posts(array_merge(array('post_type'=>'ews_product','post_status'=>'publish','posts_per_page'=>$limit,'orderby'=>array('menu_order'=>'ASC','date'=>'DESC','ID'=>'ASC'),'suppress_filters'=>false),$args));}
function ews_categories(){$t=get_terms(array('taxonomy'=>'ews_category','hide_empty'=>true));return is_wp_error($t)?array():$t;}
function ews_terms($id){$t=get_the_terms($id,'ews_category');return is_array($t)?$t:array();}
function pe_page_url($slug){$p=get_page_by_path($slug);return $p?get_permalink($p):home_url('/'.$slug.'/');}
function pe_seed_link($index){$p=ews_products(array('meta_key'=>'_ews_seed','meta_value'=>'source-v1-'.absint($index)),1);return $p?get_permalink($p[0]):ews_collection();}
function ews_image($id){return get_the_post_thumbnail_url($id,'large')?:ews_meta($id,'image')?:get_theme_file_uri('assets/product-unavailable.svg');}
function ews_picture($id){?><img src="<?php echo esc_url(ews_image($id)); ?>" alt="<?php echo esc_attr(get_the_title($id)); ?>" loading="lazy"><?php }
function ews_price_html($id,$class='price'){$p=ews_meta($id,'price');?><span class="<?php echo esc_attr($class); ?>"><?php echo $p!==''?'$'.esc_html(number_format_i18n((float)$p,2)):'Check retailer price'; ?></span><?php }
function ews_rating($id){$r=ews_meta($id,'rating');if($r!==''){?><div class="stars">★ <?php echo esc_html($r); ?> / 5</div><?php }}
function pe_stock($id){$in=ews_meta($id,'stock')!=='out';?><span class="stock <?php echo $in?'available':'sold-out'; ?>"><?php echo $in?'In stock':'Out of stock'; ?></span><?php }
function ews_buy($id){
    $url=esc_url(ews_meta($id,'url'),array('http','https'));$s=ews_store($id);
    if(ews_meta($id,'stock')==='out'){?><button class="buy unavailable" disabled>Out of stock</button><?php }
    elseif($url){?><a class="buy <?php echo esc_attr($s); ?>" href="<?php echo $url; ?>" target="_blank" rel="sponsored nofollow noopener">Buy on <?php echo esc_html(ews_store_name($s)); ?></a><?php }
    elseif(is_singular('ews_product') && get_queried_object_id()===$id){?><span class="note">Shopping link coming soon.</span><?php }
    else{?><a class="buy <?php echo esc_attr($s); ?>" href="<?php echo esc_url(get_permalink($id)); ?>">View product →</a><?php }
}
function ews_card($id){$s=ews_store($id);?>
<article class="card rv in" data-product data-store="<?php echo esc_attr($s); ?>" data-price="<?php echo esc_attr(ews_meta($id,'price')); ?>" data-name="<?php echo esc_attr(get_the_title($id)); ?>" data-featured="<?php echo ews_meta($id,'featured')==='1'?'1':'0'; ?>" data-stock="<?php echo ews_meta($id,'stock')==='out'?'0':'1'; ?>" data-cats="<?php echo esc_attr(implode(' ',wp_list_pluck(ews_terms($id),'slug'))); ?>"><a class="pic" href="<?php echo esc_url(get_permalink($id)); ?>" style="background:<?php echo esc_attr(sanitize_hex_color(ews_meta($id,'color'))?:'#f4f7f5'); ?>"><span class="tag <?php echo esc_attr($s); ?>"><?php echo esc_html(ews_store_name($s)); ?></span><?php ews_picture($id); ?></a><div class="body"><h3><a href="<?php echo esc_url(get_permalink($id)); ?>"><?php echo esc_html(get_the_title($id)); ?></a></h3><?php pe_stock($id); ?><div class="meta"><?php ews_price_html($id); ?></div><?php ews_buy($id); ?></div></article>
<?php }
function pe_layout(){if(is_front_page())return 'index';if(is_singular('ews_product'))return 'product';foreach(array('about','contact','faq') as $p)if(is_page($p))return $p;return 'collection';}
add_action('wp_enqueue_scripts',function(){
    $v='1.0.0';$layout=pe_layout();
    wp_enqueue_style('pe-layout',get_theme_file_uri('assets/'.$layout.'.css'),array(),$v);
    wp_enqueue_style('pe-site',get_theme_file_uri('site.css'),array('pe-layout'),$v);
    wp_enqueue_style('pe-fonts',get_theme_file_uri('assets/fonts/fonts.css'),array(),$v);
    wp_enqueue_style('pe-theme',get_stylesheet_uri(),array('pe-site'),$v);
    wp_enqueue_script('pe-catalog',get_theme_file_uri('assets/catalog-ui.js'),array(),$v,true);
    wp_localize_script('pe-catalog','peConfig',array('collection'=>ews_collection(),'stores'=>pe_stores()));
    foreach(array('motion','navigation') as $s)wp_enqueue_script('pe-'.$s,get_theme_file_uri($s.'.js'),array('pe-catalog'),$v,true);
    if(is_front_page())wp_enqueue_script('pe-carousel',get_theme_file_uri('carousel.js'),array(),$v,true);
    if(is_post_type_archive('ews_product')||is_tax('ews_category'))wp_enqueue_script('pe-filters',get_theme_file_uri('filters.js'),array('pe-catalog'),$v,true);
});
require_once get_theme_file_path('inc/product-admin.php');
require_once get_theme_file_path('inc/setup.php');
require_once get_theme_file_path('inc/contact.php');
add_action('save_post_ews_product',function($id){
    if(!isset($_POST['ews_nonce'])||!is_string($_POST['ews_nonce'])||!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['ews_nonce'])),'ews_save')||wp_is_post_autosave($id)||wp_is_post_revision($id)||!current_user_can('edit_post',$id))return;
    foreach(array('store','url','price','rating','image','color','emoji','featured','stock') as $k){
        $v=isset($_POST['ews_'.$k])&&is_string($_POST['ews_'.$k])?sanitize_text_field(wp_unslash($_POST['ews_'.$k])):'';
        if($k==='store')$v=isset(pe_stores()[$v])?$v:'A';
        if($k==='url'||$k==='image')$v=esc_url_raw($v,array('http','https'));
        if($k==='color')$v=sanitize_hex_color($v)?:'';
        if($k==='price'||$k==='rating')$v=$v!==''&&is_numeric($v)?(string)max(0,min($k==='rating'?5:99999999,(float)$v)):'';
        if($k==='featured')$v=$v==='1'?'1':'';
        if($k==='stock')$v=$v==='out'?'out':'in';
        update_post_meta($id,'_ews_'.$k,$v);
    }
});
