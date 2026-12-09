EXPLORE WORLD SHOP — STANDALONE HTML

Open index.html directly in a browser, or preview through a local server:
  python -m http.server 8765 --bind 127.0.0.1
  http://127.0.0.1:8765

The site runs with HTML, CSS and JavaScript. No WordPress, PHP, database,
Node packages or build step is required to view or host the generated site.

FILES
- index.html: original homepage sections, 12 sample products and the real rice syrup product.
- collection.html: store/category filters, search, price limit and sorting.
- product/: individual HTML product pages, related products and mobile buy bar.
- product-category/: direct category pages.
- 404.html: missing-page template (configure your host to use it).
- assets/: original page styles, logo, retailer banners and interactive script.

The original WordPress theme is preserved in explore-world-shop-v1.1.0/.
The static catalog is products.json in this folder. The 12 theme starter
products have in_stock=false and demo=true, with disabled purchase buttons.
The real Amazon brown rice syrup product has an active retailer link and is
featured first. Its display price comes from the supplied screenshot. Product photos retain their
original remote URLs, and Google Fonts requires an internet connection.
Unavailable product photos use the theme's emoji fallback.

EDITING AND REBUILDING
Edit the generated HTML directly for one-off changes. To regenerate every
page consistently, edit build.py and/or the source theme and its catalog at:
  products.json
Then run:
  python build.py
Rebuilding overwrites generated HTML and assets. Python is only needed for
this optional rebuild, not for running the website.

DEPLOYMENT
Upload index.html, collection.html, 404.html, assets/, product/ and
product-category/ together to your static host. Relative links also support
hosting inside a subfolder. Search submits to collection.html?q=your+query.
Retailer links, prices and contact details are preserved from the theme.
