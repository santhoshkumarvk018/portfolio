document.addEventListener('DOMContentLoaded', () => {
    gsap.registerPlugin(ScrollTrigger);

    // --- 1. Simple Full-Page Particles (Starfield / Dust) ---
    // --- 1. Interactive Particles (Floating & Mouse Repulsion) ---
    const canvas = document.querySelector('#bg-canvas');
    if (canvas) {
        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
        const renderer = new THREE.WebGLRenderer({ canvas: canvas, alpha: true });

        renderer.setSize(window.innerWidth, window.innerHeight);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));

        // Particles
        const particlesCount = 200; // Fewer but larger particles for quality
        const geometry = new THREE.BufferGeometry();
        const posArray = new Float32Array(particlesCount * 3);
        const randomArray = new Float32Array(particlesCount * 3); // For random movement

        for (let i = 0; i < particlesCount * 3; i++) {
            posArray[i] = (Math.random() - 0.5) * 15; // Spread
            randomArray[i] = (Math.random() - 0.5); // Velocity factor
        }

        geometry.setAttribute('position', new THREE.BufferAttribute(posArray, 3));
        geometry.setAttribute('aRandom', new THREE.BufferAttribute(randomArray, 3));

        // Custom Shader Material (Optional) or standard PointsMaterial
        // Staying with PointsMaterial for simpler compatibility but adding interactivity
        let material = new THREE.PointsMaterial({
            size: 0.05,
            color: new THREE.Color(getComputedStyle(document.documentElement).getPropertyValue('--primary-color').trim()),
            transparent: true,
            opacity: 0.8,
            blending: THREE.AdditiveBlending
        });

        // Theme Listener
        window.addEventListener('themeChanged', () => {
            const newColor = getComputedStyle(document.documentElement).getPropertyValue('--primary-color').trim();
            material.color.set(newColor);
        });

        const particlesMesh = new THREE.Points(geometry, material);
        scene.add(particlesMesh);

        camera.position.z = 3;

        // Mouse Interaction
        let mouseX = 0;
        let mouseY = 0;
        let targetX = 0;
        let targetY = 0;

        const windowHalfX = window.innerWidth / 2;
        const windowHalfY = window.innerHeight / 2;

        document.addEventListener('mousemove', (event) => {
            mouseX = (event.clientX - windowHalfX);
            mouseY = (event.clientY - windowHalfY);
        });

        const clock = new THREE.Clock();

        function tick() {
            targetX = mouseX * 0.001;
            targetY = mouseY * 0.001;

            const elapsedTime = clock.getElapsedTime();

            // Gentle Rotation
            particlesMesh.rotation.y += 0.002;
            particlesMesh.rotation.x += 0.001;

            // Mouse Repulsion / Swipe Effect
            // We gently move the entire mesh based on mouse position for a parallax feel
            particlesMesh.rotation.y += 0.05 * (targetX - particlesMesh.rotation.y);
            particlesMesh.rotation.x += 0.05 * (targetY - particlesMesh.rotation.x);

            // Pulse effect
            material.size = 0.05 + Math.sin(elapsedTime * 2) * 0.01;

            renderer.render(scene, camera);
            window.requestAnimationFrame(tick);
        }

        tick();

        window.addEventListener('resize', () => {
            camera.aspect = window.innerWidth / window.innerHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(window.innerWidth, window.innerHeight);
        });
    }

    // Helper: Create a circle texture programmatically
    function getCircleTexture() {
        const size = 32;
        const canvas = document.createElement('canvas');
        canvas.width = size;
        canvas.height = size;
        const ctx = canvas.getContext('2d');
        ctx.beginPath();
        ctx.arc(size / 2, size / 2, size / 2, 0, Math.PI * 2);
        ctx.fillStyle = 'white';
        ctx.fill();
        const texture = new THREE.CanvasTexture(canvas);
        return texture;
    }

    // --- 2. Custom Cursor & Magnetic Buttons ---
    const cursor = document.querySelector('.cursor');
    const follower = document.querySelector('.cursor-follower');

    if (cursor && follower) {
        let posX = 0, posY = 0;
        let mouseX = 0, mouseY = 0;

        document.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
            gsap.to(cursor, { x: mouseX, y: mouseY, duration: 0 });
        });

        gsap.ticker.add(() => {
            const dt = 1.0 - Math.pow(1.0 - 0.1, gsap.ticker.deltaRatio());
            posX += (mouseX - posX) * dt * 0.5;
            posY += (mouseY - posY) * dt * 0.5;
            gsap.set(follower, { x: posX, y: posY });
        });

        // Hover Effects
        const links = document.querySelectorAll('a, button, .project-card, .skill-item, input[type="submit"]');
        links.forEach(link => {
            link.addEventListener('mouseenter', () => {
                gsap.to(follower, { scale: 1.5, opacity: 0.5, duration: 0.3 });
                cursor.classList.add('active');
            });
            link.addEventListener('mouseleave', () => {
                gsap.to(follower, { scale: 1, opacity: 1, duration: 0.3 });
                cursor.classList.remove('active');
            });
        });
    }

    // --- 3. Scroll Animations ---
    gsap.from('.hero-title', {
        duration: 1.2,
        y: 100,
        opacity: 0,
        ease: 'power4.out',
        delay: 0.2
    });

    gsap.from('.hero p', {
        duration: 1.2,
        y: 50,
        opacity: 0,
        ease: 'power4.out',
        delay: 0.4
    });

    gsap.from('.hero-btns', {
        duration: 1.2,
        y: 50,
        opacity: 0,
        ease: 'power4.out',
        delay: 0.6
    });

    gsap.utils.toArray('.section-title').forEach(title => {
        gsap.from(title, {
            scrollTrigger: {
                trigger: title,
                start: 'top 80%',
                toggleActions: 'play none none reverse'
            },
            y: 50,
            opacity: 0,
            duration: 1
        });
    });

    gsap.utils.toArray('.glass-card, .skill-item, .timeline-item').forEach(el => {
        gsap.from(el, {
            scrollTrigger: {
                trigger: el,
                start: 'top 85%',
                toggleActions: 'play none none reverse'
            },
            y: 50,
            opacity: 0,
            duration: 0.8,
            ease: 'power2.out'
        });
    });

    // --- 4. Live Clock ---
    function updateClock() {
        const clock = document.getElementById('live-clock');
        if (clock) {
            clock.textContent = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        }
    }
    setInterval(updateClock, 1000);
    updateClock();

    // --- 5. Navigation Scroll Effect ---
    const nav = document.querySelector('.navbar');
    if (nav) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                nav.style.padding = '0.8rem 0';
                nav.style.background = 'rgba(10, 10, 10, 0.9)';
            } else {
                nav.style.padding = '1.2rem 0';
                nav.style.background = 'rgba(10, 10, 10, 0.7)';
            }
        });
    }

    // --- 6. Mobile Menu ---
    const burger = document.querySelector('.burger');
    const navLinks = document.querySelector('.nav-links');
    const navLinksItems = document.querySelectorAll('.nav-links li');

    if (burger && navLinks) {
        burger.addEventListener('click', () => {
            // Toggle Nav
            navLinks.classList.toggle('nav-active');

            // Animate Links
            navLinksItems.forEach((link, index) => {
                if (link.style.animation) {
                    link.style.animation = '';
                } else {
                    link.style.animation = `navLinkFade 0.5s ease forwards ${index / 7 + 0.3}s`;
                }
            });

            // Burger Animation
            burger.classList.toggle('toggle');
        });

        // Close menu when clicking a link
        navLinksItems.forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('nav-active');
                burger.classList.remove('toggle');
                navLinksItems.forEach(link => {
                    link.style.animation = '';
                });
            });
        });
    }

    // --- 7. Tilt Effect ---
    document.querySelectorAll('.project-card, .glass-card').forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            const rotateX = ((y - centerY) / centerY) * -5;
            const rotateY = ((x - centerX) / centerX) * 5;

            card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0)';
        });
    });
});
