EXPLORE WORLD SHOP — WORDPRESS THEME v1.1.0

INSTALLATION
1. WordPress Admin > Appearance > Themes > Add New > Upload Theme.
2. Select explore-world-shop.zip, install, activate.
3. Open Products > Import Starter Products and click Import 12 Starter Products.
   The import is opt-in and skips existing imported products. The imported products are published.
4. Settings > Permalinks > Post name > Save Changes. The theme also flushes rewrite rules on activation.
5. Visit the homepage and Shop (/collection/). If an existing page already uses the collection slug, rename that page to avoid a route conflict.
6. In Products > All Products, open each product and verify price, image and affiliate link before launch.

UPDATING FROM v1.0.0
Back up your site, then upload the new theme ZIP via Appearance > Themes > Add New > Upload Theme and choose Replace current with uploaded. Keep the existing theme folder name. Existing products and metadata use the same database keys; do not re-import products. No WooCommerce or ACF needed.

PRODUCT MANAGEMENT
- Products > Add New: enter title, description, optional excerpt, category and Featured Image.
- Product data > General: retailer radio buttons (Amazon or Walmart, Walmart by default), full external affiliate URL, optional USD display price, optional verified rating, optional external image URL, fallback color and emoji, homepage spotlight checkbox.
- Products use the classic editor only; posts and pages keep their normal editor. The Product data panel has General, Images and Display tabs. The Products list includes retailer and display-price columns and a retailer filter.
- Featured Image takes precedence over the external image URL. If neither is available, the fallback emoji appears.
- Publish: the product automatically appears on the homepage and collection, with its own detail page at /product/product-name/ (pretty permalinks).
- Use Product Categories to create or edit categories. Order products using the Order field. The first featured product in this order is the homepage spotlight.
- No cart, payment gateway, checkout or WooCommerce plugin is used. External retailer buttons open in a new tab with sponsored/nofollow attributes.

WHAT WAS MIGRATED
- v1.html: homepage, store banners, categories, trending cards, featured product, about, process, FAQ and contact sections.
- collection.html: responsive collection with store/category filters, search, price filter, sorting, clear filters and chips (JavaScript).
- product.html: reusable details template, mobile purchase bar and related products.
- Shared navigation/footer, original logo, Amazon and Walmart banner files, fonts and original page-specific CSS.
- 12 starter products: 7 Walmart and 5 Amazon, with source links, prices, external image URLs and categories.

BEFORE GOING LIVE
- The starter URLs are ordinary retailer links from the supplied HTML. Replace with approved affiliate tracking links. No tracking identifiers have been fabricated.
- Prices are manually maintained; no retailer API or automatic synchronization is included. Consider leaving the price blank if your affiliate program does not permit manually displayed pricing.
- Verify external images and your right to use them. Upload approved images to WordPress for independence from the source domain.
- Original identical 4.7 ratings and unverified testimonials were intentionally not imported. Add verified ratings only. The original newsletter form simulated success without storing emails; it has been replaced with a contact email link. No mailing-list service is connected.
- Contact information uses the actual email and phone shown in the supplied FAQ rather than the placeholder shown in the original header/footer. Verify it before publishing.
- Homepage layout is controlled by front-page.php. General WordPress posts/pages use index.php. The theme is not a block/FSE or Elementor theme.
- Product registration lives in this theme. Product records remain in the WordPress database if the theme is switched, but the Products menu and custom URLs require this theme (or moving registration to a separate plugin).
- PHP syntax and JavaScript syntax were checked. No live WordPress database/browser installation test was performed in the build environment. Test on staging first.
