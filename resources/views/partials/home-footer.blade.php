{{-- Stats --}}
<section id="stats-section" class="py-16 lg:py-20" style="background:linear-gradient(135deg,#1A6B5A,#0d3d32)">
<div class="max-w-[1400px] mx-auto px-4 lg:px-8 grid grid-cols-2 lg:grid-cols-4 gap-8 text-center text-white">
<div><span class="counter-num text-white" data-target="500">0</span><span class="counter-num text-white/60">+</span><p class="font-body text-sm text-white/70 mt-2">Produits</p></div>
<div><span class="counter-num text-white" data-target="15">0</span><span class="counter-num text-white/60">+</span><p class="font-body text-sm text-white/70 mt-2">Marques</p></div>
<div><span class="counter-num text-white" data-target="1000">0</span><span class="counter-num text-white/60">+</span><p class="font-body text-sm text-white/70 mt-2">Clientes</p></div>
<div><svg class="w-8 h-8 mx-auto mb-2 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg><p class="font-body text-sm text-white/70">Livraison Partout au Maroc</p></div>
</div>
</section>

{{-- Quote --}}
<section class="py-20 lg:py-28 bg-[#FAF8F5]">
<div class="max-w-3xl mx-auto px-6 text-center scale-in">
<p class="font-heading text-2xl lg:text-4xl italic text-[#1A1A1A] leading-relaxed">"La beauté est le reflet de l'âme, le parfum en est son sillage."</p>
<div class="w-16 h-[2px] bg-[#1A6B5A] mx-auto mt-8"></div>
</div>
</section>

{{-- Brand Partners Marquee --}}
<section id="partenaires" class="py-14 lg:py-20 bg-white border-t border-b border-[#E8E4DE] overflow-hidden animate-on-scroll">
<p class="text-center font-body text-xs font-semibold text-[#6B6B6B] uppercase tracking-[.3em] mb-8">Nos Maisons Partenaires</p>
<div class="brand-marquee">
@for($i=0;$i<3;$i++)
@foreach(['Herome','Novexpert','L\'Oréal','Fenty Beauty','HUDA BEAUTY','Bioderma','Uriage','Bassma Boussel Cosmetics','medicube','Benefit Cosmetics'] as $b)
<span class="font-heading text-xl lg:text-2xl italic text-[#1A1A1A]/40 whitespace-nowrap px-6 lg:px-10">{{ $b }}</span>
<span class="text-[#E8E4DE] px-2">•</span>
@endforeach
@endfor
</div>
</section>

{{-- Footer --}}
<footer class="bg-[#111111] text-white pt-16 lg:pt-24 pb-8">
<div class="max-w-[1400px] mx-auto px-4 lg:px-8">
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-14">
{{-- Logo col --}}
<div class="animate-on-scroll">
<div class="mb-4"><span class="font-body text-xs text-gray-500 tracking-widest uppercase">Amber</span><br><span class="font-heading text-2xl font-bold">PARFUMERIE</span></div>
<p class="font-body text-sm text-gray-400 leading-relaxed mb-5">Redéfinir l'élégance à travers des fragrances et soins d'exception. Beauté authentique et luxe conscient.</p>
<div class="flex gap-4">
<a href="#" class="text-gray-500 hover:text-[#1A6B5A] transition-colors text-sm font-body">Instagram</a>
<a href="#" class="text-gray-500 hover:text-[#1A6B5A] transition-colors text-sm font-body">Facebook</a>
<a href="#" class="text-gray-500 hover:text-[#1A6B5A] transition-colors text-sm font-body">TikTok</a>
</div>
</div>
{{-- Maison --}}
<div class="animate-on-scroll" style="transition-delay:100ms">
<h4 class="font-body text-xs font-bold uppercase tracking-[.2em] text-[#1A6B5A] mb-5">Maison</h4>
<ul class="space-y-3 font-body text-sm text-gray-400">
<li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Accueil</a></li>
<li><a href="#" class="hover:text-white transition-colors">À propos</a></li>
<li><a href="#" class="hover:text-white transition-colors">Collections</a></li>
<li><a href="#nouveautes" class="hover:text-white transition-colors">Nouveautés</a></li>
<li><a href="#" class="hover:text-white transition-colors">Blog</a></li>
</ul>
</div>
{{-- Service --}}
<div class="animate-on-scroll" style="transition-delay:200ms">
<h4 class="font-body text-xs font-bold uppercase tracking-[.2em] text-[#1A6B5A] mb-5">Service</h4>
<ul class="space-y-3 font-body text-sm text-gray-400">
<li><a href="#" class="hover:text-white transition-colors">Contact</a></li>
<li><a href="#" class="hover:text-white transition-colors">Livraison</a></li>
<li><a href="#" class="hover:text-white transition-colors">Retours</a></li>
<li><a href="#" class="hover:text-white transition-colors">FAQ</a></li>
<li><a href="#" class="hover:text-white transition-colors">Politique de confidentialité</a></li>
</ul>
</div>
{{-- Newsletter --}}
<div class="animate-on-scroll" style="transition-delay:300ms">
<h4 class="font-body text-xs font-bold uppercase tracking-[.2em] text-[#1A6B5A] mb-5">Newsletter</h4>
<p class="font-body text-sm text-gray-400 mb-4">Recevez nos nouveautés en avant-première</p>
<form class="flex gap-2" onsubmit="event.preventDefault()">
@csrf
<input type="email" placeholder="votre@email.com" class="flex-1 bg-white/5 border border-gray-700 rounded-lg px-3 py-2.5 text-sm font-body text-white placeholder:text-gray-600 focus:outline-none focus:border-[#1A6B5A] transition-colors">
<button type="submit" class="bg-[#1A6B5A] text-white px-4 py-2.5 rounded-lg font-body text-xs font-bold uppercase tracking-wider hover:bg-[#145448] transition-colors btn-ripple">S'inscrire</button>
</form>
</div>
</div>
<div class="border-t border-white/10 pt-6 flex flex-col md:flex-row justify-between items-center gap-3">
<p class="font-body text-xs text-gray-600">© 2026 Amber Parfumerie — Agadir, Maroc</p>
<p class="font-body text-xs text-gray-600">Paiement sécurisé 🔒</p>
</div>
</div>
</footer>
