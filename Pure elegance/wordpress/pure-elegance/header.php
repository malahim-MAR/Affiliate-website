<!doctype html>
<html <?php language_attributes(); ?>><head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?><a class="screen-reader-text skip-link" href="#pe-content-start">Skip to content</a>
<?php if(is_front_page()){ ?>
    <div class="announcement"><div class="wrap"><span class="announcement-copy">Discover the Pure Elegance collection.</span><div class="social-icons announcement-social" role="group" aria-label="Social media — links coming soon"><span class="social-icon" role="img" aria-label="Instagram — coming soon" title="Instagram — coming soon"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="17.5" cy="6.5" r="1"/></svg></span><span class="social-icon" role="img" aria-label="Facebook — coming soon" title="Facebook — coming soon"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 22v-9h3l.5-4H14V7c0-1.2.4-2 2-2h2V1.5c-.8-.1-1.8-.3-3-.3-3 0-5 1.9-5 5.3V9H7v4h3v9z"/></svg></span><span class="social-icon" role="img" aria-label="TikTok — coming soon" title="TikTok — coming soon"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.5 2c.4 2.5 1.8 4 4.5 4.3v3.5a9 9 0 0 1-4.5-1.4V16a6 6 0 1 1-5.2-5.9v3.6a2.5 2.5 0 1 0 1.7 2.4V2z"/></svg></span></div></div></div>

    <header>
      <div class="wrap">
        <a class="logo" href="<?php echo esc_url(home_url('/')); ?>"><img src="<?php echo esc_url(get_theme_file_uri('logo.webp')); ?>" alt="Pure Elegance" width="330" height="146"></a>
        <nav>
          <a href="#top">Home</a>
          <a href="<?php echo esc_url(ews_collection(array())); ?>">Shop</a><a href="#stores">Stores</a>
          <a href="<?php echo esc_url(pe_page_url('about')); ?>">About us</a>
          <a href="<?php echo esc_url(pe_page_url('faq')); ?>">FAQs</a>
          <a href="<?php echo esc_url(pe_page_url('contact')); ?>">Contact</a>
        </nav>
        <label class="search">
          <svg
            width="16"
            height="16"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
          >
            <circle cx="11" cy="11" r="7" />
            <path d="m20 20-3.5-3.5" />
          </svg>
          <input
            id="q"
            type="search"
            placeholder="Search products"
            aria-label="Search products"
          />
        </label>
      </div>
    </header><?php }else{ ?>
<div class="announcement"><div class="wrap"><span class="announcement-copy">Discover the Pure Elegance collection.</span><div class="social-icons announcement-social" role="group" aria-label="Social media — links coming soon"><span class="social-icon" role="img" aria-label="Instagram — coming soon" title="Instagram — coming soon"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="17.5" cy="6.5" r="1"/></svg></span><span class="social-icon" role="img" aria-label="Facebook — coming soon" title="Facebook — coming soon"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 22v-9h3l.5-4H14V7c0-1.2.4-2 2-2h2V1.5c-.8-.1-1.8-.3-3-.3-3 0-5 1.9-5 5.3V9H7v4h3v9z"/></svg></span><span class="social-icon" role="img" aria-label="TikTok — coming soon" title="TikTok — coming soon"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.5 2c.4 2.5 1.8 4 4.5 4.3v3.5a9 9 0 0 1-4.5-1.4V16a6 6 0 1 1-5.2-5.9v3.6a2.5 2.5 0 1 0 1.7 2.4V2z"/></svg></span></div></div></div>
<header>
<div class="wrap">
<a class="logo" href="<?php echo esc_url(home_url('/')); ?>"><img src="<?php echo esc_url(get_theme_file_uri('logo.webp')); ?>" alt="Pure Elegance" width="330" height="146"></a>
<nav><a href="<?php echo esc_url(home_url('/')); ?>">Home</a><a href="<?php echo esc_url(pe_page_url('about')); ?>">About us</a><a href="<?php echo esc_url(ews_collection(array())); ?>" id="nc">Shop</a><a href="<?php echo esc_url(ews_collection(array('store'=>'A'))); ?>">Amazon</a><a href="<?php echo esc_url(home_url('/') . '#stores'); ?>">TikTok</a><a href="<?php echo esc_url(home_url('/') . '#stores'); ?>">eBay</a><a href="<?php echo esc_url(pe_page_url('contact')); ?>">Contact</a><a href="<?php echo esc_url(pe_page_url('faq')); ?>">FAQs</a></nav>
<form class="search" action="<?php echo esc_url(ews_collection(array())); ?>"><input type="hidden" name="post_type" value="ews_product"><input name="q" type="search" placeholder="Search products" aria-label="Search products" /><button aria-label="Search">Go</button></form>
</div>
</header><?php } ?><span id="pe-content-start" tabindex="-1"></span>