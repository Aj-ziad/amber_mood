<section id="featured" class="py-32 px-6 md:px-12 max-w-7xl mx-auto relative">
    <div class="flex flex-col lg:flex-row items-center gap-16 lg:gap-24">
        
        <!-- Left: Image -->
        <div class="w-full lg:w-1/2 relative" x-data="{ shown: false }" x-intersect.threshold.0.3="shown = true">
            <div class="aspect-[4/5] rounded-3xl overflow-hidden relative group transition-all duration-1000 transform translate-y-12 opacity-0"
                 :class="shown ? '!translate-y-0 !opacity-100' : ''">
                <img src="{{ asset('images/featured-image-2.png') }}" alt="Signature Perfume Bottle" 
                     class="w-full h-full object-cover transition-transform duration-[2000ms] group-hover:scale-105">
            </div>
        </div>

        <!-- Right: Glass Product Details -->
        <div class="w-full lg:w-1/2" x-data="{ shown: false }" x-intersect.threshold.0.3="shown = true">
            <div class="transition-all duration-1000 delay-200 transform translate-y-12 opacity-0"
                 :class="shown ? '!translate-y-0 !opacity-100' : ''">
                <h2 class="font-serif text-5xl mb-6">Signature <span class="italic text-amber">Blend</span></h2>
                <p class="text-white/70 text-lg mb-10 font-light leading-relaxed">
                    Our award-winning formulation combines deep cedar wood, rich amber resin, and a fleeting top note of wild orange. It's an intoxicating blend perfectly captured in our signature aesthetic.
                </p>

                <!-- Glass Panel Pricing -->
                <div class="glass-panel rounded-3xl p-8 mb-10">
                    <div class="flex justify-between items-center border-b border-white/10 pb-5 mb-5">
                        <span class="text-xs uppercase tracking-widest text-white/50">Volume</span>
                        <span class="font-medium tracking-wide">100 ml / 3.4 fl oz</span>
                    </div>
                    <div class="flex justify-between items-center border-b border-white/10 pb-5 mb-5">
                        <span class="text-xs uppercase tracking-widest text-white/50">Longevity</span>
                        <span class="font-medium tracking-wide">12+ Hours</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs uppercase tracking-widest text-white/50">Price</span>
                        <span class="text-amber text-2xl font-serif italic">$285.00</span>
                    </div>
                </div>

                <!-- Action Button -->
                <button class="w-full group flex items-center justify-center gap-3 bg-white text-forest hover:bg-amber hover:text-white rounded-full py-4 transition-all duration-300">
                    <span class="text-sm uppercase tracking-widest font-bold">Add to Cart</span>
                </button>
            </div>
        </div>
    </div>
</section>
