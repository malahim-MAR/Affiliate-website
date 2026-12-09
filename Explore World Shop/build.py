"""Rebuild the standalone HTML storefront from the supplied WordPress theme.

Run: python build.py (Python 3, no third-party dependencies).
"""
from pathlib import Path
from html import escape
from datetime import date
import json
import re
import shutil

ROOT = Path(__file__).resolve().parent
THEME = ROOT / 'explore-world-shop-v1.1.0' / 'explore-world-shop'
PRODUCTS = json.loads((ROOT / 'products.json').read_text(encoding='utf-8'))
CATEGORY_IMAGES = json.loads((ROOT / 'category-images.json').read_text(encoding='utf-8'))


def slug(value):
    return re.sub(r'[^a-z0-9]+', '-', value.lower().replace('’', '').replace("'", '')).strip('-')


def esc(value):
    return escape(str(value), quote=True)


def read(name):
    return (THEME / name).read_text(encoding='utf-8')


def link(p):
    return 'product/' + slug(p['title']) + '.html'


def price(p, cls='price'):
    return f'<span class="{cls}">${p["price"]:,.2f}</span>'


def store(p):
    return 'Amazon' if p['store'] == 'A' else 'Walmart'


def picture(p):
    image_class = "generic-photo" if p.get("demo") else "product-photo"
    return f'{p["emoji"]}<img class="{image_class}" src="{esc(p["image"])}" alt="{esc(p.get("image_alt", p["title"]))}" loading="lazy" onerror="this.hidden=true">'


def availability(p):
    if not p.get('in_stock', False):
        return '<span class="stock out">Out of stock</span>'
    return '<span class="stock available">Available on Amazon</span>'


def buy(p):
    if not p.get('in_stock', False):
        return f'<button class="buy {p["store"]} unavailable" type="button" disabled aria-disabled="true">Out of stock</button>'
    return f'<a class="buy {p["store"]}" href="{esc(p["url"])}" target="_blank" rel="sponsored nofollow noopener">Buy on {store(p)}</a>'


def card(p):
    url, title = link(p), esc(p['title'])
    return f'''<article class="card" data-product data-store="{p['store']}" data-price="{p['price']}" data-name="{title}" data-cats="{' '.join(slug(c) for c in p['categories'])}"><a class="pic" href="{url}" style="background:{p['color']}"><span class="tag {p['store']}">{store(p)}</span>{picture(p)}</a><div class="body"><h3><a href="{url}">{title}</a></h3><div class="meta">{price(p)}</div>{availability(p)}<a class="ews-detail" href="{url}">View product details</a>{buy(p)}</div></article>'''


CATEGORIES = sorted({c for p in PRODUCTS for c in p['categories']})
CARDS = ''.join(card(p) for p in PRODUCTS)


def common(source):
    """Resolve shared WordPress URL expressions without changing surrounding HTML."""
    source = re.sub(r'<\?php echo esc_url\(home_url\([\'"]([^\'"]*)[\'"]\)\); \?>', lambda m: 'index.html' + m[1].lstrip('/'), source)
    source = re.sub(r"<\?php echo esc_url\(get_theme_file_uri\('([^']+)'\)\); \?>", lambda m: m[1], source)
    source = re.sub(r"<\?php echo esc_url\(ews_collection\(array\('store'=>'([AW])'\)\)\); \?>", lambda m: 'collection.html?store=' + m[1], source)
    source = source.replace("<?php echo esc_url(ews_collection()); ?>", 'collection.html')
    source = source.replace("<?php echo esc_attr(ews_param('q')); ?>", '')
    source = source.replace('<?php get_header(); ?>', '').replace('<?php get_footer(); ?>', '')
    return source


def header(layout, title):
    template = read('header.php')
    template = template[template.index('<div class="ann">'):]
    template = re.sub(r'<\?php if \(has_custom_logo\(\)\).*?<\?php } \?>', '<img src="assets/logo.png" alt="Explore World Shop" />', template, flags=re.S)
    template = re.sub(r'<\?php if \(is_post_type_archive.*?\?>', 'class="on"' if layout == 'collection' else '', template)
    template = common(template).replace('action="index.html"', 'action="collection.html"')
    template = template.replace('<input type="hidden" name="post_type" value="ews_product">', '')
    template = template.replace('>Menu</button>', ' aria-label="Open menu"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18"/></svg></button>')
    template = template.replace('<nav id="ews-nav">', '<nav id="ews-nav" aria-label="Main navigation"><div class="drawer-heading"><span>Explore World Shop</span><button class="drawer-close" type="button" aria-label="Close menu" data-close-drawer>&times;</button></div>')
    template = template.replace('</nav>', '<form class="drawer-search" action="collection.html"><input name="q" type="search" placeholder="Search products" aria-label="Search products"><button>Go</button></form><div class="drawer-contact"><a href="mailto:info@exploreworldshop.com">info@exploreworldshop.com</a><p>+0 (000) 000-0000</p></div></nav>')
    return f'''<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"><title>{esc(title)} | Explore World Shop</title><meta name="description" content="Curated Amazon and Walmart products in one place. Browse our picks and check out with your trusted retailer."><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&amp;family=DM+Sans:wght@400;500;700&amp;display=swap"><link rel="stylesheet" href="assets/{layout}.css"><link rel="stylesheet" href="assets/style.css"><link rel="stylesheet" href="assets/responsive.css"><script src="assets/site.js" defer></script><script src="assets/drawers.js" defer></script></head><body>
''' + template


