<?php get_header(); ?>
<main data-initial-category="<?php echo esc_attr(is_tax('ews_category')?get_queried_object()->slug:''); ?>">
<div class="wrap">
<div class="crumbs"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span>/</span><b id="bc">All picks</b></div>
<div class="page-head"><h1 id="ct">All picks</h1><p id="cd">Handpicked Amazon and Walmart finds. Compare, then check out on the store you trust.</p></div>
<div class="layout">
<aside class="side" id="side">
<div><h4>Store</h4><label class="opt"><input type="checkbox" data-s="A"> Amazon <em id="nA"></em></label><label class="opt"><input type="checkbox" data-s="W"> Walmart <em id="nW"></em></label></div>
<div><h4>Category</h4><div id="cats"><label class="opt"><input type="radio" name="c" value="" checked> All</label><?php foreach(ews_categories() as $term) { ?><label class="opt"><input type="radio" name="c" value="<?php echo esc_attr($term->slug); ?>"> <?php echo esc_html($term->name); ?><em><?php echo esc_html($term->count); ?></em></label><?php } ?></div></div>
<div><h4>Max price: <span id="pv"></span></h4><input type="range" id="pr" min="0" max="150" step="5" value="150" aria-label="Max price"></div>
<button class="clear" id="clr" type="button">Clear filters</button>
</aside>
<section class="collection">
<div class="bar2"><button class="fbtn" id="fb" type="button">Filters</button><span class="count" id="n"></span><noscript>Enable JavaScript to use interactive filters.</noscript>
<select class="sort" id="so" aria-label="Sort"><option value="f">Featured</option><option value="pl">Price: low to high</option><option value="ph">Price: high to low</option><option value="az">Name: A–Z</option></select></div>
<div class="chips" id="chips"></div><form class="ews-mobile-search" action="<?php echo esc_url(home_url('/')); ?>"><input type="hidden" name="post_type" value="ews_product"><input type="search" name="q" aria-label="Search products" placeholder="Search products" value="<?php echo esc_attr(ews_param('q')); ?>"><button>Search</button></form>
<div class="grid" id="grid"><?php $items=ews_products(); foreach($items as $item) ews_card($item->ID); ?></div><div class="empty" id="empty" hidden>No products match these filters.</div>
</section>
</div>
</div>
</main>
<?php get_footer(); ?>