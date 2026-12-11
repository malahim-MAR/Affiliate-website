<?php
if(!defined('ABSPATH'))exit;
add_action('admin_menu',function(){add_theme_page('Pure Elegance Setup','Pure Elegance Setup','manage_options','pe-setup','pe_setup_page');});
function pe_setup_page(){if(!current_user_can('manage_options'))return;?><div class="wrap"><h1>Pure Elegance Setup</h1><?php if(ews_param('done')){?><div class="notice notice-success"><p>Setup complete. Existing pages and imported products were preserved.</p></div><?php } ?><p>Create About, Contact and FAQ pages and import the 14 products from the completed design. Imported products are published; affiliate links are left blank. Existing products using the reference theme's data keys remain compatible.</p><p>The supplied homepage design is used automatically. Edit marketing layout in front-page.php. Edit the content of About, Contact and FAQ in Pages to replace their built-in design content, or leave their content blank to use the supplied layouts.</p><form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post"><input type="hidden" name="action" value="pe_setup"><?php wp_nonce_field('pe_setup');submit_button('Create pages and import starter products'); ?></form><p>Manage products under Products. Use Featured Image, categories and the Product data tabs. Contact messages are sent to the WordPress administration email; configure mail delivery and test before launch. No newsletter service or social accounts are connected.</p></div><?php }
add_action('admin_post_pe_setup',function(){
    if(!current_user_can('manage_options'))wp_die('Permission denied',403);
    check_admin_referer('pe_setup');
    foreach(array('about'=>'About us','contact'=>'Contact','faq'=>'FAQs') as $slug=>$title){if(!get_page_by_path($slug))wp_insert_post(array('post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title));}
    $rows=json_decode(file_get_contents(get_theme_file_path('inc/products.json')),true);
    foreach($rows as $i=>$row){
        $key='source-v1-'.$i;
        if(get_posts(array('post_type'=>'ews_product','post_status'=>'any','meta_key'=>'_ews_seed','meta_value'=>$key,'numberposts'=>1,'fields'=>'ids')))continue;
        $id=wp_insert_post(array('post_type'=>'ews_product','post_status'=>'publish','post_title'=>$row['title'],'post_content'=>$row['description'],'menu_order'=>$i),true);
        if(is_wp_error($id)||!$id)continue;
        update_post_meta($id,'_ews_seed',$key);
        foreach(array('store','price','emoji','color','url','stock','featured') as $k)update_post_meta($id,'_ews_'.$k,$row[$k]);
        update_post_meta($id,'_ews_image',get_theme_file_uri($row['image']));
        $terms=array();foreach($row['categories'] as $slug=>$name){$term=term_exists($slug,'ews_category');if(!$term)$term=wp_insert_term($name,'ews_category',array('slug'=>$slug));if(!is_wp_error($term))$terms[]=(int)(is_array($term)?$term['term_id']:$term);}
        wp_set_object_terms($id,$terms,'ews_category');
    }
    flush_rewrite_rules();
    wp_safe_redirect(add_query_arg('done','1',admin_url('themes.php?page=pe-setup')));exit;
});
add_action('admin_notices',function(){if(!current_user_can('manage_options'))return;$s=get_current_screen();if($s&&$s->id==='themes'){?><div class="notice notice-info"><p>Pure Elegance: <a href="<?php echo esc_url(admin_url('themes.php?page=pe-setup')); ?>">Open theme setup</a> to create pages and import your starter catalog.</p></div><?php }});
