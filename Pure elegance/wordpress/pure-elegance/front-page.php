<?php get_header(); ?>
<main id="top">
      <!-- 1. Hero -->
      <!-- 1. Hero -->
      <div class="wrap">
        <section class="hero-full" aria-label="Featured marketplaces" aria-roledescription="carousel">
          <div class="hero-slides" aria-hidden="true">
 <img class="hero-slide is-active" src="<?php echo esc_url(get_theme_file_uri('amazon_hero.png')); ?>" alt="" fetchpriority="high">
 <img class="hero-slide" src="<?php echo esc_url(get_theme_file_uri('tiktok_hero.jpg')); ?>" alt="">
 <img class="hero-slide" src="<?php echo esc_url(get_theme_file_uri('ebay_hero.jpg')); ?>" alt="">
</div>
          <div class="hero-overlay"></div>
          <div class="hero-inner">
            <div class="hero-copy rv">
              <h1>Everyday finds, <em>worth</em> buying.</h1>
              <p>
                Explore our Amazon, TikTok and eBay picks, all in one place.
              </p>
              <div class="ctas">
                <a class="btn light" href="<?php echo esc_url(ews_collection(array('store'=>'A'))); ?>">Browse Amazon collection</a>
                <a class="btn outline" href="#stores">Explore stores</a>
              </div>
            </div>
          </div>
        <div class="hero-controls">
 <div class="hero-pagination" role="group" aria-label="Choose a banner">
  <button type="button" class="slide-dot" aria-label="Show Amazon banner" aria-pressed="true" data-slide="0"><span class="dot-mark" aria-hidden="true"></span></button>
  <button type="button" class="slide-dot" aria-label="Show TikTok banner" aria-pressed="false" data-slide="1"><span class="dot-mark" aria-hidden="true"></span></button>
  <button type="button" class="slide-dot" aria-label="Show eBay banner" aria-pressed="false" data-slide="2"><span class="dot-mark" aria-hidden="true"></span></button>
 </div>
 <button type="button" class="slide-toggle" aria-label="Pause slideshow" aria-pressed="false">Pause</button>
</div>
</section>

        <div class="stats rv">
          <div><b><?php echo esc_html(wp_count_posts("ews_product")->publish); ?></b><span>Handpicked products</span></div>
          <div><b>3</b><span>Store categories</span></div>
          <div><b><?php echo esc_html(count(array_filter(ews_products(),function($p){return ews_meta($p->ID,"stock")!=="out";}))); ?></b><span>Available products</span></div>
          <div><b>1 click</b><span>To explore each product</span></div>
        </div>
      </div>
<section class="marketplaces" id="stores" aria-labelledby="stores-heading">
 <div class="wrap">
  <div class="market-heading">
   <span class="label">Shop by marketplace</span>
   <h2 id="stores-heading">Your favorite stores.<br><em>One place to explore.</em></h2>
   <p>Discover our latest collections across your favorite marketplaces.</p>
  </div>
  <div class="market-grid">
   <a class="market-card market-tiktok" href="<?php echo esc_url(ews_collection(array('store'=>'T'))); ?>"><span class="market-symbol" aria-hidden="true">♪</span><h3>TikTok</h3><p>Discover our latest finds on TikTok.</p><span class="market-link">Explore collection ↗</span></a>
   <a class="market-card market-amazon" href="<?php echo esc_url(ews_collection(array('store'=>'A'))); ?>"><span class="market-symbol" aria-hidden="true">a<span class="amazon-smile">⌣</span></span><h3>Amazon</h3><p>Discover our Amazon collection right here.</p><span class="market-link">Browse Amazon collection <span aria-hidden="true">↗</span></span></a>
   <a class="market-card market-ebay" href="<?php echo esc_url(ews_collection(array('store'=>'E'))); ?>"><span class="market-symbol ebay-word" aria-hidden="true"><i>e</i><i>b</i><i>a</i><i>y</i></span><h3>eBay</h3><p>More ways to shop our collection.</p><span class="market-link">Explore collection ↗</span></a>
  </div>
 </div>
