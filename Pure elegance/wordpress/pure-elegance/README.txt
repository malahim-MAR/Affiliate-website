PURE ELEGANCE — WORDPRESS THEME 1.0.0

INSTALL
1. WordPress > Appearance > Themes > Add New > Upload Theme.
2. Upload pure-elegance.zip, install and activate.
3. Appearance > Pure Elegance Setup > Create pages and import starter products.
   This publishes the 14 supplied products and creates About, Contact and FAQ pages.
   Repeating setup skips existing pages and imported products.
4. Settings > Permalinks > Post name > Save Changes is recommended.
5. Open Products and add your affiliate URLs, confirm prices and stock, and upload
   product images using Featured Image. No WooCommerce or ACF is required.

PRODUCTS
The Products menu uses the reference theme's ews_product / ews_category types and
_ews_ metadata, so products from that theme remain available after switching.
General tab: Amazon, TikTok, eBay or Walmart, affiliate URL, optional USD price,
availability and optional verified rating. Images tab: Featured Image takes
priority over the fallback image URL. Display tab: feature a product on the home
page. The first featured product by Order is the homepage spotlight.
Use the editor for descriptions/specifications, Excerpt for a short introduction,
Product Categories for categories and Page Attributes > Order for display order.
Out-of-stock products have disabled purchase buttons. Available products without
affiliate URLs show details only. Prices are maintained manually.
The import preserves the current design's 12 unavailable items and 2 available
Regin products, with local artwork. It does not invent affiliate tracking URLs.
If migrating existing reference-theme products, setup skips their matching IDs
and does not overwrite their original data or stock. Review those products.

DESIGN AND CONTENT
Original static HTML files remain separate and unchanged.
The theme retains their CSS, local fonts, artwork, carousel and responsive layout.
Home and collection cards, categories, prices, stock and detail pages use WordPress
data. Store, category, search, price and sort controls enhance server-rendered cards.
Cards remain visible without JavaScript; interactive filtering requires JavaScript.
Marketing sections and header/footer are maintained in the PHP templates.
About, Contact and FAQ pages use the supplied layouts while their editor content is
empty. Adding page content replaces the built-in page body. To preserve the contact
form layout, leave Contact editor content empty and edit page-contact.php instead.
This is a classic PHP theme, not a block/FSE or Elementor template.
The homepage design is used whenever WordPress displays the front page. An existing
page using the collection slug may conflict with the product archive; rename that
page before using /collection/. Setup does not change the Reading settings.

CONTACT AND SERVICES
Contact form submits via WordPress wp_mail to Settings > General > Administration
Email Address. It validates inputs and nonce, adds a honeypot and limits submissions
to one per minute per IP. Configure SMTP/mail delivery and test on your host.
A successful submission means the mail system accepted the message; it does not
guarantee inbox delivery. Mail failures display an error instead of fake success.
No newsletter service or social accounts were supplied. The newsletter placeholder
is a browse CTA, and social icons remain explicitly marked as coming soon.
No checkout, payment processing or retailer API sync is included.

DATA PORTABILITY
Switching themes keeps product records in the WordPress database, but their admin
menu and URLs depend on this theme's registration. Move registration into a plugin
if you need the catalog accessible under another theme. Back up before migration.

VALIDATION
PHP and JavaScript syntax checks plus isolated local WordPress/SQLite browser tests.
See the delivery verification notes for tested flows and remaining host checks.
