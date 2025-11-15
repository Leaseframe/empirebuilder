gsap.from('.hero h1', { opacity: 0, y: 50, duration: 1, delay: 0.5 });
gsap.from('.projects-preview', { opacity: 0, y: 50, duration: 1, scrollTrigger: { trigger: '.projects-preview' } });