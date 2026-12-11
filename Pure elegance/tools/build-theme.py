from pathlib import Path
import re, shutil, json, subprocess

ROOT = Path(__file__).resolve().parents[1]
OUT = ROOT / 'wordpress/pure-elegance'
REF = ROOT / '.reference-theme/explore-world-shop'
if (OUT / 'functions.php').exists():
    raise SystemExit('Initial conversion already completed. Edit the theme files directly; refusing to overwrite finished templates.')
def put(name, text):
    p = OUT / name
    p.parent.mkdir(parents=True, exist_ok=True)
    p.write_text(text, encoding='utf-8')
def read(name): return (ROOT / name).read_text(encoding='utf-8')
def convert(s):
    def link(m):
        attr, url = m.groups()
        file, _, query = url.partition('?')
        file, _, anchor = file.partition('#')
        if file == 'index.html': expr = "home_url('/')" + (" . '#" + anchor + "'" if anchor else '')
        elif file == 'collection.html':
            args = dict(x.split('=',1) for x in query.split('&') if '=' in x)
            expr = "ews_collection(array(" + ','.join("'%s'=>'%s'" % (k,v) for k,v in args.items()) + '))'
        elif file == 'product.html': expr = "pe_seed_link(%s)" % (query.split('=')[-1] if query else '13')
        elif file.endswith('.html'): expr = "pe_page_url('%s')" % file[:-5]
        else: expr = "get_theme_file_uri('%s')" % url
        return attr + '="<?php echo esc_url(' + expr + '); ?>"'
    s = re.sub(r'(href|src|action)="((?:index|collection|product|about|contact|faq)\.html[^" ]*|(?:assets/[^" ]+|logo\.webp|hero\.webp|amazon_hero\.png|ebay_hero\.jpg|tiktok_hero\.jpg))"', link, s)
    s = s.replace('© 2026', '© <?php echo esc_html(wp_date("Y")); ?>')
    return s

shutil.copytree(ROOT/'assets', OUT/'assets', dirs_exist_ok=True)
for file in ['logo.webp','logo.png','hero.webp','amazon_hero.png','ebay_hero.jpg','tiktok_hero.jpg','site.css','motion.js','navigation.js','carousel.js','filters.js']:
    shutil.copy2(ROOT/file, OUT/file)
for file in ['assets/product-admin.css','assets/product-admin.js','inc/product-admin.php','single-ews_product.php']:
    put(file, (REF/file).read_text(encoding='utf-8'))
