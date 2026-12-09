const fs=require('fs'),vm=require('vm');
for(const file of ['index.html','kimberly.html','collection.html','product.html']){
 const html=fs.readFileSync(file,'utf8');
 for(const match of html.matchAll(/<script(?:\s[^>]*)?>([\s\S]*?)<\/script>/g))new vm.Script(match[1],{filename:file});
 for(const match of html.replace(/<script[\s\S]*?<\/script>/g, "").matchAll(/(?:href|src|action)="([^"?#]+)[^"]*"/g)){
  const link=match[1];if(!/^(https?:|data:)/.test(link)&&!fs.existsSync(link))throw Error(file+' missing '+link);
 }
}
const ctx={};vm.createContext(ctx);vm.runInContext(fs.readFileSync('catalog.js','utf8'),ctx);
if(ctx.P.length!==14)throw Error('catalog count');
for(let i=0;i<14;i++){
 if(ctx.available(i)!==(i>=12))throw Error('stock '+i);
 if(i<12 && /href=/.test(ctx.purchase(i)))throw Error('purchase enabled '+i);
 if(!ctx.card(i).includes('product.html?id='+i))throw Error('detail link '+i);
}
console.log('PASS: script syntax, local links, 14 catalog products, two available items, disabled purchase controls, detail links.');

