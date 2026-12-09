<?php get_header(); ?>
<main id="top">
      <div class="wrap">
        <div class="hero">
          <div class="hl">
            <h1>Everyday finds worth buying.</h1>
            <p>
              We pick products from Amazon and Walmart, so you can
              compare quickly and check out on the store you trust.
            </p>
            <div class="doors">
              <a class="door a" href="<?php echo esc_url(ews_collection(array('store'=>'A'))); ?>"
                >
                <!-- <span class="big">📦</span> -->
                <div>
                  <h2>Amazon</h2>
                  <small>Tea, personal care and pantry staples.</small>
                </div>
                <b>Shop Amazon picks</b></a
              >
            </div>
            <!-- <ul class="trust">
              <li>Handpicked products</li>
              <li>Rated 4.7 stars</li>
              <li>Checkout on Amazon or Walmart</li>
            </ul> -->
          </div>
          <a class="door w" href="<?php echo esc_url(ews_collection(array('store'=>'W'))); ?>"
            >
            <!-- <span class="big">🛒</span> -->
            <!-- <div class="stack">
              <img
                src="https://daltonenterprise.livecloud360.com/wp-content/uploads/2026/10/Glittery-Holographic-Colour-and-Doodle-Art-Set.webp"
                alt=""
                onerror="this.remove()"
              /><img
                src="https://daltonenterprise.livecloud360.com/wp-content/uploads/2026/10/Clear-Storage-Bin-with-Navy-Lid.webp"
                alt=""
                onerror="this.remove()"
              /><img
                src="https://daltonenterprise.livecloud360.com/wp-content/uploads/2026/10/Spidey-Amazing-Friends-Kids-2-Piece-Twin-Reversible.webp"
                alt=""
                onerror="this.remove()"
              />
            </div> -->
            <div>
              <h2>Walmart</h2>
              <small>Home, kids and kitchen essentials.</small>
            </div>
            <b>Shop Walmart picks</b></a
          >
        </div>
      </div>

      <section class="sec" style="padding-bottom: 0">
        <div class="wrap">
          <div class="head">
            <div>
              <h2>Shop by category</h2>
              <p>Jump straight to what you need.</p>
            </div>
          </div>
          <div class="cats"><?php foreach (ews_categories() as $term) { $items=ews_products(array('tax_query'=>array(array('taxonomy'=>'ews_category','field'=>'term_id','terms'=>$term->term_id))),'1'); $img=$items?ews_image($items[0]->ID):''; ?><a class="cat ews-cat" href="<?php echo esc_url(ews_collection(array('ews_cat'=>$term->slug))); ?>"><span><?php if ($img) { ?><img src="<?php echo esc_url($img); ?>" alt="" loading="lazy"><?php } else { ?>🛍️<?php } ?></span><?php echo esc_html($term->name); ?></a><?php } ?></div>
        </div>
      </section>
      <section class="sec" id="shop">
        <div class="wrap">
          <div class="head">
            <div>
              <h2>Trending picks</h2>
              <p>Our top picks, handpicked for you.</p>
            </div>
            <div class="tabs" role="group" aria-label="Filter by store">
              <button aria-pressed="true" data-f="all">All</button
              ><button aria-pressed="false" data-f="A">Amazon</button
              ><button aria-pressed="false" data-f="W">Walmart</button>
            </div>
          </div>
          <div class="grid" id="grid"><?php $items=ews_products(); foreach($items as $item) ews_card($item->ID); if (!$items) echo '<p class="ews-empty">New products coming soon.</p>'; ?></div><p id="home-empty" hidden>No matching products.</p><p><a class="ews-detail" href="<?php echo esc_url(ews_collection()); ?>">View all products →</a></p>
        </div>
      </section>

      <?php $spot=ews_products(array('meta_key'=>'_ews_featured','meta_value'=>'1'),1); if ($spot) { $id=$spot[0]->ID; $store=ews_store($id); ?><section class="sec"><div class="wrap"><div class="spot"><a class="pic" href="<?php echo esc_url(get_permalink($id)); ?>"><?php ews_picture($id); ?></a><div class="t"><span class="tag <?php echo esc_attr($store); ?>" style="position:static;align-self:flex-start"><?php echo esc_html(ews_store_name($store)); ?> pick</span><h2><a href="<?php echo esc_url(get_permalink($id)); ?>"><?php echo esc_html(get_the_title($id)); ?></a></h2><p><?php echo esc_html(get_the_excerpt($id)); ?></p><?php ews_price_html($id); ews_buy($id); ?><a class="ews-detail" href="<?php echo esc_url(get_permalink($id)); ?>">View product details</a></div></div></div></section><?php } ?>
      <section class="sec" id="about">
        <div class="wrap">
          <div class="why">
            <h2>Why shop with us</h2>
            <ul>
              <li>
                <h3>Fast delivery</h3>
                <p>Shipping and fulfillment are handled by the retailer or seller.</p>
              </li>
              <li>
                <h3>Curated products</h3>
                <p>Quality picks for better living.</p>
              </li>
              <li>
                <h3>Trusted brands</h3>
                <p>Products from established sellers.</p>
              </li>
              <li>
                <h3>Real support</h3>
                <p>Questions? Contact our team.</p>
              </li>
            </ul>
          </div>
        </div>
      </section>

      

      <section class="sec" style="padding-top: 8px">
        <div class="wrap">
          <div class="head">
            <div><h2>How it works</h2></div>
          </div>
          <div class="steps">
            <div class="step">
              <h3>Browse our picks</h3>
              <p>Filter by store or category and compare prices.</p>
            </div>
            <div class="step">
              <h3>Click the store button</h3>
              <p>You go straight to the product on Amazon or Walmart.</p>
            </div>
            <div class="step">
              <h3>Check out there</h3>
              <p>Pay and track your order with the store you already trust.</p>
            </div>
          </div>
        </div>
      </section>
      <section class="sec" style="padding-top: 8px">
        <div class="wrap">
          <div class="head">
            <div><h2>Common questions</h2></div>
          </div>
          <div class="faq">
            <details>
              <summary>Do I buy from Explore World Shop ?</summary>
              <p>
                No. Each button opens the product on Amazon or Walmart, and you
                check out there.
              </p>
            </details>
            <details>
              <summary>Does it cost extra to use your links?</summary>
              <p>
                No. Prices are set by the stores. We may earn a commission on
                qualifying purchases.
              </p>
            </details>
            <details>
              <summary>Who handles shipping and returns?</summary>
              <p>Amazon or Walmart, under their own policies.</p>
            </details>
            <details>
              <summary>How do I contact you?</summary>
              <p>
                Email info@daltonenterprise.livecloud360.com or call +1 (306)
                222-9308.
              </p>
            </details>
          </div>
        </div>
      </section>
      <section class="sec" style="padding-top: 8px">
        <div class="wrap">
          <div class="news">
            <div>
              <h2>Stay in touch</h2>
              <p>Contact us to ask about new product picks.</p>
            </div>
            <a class="ews-detail" href="mailto:info@daltonenterprise.livecloud360.com?subject=Product%20updates">Email us for updates</a>
          </div>
        </div>
      </section>
      <section class="sec" id="contact">
        <div class="wrap">
          <div class="cta">
            <h2>Find your next favorite product</h2>
            <p>Great products. Trusted stores. All in one place.</p>
            <a class="x" href="<?php echo esc_url(ews_collection(array('store'=>'A'))); ?>">Shop Amazon</a
            ><a class="y" href="<?php echo esc_url(ews_collection(array('store'=>'W'))); ?>">Shop Walmart</a>
          </div>
        </div>
      </section>
    </main>
<?php get_footer(); ?>