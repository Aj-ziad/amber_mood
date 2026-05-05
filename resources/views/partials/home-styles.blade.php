<style>
html{scroll-behavior:smooth}
:root{--amber-bg:#FAF8F5;--amber-teal:#1A6B5A;--amber-teal-dark:#145448;--amber-text:#1A1A1A;--amber-muted:#6B6B6B;--amber-border:#E8E4DE;--amber-footer:#111111}
*,.font-heading{font-family:'Playfair Display',serif}
body,.font-body{font-family:'DM Sans',sans-serif}
body{background:var(--amber-bg);color:var(--amber-text);overflow-x:hidden}
.line-clamp-2{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}

/* Marquee */
@keyframes marquee{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}
.marquee-track{display:flex;width:max-content;animation:marquee 30s linear infinite}
.marquee-track:hover{animation-play-state:paused}

/* Shimmer skeleton */
@keyframes shimmer{0%{background-position:-400px 0}100%{background-position:400px 0}}
.skeleton-shimmer{background:linear-gradient(90deg,#f0f0f0 25%,#e0e0e0 50%,#f0f0f0 75%);background-size:400px 100%;animation:shimmer 1.5s infinite}

/* Ripple */
@keyframes ripple-anim{0%{transform:scale(0);opacity:.6}100%{transform:scale(4);opacity:0}}
.btn-ripple{position:relative;overflow:hidden}
.btn-ripple .ripple-circle{position:absolute;border-radius:50%;background:rgba(255,255,255,.4);width:40px;height:40px;transform:scale(0);animation:ripple-anim .6s linear}

/* Animate on scroll */
.animate-on-scroll{opacity:0;transform:translateY(30px);transition:opacity .7s ease-out,transform .7s ease-out}
.animate-on-scroll.visible{opacity:1;transform:translateY(0)}
.slide-in-left{opacity:0;transform:translateX(-60px);transition:opacity .8s ease-out,transform .8s ease-out}
.slide-in-left.visible{opacity:1;transform:translateX(0)}
.slide-in-right{opacity:0;transform:translateX(60px);transition:opacity .8s ease-out,transform .8s ease-out}
.slide-in-right.visible{opacity:1;transform:translateX(0)}
.scale-in{opacity:0;transform:scale(.95);transition:opacity .8s ease-out,transform .8s ease-out}
.scale-in.visible{opacity:1;transform:scale(1)}

/* Navbar */
.amber-nav{position:sticky;top:0;z-index:90;background:transparent;transition:background-color .4s ease,box-shadow .4s ease}
.amber-nav.scrolled{background:#fff!important;box-shadow:0 2px 20px rgba(0,0,0,.06)}

/* Dropdown */
.nav-dropdown{opacity:0;visibility:hidden;transform:translateY(8px);transition:all .3s ease;pointer-events:none}
.nav-link-wrap:hover .nav-dropdown{opacity:1;visibility:visible;transform:translateY(0);pointer-events:auto}

/* Hero slider */
.hero-slider{position:relative;overflow:hidden}
.hero-slide{position:absolute;inset:0;opacity:0;transition:opacity 1s ease}
.hero-slide.active{opacity:1;position:relative}
.hero-dot{width:10px;height:10px;border-radius:50%;border:2px solid #fff;background:transparent;cursor:pointer;transition:all .3s}
.hero-dot.active{background:#fff}

/* Product row arrows */
.row-arrow{display:none;position:absolute;top:50%;transform:translateY(-50%);z-index:10;width:44px;height:44px;border-radius:50%;background:#fff;box-shadow:0 4px 15px rgba(0,0,0,.1);border:1px solid var(--amber-border);cursor:pointer;align-items:center;justify-content:center;transition:all .3s}
.row-arrow:hover{background:var(--amber-teal);color:#fff;border-color:var(--amber-teal)}
@media(min-width:1024px){.row-arrow{display:flex}}

/* Brand marquee */
@keyframes brand-scroll{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}
.brand-marquee{display:flex;width:max-content;animation:brand-scroll 25s linear infinite}
.brand-marquee:hover{animation-play-state:paused}

/* Mobile drawer */
.mobile-drawer{transform:translateX(-100%);transition:transform .4s ease}
.mobile-drawer.open{transform:translateX(0)}
.drawer-overlay{opacity:0;visibility:hidden;transition:all .3s}
.drawer-overlay.open{opacity:1;visibility:visible}

/* Buttons */
.btn-outline{border:1.5px solid var(--amber-teal);color:var(--amber-teal);background:transparent;padding:12px 32px;font-family:'DM Sans',sans-serif;font-size:12px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;cursor:pointer;transition:all .3s ease;position:relative;overflow:hidden}
.btn-outline:hover{background:var(--amber-teal);color:#fff}
.btn-solid{background:var(--amber-teal);color:#fff;border:none;padding:14px 36px;font-family:'DM Sans',sans-serif;font-size:12px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;cursor:pointer;transition:all .3s ease;position:relative;overflow:hidden}
.btn-solid:hover{background:var(--amber-teal-dark)}

/* Scrollbar hide */
.scroll-hide{-ms-overflow-style:none;scrollbar-width:none}
.scroll-hide::-webkit-scrollbar{display:none}

/* Counter */
.counter-num{font-family:'Playfair Display',serif;font-size:3rem;font-weight:700;color:var(--amber-teal)}
</style>
