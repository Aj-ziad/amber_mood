@extends('layouts.storefront')

@section('content')
<div class="bg-ivory-100 min-h-screen pt-40 pb-32">
    <div class="max-w-[1600px] mx-auto px-8 lg:px-16">
        <!-- Breadcrumb -->
        <nav class="mb-16">
            <ol class="flex items-center space-x-6 text-[9px] font-display font-black tracking-[0.4em] uppercase text-charcoal/20">
                <li><a href="{{ route('home') }}" class="hover:text-emerald-600 transition-colors">Catalogue</a></li>
                <li class="w-8 h-[1px] bg-charcoal/10"></li>
                <li class="text-emerald-900">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="lg:grid lg:grid-cols-12 lg:gap-x-24">
            <!-- Sophisticated Gallery -->
            <div class="lg:col-span-7">
                <div class="space-y-12">
                    <div class="relative aspect-[4/5] overflow-hidden rounded-[60px] bg-white shadow-luxury group product-main-container opacity-0 translate-y-12">
                        <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover product-main-img transition-transform duration-[2000ms] group-hover:scale-105">
                        <div class="absolute inset-0 bg-emerald-900/5 pointer-events-none"></div>
                    </div>
                    
                    @if($product->images->count() > 1)
                    <div class="grid grid-cols-4 gap-8">
                        @foreach($product->images as $image)
                        <div class="aspect-square overflow-hidden rounded-[24px] bg-white shadow-sm cursor-pointer border-2 border-transparent hover:border-emerald-600/30 transition-all duration-500 group" onclick="document.querySelector('.product-main-img').src='{{ $image->src }}'">
                            <img src="{{ $image->src }}" class="w-full h-full object-cover opacity-60 group-hover:opacity-100 group-hover:scale-110 transition-all duration-700">
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>

            <!-- Product Intelligence -->
            <div class="mt-20 lg:col-span-5 lg:mt-0 product-info-panel opacity-0">
                <div class="sticky top-40">
                    <div class="flex items-center space-x-4 mb-8">
                        <span class="text-[10px] font-display font-black tracking-[0.4em] text-emerald-800 uppercase">{{ $product->vendor }}</span>
                        <div class="w-8 h-[1.5px] bg-emerald-900/20"></div>
                        <span class="text-[9px] font-display font-bold text-charcoal/40 uppercase tracking-[0.2em] italic">Édition Rare</span>
                    </div>

                    <h1 class="font-serif text-6xl md:text-8xl font-medium italic text-emerald-900 leading-[0.9] mb-12">{{ $product->name }}</h1>
                    
                    <div class="flex items-baseline space-x-8 mb-16">
                        <p class="text-5xl font-display font-black text-charcoal tracking-tighter">{{ number_format($product->price, 2) }} <span class="text-2xl ml-1">DH</span></p>
                    </div>

                    <!-- Description with Texture -->
                    <div class="mb-16 pb-16 border-b border-charcoal/10">
                        <div class="flex items-center space-x-4 mb-8">
                            <h3 class="font-serif text-2xl font-medium italic text-emerald-900">Notes de Tête</h3>
                            <div class="h-px bg-emerald-900/20 flex-1"></div>
                        </div>
                        <div class="prose prose-sm font-sans text-charcoal/70 leading-relaxed tracking-wide font-normal italic text-lg">
                            {!! $product->description !!}
                        </div>
                    </div>

                    <!-- Refined Actions -->
                    <div class="space-y-8">
                        <button onclick="addToCart({{ $product->id }})" class="w-full relative group px-14 py-7 overflow-hidden rounded-full bg-emerald-900 hover:bg-emerald-deep transition-all duration-700 shadow-2xl">
                            <span class="relative z-10 font-display font-black uppercase tracking-[0.3em] text-white text-[11px]">Déposer dans mon écrin</span>
                        </button>
                        
                        <div class="grid grid-cols-2 gap-6">
                            <div class="p-6 rounded-3xl bg-white shadow-luxury border border-charcoal/[0.05] text-center">
                                <p class="text-[9px] font-display font-black text-charcoal/40 uppercase tracking-widest mb-2">Expédition</p>
                                <p class="text-[10px] font-display font-bold text-emerald-900 uppercase">24h à Agadir</p>
                            </div>
                            <div class="p-6 rounded-3xl bg-white shadow-luxury border border-charcoal/[0.05] text-center">
                                <p class="text-[9px] font-display font-black text-charcoal/40 uppercase tracking-widest mb-2">Garantie</p>
                                <p class="text-[10px] font-display font-bold text-emerald-900 uppercase">Authenticité</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recommendations -->
    @if(isset($relatedProducts) && $relatedProducts->count() > 0)
    <div class="max-w-[1600px] mx-auto px-8 lg:px-16 py-48 mt-48 border-t border-charcoal/5">
        <div class="mb-24 flex justify-between items-end">
            <div>
                <h2 class="font-serif text-5xl font-light italic text-emerald-900 mb-4">Pour Prolonger l'Expérience</h2>
                <div class="w-24 h-[1px] bg-emerald-600/30"></div>
            </div>
            <a href="#" class="text-[10px] font-display font-black text-emerald-600 uppercase tracking-widest border-b border-emerald-600/20 pb-1">Voir tout</a>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-12">
            @foreach($relatedProducts as $related)
            <div class="group cursor-pointer" onclick="window.location='{{ route('product.show', $related) }}'">
                <div class="aspect-[4/5] overflow-hidden rounded-[40px] bg-white shadow-luxury mb-8 relative">
                    <img src="{{ $related->primary_image_url }}" alt="{{ $related->name }}" class="w-full h-full object-cover transition-transform duration-[1500ms] group-hover:scale-110">
                    <div class="absolute inset-0 bg-emerald-900/0 group-hover:bg-emerald-900/5 transition-colors duration-700"></div>
                </div>
                <h3 class="font-serif text-2xl font-light italic text-charcoal group-hover:text-emerald-700 transition-colors duration-500">{{ $related->name }}</h3>
                <p class="text-emerald-900 font-display font-black text-[10px] mt-2 tracking-widest">{{ number_format($related->price, 2) }} DH</p>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", () => {
        gsap.to(".product-main-container", { 
            opacity: 1, 
            y: 0, 
            duration: 1.8, 
            ease: "expo.out",
            delay: 1.2
        });
        
        gsap.to(".product-info-panel", { 
            opacity: 1, 
            x: 0, 
            duration: 1.8, 
            delay: 1.5, 
            ease: "expo.out" 
        });
    });
</script>
@endpush