def footer():
    return common(read('footer.php')).replace('<?php echo esc_html(wp_date("Y")); ?>', str(date.today().year)).replace('<?php wp_footer(); ?>', '')


def write_page(path, content, layout, title):
    page = header(layout, title) + content + footer()
    page = page.replace('info@daltonenterprise.livecloud360.com', 'info@exploreworldshop.com')
    page = re.sub(r'\+1 \(306\)\s*222-9308', '+0 (000) 000-0000', page)
    page = page.replace('</body>', '<button id="drawer-overlay" class="drawer-overlay" aria-label="Close sidebar" type="button" data-close-drawer hidden></button></body>')
    depth = len(Path(path).parts) - 1
    if depth:
        page = re.sub(r'(href|src|action)="(?!https?:|mailto:|tel:|#)([^"]+)"', lambda m: f'{m[1]}="{"../" * depth}{m[2]}"', page)
    if '<?php' in page:
        raise ValueError(f'Unconverted PHP in {path}')
    target = ROOT / path
    target.parent.mkdir(parents=True, exist_ok=True)
    target.write_text(page, encoding='utf-8')


def home():
    page = read('front-page.php')
    cats = ''.join(f'<a class="cat ews-cat" href="collection.html?ews_cat={slug(c)}"><span><img src="{esc(CATEGORY_IMAGES[c]["image"])}" alt="" loading="lazy"></span>{esc(c)}</a>' for c in CATEGORIES)
    page = re.sub(r'<div class="cats">.*?</div>', '<div class="cats">' + cats + '</div>', page, count=1, flags=re.S)
    page = re.sub(r'(<div class="grid" id="grid">).*?(</div>)', lambda m: m[1] + CARDS + m[2], page, count=1, flags=re.S)
    p = next(p for p in PRODUCTS if p['featured'])
    spotlight = f'''<section class="sec"><div class="wrap"><div class="spot"><a class="pic" href="{link(p)}">{picture(p)}</a><div class="t"><span class="tag {p['store']}" style="position:static;align-self:flex-start">{store(p)} pick</span><h2><a href="{link(p)}">{esc(p['title'])}</a></h2><p>{esc(p['excerpt'])}</p>{price(p)}{availability(p)}{buy(p)}<a class="ews-detail" href="{link(p)}">View product details</a></div></div></div></section>'''
    page = re.sub(r'<\?php \$spot=.*?</section><\?php } \?>', lambda _: spotlight, page, count=1, flags=re.S)
    return common(page)


def collection(category=''):
    page = read('archive-ews_product.php')
    page = page.replace('<aside class="side" id="side">', '<aside class="side" id="side" aria-label="Product filters"><div class="drawer-heading"><h2>Filters</h2><button class="drawer-close" aria-label="Close filters" type="button" data-close-drawer>&times;</button></div>')
    page = page.replace('</aside>', '<button class="filter-done" type="button" data-close-drawer>Show results</button></aside>')
    page = page.replace('id="fb" type="button"', 'id="fb" type="button" aria-controls="side" aria-expanded="false"')
    page = re.sub(r'<\?php echo esc_attr\(is_tax.*?\?>', slug(category), page, count=1)
    categories = ''.join(f'<label class="opt"><input type="radio" name="c" value="{slug(c)}"> {esc(c)}<em>{sum(c in p["categories"] for p in PRODUCTS)}</em></label>' for c in CATEGORIES)
    page = re.sub(r'<\?php foreach\(ews_categories\(\).*?<\?php } \?>', lambda _: categories, page, count=1, flags=re.S)
    page = re.sub(r'<\?php \$items=ews_products\(\);.*?\?>', lambda _: CARDS, page, count=1, flags=re.S)
    return common(page).replace('action="index.html"', 'action="collection.html"').replace('<input type="hidden" name="post_type" value="ews_product">', '')


def product_note(p):
    note = 'Sample product. Currently unavailable for purchase.' if p.get('demo') else p.get('price_note', '')
    return f'<p class="note">{esc(note)}</p>' if note else ''