</section>

<?php $spotlight=ews_products(array('meta_key'=>'_ews_featured','meta_value'=>'1'),1); if($spotlight){$pick=$spotlight[0]->ID; ?>
<section style="padding-top:88px"><div class="wrap"><div class="feature rv"><div class="well"><?php ews_picture($pick); ?></div><div class="txt"><span class="label">Editor's pick · <?php echo esc_html(ews_store_name(ews_store($pick))); ?></span><h2><?php echo esc_html(get_the_title($pick)); ?></h2><p><?php echo esc_html(wp_trim_words(get_post_field('post_excerpt',$pick)?:wp_strip_all_tags(preg_replace('/<[^>]+>/', ' ', get_post_field('post_content',$pick))),35)); ?></p><p><?php pe_stock($pick); ?></p><div class="row"><?php ews_price_html($pick); ?><a class="btn" href="<?php echo esc_url(get_permalink($pick)); ?>">View product →</a></div></div></div></div></section><?php } ?>
      <!-- 3. Shop: categories + trending -->
      <section id="shop" style="padding-top: 0">
        <div class="wrap">
          <div class="sec-head rv">
            <div>
              <span class="label">Shop</span>
              <h2>Trending picks</h2>
              <p>Our top picks, handpicked for you.</p>
            </div>
            <div class="seg" role="group" aria-label="Filter by store">
              <button aria-pressed="true" data-f="all">All</button>
              <button aria-pressed="false" data-f="A">Amazon</button>
              <button aria-pressed="false" data-f="T">TikTok</button><button aria-pressed="false" data-f="E">eBay</button>
            </div>
          </div>
          <div class="cats rv" style="margin-bottom: 32px"><?php foreach(ews_categories() as $term){ ?><button class="cat" data-c="<?php echo esc_attr($term->slug); ?>"><?php echo esc_html($term->name); ?></button><?php } ?></div>
          <div class="toolbar">
            <span class="count" id="count"></span>
          </div>
          <div class="grid" id="grid"><?php foreach(ews_products() as $item) ews_card($item->ID); ?></div><p class="empty" id="empty" hidden>No products match these filters.</p>
        </div>
      </section>

      <!-- 4. How it works -->
      <section style="padding-top: 0">
        <div class="wrap">
          <div class="sec-head rv">
            <div>
              <span class="label">Process</span>
              <h2>How it works</h2>
            </div>
          </div>
          <div class="steps">
            <div class="step rv">
              <span class="n">1</span>
              <h3>Browse our picks</h3>
              <p>Filter by store or category and compare prices.</p>
            </div>
            <div class="step rv" style="--d: 0.1s">
              <span class="n">2</span>
              <h3>Explore the details</h3>
              <p>Open a product page to see its features and specifications.</p>
            </div>
            <div class="step rv" style="--d: 0.2s">
              <span class="n">3</span>
              <h3>Find your fit</h3>
              <p>Compare product details and availability within our collection.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- 5. Reviews -->
      <section style="padding-top: 0">
        <div class="wrap">
          <div class="sec-head rv">
            <div>
              <span class="label">Reviews</span>
              <h2>What our customers say</h2>
            </div>
          </div>
          <div class="reviews">
            <blockquote class="rv">
              <div class="stars">★★★★★</div>
              <q
                >Love the variety and quality. Pure Elegance makes shopping
                so easy.</q
              ><cite>James T.</cite>
            </blockquote>
            <blockquote class="rv" style="--d: 0.1s">
              <div class="stars">★★★★★</div>
              <q
                >Great prices and excellent customer service. I’ll definitely be
                shopping again!</q
              ><cite>Carlos R.</cite>
            </blockquote>
            <blockquote class="rv" style="--d: 0.2s">
              <div class="stars">★★★★★</div>
              <q
                >Amazing products and super fast shipping! I always find what I
                need here.</q
              ><cite>Sarah M.</cite>
            </blockquote>
          </div>
        </div>
      </section>

      <!-- 6. Why us -->
      <section id="about" style="padding-top: 0">
        <div class="wrap">
          <div class="sec-head rv">
            <div>
              <span class="label">Why us</span>
              <h2>Shopping, simplified.</h2>
            </div>
          </div>
          <div class="why">
            <div class="rv">
              <span class="n">01</span>
              <h3>Clear availability</h3>
              <p>See which products are available before exploring their details.</p>
            </div>
            <div class="rv" style="--d: 0.08s">
              <span class="n">02</span>
              <h3>Curated products</h3>
              <p>Quality picks for better living.</p>
            </div>
            <div class="rv" style="--d: 0.16s">
              <span class="n">03</span>
              <h3>Trusted brands</h3>
              <p>Products from established sellers.</p>
            </div>
            <div class="rv" style="--d: 0.24s">
              <span class="n">04</span>
              <h3>Real support</h3>
              <p>Questions? We reply within one business day.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- 7. FAQ -->
      <section id="faq" style="padding-top: 0">
        <div class="wrap">
          <div class="faq">
            <h2 class="rv">Common questions</h2>
            <div class="rv" style="--d: 0.1s">
              <details>
                <summary>Can I place an order here?</summary>
                <p>
                  You can browse products and specifications here. Online checkout is not currently available.
                </p>
              </details>
              <details>
                <summary>Can I browse for free?</summary>
                <p>
                  Yes. Exploring the Pure Elegance collection is free.
                </p>
              </details>
              <details>
                <summary>How do I check availability?</summary>
                <p>Available products are marked In stock. Other products are marked Out of stock.</p>
              </details>
              <details>
                <summary>How do I contact you?</summary>
                <p>
                  Contact details will be added soon. In the meantime, explore our product information and FAQs.
                </p>
              </details>
            </div>
          </div>
        </div>
      </section>

      <!-- 8. Newsletter -->
      <section style="padding-top: 0">
        <div class="wrap">
          <div class="news rv">
            <div>
              <h2>Discover your next favorite</h2>
              <p>Browse the latest additions to our collection.</p>
            </div>
            <a class="btn" href="<?php echo esc_url(ews_collection(array())); ?>">Explore the latest picks →</a>
          </div>
        </div>
      </section>

      <!-- 9. Closing CTA -->
      <section id="contact" class="closing-section" aria-labelledby="closing-heading">
 <div class="wrap">
  <div class="closing-panel">
   <div class="closing-copy">
    <span class="closing-eyebrow"><span></span> A little discovery. A great find.</span>
    <h2 id="closing-heading">Good finds.<br><em>Great possibilities.</em></h2>
    <p>Practical picks, ready for your next project. Explore our Regin smoke emitters and find the right fit.</p>
    <div class="closing-actions"><a class="btn closing-primary" href="<?php echo esc_url(ews_collection(array('store'=>'A'))); ?>">Explore our collection <span aria-hidden="true">↗</span></a><a class="closing-secondary" href="<?php echo esc_url(ews_collection(array())); ?>">Browse all products <span aria-hidden="true">→</span></a></div>
    <div class="closing-footnote">Discover more, right here at Pure Elegance.</div>
   </div>
   <?php if($spotlight){ ?><a class="closing-product" href="<?php echo esc_url(get_permalink($pick)); ?>" aria-label="<?php echo esc_attr(get_the_title($pick)); ?>">
    <div class="closing-product-top"><span>THE PRACTICAL PICK</span><span class="closing-stock"><?php pe_stock($pick); ?></span></div>
    <div class="closing-image"><?php ews_picture($pick); ?></div>
    <div class="closing-product-bottom"><div><span><?php echo esc_html(ews_store_name(ews_store($pick))); ?></span><h3><?php echo esc_html(get_the_title($pick)); ?></h3></div><span class="closing-arrow" aria-hidden="true">↗</span></div>
   </a><?php } ?>
  </div>
 </div>
</section>
    </main>
<?php get_footer(); ?>