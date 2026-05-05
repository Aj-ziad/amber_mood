<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Amber - Luxury Perfume & Beauty</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        :root {
            --dark-green: #0a1f15;
            --orange-accent: #FF6B00;
            --cream: #fdfcf8;
        }
        body {
            background-color: var(--dark-green);
            color: var(--cream);
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }
        .font-serif {
            font-family: 'Playfair Display', serif;
        }
        /* Glassmorphism */
        .glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1rem;
        }
        /* Fade-in-up animation classes */
        .fade-in-up {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .fade-in-up.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body class="antialiased selection:bg-[#FF6B00] selection:text-white" x-data="{ cartOpen: false, scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 50)">
    
    <!-- Navigation -->
    <nav :class="{'glass shadow-2xl border-white/10': scrolled, 'bg-transparent border-transparent': !scrolled}" class="fixed w-full z-50 transition-all duration-500 py-4 px-6 md:px-12">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            
            <!-- Logo: Geometric square shape featuring 'Amber' alongside a distinct orange dot -->
            <a href="/" class="flex items-center gap-3 group">
                <div class="w-12 h-12 border-2 border-white/80 flex items-center justify-center relative overflow-hidden transition-all duration-500 group-hover:border-[#FF6B00]">
                    <span class="font-serif text-xl font-bold text-white tracking-wider z-10 group-hover:text-[#FF6B00] transition-colors duration-500">A</span>
                </div>
                <div class="flex items-baseline gap-1 ml-2">
                    <span class="font-serif text-2xl tracking-widest uppercase text-white">Amber</span>
                    <span class="w-2 h-2 rounded-full bg-[#FF6B00]"></span>
                </div>
            </a>

            <!-- Nav Links: Orange circle next to or wrapping a white up-right pointing arrow -->
            <div class="hidden md:flex gap-12 items-center">
                @foreach(['Parfums', 'Soins', 'La Maison'] as $item)
                <a href="#" class="group flex items-center gap-3 text-xs uppercase tracking-[0.2em] text-white/80 hover:text-white transition-colors duration-300">
                    {{ $item }}
                    <span class="w-7 h-7 rounded-full border border-[#FF6B00] flex items-center justify-center transform transition-all duration-300 group-hover:scale-110 group-hover:bg-[#FF6B00] group-hover:shadow-[0_0_15px_rgba(255,107,0,0.4)]">
                        <svg class="w-3.5 h-3.5 text-[#FF6B00] group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 19L19 5M19 5v10M19 5H9"></path></svg>
                    </span>
                </a>
                @endforeach
            </div>

            <!-- Cart/Actions -->
            <div class="flex items-center gap-6">
                <button @click="cartOpen = true" class="group flex items-center gap-3 text-xs uppercase tracking-[0.2em] text-white/80 hover:text-white transition-colors duration-300">
                    Panier
                    <span class="w-7 h-7 rounded-full bg-white/10 border border-white/20 flex items-center justify-center transform transition-all duration-300 group-hover:bg-[#FF6B00] group-hover:border-[#FF6B00] group-hover:scale-110">
                        <span class="text-xs font-bold text-white">0</span>
                    </span>
                </button>
            </div>
        </div>
    </nav>

    <!-- Slide-over Cart (Minimal placeholder for context) -->
    <div x-show="cartOpen" class="fixed inset-0 z-[100] flex justify-end" style="display: none;">
        <div x-show="cartOpen" x-transition.opacity class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="cartOpen = false"></div>
        <div x-show="cartOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="relative w-full max-w-md bg-[#0a1f15] border-l border-white/10 h-full shadow-2xl flex flex-col z-10">
            <div class="p-8 border-b border-white/10 flex justify-between items-center">
                <h2 class="font-serif text-3xl italic text-white">Panier</h2>
                <button @click="cartOpen = false" class="text-white/50 hover:text-[#FF6B00] transition-colors">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="flex-1 p-8 flex flex-col items-center justify-center text-white/50">
                <span class="font-serif italic text-2xl mb-4 text-white">Votre panier est vide.</span>
                <button @click="cartOpen = false" class="text-[#FF6B00] uppercase tracking-widest text-sm border-b border-[#FF6B00] pb-1 hover:text-white hover:border-white transition-all">Découvrir la collection</button>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-t border-white/10 py-16 mt-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-[#06140d] z-0"></div>
        <div class="max-w-7xl mx-auto px-6 md:px-12 grid grid-cols-1 md:grid-cols-4 gap-12 relative z-10">
            <div class="col-span-1 md:col-span-2">
                <div class="flex items-baseline gap-1 mb-6">
                    <span class="font-serif text-3xl tracking-widest uppercase text-white">Amber</span>
                    <span class="w-2 h-2 rounded-full bg-[#FF6B00]"></span>
                </div>
                <p class="text-white/50 max-w-sm font-light leading-relaxed">
                    Une beauté luxueuse, naturelle et organique. Des fragrances créées pour éveiller les sens et honorer la nature.
                </p>
            </div>
            <div>
                <h3 class="font-serif italic text-xl mb-6 text-white">Découvrir</h3>
                <ul class="space-y-4 text-white/50 font-light text-sm">
                    <li><a href="#" class="hover:text-[#FF6B00] transition-colors">Parfums Signatures</a></li>
                    <li><a href="#" class="hover:text-[#FF6B00] transition-colors">Soins Visage</a></li>
                    <li><a href="#" class="hover:text-[#FF6B00] transition-colors">Notre Histoire</a></li>
                </ul>
            </div>
            <div>
                <h3 class="font-serif italic text-xl mb-6 text-white">Newsletter</h3>
                <div class="relative group">
                    <input type="email" placeholder="VOTRE EMAIL" class="w-full bg-transparent border-b border-white/20 py-4 text-xs font-light focus:outline-none focus:border-[#FF6B00] transition-colors uppercase text-white placeholder-white/30">
                    <button class="absolute right-0 bottom-4 text-[#FF6B00] text-sm hover:scale-110 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                </div>
            </div>
        </div>
    </footer>

    <!-- Intersection Observer for Scroll Animations -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const observerOptions = {
                root: null,
                rootMargin: '0px',
                threshold: 0.15
            };
            
            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        observer.unobserve(entry.target); // Run once
                    }
                });
            }, observerOptions);
            
            document.querySelectorAll('.fade-in-up').forEach(element => {
                observer.observe(element);
            });
        });
    </script>
</body>
</html>
