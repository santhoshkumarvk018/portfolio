gsap.registerPlugin(ScrollTrigger);

document.addEventListener('DOMContentLoaded', () => {

    // --- 1. Three.js Background with Smooth Wave ---
    const canvas = document.querySelector('#bg-canvas');
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
    const renderer = new THREE.WebGLRenderer({ canvas: canvas, alpha: true });

    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2)); // Limit pixel ratio for performance

    const particlesGeometry = new THREE.BufferGeometry();
    const particlesCount = 1500; // Reduced slighty for performance

    const posArray = new Float32Array(particlesCount * 3);

    for (let i = 0; i < particlesCount * 3; i++) {
        posArray[i] = (Math.random() - 0.5) * 50;
    }

    particlesGeometry.setAttribute('position', new THREE.BufferAttribute(posArray, 3));

    const material = new THREE.PointsMaterial({
        size: 0.03, // Slightly larger
        color: 0x00f2fe,
        transparent: true,
        opacity: 0.6,
        sizeAttenuation: true
    });

    const particlesMesh = new THREE.Points(particlesGeometry, material);
    scene.add(particlesMesh);

    camera.position.z = 3;

    let mouseX = 0;
    let mouseY = 0;

    const clock = new THREE.Clock();

    const tick = () => {
        const elapsedTime = clock.getElapsedTime();

        // Gentle wave movement
        particlesMesh.rotation.y = elapsedTime * 0.03;
        particlesMesh.rotation.x = mouseY * 0.0001;
        particlesMesh.rotation.z = mouseX * 0.0001;

        // Wave effect on individual particles could be done in shader, but here simple rotation is smoother
        // We can add a gentle breathe effect
        const scale = 1 + Math.sin(elapsedTime * 0.5) * 0.05;
        particlesMesh.scale.set(scale, scale, scale);

        renderer.render(scene, camera);
        window.requestAnimationFrame(tick);
    }

    tick();

    window.addEventListener('resize', () => {
        camera.aspect = window.innerWidth / window.innerHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(window.innerWidth, window.innerHeight);
    });

    document.addEventListener('mousemove', (event) => {
        mouseX = event.clientX;
        mouseY = event.clientY;
    });


    // --- 2. Custom Cursor & Magnetic Buttons (Smoother) ---
    const cursor = document.querySelector('.cursor');
    const follower = document.querySelector('.cursor-follower');

    // Use a lag variable for ultra smooth following
    let posX = 0, posY = 0;
    let mouseX_cursor = 0, mouseY_cursor = 0;

    document.addEventListener('mousemove', (e) => {
        mouseX_cursor = e.clientX;
        mouseY_cursor = e.clientY;

        // Instant dot
        gsap.to(cursor, { x: mouseX_cursor, y: mouseY_cursor, duration: 0 });
    });

    // Smooth follower loop
    gsap.ticker.add(() => {
        const dt = 1.0 - Math.pow(1.0 - 0.1, gsap.ticker.deltaRatio());
        posX += (mouseX_cursor - posX) * dt * 0.5; // Smooth lag
        posY += (mouseY_cursor - posY) * dt * 0.5;

        gsap.set(follower, { x: posX, y: posY });
    });

    // Magnetic Effect
    document.querySelectorAll('.btn').forEach(btn => {
        btn.addEventListener('mousemove', (e) => {
            const rect = btn.getBoundingClientRect();
            const x = e.clientX - rect.left - rect.width / 2;
            const y = e.clientY - rect.top - rect.height / 2;

            gsap.to(btn, { x: x * 0.4, y: y * 0.4, duration: 0.5, ease: 'power3.out' });
        });

        btn.addEventListener('mouseleave', () => {
            gsap.to(btn, { x: 0, y: 0, duration: 0.8, ease: 'elastic.out(1, 0.4)' });
        });

        // Cursor Scale on hover - Simplified for Blend Mode
        btn.addEventListener('mouseenter', () => {
            gsap.to(follower, { scale: 1.5, background: 'rgba(255,255,255,0.3)', duration: 0.3 });
            gsap.to(cursor, { scale: 0.5, duration: 0.3 });
        });
        btn.addEventListener('mouseleave', () => {
            gsap.to(follower, { scale: 1, background: 'rgba(255,255,255,0.1)', duration: 0.3 });
            gsap.to(cursor, { scale: 1, duration: 0.3 });
        });
    });


    // --- 3. Text Glitch / Scramble Effect (Less chaotic) ---
    const glitchTexts = document.querySelectorAll('.glitch-text, .section-title');
    const letters = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";

    glitchTexts.forEach(text => {
        text.dataset.original = text.innerText;

        text.addEventListener('mouseover', event => {
            let iterations = 0;
            const interval = setInterval(() => {
                event.target.innerText = event.target.innerText.split("")
                    .map((letter, index) => {
                        if (index < iterations) {
                            return event.target.dataset.original[index];
                        }
                        // Keep spaces relative to original text, don't glitch them
                        if (event.target.dataset.original[index] === ' ') {
                            return ' ';
                        }
                        return letters[Math.floor(Math.random() * 26)];
                    })
                    .join("");

                if (iterations >= event.target.dataset.original.length) {
                    clearInterval(interval);
                    event.target.innerText = event.target.dataset.original; // Force final reset
                }

                iterations += 1 / 4; // Slower reveal
            }, 40); // Slower interval
        });
    });

    // --- 4. Scroll Animations (Smoother reveal) ---
    gsap.defaults({ ease: "expo.out", duration: 1.5 });

    // gsap.from('.hero-content h1', { y: 100, opacity: 0, delay: 0.5 }); // Removed as requested
    gsap.from('.hero-content p', { y: 50, opacity: 0, delay: 0.8 });
    gsap.from('.hero-btns', { y: 50, opacity: 0, delay: 1 });

    gsap.utils.toArray('.glass-card').forEach(card => {
        gsap.from(card, {
            scrollTrigger: {
                trigger: card,
                start: 'top 85%',
                toggleActions: "play none none reverse"
            },
            y: 80,
            opacity: 0,
            duration: 1.2,
            clearProps: "all"
        });
    });

    // Extended Scroll Reveal
    gsap.utils.toArray('.section-title, .skills-grid, .skills-minimal, .skills-orb, .contact-form, .input-group').forEach(el => {
        gsap.from(el, {
            scrollTrigger: {
                trigger: el,
                start: 'top 85%',
                toggleActions: "play none none reverse"
            },
            y: 50,
            opacity: 0,
            duration: 1,
            clearProps: "all"
        });
    });

    // --- 4.5. 3D Tilt Effect for Cards ---
    document.querySelectorAll('.tilt-card').forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            // Calculate center
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;

            // Limit rotation to 15 degrees
            const rotateX = ((y - centerY) / centerY) * -10;
            const rotateY = ((x - centerX) / centerX) * 10;

            card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.02)`;
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = `perspective(1000px) rotateX(0) rotateY(0) scale(1)`;
        });
    });

    // Navbar Scrolled Effect
    window.addEventListener('scroll', () => {
        const nav = document.querySelector('.navbar');
        if (window.scrollY > 50) nav.classList.add('scrolled');
        else nav.classList.remove('scrolled');
    });

    // Mobile Menu
    const burger = document.querySelector('.burger');
    const nav = document.querySelector('.nav-links');

    if (burger) {
        burger.addEventListener('click', () => {
            nav.classList.toggle('nav-active');
            burger.classList.toggle('toggle');
        });
    }

    // --- 5. Frontend Theme Toggle ---
    const themeBtn = document.getElementById('theme-toggle-btn');
    const rootParams = document.documentElement;
    // Store original admin-set theme
    const adminTheme = rootParams.getAttribute('data-theme') || 'default';

    // Check saved user preference
    const savedTheme = localStorage.getItem('user-theme');
    if (savedTheme) {
        rootParams.setAttribute('data-theme', savedTheme);
        if (themeBtn) {
            themeBtn.checked = (savedTheme === 'minimal');
        }
    }

    if (themeBtn) {
        themeBtn.addEventListener('change', () => {
            let newTheme;

            // Checked = Light Mode (minimal)
            if (themeBtn.checked) {
                newTheme = 'minimal';
            } else {
                // Unchecked = Back to Admin Theme (Default/Dark)
                newTheme = (adminTheme === 'minimal') ? 'default' : adminTheme;
            }

            rootParams.setAttribute('data-theme', newTheme);
            localStorage.setItem('user-theme', newTheme);
        });
    }

    // --- 6. Live Clock ---
    function updateClock() {
        const clockEl = document.getElementById('live-clock');
        if (clockEl) {
            const now = new Date();
            clockEl.innerText = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        }
    }
    setInterval(updateClock, 1000);
    updateClock();
    // --- 7. Back to Top Button ---
    const backToTopBtn = document.getElementById('backToTop');
    if (backToTopBtn) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                backToTopBtn.style.display = 'block';
            } else {
                backToTopBtn.style.display = 'none';
            }
        });

        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
});
