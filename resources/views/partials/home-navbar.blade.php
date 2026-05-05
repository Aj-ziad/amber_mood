{{-- Marquee Banner --}}
<div class="bg-black py-2 overflow-hidden">
<div class="marquee-track">
@for($i=0;$i<4;$i++)
<span class="text-white text-[10px] font-body font-medium uppercase tracking-[.25em] whitespace-nowrap px-8">LIVRAISON GRATUITE DÈS 1000 DH &bull; AGADIR &amp; MAROC &bull; ÉDITIONS LIMITÉES &bull; NOUVEAUTÉS CHAQUE SEMAINE &bull;</span>
@endfor
</div>
</div>

{{-- Navbar --}}
<nav id="amber-navbar" class="amber-nav z-50">
<div class="max-w-[1400px] mx-auto px-4 lg:px-8">
<div class="flex items-center justify-between h-16 lg:h-20">
{{-- Mobile hamburger --}}
<button id="menu-toggle" class="lg:hidden text-[#1A1A1A]">
<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"/></svg>
</button>

{{-- Logo --}}
<a href="{{ route('home') }}" class="flex flex-col items-center">
<span class="text-sm font-body font-light tracking-[.2em] text-[#6B6B6B] uppercase">Amber</span>
<span class="font-heading text-xl lg:text-2xl font-bold text-[#1A1A1A] -mt-1">PARFUMERIE</span>
</a>

{{-- Desktop nav --}}
<div class="hidden lg:flex items-center gap-8">
@php $navItems=[['Nouveautés','#nouveautes',[]],['Parfums','#parfums-section',['Eau de Parfum','Eau de Toilette','Coffrets']],['Soins Visage','#skincare-section',['Crèmes','Sérums','Masques']],['Maquillage','#makeup-section',['Teint','Yeux','Lèvres']],['Corps','#',['Hydratants','Gommages']],['Marques','#partenaires',[]]]; @endphp
@foreach($navItems as $item)
<div class="nav-link-wrap relative">
<a href="{{ $item[1] }}" class="font-body text-xs font-medium text-[#1A1A1A] uppercase tracking-[.12em] hover:text-[#1A6B5A] transition-colors py-4 inline-block">{{ $item[0] }}</a>
@if(count($item[2]))
<div class="nav-dropdown absolute top-full left-0 bg-white rounded-lg shadow-xl border border-[#E8E4DE] py-3 min-w-[180px]">
@foreach($item[2] as $sub)
<a href="#" class="block px-5 py-2 text-xs font-body text-[#6B6B6B] hover:text-[#1A6B5A] hover:bg-[#FAF8F5] transition-all">{{ $sub }}</a>
@endforeach
</div>
@endif
</div>
@endforeach
</div>

{{-- Right icons --}}
<div class="flex items-center gap-4">
<button class="hidden md:block text-[#6B6B6B] hover:text-[#1A6B5A] transition-colors"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg></button>
@auth<a href="{{ route('dashboard') }}" class="hidden md:block text-[#6B6B6B] hover:text-[#1A6B5A] transition-colors">@else<a href="{{ route('login') }}" class="hidden md:block text-[#6B6B6B] hover:text-[#1A6B5A] transition-colors">@endauth
<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg></a>
<button onclick="toggleCart()" class="relative text-[#6B6B6B] hover:text-[#1A6B5A] transition-colors">
<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
<span id="cart-count" class="absolute -top-1.5 -right-1.5 w-4 h-4 bg-[#1A6B5A] text-white text-[9px] font-body font-bold rounded-full flex items-center justify-center">0</span>
</button>
</div>
</div>
</div>
</nav>

{{-- Mobile Drawer --}}
<div id="drawer-overlay" class="drawer-overlay fixed inset-0 bg-black/30 z-[95]"></div>
<div id="mobile-drawer" class="mobile-drawer fixed top-0 left-0 w-72 h-full bg-white z-[100] shadow-2xl flex flex-col">
<div class="flex items-center justify-between p-5 border-b border-[#E8E4DE]">
<span class="font-heading text-lg font-bold">Menu</span>
<button id="drawer-close" class="text-[#6B6B6B]"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/></svg></button>
</div>
<div class="flex-1 overflow-y-auto p-5 space-y-1">
@foreach(['Nouveautés'=>'#nouveautes','Parfums'=>'#parfums-section','Soins Visage'=>'#skincare-section','Maquillage'=>'#makeup-section','Corps'=>'#','Marques'=>'#partenaires'] as $label=>$href)
<a href="{{ $href }}" onclick="document.getElementById('drawer-close').click()" class="block py-3 text-sm font-body font-medium text-[#1A1A1A] border-b border-[#E8E4DE]/50 hover:text-[#1A6B5A] transition-colors">{{ $label }}</a>
@endforeach
</div>
</div>

{{-- Cart Slide-over --}}
<div id="cart-slideover" class="fixed inset-0 z-[100] hidden">
<div class="absolute inset-0 bg-black/20 backdrop-blur-sm" onclick="toggleCart()"></div>
<div class="absolute right-0 top-0 bottom-0 w-full max-w-md bg-white shadow-2xl flex flex-col transform translate-x-full transition-transform duration-500" id="cart-panel">
<div class="p-6 border-b border-[#E8E4DE] flex justify-between items-center">
<h2 class="font-heading text-2xl">Votre Panier</h2>
<button onclick="toggleCart()" class="text-[#6B6B6B] hover:text-[#1A1A1A]"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/></svg></button>
</div>
<div class="p-6 flex-1 overflow-y-auto" id="cart-items"></div>
<div class="p-6 border-t border-[#E8E4DE] bg-[#FAF8F5] space-y-3">
<div class="flex justify-between text-xs font-body text-[#6B6B6B]"><span>Sous-total</span><span id="cart-subtotal">0.00 DH</span></div>
<div class="flex justify-between text-xs font-body text-[#6B6B6B]"><span>Livraison</span><span id="cart-shipping" class="text-[#1A6B5A]">OFFERTE</span></div>
<div class="h-px bg-[#E8E4DE]"></div>
<div class="flex justify-between items-center"><span class="font-heading text-lg">Total</span><span id="cart-total" class="font-body font-bold text-lg">0.00 DH</span></div>
<button class="btn-solid btn-ripple w-full rounded-full mt-2">Passer à la caisse</button>
</div>
</div>
</div>
