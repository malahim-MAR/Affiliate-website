const {chromium}=require(process.env.TEMP+'/kimberly-site-check/node_modules/playwright');
(async()=>{const browser=await chromium.launch({channel:'msedge',headless:true});const page=await browser.newPage();const external=[],errors=[],failed=[];page.on('request',r=>{if(/^https?:/.test(r.url()))external.push(r.url())});page.on('pageerror',e=>errors.push(e.message));page.on('requestfailed',r=>failed.push(r.url()));const base='file:///'+process.cwd().replace(/\\/g,'/')+'/';
for(const route of ['index.html','kimberly.html','collection.html','collection.html?store=A','collection.html?store=T','collection.html?store=E',...Array.from({length:14},(_,i)=>'product.html?id='+i)]){
 await page.goto(base+route);await page.evaluate(()=>{document.querySelectorAll('img[loading="lazy"]').forEach(x=>x.loading='eager')});
 if(!(await page.title()).includes('Pure Elegance'))throw Error('brand '+route);
 const links=await page.locator('[href],[src],[action]').evaluateAll(es=>es.flatMap(e=>['href','src','action'].map(a=>e.getAttribute(a)||'')).filter(s=>/^(https?:)?\/\//.test(s)));
 if(links.length)throw Error('outside link '+route);
 if((await page.locator('body').innerText()).includes('Explore World Shop'))throw Error('old brand');
}
await page.goto(base+'collection.html');if(await page.locator('.card a.buy').count()!==2)throw Error('availability changed');await page.locator('.card a.buy').first().click();await page.locator('.info a.buy').click();if(!page.url().endsWith('#product-details'))throw Error('specifications link');
await page.setViewportSize({width:390,height:844});await page.goto(base+'index.html');if(await page.evaluate(()=>document.documentElement.scrollWidth>innerWidth))throw Error('mobile overflow');
await page.waitForTimeout(300);if(external.length||errors.length||failed.length)throw Error(JSON.stringify({external,errors,failed}));console.log('PASS: all four pages and 14 products; zero external links or network requests; no missing resources; Pure Elegance titles; internal product/specification navigation; stock and mobile layout preserved.');await browser.close();})();
