<script>
    window.addEventListener('load', () => {
        const loader = document.getElementById('loader');
        setTimeout(() => {
            loader.classList.add('hidden');
            document.body.style.overflow = '';
        }, 1400);
    });

    document.body.style.overflow = 'hidden';


    /* ============================================
    2. NAVBAR — Scroll Behavior + Hamburger
    ============================================ */
    const navbar = document.getElementById('navbar');
    const hamburger = document.getElementById('hamburger');
    const mobileMenu = document.getElementById('mobileMenu');
    const mobileLinks = document.querySelectorAll('.mobile-link');

    // Sticky navbar style on scroll
    window.addEventListener('scroll', () => {
        if (window.scrollY > 60) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    }, {
        passive: true
    });

    // Hamburger toggle
    hamburger.addEventListener('click', () => {
        hamburger.classList.toggle('open');
        mobileMenu.classList.toggle('open');
    });

    // Close mobile menu on link click
    mobileLinks.forEach(link => {
        link.addEventListener('click', () => {
            hamburger.classList.remove('open');
            mobileMenu.classList.remove('open');
        });
    });

    // Close on outside click
    document.addEventListener('click', (e) => {
        if (!navbar.contains(e.target)) {
            hamburger.classList.remove('open');
            mobileMenu.classList.remove('open');
        }
    });


    /* ============================================
    3. SMOOTH SCROLLING (Navbar Links)
    ============================================ */
    document.querySelectorAll('a[href^="#"]').forEach(link => {
        link.addEventListener('click', (e) => {
            const target = document.querySelector(link.getAttribute('href'));
            if (!target) return;
            e.preventDefault();
            const offsetTop = target.getBoundingClientRect().top + window.scrollY - 72;
            window.scrollTo({
                top: offsetTop,
                behavior: 'smooth'
            });
        });
    });


    /* ============================================
    4. HERO PARALLAX (lightweight)
    ============================================ */
    const heroBg = document.getElementById('heroBg');
    if (heroBg) {
        window.addEventListener('scroll', () => {
            const scrolled = window.scrollY;
            const rate = scrolled * 0.35;
            heroBg.style.transform = `translateY(${rate}px)`;
        }, {
            passive: true
        });
    }


    /* ============================================
    5. SCROLL REVEAL (IntersectionObserver)
    ============================================ */
    const revealTargets = document.querySelectorAll(
        '.reveal-up, .reveal-fade, .reveal-left, .reveal-right'
    );

    // Skip hero elements (animated by CSS keyframes)
    const revealObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    revealObserver.unobserve(entry.target); // fire once
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -60px 0px'
        }
    );

    revealTargets.forEach(el => {
        // Hero children are handled by CSS animation
        if (el.closest('.hero-content')) return;
        revealObserver.observe(el);
    });


    /* ============================================
    6. ANIMATED COUNTER (Stats)
    ============================================ */
    function animateCounter(el, target, duration = 1800) {
        let start = 0;
        const stepTime = 16;
        const steps = Math.ceil(duration / stepTime);
        const increment = target / steps;
        let current = 0;

        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            el.textContent = Math.floor(current).toLocaleString('id-ID');
        }, stepTime);
    }

    const statsObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const numbers = entry.target.querySelectorAll('.stat-num');
                    numbers.forEach(num => {
                        const target = parseInt(num.dataset.target, 10);
                        animateCounter(num, target);
                    });
                    statsObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.5
        }
    );

    const statsGrid = document.querySelector('.stats-grid');
    if (statsGrid) statsObserver.observe(statsGrid);


    /* ============================================
    7. MENU FILTER TABS
    ============================================ */
    const menuTabs = document.querySelectorAll('.menu-tab');
    const menuCards = document.querySelectorAll('.menu-card');

    menuTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            // Update active tab
            menuTabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');

            const filter = tab.dataset.filter;

            menuCards.forEach(card => {
                const category = card.dataset.category;
                if (filter === 'all' || category === filter) {
                    card.classList.remove('hidden-card');
                    // Re-trigger reveal animation
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(24px)';
                    setTimeout(() => {
                        card.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 20);
                } else {
                    card.classList.add('hidden-card');
                }
            });
        });
    });


    /* ============================================
    8. GALLERY LIGHTBOX
    ============================================ */
    const galleryItems = document.querySelectorAll('.gallery-item');
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightboxImg');
    const lightboxCap = document.getElementById('lightboxCaption');
    const lightboxClose = document.getElementById('lightboxClose');
    const lightboxPrev = document.getElementById('lightboxPrev');
    const lightboxNext = document.getElementById('lightboxNext');

    let currentLightboxIndex = 0;
    const galleryData = Array.from(galleryItems).map(item => ({
        src: item.dataset.src || item.querySelector('img').src,
        caption: item.querySelector('.gallery-overlay span')?.textContent || '',
    }));

    function openLightbox(index) {
        currentLightboxIndex = index;
        lightboxImg.src = galleryData[index].src;
        lightboxCap.textContent = galleryData[index].caption;
        lightbox.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        lightbox.classList.remove('active');
        document.body.style.overflow = '';
        setTimeout(() => {
            lightboxImg.src = '';
        }, 350);
    }

    function navigateLightbox(dir) {
        currentLightboxIndex = (currentLightboxIndex + dir + galleryData.length) % galleryData.length;
        lightboxImg.style.opacity = '0';
        lightboxImg.style.transform = 'scale(0.97)';
        setTimeout(() => {
            lightboxImg.src = galleryData[currentLightboxIndex].src;
            lightboxCap.textContent = galleryData[currentLightboxIndex].caption;
            lightboxImg.style.opacity = '1';
            lightboxImg.style.transform = 'scale(1)';
        }, 200);
    }

    lightboxImg.style.transition = 'opacity 0.2s ease, transform 0.2s ease';

    galleryItems.forEach((item, i) => {
        item.addEventListener('click', () => openLightbox(i));
    });

    lightboxClose.addEventListener('click', closeLightbox);
    lightboxPrev.addEventListener('click', () => navigateLightbox(-1));
    lightboxNext.addEventListener('click', () => navigateLightbox(1));

    // Close on backdrop click
    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) closeLightbox();
    });

    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (!lightbox.classList.contains('active')) return;
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowLeft') navigateLightbox(-1);
        if (e.key === 'ArrowRight') navigateLightbox(1);
    });


    /* ============================================
    9. TESTIMONIAL SLIDER
    ============================================ */
    const testiSlider = document.getElementById('testiSlider');
    const testiCards = testiSlider ? testiSlider.querySelectorAll('.testi-card') : [];
    const dotsWrap = document.getElementById('testiDots');
    const testiPrev = document.getElementById('testiPrev');
    const testiNext = document.getElementById('testiNext');

    let currentTesti = 0;
    let testiTimer;

    // Create dots
    testiCards.forEach((_, i) => {
        const dot = document.createElement('button');
        dot.classList.add('testi-dot');
        dot.setAttribute('aria-label', `Testimoni ${i + 1}`);
        if (i === 0) dot.classList.add('active');
        dot.addEventListener('click', () => goToTesti(i));
        dotsWrap.appendChild(dot);
    });

    const dots = dotsWrap ? dotsWrap.querySelectorAll('.testi-dot') : [];

    function goToTesti(index) {
        currentTesti = (index + testiCards.length) % testiCards.length;
        testiSlider.style.transform = `translateX(-${currentTesti * 100}%)`;
        dots.forEach((d, i) => d.classList.toggle('active', i === currentTesti));

        // Re-trigger star animation
        const activeCard = testiCards[currentTesti];
        const stars = activeCard.querySelector('.testi-stars');
        if (stars) {
            stars.style.animation = 'none';
            void stars.offsetWidth; // reflow
            stars.style.animation = '';
        }
    }

    function nextTesti() {
        goToTesti(currentTesti + 1);
    }

    function prevTesti() {
        goToTesti(currentTesti - 1);
    }

    if (testiPrev) testiPrev.addEventListener('click', () => {
        resetTimer();
        prevTesti();
    });
    if (testiNext) testiNext.addEventListener('click', () => {
        resetTimer();
        nextTesti();
    });

    function startTimer() {
        testiTimer = setInterval(nextTesti, 5000);
    }

    function resetTimer() {
        clearInterval(testiTimer);
        startTimer();
    }

    // Touch/swipe support
    let touchStartX = 0;
    if (testiSlider) {
        testiSlider.addEventListener('touchstart', (e) => {
            touchStartX = e.touches[0].clientX;
        }, {
            passive: true
        });

        testiSlider.addEventListener('touchend', (e) => {
            const diff = touchStartX - e.changedTouches[0].clientX;
            if (Math.abs(diff) > 50) {
                resetTimer();
                diff > 0 ? nextTesti() : prevTesti();
            }
        }, {
            passive: true
        });
    }

    startTimer();


    /* ============================================
    10. CONTACT FORM (Simulated Submit)
    ============================================ */
    const formSubmit = document.getElementById('formSubmit');
    const submitText = document.getElementById('submitText');
    const submitSpinner = document.getElementById('submitSpinner');
    const formSuccess = document.getElementById('formSuccess');

    const formInputs = {
        nama: document.getElementById('nama'),
        email: document.getElementById('email'),
        tanggal: document.getElementById('tanggal'),
        pesan: document.getElementById('pesan'),
    };

    if (formSubmit) {
        formSubmit.addEventListener('click', () => {
            // Basic validation
            const nama = formInputs.nama?.value.trim();
            const email = formInputs.email?.value.trim();
            const pesan = formInputs.pesan?.value.trim();

            if (!nama || !email || !pesan) {
                // Highlight empty fields
                [formInputs.nama, formInputs.email, formInputs.pesan].forEach(input => {
                    if (input && !input.value.trim()) {
                        input.style.borderColor = '#c0392b';
                        input.addEventListener('input', () => {
                            input.style.borderColor = '';
                        }, {
                            once: true
                        });
                    }
                });
                return;
            }

            // Simulate async send
            submitText.classList.add('hidden');
            submitSpinner.classList.remove('hidden');
            formSubmit.disabled = true;

            setTimeout(() => {
                submitText.classList.remove('hidden');
                submitSpinner.classList.add('hidden');
                formSubmit.disabled = false;
                formSuccess.classList.remove('hidden');

                // Clear form
                Object.values(formInputs).forEach(el => {
                    if (el) el.value = '';
                });

                // Auto-hide success
                setTimeout(() => formSuccess.classList.add('hidden'), 5000);
            }, 1600);
        });
    }


    /* ============================================
    11. BACK TO TOP BUTTON
    ============================================ */
    const backToTopBtn = document.getElementById('backToTop');

    window.addEventListener('scroll', () => {
        if (window.scrollY > 500) {
            backToTopBtn.classList.add('visible');
        } else {
            backToTopBtn.classList.remove('visible');
        }
    }, {
        passive: true
    });

    backToTopBtn.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });


    /* ============================================
    12. ACTIVE NAV LINK HIGHLIGHT (Scroll Spy)
    ============================================ */
    const sections = document.querySelectorAll('section[id], div[id]');
    const navLinks = document.querySelectorAll('.nav-link');

    const spyObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const id = entry.target.getAttribute('id');
                    navLinks.forEach(link => {
                        link.style.color = '';
                        if (link.getAttribute('href') === `#${id}`) {
                            link.style.color = 'var(--caramel)';
                        }
                    });
                }
            });
        }, {
            rootMargin: '-40% 0px -55% 0px'
        }
    );

    sections.forEach(sec => spyObserver.observe(sec));


    /* ============================================
    END OF SCRIPT
    ============================================ */
    console.log('☕ Story Cafe — Loaded with love.');
</script>
