<?php if(is_front_page()){ ?><footer>
      <div class="wrap">
        <div class="fgrid">
          <div>
            <a class="logo" href="<?php echo esc_url(home_url('/')); ?>"><img src="<?php echo esc_url(get_theme_file_uri('logo.webp')); ?>" alt="Pure Elegance" width="330" height="146"></a>
            <p>Discover our affiliate picks from Amazon, eBay, and TikTok.</p>
          </div>
          <div>
            <h4>Shop</h4>
            <a href="<?php echo esc_url(ews_collection(array('store'=>'A'))); ?>">Amazon</a>
            <a href="<?php echo esc_url(home_url('/') . '#stores'); ?>">TikTok</a><a href="<?php echo esc_url(home_url('/') . '#stores'); ?>">eBay</a>
            <a href="<?php echo esc_url(ews_collection(array())); ?>">All picks</a>
          </div>
          <div>
            <h4>Company</h4>
            <a href="<?php echo esc_url(pe_page_url('about')); ?>">About us</a>
            <a href="<?php echo esc_url(pe_page_url('contact')); ?>">Contact</a>
            <a href="<?php echo esc_url(pe_page_url('faq')); ?>">FAQs</a>
          </div>
          <div class="connect-column"><h4>Lets connect</h4><p>Find your next everyday favorite.</p><div class="social-icons footer-social" role="group" aria-label="Social media — links coming soon"><span class="social-icon" role="img" aria-label="Instagram — coming soon" title="Instagram — coming soon"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="17.5" cy="6.5" r="1"/></svg></span><span class="social-icon" role="img" aria-label="Facebook — coming soon" title="Facebook — coming soon"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 22v-9h3l.5-4H14V7c0-1.2.4-2 2-2h2V1.5c-.8-.1-1.8-.3-3-.3-3 0-5 1.9-5 5.3V9H7v4h3v9z"/></svg></span><span class="social-icon" role="img" aria-label="TikTok — coming soon" title="TikTok — coming soon"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.5 2c.4 2.5 1.8 4 4.5 4.3v3.5a9 9 0 0 1-4.5-1.4V16a6 6 0 1 1-5.2-5.9v3.6a2.5 2.5 0 1 0 1.7 2.4V2z"/></svg></span></div></div>
        </div>
        <div class="legal">
          <span>© <?php echo esc_html(wp_date("Y")); ?> Pure Elegance. All rights reserved.</span>
          <span>Pure Elegance</span>
        </div>
      </div>
    </footer><?php }else{ ?><footer>
<div class="wrap">
<div class="fcols">
<div><a class="logo" href="<?php echo esc_url(home_url('/')); ?>"><img src="<?php echo esc_url(get_theme_file_uri('logo.webp')); ?>" alt="Pure Elegance" width="330" height="146"></a><p style="margin-top:8px">Discover our affiliate picks from Amazon, eBay, and TikTok.</p></div>
<div><h4>Shop</h4><a href="<?php echo esc_url(ews_collection(array('store'=>'A'))); ?>">Amazon</a><a href="<?php echo esc_url(home_url('/') . '#stores'); ?>">TikTok</a><a href="<?php echo esc_url(home_url('/') . '#stores'); ?>">eBay</a><a href="<?php echo esc_url(ews_collection(array())); ?>">All picks</a></div>
<div><h4>Company</h4><a href="<?php echo esc_url(pe_page_url('about')); ?>">About us</a><a href="<?php echo esc_url(pe_page_url('contact')); ?>">Contact</a><a href="<?php echo esc_url(pe_page_url('faq')); ?>">FAQs</a></div>
<div class="connect-column"><h4>Lets connect</h4><p>Find your next everyday favorite.</p><div class="social-icons footer-social" role="group" aria-label="Social media — links coming soon"><span class="social-icon" role="img" aria-label="Instagram — coming soon" title="Instagram — coming soon"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="17.5" cy="6.5" r="1"/></svg></span><span class="social-icon" role="img" aria-label="Facebook — coming soon" title="Facebook — coming soon"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 22v-9h3l.5-4H14V7c0-1.2.4-2 2-2h2V1.5c-.8-.1-1.8-.3-3-.3-3 0-5 1.9-5 5.3V9H7v4h3v9z"/></svg></span><span class="social-icon" role="img" aria-label="TikTok — coming soon" title="TikTok — coming soon"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.5 2c.4 2.5 1.8 4 4.5 4.3v3.5a9 9 0 0 1-4.5-1.4V16a6 6 0 1 1-5.2-5.9v3.6a2.5 2.5 0 1 0 1.7 2.4V2z"/></svg></span></div></div>
</div>
<div class="fbot"><p>© <?php echo esc_html(wp_date("Y")); ?> Pure Elegance. All rights reserved.</p><p>Pure Elegance</p></div>
</div>
</footer><?php } wp_footer(); ?></body></html>