for page in ['index','collection','product','about','contact','faq']:
    html = read(page+'.html')
    put('assets/'+page+'.css', '\n'.join(re.findall(r'<style>(.*?)</style>',html,re.S)).replace('./hero.webp','../hero.webp'))
    main = re.search(r'<main\b.*?</main>',html,re.S).group()
    if page in ['index','collection']:
        main = main.replace('<div class="grid" id="grid"></div>', '<div class="grid" id="grid"><?php foreach(ews_products() as $item) ews_card($item->ID); ?></div><p class="empty" id="empty" hidden>No products match these filters.</p>')
    if page == 'index':
        main = re.sub(r'(<div class="cats rv"[^>]*>).*?(</div>)', r'\1<?php foreach(ews_categories() as $term){ ?><button class="cat" data-c="<?php echo esc_attr($term->slug); ?>"><?php echo esc_html($term->name); ?></button><?php } ?>\2',main,flags=re.S)
        main = re.sub(r'<form id="subForm">.*?</form>', '<a class="btn" href="collection.html">Explore the latest picks →</a>', main,flags=re.S)
        main = main.replace('Get new picks first','Discover your next favorite').replace('One short email when we add products. No spam.','Browse the latest additions to our collection.')
    if page == 'collection':
        main = main.replace('<main>', '<main data-initial-category="<?php echo esc_attr(is_tax(\'ews_category\') ? get_queried_object()->slug : \'\'); ?>">')
        main = main.replace('Browse the Pure Elegance collection. TikTok and eBay collections are coming soon.','Browse the Pure Elegance collection across your favorite stores.')
        main = re.sub(r'<div><h4>Store</h4>.*?</div>', '<div><h4>Store</h4><?php foreach(pe_stores() as $code=>$name){ ?><label class="opt"><input type="checkbox" data-s="<?php echo esc_attr($code); ?>"> <?php echo esc_html($name); ?></label><?php } ?></div>',main)
        main = main.replace('<div id="cats"></div>', '<div id="cats"><label class="opt"><input type="radio" name="c" value="" checked> All</label><?php foreach(ews_categories() as $term){ ?><label class="opt"><input type="radio" name="c" value="<?php echo esc_attr($term->slug); ?>"> <?php echo esc_html($term->name); ?><em><?php echo esc_html($term->count); ?></em></label><?php } ?></div>')
    if page == 'contact':
        main = main.replace('<form class="contact-form"', '<form method="post" action="<?php echo esc_url(admin_url(\'admin-post.php\')); ?>" class="contact-form"')
        main = main.replace('<span class="eyebrow">Get in touch</span>', '<?php wp_nonce_field("pe_contact"); ?><input type="hidden" name="action" value="pe_contact"><div hidden><label>Leave empty<input name="website" tabindex="-1" autocomplete="off"></label></div><?php pe_contact_result(); ?><span class="eyebrow">Get in touch</span>')
        main = main.replace('Demo form — messages are not sent. All fields are required.','All fields are required. Your message is sent to our team.')
        main = main.replace('We’re getting our contact channels ready. Our email details and social profile links will be added here soon.','Use the form to send our team a product question, feedback, or collaboration enquiry.').replace('Contact details coming soon','Send your enquiry below')
    if page == 'faq':
        main = main.replace('Yes, product suggestions and affiliate collaboration enquiries are welcome once our contact channels are live. The Contact page currently contains a demo form; submitting it does not send a message.','Yes. Use the Contact page to send product suggestions and affiliate collaboration enquiries to our team.')
    if page != 'product':
        name = {'index':'front-page.php','collection':'archive-ews_product.php'}.get(page,'page-'+page+'.php')
        if page in ['about','contact','faq']:
            main = '<?php if(have_posts()){ the_post(); } if(trim(get_the_content())){ ?><main class="wrap pe-content"><?php the_content(); ?></main><?php }else{ ?>'+main+'<?php } ?>'
        put(name, '<?php get_header(); ?>\n'+convert(main)+'\n<?php get_footer(); ?>')
    if page == 'index':
        home_head = re.search(r'<body>(.*?)</header>',html,re.S).group(1)+'</header>'
        home_foot = re.search(r'<footer>.*?</footer>',html,re.S).group()
    if page == 'collection':
        inner_head = re.search(r'<body>(.*?)</header>',html,re.S).group(1)+'</header>'
        inner_foot = re.search(r'<footer>.*?</footer>',html,re.S).group()
put('header.php', '''<!doctype html>
<html <?php language_attributes(); ?>><head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?><a class="screen-reader-text skip-link" href="#main-content">Skip to content</a>
<?php if(is_front_page()){ ?>'''+convert(home_head)+'''<?php }else{ ?>'''+convert(inner_head)+'''<?php } ?><span id="main-content" tabindex="-1"></span>''')
put('footer.php', '<?php if(is_front_page()){ ?>'+convert(home_foot)+'<?php }else{ ?>'+convert(inner_foot)+'<?php } wp_footer(); ?></body></html>')
put('taxonomy-ews_category.php', "<?php require get_theme_file_path('archive-ews_product.php');")
put('index.php', '''<?php get_header(); ?><main class="wrap pe-content"><?php if(have_posts()):while(have_posts()):the_post(); ?><article><h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1><?php the_content(); wp_link_pages(); ?></article><?php endwhile; the_posts_pagination(); else: ?><h1>Nothing found</h1><p>Try browsing our <a href="<?php echo esc_url(ews_collection()); ?>">collection</a>.</p><?php endif; ?></main><?php get_footer(); ?>''')
put('page.php', "<?php require get_theme_file_path('index.php');")
put('404.php', '''<?php get_header(); ?><main class="wrap pe-content"><h1>Page not found</h1><p><a href="<?php echo esc_url(ews_collection()); ?>">Explore our collection →</a></p></main><?php get_footer(); ?>''')

