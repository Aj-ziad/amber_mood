{{-- Nouveautés --}}
<section id="nouveautes" class="py-12 lg:py-16 max-w-[1400px] mx-auto px-4 lg:px-8">
<div class="flex justify-between items-end mb-8">
<h2 class="font-heading text-2xl lg:text-4xl animate-on-scroll">Nouveautés</h2>
<a href="#" class="font-body text-sm text-[#1A6B5A] font-medium hover:underline animate-on-scroll">Tout afficher →</a>
</div>
<div class="product-row-wrap relative">
<button class="scroll-left row-arrow left-0 -ml-5"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></button>
<div class="product-row flex gap-4 overflow-x-auto scroll-hide pb-4">
@foreach($nouveautes as $product)
<div class="w-[160px] sm:w-[200px] lg:w-[250px] flex-shrink-0">@include('components.product-card',['product'=>$product,'index'=>$loop->index])</div>
@endforeach
</div>
<button class="scroll-right row-arrow right-0 -mr-5"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></button>
</div>
</section>

{{-- Parfums Banner + Row --}}
<section id="parfums-section" class="mb-4">
<div class="slide-in-left relative overflow-hidden" style="background:linear-gradient(135deg,#1A6B5A,#0d3d32)">
<div class="max-w-[1400px] mx-auto px-4 lg:px-8 py-16 lg:py-24 text-white">
<h2 class="font-heading text-3xl lg:text-5xl font-bold mb-3">Notre Sélection de Parfums</h2>
<p class="font-body text-white/70 mb-6 max-w-md">Des fragrances d'exception pour chaque occasion</p>
<a href="#" class="btn-ripple inline-block border-2 border-white text-white px-6 py-2.5 rounded-full font-body text-xs font-semibold uppercase tracking-widest hover:bg-white hover:text-[#1A6B5A] transition-all duration-300">Voir tout</a>
</div>
</div>
@if($parfums->count())
<div class="max-w-[1400px] mx-auto px-4 lg:px-8 py-8 product-row-wrap relative">
<button class="scroll-left row-arrow left-0"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></button>
<div class="product-row flex gap-4 overflow-x-auto scroll-hide pb-4">
@foreach($parfums as $product)
<div class="min-w-[160px] sm:min-w-[200px] lg:min-w-[250px] flex-shrink-0">@include('components.product-card',['product'=>$product,'index'=>$loop->index])</div>
@endforeach
</div>
<button class="scroll-right row-arrow right-0"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></button>
</div>
@endif
</section>

{{-- Skincare Banner + Row --}}
<section id="skincare-section" class="mb-4">
<div class="slide-in-left relative overflow-hidden" style="background:linear-gradient(135deg,#e8d5c4,#c9a98c)">
<div class="max-w-[1400px] mx-auto px-4 lg:px-8 py-16 lg:py-24">
<h2 class="font-heading text-3xl lg:text-5xl font-bold text-[#1A1A1A] mb-3">Soins & Skincare</h2>
<p class="font-body text-[#6B6B6B] mb-6 max-w-md">Révélez l'éclat naturel de votre peau</p>
<a href="#" class="btn-ripple inline-block border-2 border-[#1A1A1A] text-[#1A1A1A] px-6 py-2.5 rounded-full font-body text-xs font-semibold uppercase tracking-widest hover:bg-[#1A1A1A] hover:text-white transition-all duration-300">Voir tout</a>
</div>
</div>
<div class="max-w-[1400px] mx-auto px-4 lg:px-8 py-8 product-row-wrap relative">
<button class="scroll-left row-arrow left-0"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></button>
<div class="product-row flex gap-4 overflow-x-auto scroll-hide pb-4">
@foreach($skincare as $product)
<div class="min-w-[160px] sm:min-w-[200px] lg:min-w-[250px] flex-shrink-0">@include('components.product-card',['product'=>$product,'index'=>$loop->index])</div>
@endforeach
</div>
<button class="scroll-right row-arrow right-0"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></button>
</div>
</section>

{{-- Maquillage Banner + Row --}}
<section id="makeup-section" class="mb-4">
<div class="slide-in-left relative overflow-hidden" style="background:linear-gradient(135deg,#2d2d2d,#111)">
<div class="max-w-[1400px] mx-auto px-4 lg:px-8 py-16 lg:py-24 text-white">
<h2 class="font-heading text-3xl lg:text-5xl font-bold mb-3">Maquillage & Couleur</h2>
<p class="font-body text-white/70 mb-6 max-w-md">Sublimez votre beauté au quotidien</p>
<a href="#" class="btn-ripple inline-block border-2 border-white text-white px-6 py-2.5 rounded-full font-body text-xs font-semibold uppercase tracking-widest hover:bg-white hover:text-[#1A1A1A] transition-all duration-300">Voir tout</a>
</div>
</div>
<div class="max-w-[1400px] mx-auto px-4 lg:px-8 py-8 product-row-wrap relative">
<button class="scroll-left row-arrow left-0"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></button>
<div class="product-row flex gap-4 overflow-x-auto scroll-hide pb-4">
@foreach($makeup as $product)
<div class="min-w-[160px] sm:min-w-[200px] lg:min-w-[250px] flex-shrink-0">@include('components.product-card',['product'=>$product,'index'=>$loop->index])</div>
@endforeach
</div>
<button class="scroll-right row-arrow right-0"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></button>
</div>
</section>
