const { chromium } = require(process.env.TEMP + '/kimberly-site-check/node_modules/playwright');
const assert = require('node:assert/strict');
(async () => {
 const browser = await chromium.launch({channel:'msedge',headless:true});
 const page = await browser.newPage({reducedMotion:'reduce'});
 const errors=[]; page.on('pageerror',e=>errors.push(e.message));
 const base='file:///'+process.cwd().replace(/\\/g,'/')+'/';
 const routes=['index.html','collection.html','product.html?id=13','about.html','contact.html','faq.html'];
 for(const width of [320,375,390,600,768,820,1024,1200,1280,1440]) {
  await page.setViewportSize({width,height:900});
  for(const route of routes) {
   await page.goto(base+route,{waitUntil:'domcontentloaded'});
   await page.evaluate(()=>document.fonts.ready);
   assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth>innerWidth),false,`${route} overflows at ${width}`);
   assert.equal(await page.locator('footer a[href="faq.html"]').count(),1);
   if(width<=1200) {
    assert.equal(await page.locator('header nav').isVisible(),false);
    await page.locator('.menu-toggle').click();
    assert.equal(await page.locator('#mobile-menu').evaluate(e=>e.open),true);
    assert.equal(await page.locator('.menu-toggle').getAttribute('aria-expanded'),'true');
    await page.keyboard.press('Escape');
    assert.equal(await page.locator('#mobile-menu').evaluate(e=>e.open),false);
    assert.equal(await page.locator('.menu-toggle').evaluate(e=>e===document.activeElement),true);
   } else { assert.equal(await page.locator('header nav').isVisible(),true);assert.equal(await page.locator('.menu-toggle').isVisible(),false); }
  }
 }
 await page.setViewportSize({width:390,height:844});await page.goto(base+'faq.html');
 assert.equal(await page.locator('.faq-group details').count(),20);
 for(const d of await page.locator('.faq-group details').all()){await d.locator('summary').focus();await page.keyboard.press('Enter');assert.equal(await d.evaluate(e=>e.open),true);await page.keyboard.press('Enter');}
 await page.locator('.menu-toggle').click();
 await page.keyboard.press('Shift+Tab');
 assert.equal(await page.evaluate(()=>document.activeElement.closest('#mobile-menu')!==null),true,'focus trapped');
 await page.mouse.click(10,400);
 assert.equal(await page.locator('#mobile-menu').evaluate(e=>e.open),false,'backdrop closes');
 await page.locator('.menu-toggle').click();await page.locator('#mobile-menu a[href="contact.html"]').click();await page.waitForURL('**/contact.html');
 await page.locator('.menu-toggle').click();await page.setViewportSize({width:1440,height:900});
 assert.equal(await page.locator('#mobile-menu').evaluate(e=>e.open),false,'resize closes menu');
 assert.equal(await page.evaluate(()=>document.documentElement.classList.contains('menu-open')),false);
 await page.setViewportSize({width:390,height:844});await page.goto(base+'index.html');await page.locator('.menu-toggle').click();await page.screenshot({path:process.env.TEMP+'/pure-mobile-menu.png'});await page.keyboard.press('Escape');
 await page.goto(base+'faq.html');await page.locator('.faq-group details').first().locator('summary').click();await page.evaluate(()=>window.scrollTo(0,0));await page.screenshot({path:process.env.TEMP+'/pure-faq-mobile.png',fullPage:true});
 await page.setViewportSize({width:820,height:1180});await page.goto(base+'contact.html');await page.screenshot({path:process.env.TEMP+'/pure-contact-tablet.png',fullPage:true});
 assert.deepEqual(errors,[]);console.log('PASS: six pages at 10 widths (320–1440px); menu open/close, Escape, backdrop, focus, navigation and resize; 20 FAQ accordions; no overflow or script errors.');await browser.close();
})().catch(e=>{console.error(e);process.exit(1)});