# Preserve reference data keys so existing reference-theme products remain available.
admin = (OUT/'inc/product-admin.php').read_text(encoding='utf-8')
admin = admin.replace('<p class="description">Choose one retailer.', '''<?php foreach(array('T'=>'TikTok','E'=>'eBay') as $code=>$name){ ?><label><input type="radio" name="ews_store" value="<?php echo esc_attr($code); ?>" <?php checked($store,$code); ?>> <strong><?php echo esc_html($name); ?></strong></label><?php } ?><p class="description">Choose one retailer.''')
admin = admin.replace("<?php ews_admin_field($id,'rating'", '''<div class="ews-admin-field"><label for="ews_stock">Availability</label><select id="ews_stock" name="ews_stock"><option value="in" <?php selected(ews_meta($id,'stock'),'in'); ?>>In stock</option><option value="out" <?php selected(ews_meta($id,'stock'),'out'); ?>>Out of stock</option></select></div>
                    <?php ews_admin_field($id,'rating' ''')
admin = admin.replace('</select><?php', '''<?php foreach(array('T'=>'TikTok','E'=>'eBay') as $code=>$name){ ?><option value="<?php echo esc_attr($code); ?>" <?php selected($selected,$code); ?>><?php echo esc_html($name); ?></option><?php } ?></select><?php''')
admin = admin.replace("array('A','W'),true)","array('A','W','T','E'),true)")
admin = re.sub(r"\$filter = \$store === 'A'.*?;", "$filter = array('key'=>'_ews_store','value'=>$store);",admin)
put('inc/product-admin.php',admin)
js = (OUT/'assets/product-admin.js').read_text()
js = js.replace("selected.value === 'A' ? 'A' : 'W'",'selected.value').replace("store === 'A' ? 'Amazon' : 'Walmart'","({A:'Amazon',W:'Walmart',T:'TikTok',E:'eBay'})[store]").replace("remove('A','W')","remove('A','W','T','E')")
put('assets/product-admin.js',js)
put('navigation.js',(OUT/'navigation.js').read_text().replace("mobileSearch.action = 'collection.html';","mobileSearch.action = peConfig.collection;"))

# Export current source catalog, including stock and locally supplied product artwork.
script = "const fs=require('fs'),vm=require('vm');const c={};vm.createContext(c);vm.runInContext(fs.readFileSync('catalog.js','utf8'),c);console.log(JSON.stringify({P:c.P,I:c.I,C:c.C,CN:c.CN,D:c.DETAILS}));"
data = json.loads(subprocess.check_output(['node','-e',script],cwd=ROOT,text=True,encoding='utf-8'))
rows=[]
for i,p in enumerate(data['P']):
    d=data['D'].get(str(i))
    desc = ('<p>Dense, viewable smoke for leak detection and qualitative airflow testing.</p><ul><li>Model: '+d['model']+'</li><li>Pack size: '+str(d['pack'])+'</li><li>Duration: '+str(d['duration'])+' seconds</li><li>Smoke volume: '+d['volume']+' cu ft</li><li>ASIN: '+d['asin']+'</li></ul>') if d else '<p>This item is currently out of stock.</p>'
    rows.append(dict(title=p[0],store=p[1],price=p[2],emoji=p[3],color=p[4],image=data['I'][i],url='',stock='in' if d else 'out',featured='1' if d else '',description=desc,categories={k:data['CN'][k] for k,v in data['C'].items() if i in v}))
put('inc/products.json',json.dumps(rows,ensure_ascii=False,indent=2))
put('style.css', '''/*
Theme Name: Pure Elegance
Description: The completed Pure Elegance design with affiliate product management.
Version: 1.0.0
Requires at least: 6.0
Requires PHP: 7.4
Text Domain: pure-elegance
*/
[hidden]{display:none!important}.rv{opacity:1}.pe-content{min-height:50vh;padding-top:48px;padding-bottom:48px}.pe-content article{margin-bottom:40px}.screen-reader-text{position:absolute;clip-path:inset(50%);width:1px;height:1px;overflow:hidden}.skip-link:focus{clip-path:none;width:auto;height:auto;z-index:99999;background:white;padding:12px}.admin-bar header{top:32px}.tag.T,.buy.T{background:#111;color:#fff}.tag.E,.buy.E{background:#3664e8;color:#fff}.card .pic img{object-fit:contain}.ews-retailer-preview.T,.ews-store-pill.T{background:#111;color:#fff}.ews-retailer-preview.E,.ews-store-pill.E{background:#3664e8;color:#fff}.pe-message{padding:16px;border:1px solid currentColor;border-radius:12px}.pe-content img{max-width:100%;height:auto}@media(max-width:782px){.admin-bar header{top:46px}}
''')
print('Generated design templates and reference admin assets:',OUT)
