gsap.registerPlugin(ScrollTrigger);

document.addEventListener('DOMContentLoaded', () => {

    // --- 1. Three.js Background with Mouse Interaction ---
    const canvas = document.querySelector('#bg-canvas');
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
    const renderer = new THREE.WebGLRenderer({ canvas: canvas, alpha: true });

    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.setPixelRatio(window.devicePixelRatio);

    const particlesGeometry = new THREE.BufferGeometry();
    const particlesCount = 2000;

    const posArray = new Float32Array(particlesCount * 3);

    for (let i = 0; i < particlesCount * 3; i++) {
        posArray[i] = (Math.random() - 0.5) * 50;
    }

    particlesGeometry.setAttribute('position', new THREE.BufferAttribute(posArray, 3));

    const material = new THREE.PointsMaterial({
        size: 0.02,
        color: 0x00f2fe,
        transparent: true,
        opacity: 0.8,
    });

    const particlesMesh = new THREE.Points(particlesGeometry, material);
    scene.add(particlesMesh);

    camera.position.z = 3;

    let mouseX = 0;
    let mouseY = 0;

    const clock = new THREE.Clock();

    const tick = () => {
        const elapsedTime = clock.getElapsedTime();
        // Gentle rotation
        particlesMesh.rotation.y = elapsedTime * 0.05;
        // React to mouse
        particlesMesh.rotation.x = -mouseY * 0.0005;
        particlesMesh.rotation.z = mouseX * 0.0005;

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


    // --- 2. Custom Cursor & Magnetic Buttons ---
    const cursor = document.querySelector('.cursor');
    const follower = document.querySelector('.cursor-follower');

    document.addEventListener('mousemove', (e) => {
        gsap.to(cursor, { x: e.clientX, y: e.clientY, duration: 0 });
        gsap.to(follower, { x: e.clientX, y: e.clientY, duration: 0.1 });
    });

    // Magnetic Effect
    document.querySelectorAll('.btn').forEach(btn => {
        btn.addEventListener('mousemove', (e) => {
            const rect = btn.getBoundingClientRect();
            const x = e.clientX - rect.left - rect.width / 2;
            const y = e.clientY - rect.top - rect.height / 2;

            gsap.to(btn, { x: x * 0.3, y: y * 0.3, duration: 0.3, ease: 'power2.out' });
        });

        btn.addEventListener('mouseleave', () => {
            gsap.to(btn, { x: 0, y: 0, duration: 0.3, ease: 'elastic.out(1, 0.3)' });
        });

        // Cursor Scale on hover
        btn.addEventListener('mouseenter', () => {
            gsap.to(follower, { scale: 2, borderColor: '#4facfe', duration: 0.3 });
            gsap.to(cursor, { scale: 0, duration: 0.3 });
        });
        btn.addEventListener('mouseleave', () => {
            gsap.to(follower, { scale: 1, borderColor: '#00f2fe', duration: 0.3 });
            gsap.to(cursor, { scale: 1, duration: 0.3 });
        });
    });


    // --- 3. Text Glitch / Scramble Effect ---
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
                        return letters[Math.floor(Math.random() * 26)];
                    })
                    .join("");

                if (iterations >= event.target.dataset.original.length) {
                    clearInterval(interval);
                }

                iterations += 1 / 3;
            }, 30);
        });
    });

    // --- 4. Scroll Animations ---
    gsap.from('.hero-content h1', { y: 100, opacity: 0, duration: 1, ease: 'power4.out', delay: 0.5 });
    gsap.from('.hero-content p', { y: 50, opacity: 0, duration: 1, ease: 'power4.out', delay: 0.8 });
    gsap.from('.hero-btns', { y: 50, opacity: 0, duration: 1, ease: 'power4.out', delay: 1 });

    gsap.utils.toArray('.glass-card').forEach(card => {
        gsap.from(card, {
            scrollTrigger: {
                trigger: card,
                start: 'top 85%',
            },
            y: 50,
            opacity: 0,
            duration: 0.8,
            ease: 'power3.out'
        });
    });

    // Navbar Scrolled Effect
    window.addEventListener('scroll', () => {
        const nav = document.querySelector('.navbar');
        if (window.scrollY > 100) nav.classList.add('scrolled');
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
});
