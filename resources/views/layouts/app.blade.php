<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Amber</title>

    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- GSAP & ScrollTrigger -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['system-ui', 'sans-serif'],
                        serif: ['Georgia', 'serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-[#fafafa] font-sans text-black overflow-x-hidden">
    @yield('content')

    <!-- Centralized GSAP Animations -->
    <script>
        document.addEventListener("DOMContentLoaded", (event) => {
            gsap.registerPlugin(ScrollTrigger);

            // 1. Reveal Elements (Fade Up)
            gsap.utils.toArray('.gsap-fade-up').forEach(elem => {
                gsap.fromTo(elem, 
                    { y: 60, opacity: 0 },
                    { 
                        y: 0, 
                        opacity: 1, 
                        duration: 1.2, 
                        ease: "power3.out",
                        scrollTrigger: {
                            trigger: elem,
                            start: "top 85%",
                            toggleActions: "play none none reverse"
                        }
                    }
                );
            });

            // 2. Parallax Image Effects
            gsap.utils.toArray('.gsap-parallax').forEach(container => {
                const img = container.querySelector('img');
                gsap.to(img, {
                    yPercent: 15,
                    ease: "none",
                    scrollTrigger: {
                        trigger: container,
                        start: "top bottom", 
                        end: "bottom top",
                        scrub: true
                    } 
                });
            });

            // 3. Staggered Grid Items
            gsap.utils.toArray('.gsap-stagger-container').forEach(container => {
                const items = container.querySelectorAll('.gsap-stagger-item');
                gsap.fromTo(items, 
                    { y: 50, opacity: 0 },
                    { 
                        y: 0, 
                        opacity: 1, 
                        duration: 1, 
                        stagger: 0.15,
                        ease: "power2.out",
                        scrollTrigger: {
                            trigger: container,
                            start: "top 80%",
                            toggleActions: "play none none reverse"
                        }
                    }
                );
            });
            
            // 4. Horizontal Slide-ins
            gsap.utils.toArray('.gsap-slide-left').forEach(elem => {
                gsap.fromTo(elem, 
                    { x: -50, opacity: 0 },
                    { 
                        x: 0, opacity: 1, duration: 1.2, ease: "power3.out",
                        scrollTrigger: { trigger: elem, start: "top 80%", toggleActions: "play none none reverse" }
                    }
                );
            });
            
            gsap.utils.toArray('.gsap-slide-right').forEach(elem => {
                gsap.fromTo(elem, 
                    { x: 50, opacity: 0 },
                    { 
                        x: 0, opacity: 1, duration: 1.2, ease: "power3.out",
                        scrollTrigger: { trigger: elem, start: "top 80%", toggleActions: "play none none reverse" }
                    }
                );
            });

            // 5. Scale Up
            gsap.utils.toArray('.gsap-scale-up').forEach(elem => {
                gsap.fromTo(elem, 
                    { scale: 0.9, opacity: 0 },
                    { 
                        scale: 1, opacity: 1, duration: 1.5, ease: "expo.out",
                        scrollTrigger: { trigger: elem, start: "top 85%", toggleActions: "play none none reverse" }
                    }
                );
            });
        });
    </script>
</body>
</html>
