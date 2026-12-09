var P=[
["Color and Doodle Art Set, 2 Pack (27 Pieces)","W",29.75,"🎨","#e9d8ff","product.html?id=0"],
["California Dieter Drink Extra Strength Tea","A",11.4,"🍵","#d5f0d2","product.html?id=1"],
["Spidey Amazing Friends Kids 2-Piece Twin Reversible Set","W",144,"🕷️","#ffd6d6","product.html?id=2"],
["Stauffer’s Whales Cheddar Crackers, 2 Pack","W",22.58,"🧀","#ffe9b8","product.html?id=3"],
["Organic Miswak Whitening Toothpaste, Pack of 6","A",19.85,"🪥","#d3ecf7","product.html?id=4"],
["Moringa Herbal Toothpaste, Fluoride-Free 200g","A",6.5,"🌿","#d9efd0","product.html?id=5"],
["Sencha Green Tea Loose Leaf 16oz, Davidson’s","A",33,"🫖","#e2efc9","product.html?id=6"],
["Organic Black Seed Toothpaste, Fluoride-Free 3-Pack","A",14.84,"🦷","#dfe3ea","product.html?id=7"],
["IMUSA Jumbo Plastic Empanada Maker, Black","W",10.35,"🥟","#e7e2dc","product.html?id=8"],
["Sterilite Stackable 6 Qt Storage Box","W",19.5,"📦","#d6e4f7","product.html?id=9"],
["Carpet Fresh No Vacuum Freshener, Apple Cinnamon","W",11.79,"🍎","#ffd9cc","product.html?id=10"],
["Carpet Fresh Quick Dry Foam Spray, 10 Oz","W",139.99,"🧼","#cfeee8","product.html?id=11"]];
var B="", I=Array(12).fill("assets/product-unavailable.svg"),
CN={tea:"Tea",care:"Personal care",kids:"Kids",home:"Home",pantry:"Snacks & kitchen"},
C={tea:[1,6],care:[4,5,7],kids:[0,2],home:[8,9,10,11],pantry:[3,8]};

// Existing numeric IDs are retained for previously linked products.
P.push(["Regin S103 Smoke Emitters, 10-Pack","A",29.99,"","#f4f7f5","product.html?id=12"],
["Regin S104 Smoke Emitters, 5-Pack","A",29.99,"","#f4f7f5","product.html?id=13"]);

I.push("assets/regin-s103.svg","assets/regin-s104.svg"); B="";
CN.tools="Leak detection"; C.tools=[12,13];
var DETAILS={
12:{model:"S103",pack:10,duration:90,volume:"600",asin:"B082FZXBW8"},
13:{model:"S104",pack:5,duration:180,volume:"1,200",asin:"B0086WZJ4Q"}
};
function available(i){return Object.prototype.hasOwnProperty.call(DETAILS,i)}
function esc(s){return String(s).replace(/&/g,"&amp;").replace(/"/g,"&quot;").replace(/</g,"&lt;")}
function sName(s){return ({A:"Amazon",W:"Walmart",T:"TikTok",E:"eBay"})[s]||"Store"}
function catOf(i){for(var k in C)if(C[k].indexOf(i)>-1)return k}
function purchase(i,detail){return available(i)?'<a class="buy A" href="'+(detail?'#product-details':'product.html?id='+i)+'">'+(detail?'View specifications':'View product →')+'</a>':'<button class="buy unavailable" disabled>Out of stock</button>'}
function stock(i){return '<span class="stock '+(available(i)?'available':'sold-out')+'">'+(available(i)?'In stock':'Out of stock')+'</span>'}
function card(i){var p=P[i];return '<article class="card rv in"><a href="product.html?id='+i+'" class="pic" style="background:'+p[4]+'"><span class="tag '+p[1]+'">'+sName(p[1])+'</span>'+p[3]+'<img src="'+I[i]+'" alt="'+esc(p[0])+'" loading="lazy" onerror="this.remove()"></a><div class="body"><h3><a href="product.html?id='+i+'">'+esc(p[0])+'</a></h3>'+stock(i)+'<div class="meta"><span class="price">$'+p[2].toFixed(2)+'</span></div>'+purchase(i)+'</div></article>'}
