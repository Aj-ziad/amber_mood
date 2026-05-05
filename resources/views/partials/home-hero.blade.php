{{-- Hero Slider --}}
<section id="hero-slider" class="hero-slider w-full h-[50vh] lg:h-[70vh] relative">
@php $heroSlides=[
['gradient'=>'linear-gradient(135deg,#1A6B5A 0%,#0d3d32 60%,#111 100%)','title'=>"L'Art de l'Éclat",'sub'=>'Une expérience sensorielle unique','btn'=>'Découvrir','href'=>'#nouveautes'],
['gradient'=>'linear-gradient(135deg,#2a7d6a 0%,#1A6B5A 40%,#0f4a3d 100%)','title'=>"Parfums d'Exception",'sub'=>'Des fragrances qui racontent votre histoire','btn'=>'Voir les Parfums','href'=>'#parfums-section'],
['gradient'=>'linear-gradient(135deg,#FAF8F5 0%,#e8d5c4 40%,#c9a98c 100%)','title'=>'Skincare & Beauté','sub'=>'Prenez soin de vous avec les meilleures marques','btn'=>'Voir les Soins','href'=>'#skincare-section','dark'=>true],
]; @endphp
@foreach($heroSlides as $i=>$s)
<div class="hero-slide {{ $i===0?'active':'' }} flex items-center justify-center" style="background:{{ $s['gradient'] }}">
<div class="text-center px-6 max-w-3xl" id="{{ $i===0?'hero-parallax-text':'' }}">
<h1 class="font-heading text-4xl md:text-6xl lg:text-7xl font-bold {{ isset($s['dark'])?'text-[#1A1A1A]':'text-white' }} mb-4 leading-tight">{{ $s['title'] }}</h1>
<p class="font-body text-base md:text-lg {{ isset($s['dark'])?'text-[#6B6B6B]':'text-white/80' }} mb-8 max-w-lg mx-auto">{{ $s['sub'] }}</p>
<a href="{{ $s['href'] }}" class="btn-ripple inline-block {{ isset($s['dark'])?'border-[#1A1A1A] text-[#1A1A1A] hover:bg-[#1A1A1A] hover:text-white':'border-white text-white hover:bg-white hover:text-[#1A6B5A]' }} border-2 px-8 py-3 font-body text-sm font-semibold uppercase tracking-widest transition-all duration-300 rounded-full">{{ $s['btn'] }}</a>
</div>
</div>
@endforeach
{{-- Arrows --}}
<button id="hero-prev" class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/20 backdrop-blur text-white hover:bg-white/40 transition flex items-center justify-center z-10"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></button>
<button id="hero-next" class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/20 backdrop-blur text-white hover:bg-white/40 transition flex items-center justify-center z-10"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></button>
{{-- Dots --}}
<div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 z-10">
@for($i=0;$i<3;$i++)<button class="hero-dot {{ $i===0?'active':'' }}"></button>@endfor
</div>
</section>

{{-- Categories --}}
<section class="py-12 lg:py-16 max-w-[1400px] mx-auto px-4 lg:px-8">
<h2 class="font-heading text-2xl lg:text-3xl text-center mb-8 animate-on-scroll">Achetez par Catégorie</h2>
<div class="flex gap-6 overflow-x-auto scroll-hide pb-4 slide-in-right">
@php $cats=[
['🌸','Parfums','/products?category=parfum'],['✨','Soins Visage','/products?category=soin'],['💄','Maquillage','/products?category=maquillage'],['🧴','Corps','/products?category=corps'],['💆','Cheveux','/products?category=cheveux'],['☀️','Solaire','/products?category=solaire'],['🇰🇷','K-Beauty','/products?category=k-beauty']
]; @endphp
@foreach($cats as $c)
<a href="{{ $c[2] }}" class="flex flex-col items-center gap-2 min-w-[80px] group">
<div class="w-16 h-16 lg:w-20 lg:h-20 rounded-full bg-white border-2 border-[#E8E4DE] flex items-center justify-center text-2xl lg:text-3xl group-hover:border-[#1A6B5A] group-hover:bg-[#1A6B5A]/5 transition-all duration-300">{{ $c[0] }}</div>
<span class="font-body text-xs font-medium text-[#1A1A1A] text-center whitespace-nowrap">{{ $c[1] }}</span>
</a>
@endforeach
</div>
</section>
