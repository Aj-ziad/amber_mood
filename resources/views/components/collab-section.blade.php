<section class="relative w-full h-[700px] flex items-center justify-center overflow-hidden bg-[#e5e0d8]">
    <!-- Background Image -->
    <div class="absolute inset-0 w-full h-full max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="w-full h-full relative rounded-3xl overflow-hidden flex items-center justify-center gsap-scale-up">
            <img src="{{ asset('images/luxury-image-3.png') }}" alt="Sofia Belle Collaboration" class="w-full h-full object-contain" />
        </div>
    </div>

    <!-- Content Overlay -->
    <div class="relative z-10 w-full max-w-[1400px] mx-auto px-8 lg:px-16 flex justify-between items-center pointer-events-none">
        <h2 class="text-4xl md:text-7xl lg:text-[100px] text-black font-sans leading-none pointer-events-auto drop-shadow-sm gsap-slide-right">
            Amber x
        </h2>
        <h2 class="text-4xl md:text-7xl lg:text-[100px] text-black font-serif italic leading-none pointer-events-auto drop-shadow-sm gsap-slide-left">
            Sofia Belle
        </h2>
    </div>

    <!-- Nav Buttons -->
    <div class="absolute right-12 lg:right-24 bottom-24 flex gap-2 z-30 gsap-fade-up">
        <button class="w-10 h-10 rounded-full bg-white/50 backdrop-blur-md flex items-center justify-center text-black hover:bg-white transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="rotate-180"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </button>
        <button class="w-10 h-10 rounded-full bg-[#F97316] text-white flex items-center justify-center hover:bg-[#EA580C] transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </button>
    </div>
</section>
