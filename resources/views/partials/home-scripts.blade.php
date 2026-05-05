<script>
document.addEventListener('DOMContentLoaded',()=>{
// 1. IntersectionObserver for scroll animations
const obs=new IntersectionObserver((entries)=>{
entries.forEach(e=>{if(e.isIntersecting){e.target.classList.add('visible');obs.unobserve(e.target)}})
},{threshold:0.1});
document.querySelectorAll('.animate-on-scroll,.slide-in-left,.slide-in-right,.scale-in').forEach(el=>obs.observe(el));

// 2. Navbar scroll
const nav=document.getElementById('amber-navbar');
window.addEventListener('scroll',()=>{
if(window.scrollY>80)nav.classList.add('scrolled');else nav.classList.remove('scrolled');
});

// 3. Hero Slider
const slides=document.querySelectorAll('.hero-slide');
const dots=document.querySelectorAll('.hero-dot');
let cur=0,total=slides.length,interval;
function goSlide(n){
slides[cur].classList.remove('active');dots[cur]&&dots[cur].classList.remove('active');
cur=(n+total)%total;
slides[cur].classList.add('active');dots[cur]&&dots[cur].classList.add('active');
}
function startAuto(){interval=setInterval(()=>goSlide(cur+1),4000)}
function stopAuto(){clearInterval(interval)}
if(total>0){startAuto()}
document.getElementById('hero-prev')?.addEventListener('click',()=>{stopAuto();goSlide(cur-1);startAuto()});
document.getElementById('hero-next')?.addEventListener('click',()=>{stopAuto();goSlide(cur+1);startAuto()});
dots.forEach((d,i)=>d.addEventListener('click',()=>{stopAuto();goSlide(i);startAuto()}));
// Touch swipe
let tx=0;const hs=document.getElementById('hero-slider');
if(hs){hs.addEventListener('touchstart',e=>{tx=e.changedTouches[0].screenX},{passive:true});
hs.addEventListener('touchend',e=>{let diff=tx-e.changedTouches[0].screenX;if(Math.abs(diff)>50){stopAuto();goSlide(diff>0?cur+1:cur-1);startAuto()}},{passive:true})}

// 4. Horizontal scroll rows
document.querySelectorAll('.product-row-wrap').forEach(wrap=>{
const row=wrap.querySelector('.product-row');
const left=wrap.querySelector('.scroll-left');
const right=wrap.querySelector('.scroll-right');
if(left)left.addEventListener('click',()=>row.scrollBy({left:-320,behavior:'smooth'}));
if(right)right.addEventListener('click',()=>row.scrollBy({left:320,behavior:'smooth'}));
});

// 5. Hero parallax
const heroText=document.getElementById('hero-parallax-text');
if(heroText){window.addEventListener('scroll',()=>{heroText.style.transform='translateY('+window.scrollY*0.3+'px)'},{ passive:true })}

// 6. Animated counters
const counterObs=new IntersectionObserver((entries)=>{
entries.forEach(e=>{if(e.isIntersecting){
e.target.querySelectorAll('[data-target]').forEach(el=>{
const target=parseInt(el.dataset.target);let current=0;const step=target/60;const dur=2000/60;
const timer=setInterval(()=>{current+=step;if(current>=target){el.textContent=target;clearInterval(timer)}else{el.textContent=Math.floor(current)}},dur);
});counterObs.unobserve(e.target)}})
},{threshold:0.3});
const statsEl=document.getElementById('stats-section');
if(statsEl)counterObs.observe(statsEl);

// 7. Button ripple
document.querySelectorAll('.btn-ripple,.btn-outline,.btn-solid').forEach(btn=>{
btn.addEventListener('click',function(e){
const rect=this.getBoundingClientRect();const circle=document.createElement('span');
circle.classList.add('ripple-circle');circle.style.left=(e.clientX-rect.left-20)+'px';circle.style.top=(e.clientY-rect.top-20)+'px';
this.appendChild(circle);setTimeout(()=>circle.remove(),600);
});
});

// 8. Mobile menu
const menuBtn=document.getElementById('menu-toggle');
const drawer=document.getElementById('mobile-drawer');
const overlay=document.getElementById('drawer-overlay');
const closeBtn=document.getElementById('drawer-close');
function openMenu(){drawer.classList.add('open');overlay.classList.add('open');document.body.style.overflow='hidden'}
function closeMenu(){drawer.classList.remove('open');overlay.classList.remove('open');document.body.style.overflow=''}
if(menuBtn)menuBtn.addEventListener('click',openMenu);
if(closeBtn)closeBtn.addEventListener('click',closeMenu);
if(overlay)overlay.addEventListener('click',closeMenu);

// Cart functions
const csrfToken='{{ csrf_token() }}';
window.toggleCart=function(){
const w=document.getElementById('cart-slideover'),p=document.getElementById('cart-panel');
if(w.classList.contains('hidden')){w.classList.remove('hidden');updateCartUI();setTimeout(()=>p.classList.remove('translate-x-full'),10)}
else{p.classList.add('translate-x-full');setTimeout(()=>w.classList.add('hidden'),500)}
};
window.addToCart=async function(id){
try{const r=await fetch('{{ route("cart.add") }}',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':csrfToken},body:JSON.stringify({product_id:id})});
const d=await r.json();if(d.success){updateCartUI();toggleCart()}}catch(e){console.error(e)}
};
window.removeFromCart=async function(id){
await fetch('{{ route("cart.remove") }}',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':csrfToken},body:JSON.stringify({id:id})});updateCartUI()
};
async function updateCartUI(){
try{const r=await fetch('{{ route("cart.index") }}');const cart=await r.json();
const c=document.getElementById('cart-items'),cnt=document.getElementById('cart-count'),sub=document.getElementById('cart-subtotal'),tot=document.getElementById('cart-total'),ship=document.getElementById('cart-shipping');
const arr=Object.entries(cart);let html='',subtotal=0,count=0;
if(!arr.length){c.innerHTML='<div class="flex flex-col items-center justify-center h-full py-20 text-gray-300"><svg class="w-16 h-16 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg><p class="font-body text-sm text-gray-400">Votre panier est vide</p></div>';
cnt.textContent='0';sub.textContent='0.00 DH';tot.textContent='0.00 DH';return}
arr.forEach(([id,item])=>{count+=item.quantity;subtotal+=item.price*item.quantity;
html+=`<div class="flex gap-4 mb-6 pb-6 border-b border-gray-100"><div class="w-20 h-20 rounded-xl overflow-hidden bg-gray-50 flex-shrink-0"><img src="${item.image}" class="w-full h-full object-cover"></div><div class="flex-1 min-w-0"><h4 class="font-body text-sm font-medium truncate">${item.name}</h4><p class="text-xs text-gray-400 mt-1">${item.quantity} × ${item.price} DH</p><button onclick="removeFromCart(${id})" class="text-xs text-red-400 hover:text-red-600 mt-1">Supprimer</button></div><span class="font-body font-bold text-sm">${(item.price*item.quantity).toFixed(2)} DH</span></div>`});
c.innerHTML=html;cnt.textContent=count;sub.textContent=subtotal.toFixed(2)+' DH';
let sh=subtotal>1000?0:50;ship.textContent=sh===0?'OFFERTE':sh.toFixed(2)+' DH';tot.textContent=(subtotal+sh).toFixed(2)+' DH'}catch(e){console.error(e)}
}
updateCartUI();
});
</script>
