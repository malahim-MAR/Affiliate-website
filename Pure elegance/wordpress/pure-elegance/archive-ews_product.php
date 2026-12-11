<?php get_header(); ?>
<main data-initial-category="<?php echo esc_attr(is_tax('ews_category') ? get_queried_object()->slug : ''); ?>">
<div class="wrap">
<div class="crumbs"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span>/</span><b id="bc">All picks</b></div>
<div class="page-head"><h1 id="ct">All picks</h1><p id="cd">Browse the Pure Elegance collection across your favorite stores.</p></div>
<div class="layout">
<aside class="side" id="side">
<div><h4>Store</h4><?php foreach(pe_stores() as $code=>$name){ ?><label class="opt"><input type="checkbox" data-s="<?php echo esc_attr($code); ?>"> <?php echo esc_html($name); ?></label><?php } ?></div>
<div><h4>Category</h4><div id="cats"><label class="opt"><input type="radio" name="c" value="" checked> All</label><?php foreach(ews_categories() as $term){ ?><label class="opt"><input type="radio" name="c" value="<?php echo esc_attr($term->slug); ?>"> <?php echo esc_html($term->name); ?><em><?php echo esc_html($term->count); ?></em></label><?php } ?></div></div>
<div><h4>Max price: <span id="pv"></span></h4><input type="range" id="pr" min="0" max="150" step="5" value="150" aria-label="Max price"></div>
<button class="clear" id="clr" type="button">Clear filters</button>
</aside>
<section class="collection">
<div class="bar2"><button class="fbtn" id="fb" type="button">Filters</button><span class="count" id="n"></span>
<select class="sort" id="so" aria-label="Sort"><option value="f">Featured</option><option value="pl">Price: low to high</option><option value="ph">Price: high to low</option><option value="az">Name: A–Z</option></select></div>
<div class="chips" id="chips"></div>
<div class="grid" id="grid"><?php foreach(ews_products() as $item) ews_card($item->ID); ?></div><p class="empty" id="empty" hidden>No products match these filters.</p>
</section>
</div>
</div>
</main>
<?php get_footer(); ?>