<section class="relative min-h-[900px] flex flex-col overflow-hidden bg-[#1a2311]">
    <!-- Background Image -->
    <div class="absolute inset-0 w-full h-full gsap-parallax">
        <!-- Replaced with actual file -->
        <img src="{{ asset('images/hero-image-1.png') }}" alt="Perfume bottle" class="w-full h-[120%] object-cover object-center opacity-80 -top-[10%] relative" />
        <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-transparent to-black/60"></div>
    </div>

    <!-- Header Overlay -->
    <header class="relative z-50 w-full">
        <div class="max-w-[1400px] mx-auto px-6 py-6">
            <div class="flex items-center justify-between">
                <!-- Logo & Left Nav -->
                <div class="flex items-center gap-6">
                    <a href="#" class="font-sans font-medium text-white text-xl tracking-wide flex items-center gap-2">Amber</a>
                    <div class="hidden md:flex items-center gap-2 bg-white/10 backdrop-blur-md rounded-full px-3 py-1.5">
                        <button class="text-white hover:text-white/70 p-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                        </button>
                        <button class="text-white hover:text-white/70 p-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" x2="12" y1="19" y2="22"/></svg>
                        </button>
                        <button class="text-white hover:text-white/70 p-1.5">
                            <div class="w-4 h-4 border border-white rounded-full"></div>
                        </button>
                    </div>
                </div>

                <!-- Right Nav -->
                <div class="flex items-center gap-2 bg-white/10 backdrop-blur-md rounded-full px-3 py-1.5">
                    <button class="text-white hover:text-[#F97316] transition-colors p-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                    </button>
                    <div class="w-px h-4 bg-white/30 mx-1"></div>
                    <button class="text-white hover:text-[#F97316] transition-colors p-2 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <span class="text-xs hidden md:inline">younes...</span>
                    </button>
                    <button class="text-white hover:text-[#F97316] transition-colors p-2">
                        <div class="w-5 h-5 rounded-full border border-white flex items-center justify-center text-[10px]">EN</div>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <div class="relative z-10 flex-1 flex flex-col justify-end max-w-[1400px] mx-auto w-full px-6 pb-20">
        <!-- Floating tags -->
        <div class="absolute top-1/4 left-6 flex gap-2 gsap-fade-up">
           <span class="bg-white/10 backdrop-blur-md border border-white/20 text-white text-xs px-3 py-1 rounded-full">Jasmine</span>
           <span class="bg-white/10 backdrop-blur-md border border-white/20 text-white text-xs px-3 py-1 rounded-full">Rose</span>
           <span class="bg-white/10 backdrop-blur-md border border-white/20 text-white text-xs px-3 py-1 rounded-full">Vanilla</span>
        </div>
        <div class="absolute top-[30%] left-6 flex gap-2 gsap-fade-up">
           <span class="bg-[#4ADE80]/80 backdrop-blur-md text-black font-medium text-xs px-3 py-1 rounded-full">Melon</span>
           <span class="bg-white/10 backdrop-blur-md border border-white/20 text-white text-xs px-3 py-1 rounded-full">Amber</span>
        </div>

        <!-- Floating Card -->
        <!-- Cleaned Alpine, Added GSAP class -->
        <div class="absolute top-[20%] right-10 backdrop-blur-lg border border-white/20 p-4 rounded-[2rem] w-64 hidden lg:block shadow-2xl bg-[#142c1e42] gsap-slide-right">
            <div class="flex justify-between items-start mb-4 px-2 pt-2">
                <span class="text-white text-sm font-serif italic tracking-wide"><span class="not-italic">Eau De</span> <span class="italic">Perfume</span></span>
                <div class="w-2 h-2 bg-white rounded-full mt-1.5 opacity-80"></div>
            </div>
            <div class="h-40 bg-black/20 rounded-[1.25rem] mb-4 overflow-hidden relative">
                <!-- Replaced with actual file -->
                <img src="{{ asset('images/image-3.png') }}" class="absolute inset-0 w-full h-full object-cover" alt="Bottle" />
            </div>
            <div class="flex justify-between items-center px-2 pb-2">
                <span class="text-white/70 text-xs font-light tracking-wider uppercase">Natural Extract</span>
                <div class="bg-[#2A4B3A] border border-white/10 hover:bg-[#345A46] transition-colors cursor-pointer flex items-center gap-1.5 text-white text-[10px] px-3 py-1.5 rounded-full uppercase tracking-wider">
                    Vanilla <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-[#F97316]"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-end gsap-stagger-container">
            <div class="mb-4 lg:mb-0 gsap-stagger-item">
                <p class="text-white/80 text-lg md:text-xl font-serif italic mb-4">
                    Where Luxury Meets<br/>Everyday Elegance
                </p>
                <h1 class="text-white text-7xl md:text-[120px] font-sans font-medium tracking-tight leading-none">
                    Amber
                </h1>
            </div>
            
            <div class="flex flex-col items-start lg:items-end w-full gsap-stagger-item">
                <h2 class="text-white text-7xl md:text-[120px] font-serif italic leading-none mb-6">
                    Perfume
                </h2>
                <button class="bg-[#F97316] text-white px-6 py-3 rounded-full text-sm font-medium flex items-center gap-3 hover:bg-[#EA580C] transition-colors">
                    Order Now
                    <div class="w-6 h-6 bg-white/20 rounded-full flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </div>
                </button>
            </div>
        </div>
    </div>
</section>
