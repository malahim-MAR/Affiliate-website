const {chromium}=require(process.env.TEMP+'/kimberly-site-check/node_modules/playwright');
const fs=require('fs');
const path=require('path');
const base='http://127.0.0.1:8765';
const out=path.join(process.env.TEMP,'pure-elegance-wp-test');
const assert=(ok,msg)=>{if(!ok)throw Error(msg);};
(async()=>{
 const browser=await chromium.launch({channel:'msedge',headless:true});
 const page=await browser.newPage({viewport:{width:1440,height:1000},reducedMotion:'reduce'});
 page.setDefaultNavigationTimeout(90000);const navigate=page.goto.bind(page);page.goto=(url)=>navigate(url,{waitUntil:'domcontentloaded'});
 const errors=[];page.on('pageerror',e=>errors.push(e.message));
 await page.goto(base+'/wp-login.php');await page.locator('#user_login').fill('pe_test');await page.locator('#user_pass').fill('LocalTestOnly!12345');
 await Promise.all([page.waitForURL('**/wp-admin/**'),page.locator('#wp-submit').click()]);
 await page.goto(base+'/wp-admin/themes.php?page=pe-setup');
 await Promise.all([page.waitForURL('**/themes.php?page=pe-setup&done=1'),page.locator('#submit').click()]);
 await page.goto(base);assert(await page.locator('[data-product]').count()===14,'14 imported products');
 const product=await page.locator('[data-product][data-stock="1"] h3 a').first().getAttribute('href');
 await page.locator('img').evaluateAll(es=>es.forEach(e=>e.loading='eager'));await page.waitForLoadState('load');await page.screenshot({path:path.join(out,'home-desktop.png'),fullPage:true});
 await page.locator('[data-c="tools"]').click();assert(await page.locator('[data-product]:visible').count()===2,'homepage category');
 await page.goto(base+'/?post_type=ews_product&cat=tools');assert(await page.locator('[data-product]:visible').count()===2,'collection category');
 await page.locator('#clr').click();assert(await page.locator('[data-product]:visible').count()===14,'clear filters');
 await page.locator('#so').selectOption('ph');
 const prices=await page.locator('[data-product]:visible').evaluateAll(es=>es.map(e=>+e.dataset.price));assert(prices.every((x,i)=>!i||prices[i-1]>=x),'price sorting');
 await page.goto(product);assert(await page.locator('h1').count()===1,'server rendered product');assert(await page.locator('body').textContent().then(s=>s.includes('Shopping link coming soon.')),'no fabricated buy link');
 const edit=await page.locator('#wp-admin-bar-edit a').getAttribute('href');await page.goto(edit);
 await page.locator('[name=ews_store][value=T]').check();await page.locator('#ews_price').fill('225');await page.locator('#ews_url').fill('https://example.com/test-affiliate');
 await page.locator('#publish').click();await page.waitForLoadState('domcontentloaded');
 await page.goto(base+'/?post_type=ews_product&store=T');assert(await page.locator('[data-product]:visible').count()===1,'admin retailer update');assert(await page.locator('[data-product]:visible').getAttribute('data-price')==='225','price above 150 remains visible');
 assert(await page.locator('[data-product]:visible a.buy').getAttribute('rel').then(s=>s.includes('sponsored')),'affiliate link attributes');
 await page.goto(edit);await page.locator('[name=ews_store][value=A]').check();await page.locator('#ews_price').fill('29.99');await page.locator('#ews_url').fill('');await page.locator('#publish').click();await page.waitForLoadState('domcontentloaded');
 await page.goto(base+'/wp-admin/themes.php?page=pe-setup');await Promise.all([page.waitForURL('**/themes.php?page=pe-setup&done=1'),page.locator('#submit').click()]);
 await page.goto(base);assert(await page.locator('[data-product]').count()===14,'import is idempotent');
 for(const route of ['about','contact','faq']){await page.goto(base+'/?pagename='+route);assert(await page.locator('h1').count()===1,route+' renders');}
 await page.setViewportSize({width:390,height:844});
 for(const route of ['/', '/?post_type=ews_product', '/?pagename=contact', product.replace(base,'')]){
  await page.goto(base+route);assert(!await page.evaluate(()=>document.documentElement.scrollWidth>innerWidth),route+' mobile overflow');
 }
 await page.goto(base+'/?post_type=ews_product');await page.locator('#fb').click();assert(await page.locator('#filter-drawer').evaluate(e=>e.open),'mobile filters');await page.locator('.filter-done').click();
 await page.locator('.menu-toggle').click();assert(await page.locator('#mobile-menu').evaluate(e=>e.open),'mobile navigation');await page.locator('#mobile-menu .menu-close').click();
 await page.locator('img').evaluateAll(es=>es.forEach(e=>e.loading='eager'));await page.waitForLoadState('load');await page.screenshot({path:path.join(out,'collection-mobile.png'),fullPage:true});
 const assets=await page.locator('img').evaluateAll(es=>es.filter(e=>!e.complete||!e.naturalWidth).map(e=>e.src));assert(!assets.length,'images loaded: '+assets.join(','));
 assert(!errors.length,'JS errors: '+errors.join('\n'));
 console.log('PASS: activation, setup, duplicate-safe import, 14 products, product editing, affiliate URLs, categories, sorting, prices > $150, all pages, mobile menus/filters, no overflow or JS errors.');
 await browser.close();
})().catch(e=>{console.error(e);process.exit(1);});