def product_details(p):
    rows = ''.join(f'<tr><th>{label}</th><td>{esc(p[key])}</td></tr>' for key, label in [('brand', 'Brand'), ('size', 'Size / pack'), ('asin', 'ASIN')] if p.get(key))
    return rows + f'<tr><th>Availability</th><td>{"Out of stock" if not p.get("in_stock") else "Check availability on Amazon"}</td></tr>'


def product(p):
    title, retailer, s = esc(p['title']), store(p), p['store']
    category = sorted(p['categories'])[0]
    related = [r for r in PRODUCTS if r is not p and set(r['categories']) & set(p['categories'])][:4]
    related += [r for r in PRODUCTS if r is not p and r not in related and r['store'] == s][:4-len(related)]
    return f'''<main><div class="wrap" id="pg"><div class="crumbs"><a href="index.html">Home</a><span>/</span><a href="collection.html">All picks</a><span>/</span><a href="collection.html?ews_cat={slug(category)}">{esc(category)}</a><span>/</span><b>{title}</b></div>
<div class="prod"><div class="gal" style="background:{p['color']}"><span class="tag {s}">{retailer}</span>{picture(p)}</div><div class="info"><span class="badge {s}">{retailer} pick</span><h1>{title}</h1>{price(p, 'big')}{availability(p)}<div class="desc"><p>{esc(p['description'])}</p>{product_note(p)}</div><div class="cta2">{buy(p)}<span class="note">Checkout takes place on {retailer}. Price and availability may change.</span></div><div class="box"><h3>Why we picked it</h3><ul><li>Part of our curated product selection</li><li>Purchase directly through the retailer</li><li>Explore our {esc(category)} collection</li></ul></div><div class="box"><h3>Details</h3><table class="tbl"><tr><th>Product</th><td>{title}</td></tr><tr><th>Retailer</th><td>{retailer}</td></tr><tr><th>Category</th><td>{esc(', '.join(sorted(p['categories'])))}</td></tr><tr><th>Price</th><td>{price(p)}</td></tr>{product_details(p)}<tr><th>Shipping &amp; returns</th><td>Retailer and seller policies apply</td></tr></table></div><p class="note">As an affiliate we may earn a commission on qualifying purchases, at no extra cost to you.</p></div></div>
<section class="rel"><h2>You may also like</h2><div class="grid">{''.join(card(r) for r in related)}</div></section></div></main><div class="mbuy" id="mb">{price(p)}{buy(p)}</div>'''


def main():
    assets = ROOT / 'assets'
    assets.mkdir(exist_ok=True)
    for name in ['home.css', 'collection.css', 'product.css', 'site.js', 'logo.png', 'logo.webp', 'amazon.png', 'walmart.png']:
        shutil.copyfile(THEME / 'assets' / name, assets / name)
    shutil.copyfile(THEME / 'style.css', assets / 'style.css')
    with (assets / 'style.css').open('a', encoding='utf-8') as out:
        out.write('\n/* Keep the original full-size logo inside the navigation bar. */\nheader .logo{display:flex;align-items:center;flex-shrink:0}header .logo img{display:block;width:120px;max-height:56px;object-fit:contain}\n')
    with (assets / 'style.css').open('a', encoding='utf-8') as out:
        out.write('\n.stock{display:block;font-size:13px;font-weight:700}.stock.out{color:#7a807d}.stock.available{color:#267444}.buy.unavailable{border:0;font-family:inherit;width:100%;cursor:not-allowed;box-shadow:none}.buy.A.unavailable{background:#f9dfbd;color:#806b50}.buy.W.unavailable{background:#d4e5f5;color:#60778d}.buy.unavailable:hover{filter:none;transform:none}\n')
    with (assets / 'site.js').open('a', encoding='utf-8') as out:
        out.write('\n// Restore the submitted search term in static-page search fields.\ndocument.querySelectorAll("input[name=q]").forEach(input=>{input.value=new URLSearchParams(location.search).get("q")||"";});\n')
    site = (assets / 'site.js').read_text(encoding='utf-8')
    site = site.replace("if(menu&&nav)menu.addEventListener('click',()=>{let open=nav.classList.toggle('ews-open');menu.setAttribute('aria-expanded',String(open));});", '')
    (assets / 'site.js').write_text(site, encoding='utf-8')
    write_page('index.html', home(), 'home', 'Everyday finds worth buying')
    write_page('collection.html', collection(), 'collection', 'All picks')
    for p in PRODUCTS:
        write_page(link(p), product(p), 'product', p['title'])
    for c in CATEGORIES:
        write_page(f'product-category/{slug(c)}.html', collection(c), 'collection', c)
    write_page('404.html', common(read('404.php')), 'collection', 'Page not found')
    print(f'Generated homepage, collection, {len(PRODUCTS)} product pages, {len(CATEGORIES)} category pages and 404 page.')


if __name__ == '__main__':
    main()
