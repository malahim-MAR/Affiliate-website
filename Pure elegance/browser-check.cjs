const {chromium}=require(process.env.TEMP+'/kimberly-site-check/node_modules/playwright');
(async()=>{let browser=await chromium.launch({channel:'msedge',headless:true});let page=await browser.newPage();let errors=[];page.on('pageerror',e=>errors.push(e.message));const base='file:///'+process.cwd().replace(/\\/g,'/')+'/';
for(const route of ['index.html','kimberly.html','collection.html','collection.html?cat=tools','collection.html?store=W','product.html?id=12','product.html?id=13','product.html?id=0','product.html?id=bad']){
 await page.goto(base+route);await page.waitForTimeout(150);
 console.log(route,await page.locator('h1,h2').first().textContent());
 if(route==='collection.html') {if(await page.locator('.card').count()!==14)throw Error('cards');if(await page.locator('.card a.buy').count()!==2)throw Error('buy count');}
 if(route.includes('cat=tools')&&await page.locator('.card').count()!==2)throw Error('tools filter');
 if(route==='product.html?id=0'&&await page.locator('a.buy').count()!==2)throw Error('related available products expected');
}
await page.setViewportSize({width:390,height:844});await page.goto(base+'product.html?id=13');await page.screenshot({path:process.env.TEMP+'/kimberly-mobile.png',fullPage:true});
if(await page.evaluate(()=>document.documentElement.scrollWidth>innerWidth))throw Error('mobile overflow');
await page.goto(base+'index.html');if(await page.evaluate(()=>document.documentElement.scrollWidth>innerWidth))throw Error('home mobile overflow');
if(errors.length)throw Error(errors.join('\n'));console.log('PASS: browser routes, catalog stock, category filtering, mobile width, no script errors');await browser.close();})();
