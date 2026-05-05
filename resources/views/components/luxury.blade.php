<section id="luxury" class="py-40 relative overflow-hidden flex items-center justify-center min-h-[90vh]">
    <!-- Background: Using the attached image-3.png -->
    <div class="absolute inset-0 z-0" x-data="{ shown: false }" x-intersect.threshold.0.1="shown = true">
        <img src="{{ asset('images/luxury-image-3.png') }}" alt="Luxury Forest Aesthetics" 
             class="w-full h-full object-cover transition-all duration-[3000ms] scale-110"
             :class="shown ? '!scale-100' : ''">
        <!-- Heavy gradient to blend the image perfectly into the dark green background -->
        <div class="absolute inset-0 bg-forest/80 bg-gradient-to-t from-forest via-transparent to-forest"></div>
    </div>

    <!-- Content -->
    <div class="relative z-10 max-w-5xl mx-auto px-6 text-center" x-data="{ shown: false }" x-intersect.threshold.0.3="shown = true">
        <div class="transition-all duration-1000 transform translate-y-12 opacity-0"
             :class="shown ? '!translate-y-0 !opacity-100' : ''">
             
            <!-- Decorative Diamond Element -->
            <div class="w-16 h-16 mx-auto border border-amber mb-10 flex items-center justify-center transform rotate-45 shadow-[0_0_20px_rgba(255,107,0,0.2)]">
                <div class="w-2 h-2 bg-amber rounded-full"></div>
            </div>
            
            <h2 class="font-serif text-5xl md:text-7xl mb-8 leading-tight">
                Luxury, <br> <span class="italic text-white/80">No Compromise.</span>
            </h2>
            
            <p class="text-xl text-white/70 font-light leading-relaxed max-w-3xl mx-auto mb-14">
                True elegance demands responsibility. Every ingredient is ethically foraged, sustainably processed, and bottled in 100% recycled glass. Amber is more than a fragrance—it is a tribute to the forest.
            </p>

            <a href="#" class="group inline-flex items-center gap-4 text-sm uppercase tracking-widest text-white hover:text-amber transition-colors duration-300">
                <span class="border-b border-transparent group-hover:border-amber pb-1 transition-colors">Read our story</span>
                <div class="w-10 h-10 rounded-full bg-amber flex items-center justify-center group-hover:scale-110 shadow-[0_0_15px_rgba(255,107,0,0.5)] transition-transform duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="white" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" /></svg>
                </div>
            </a>
        </div>
    </div>
</section>
