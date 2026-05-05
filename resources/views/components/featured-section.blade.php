<section class="relative w-full h-[800px] flex items-center justify-center overflow-hidden bg-[#1a2311]">
    <!-- Background -->
    <div class="absolute inset-0 w-full h-full gsap-parallax">
        <!-- Replaced with actual file -->
        <img src="{{ asset('images/featured-image-2.png') }}" alt="Featured Product Background" class="w-full h-[120%] object-cover -top-[10%] relative" />
        <div class="absolute inset-0 bg-black/20"></div>
    </div>

    <!-- Center Glass Card -->
    <!-- Cleaned Alpine, added GSAP class -->
    <div class="absolute inset-0 flex items-center justify-center p-4 sm:p-8 z-10">
        <div class="w-full max-w-[950px] h-full max-h-[580px] bg-white/10 backdrop-blur-md rounded-[2.5rem] md:rounded-[3rem] p-8 md:p-14 flex flex-col justify-between shadow-[0_8px_32px_rgba(0,0,0,0.15)] gsap-scale-up">
            
            <!-- Top Row -->
            <div class="flex justify-between items-start w-full drop-shadow-sm">
                <span class="font-sans text-[10px] md:text-xs uppercase tracking-[0.2em] text-white font-semibold">Eau De Perfume</span>
                <span class="font-sans text-[10px] md:text-xs uppercase tracking-[0.2em] text-white font-semibold">Valerie Musk</span>
            </div>

            <!-- Center -->
            <div class="flex flex-col items-center justify-center text-center drop-shadow-md">
                <h2 class="font-serif text-5xl md:text-7xl lg:text-8xl text-white font-normal mb-3 leading-tight tracking-tight">
                    Featured<br /><span class="font-normal"><span class="italic">Products</span></span>
                </h2>
            </div>

            <!-- Bottom Row -->
            <div class="flex flex-col md:flex-row justify-between items-end md:items-center gap-6 md:gap-8 w-full drop-shadow-sm">
                <div class="tracking-[0.2em] text-white hidden md:block italic font-sans text-[15px]">
                    Vanilla Extract
                </div>
                
                <div class="flex items-center gap-4 group cursor-pointer w-full md:w-auto justify-between md:justify-end">
                    <span class="font-sans tracking-[0.2em] text-[#172901] bg-white rounded-full px-4 py-2 transition-colors text-left text-[20px]">Order Now</span>
                    <button class="w-12 h-12 md:w-14 md:h-14 rounded-full text-white flex items-center justify-center hover:bg-[#EA580C] transition-colors shrink-0 shadow-lg bg-[#172901] border border-white">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7"/><path d="M7 7h10v10"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Nav Buttons -->
    <div class="absolute right-6 top-1/2 -translate-y-1/2 hidden xl:flex flex-col gap-2 z-20 gsap-slide-left">
        <button class="w-10 h-10 rounded-full bg-[#1a2311]/80 backdrop-blur-sm border border-white/10 flex items-center justify-center text-white hover:bg-black transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="rotate-180"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </button>
        <button class="w-10 h-10 rounded-full bg-[#F97316] text-white flex items-center justify-center hover:bg-[#EA580C] transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </button>
    </div>
</section>
