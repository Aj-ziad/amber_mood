<section id="collections" class="py-32 px-6 md:px-12 max-w-7xl mx-auto">
    <div class="text-center mb-20" x-data="{ shown: false }" x-intersect.threshold.0.5="shown = true">
        <h2 class="font-serif text-4xl md:text-5xl transition-all duration-1000 transform translate-y-10 opacity-0"
            :class="shown ? '!translate-y-0 !opacity-100' : ''">
            The <span class="italic text-amber">Amber</span> Collections
        </h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Collection Item 1 -->
        <div class="glass-panel rounded-2xl p-8 group hover:bg-white/10 transition-colors duration-500 cursor-pointer"
             x-data="{ shown: false }" x-intersect.threshold.0.2="shown = true"
             :class="shown ? 'animate-fade-in-up' : 'opacity-0 translate-y-10'" style="transition: all 0.8s ease;">
            <h3 class="font-serif text-2xl mb-4 text-white group-hover:text-amber transition-colors">Midnight Wood</h3>
            <p class="text-white/60 font-light text-sm leading-relaxed mb-8">Deep cedar, aged mahogany, and dark resins captured at the witching hour.</p>
            <div class="w-10 h-10 rounded-full border border-white/20 flex items-center justify-center group-hover:bg-amber group-hover:border-amber transition-all duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="white" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" /></svg>
            </div>
        </div>

        <!-- Collection Item 2 -->
        <div class="glass-panel rounded-2xl p-8 group hover:bg-white/10 transition-colors duration-500 cursor-pointer"
             x-data="{ shown: false }" x-intersect.threshold.0.2="shown = true"
             :class="shown ? 'animate-fade-in-up delay-100' : 'opacity-0 translate-y-10'" style="transition: all 0.8s ease 0.2s;">
            <h3 class="font-serif text-2xl mb-4 text-white group-hover:text-amber transition-colors">Dawn Amber</h3>
            <p class="text-white/60 font-light text-sm leading-relaxed mb-8">A bright, fleeting top note of wild orange settling into warm, glowing amber.</p>
            <div class="w-10 h-10 rounded-full border border-white/20 flex items-center justify-center group-hover:bg-amber group-hover:border-amber transition-all duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="white" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" /></svg>
            </div>
        </div>

        <!-- Collection Item 3 -->
        <div class="glass-panel rounded-2xl p-8 group hover:bg-white/10 transition-colors duration-500 cursor-pointer"
             x-data="{ shown: false }" x-intersect.threshold.0.2="shown = true"
             :class="shown ? 'animate-fade-in-up delay-200' : 'opacity-0 translate-y-10'" style="transition: all 0.8s ease 0.4s;">
            <h3 class="font-serif text-2xl mb-4 text-white group-hover:text-amber transition-colors">Rain Ritual</h3>
            <p class="text-white/60 font-light text-sm leading-relaxed mb-8">The scent of the forest floor exactly five minutes after a heavy downpour.</p>
            <div class="w-10 h-10 rounded-full border border-white/20 flex items-center justify-center group-hover:bg-amber group-hover:border-amber transition-all duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="white" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" /></svg>
            </div>
        </div>
    </div>
</section>
