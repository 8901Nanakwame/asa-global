// import './bootstrap';

// 1. Import GSAP
import { gsap } from "gsap";

// Optional: Import Plugins (like ScrollTrigger)
import { ScrollTrigger } from "gsap/ScrollTrigger";

// 2. Register Plugins (if you imported any)


    // ensure DOM is ready and GSAP is loaded
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') {
            console.error('GSAP or ScrollTrigger not loaded');
            return;
        }

        // register plugin
        gsap.registerPlugin(ScrollTrigger);

        // simple GSAP scroll-in animations using ScrollTrigger
        // animate a set of common page blocks when they enter the viewport
        gsap.utils.toArray('header, main > section, .values, .group, .testimonialSwiper').forEach((el, i) => {
            gsap.from(el, {
                y: 40,
                opacity: 0,
                duration: 0.8,
                ease: 'power2.out',
                delay: i * 0.06,
                scrollTrigger: {
                    trigger: el,
                    start: 'top 85%',
                    toggleActions: 'play none none reverse',
                    // set markers: true for debugging
                }
            });
        });

        // optional: stagger inner children for card lists or text blocks
        gsap.utils.toArray('.swiper').forEach((container) => {
            gsap.from(container.children, {
                y: 20,
                opacity: 0,
                stagger: 0.12,
                duration: 0.6,
                ease: 'power2.out',
                scrollTrigger: {
                    trigger: container,
                    start: 'top 85%',
                    toggleActions: 'play none none reverse'
                }
            });
        });
    });