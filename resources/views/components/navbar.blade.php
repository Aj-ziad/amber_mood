<nav x-data="{ scrolled: false }" 
     @scroll.window="scrolled = (window.pageYOffset > 50)"
     :class="scrolled ? 'glass-panel py-4 shadow-2xl shadow-black/50' : 'bg-transparent py-6'"
     class="fixed w-full z-50 top-0 px-6 md:px-12 flex justify-between items-center transition-all duration-500">
    
    <!-- Logo: Square with Orange Dot -->
    <a href="/" class="flex items-center gap-4 group">
        <div class="relative w-12 h-12 flex items-center justify-center border border-white/30 text-white font-serif text-2xl group-hover:border-amber transition-colors duration-300">
            A
            <div class="absolute -bottom-1.5 -right-1.5 w-3.5 h-3.5 bg-amber rounded-full shadow-[0_0_12px_rgba(255,107,0,0.8)]"></div>
        </div>
        <span class="font-serif text-2xl tracking-widest hidden sm:block">AMBER</span>
    </a>

    <!-- Nav Links: Text + Orange Circle Arrow -->
    <div class="hidden md:flex items-center gap-10">
        <a href="#collections" class="group flex items-center gap-3 text-sm uppercase tracking-widest text-white/80 hover:text-white transition-colors duration-300">
            <span>Collections</span>
            <div class="w-8 h-8 rounded-full bg-amber flex items-center justify-center group-hover:scale-110 shadow-lg shadow-amber/20 transition-transform duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="white" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" /></svg>
            </div>
        </a>
        <a href="#luxury" class="group flex items-center gap-3 text-sm uppercase tracking-widest text-white/80 hover:text-white transition-colors duration-300">
            <span>Our Heritage</span>
            <div class="w-8 h-8 rounded-full bg-amber flex items-center justify-center group-hover:scale-110 shadow-lg shadow-amber/20 transition-transform duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="white" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" /></svg>
            </div>
        </a>
    </div>
</nav>
