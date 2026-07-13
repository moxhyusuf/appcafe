<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Story Cafe</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="shortcut icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">


    <!-- Google Fonts: Playfair Display + DM Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=DM+Sans:wght@300;400;500;600&family=Cormorant+Garamond:ital,wght@0,300;0,400;1,300&display=swap" rel="stylesheet" />

    <!-- Custom CSS -->
    @include('profile.style')


    <!-- Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        espresso: '#1C1208',
                        roast: '#3B2108',
                        mocha: '#6B3F1F',
                        caramel: '#C47C2B',
                        latte: '#D4A96A',
                        cream: '#F5EDD8',
                        oat: '#EDE0C4',
                        milk: '#FAF6EF',
                    },
                    fontFamily: {
                        display: ['"Playfair Display"', 'serif'],
                        body: ['"DM Sans"', 'sans-serif'],
                        serif: ['"Cormorant Garamond"', 'serif'],
                    },
                },
            },
        }
    </script>
</head>

<body class="bg-milk font-body text-espresso overflow-x-hidden">

    <!-- ========== LOADING SCREEN ========== -->
    <div id="loader" class="loader-overlay">
        <div class="loader-content">
            <div class="loader-bean"></div>
            <p class="loader-text">Brewing your experience…</p>
        </div>
    </div>

    <!-- ========== BACK TO TOP ========== -->
    <button id="backToTop" class="back-to-top" aria-label="Kembali ke atas">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <path d="M18 15l-6-6-6 6" />
        </svg>
    </button>

    <!-- ========== NAVBAR ========== -->
    <nav id="navbar" class="navbar">
        <div class="max-w-7xl mx-auto px-6 flex items-center justify-between h-full">

            <!-- Logo -->
            <a href="#home" class="navbar-logo">
                <span class="logo-icon">☕</span>
                <div>
                    <span class="logo-main">Story</span>
                    <span class="logo-sub">Cafe</span>
                </div>
            </a>

            <!-- Desktop Menu -->
            <ul class="nav-links hidden lg:flex items-center gap-8">
                <li><a href="#home" class="nav-link">Home</a></li>
                <li><a href="#about" class="nav-link">About</a></li>
                <li><a href="#menu" class="nav-link">Menu</a></li>
                <li><a href="#gallery" class="nav-link">Gallery</a></li>
                <li><a href="#testimoni" class="nav-link">Testimoni</a></li>
                <li><a href="#contact" class="nav-link">Contact</a></li>
            </ul>

            <!-- CTA Reservasi -->
            <a href="https://wa.me/6283848498582" target="_blank" class="btn-reservasi hidden lg:inline-flex">Reservasi</a>

            <!-- Hamburger -->
            <button id="hamburger" class="lg:hidden hamburger-btn" aria-label="Toggle menu">
                <span></span><span></span><span></span>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="mobile-menu">
            <ul class="flex flex-col gap-1 p-6">
                <li><a href="#home" class="mobile-link">Home</a></li>
                <li><a href="#about" class="mobile-link">About</a></li>
                <li><a href="#menu" class="mobile-link">Menu</a></li>
                <li><a href="#gallery" class="mobile-link">Gallery</a></li>
                <li><a href="#testimoni" class="mobile-link">Testimoni</a></li>
                <li><a href="#contact" class="mobile-link">Contact</a></li>
                <li class="pt-4"><a href="https://wa.me/6283848498582" target="_blank" class="btn-reservasi w-full text-center block">Reservasi</a></li>
            </ul>
        </div>
    </nav>

    <!-- ========== HERO SECTION ========== -->
    <section id="home" class="hero-section">
        <!-- Parallax BG -->
        <div class="hero-bg" id="heroBg">
            <img src="https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?w=1920&q=80" alt="Cafe interior" class="hero-img" />
            <div class="hero-overlay"></div>
        </div>

        <!-- Grain texture -->
        <div class="grain-overlay"></div>

        <!-- Content -->
        <div class="hero-content">
            <p class="hero-eyebrow reveal-up" style="--delay:0.1s">✦ Specialty Coffee & Bistro ✦</p>
            <h1 class="hero-title reveal-up" style="--delay:0.25s">
                Setiap Tegukan<br />
                <em>Punya Ceritanya</em>
            </h1>
            <p class="hero-subtitle reveal-up" style="--delay:0.4s">
                Kopi pilihan dari kebun terbaik Nusantara,<br />
                diseduh dengan hati, disajikan dengan cinta.
            </p>
            <div class="hero-actions reveal-up" style="--delay:0.55s">
                <a href="#menu" class="btn-primary">Lihat Menu</a>
                <a href="https://wa.me/6283848498582" target="_blank" class="btn-outline-hero">Reservasi Meja</a>
            </div>

            <!-- Scroll hint -->
            <div class="scroll-hint reveal-up" style="--delay:0.7s">
                <div class="scroll-dot"></div>
                <span>Scroll</span>
            </div>
        </div>
    </section>

    <!-- ========== ABOUT SECTION ========== -->
    <section id="about" class="section-pad bg-cream">
        <div class="max-w-7xl mx-auto px-6">

            <!-- Eyebrow -->
            <div class="section-eyebrow reveal-fade">Our Story</div>

            <div class="grid lg:grid-cols-2 gap-16 items-center">

                <!-- Images -->
                <div class="about-images reveal-left">
                    <div class="about-img-main">
                        <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=700&q=80" alt="Interior cafe" />
                    </div>
                    <div class="about-img-float">
                        <img src="https://images.unsplash.com/photo-1511920170033-f8396924c348?w=400&q=80" alt="Barista brewing" />
                    </div>
                    <!-- Decorative -->
                    <div class="about-deco">EST. 2019</div>
                </div>

                <!-- Text -->
                <div class="reveal-right">
                    <h2 class="section-title mb-6">
                        Bukan Sekadar<br /><em>Tempat Ngopi</em>
                    </h2>
                    <p class="section-body mb-5">
                        Story Cafe lahir dari obsesi sederhana — merayakan kopi Indonesia seperti yang layak ia dapatkan. Kami memilih biji kopi langsung dari petani di Aceh, Flores, Toraja, dan Papuauntuk memastikan kualitas dari akar hingga cangkir.
                    </p>
                    <p class="section-body mb-10">
                        Setiap detail dirancang untuk menciptakan pengalaman — dari interior hangat bernuansa kayu, alunan musik jazz, hingga menu yang terus kami inovasi bersama chef muda berbakat.
                    </p>

                    <!-- Stats -->
                    <div class="stats-grid">
                        <div class="stat-item">
                            <span class="stat-num" data-target="15000">0</span><span class="stat-suffix">+</span>
                            <p>Pelanggan Puas</p>
                        </div>
                        <div class="stat-item">
                            <span class="stat-num" data-target="48">0</span><span class="stat-suffix">+</span>
                            <p>Pilihan Menu</p>
                        </div>
                        <div class="stat-item">
                            <span class="stat-num" data-target="5">0</span><span class="stat-suffix">★</span>
                            <p>Rating Google</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== BEST MENU SECTION ========== -->
    <section id="menu" class="section-pad bg-milk">
        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center mb-16 reveal-fade">
                <div class="section-eyebrow">Best Picks</div>
                <h2 class="section-title">Menu Andalan Kami</h2>
                <p class="section-body max-w-xl mx-auto mt-4">Kreasi terbaik dari dapur dan bar kami — dibuat segar setiap hari.</p>
            </div>

            <!-- Filter Tabs -->
            <div class="menu-tabs reveal-fade">
                <button class="menu-tab active" data-filter="all">Semua</button>
                <button class="menu-tab" data-filter="drinks">Minuman</button>
                <button class="menu-tab" data-filter="food">Makanan</button>
            </div>

            <!-- Menu Grid -->
            <div class="menu-grid" id="menuGrid">
                @forelse ($menus as $index => $menu)
                    <div class="menu-card reveal-up" data-category="{{ $menu->kategori === 'minuman' ? 'drinks' : 'food' }}" style="--delay:{{ $index * 0.08 }}s">
                        <div class="menu-card-img">
                            <img src="{{ $menu->gambar ? asset('storage/' . $menu->gambar) : 'https://via.placeholder.com/500x350?text=No+Image' }}" alt="{{ $menu->nama }}" />
                        </div>
                        <div class="menu-card-body">
                            <div class="menu-card-top">
                                <h3>{{ $menu->nama }}</h3>
                                <span class="menu-price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center col-span-full">Menu belum tersedia.</p>
                @endforelse
            </div><!-- /menu-grid -->
        </div>
    </section>

    <!-- ========== GALLERY SECTION ========== -->
    <section id="gallery" class="section-pad bg-espresso">
        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center mb-14 reveal-fade">
                <div class="section-eyebrow light">Gallery</div>
                <h2 class="section-title light">Suasana Story Cafe</h2>
            </div>

            <div class="gallery-masonry" id="galleryGrid">
                <div class="gallery-item tall reveal-fade" style="--delay:0s" data-src="https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?w=800&q=80">
                    <img src="https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?w=600&q=75" alt="Cafe interior" />
                    <div class="gallery-overlay"><span>Interior Utama</span></div>
                </div>
                <div class="gallery-item reveal-fade" style="--delay:0.08s" data-src="https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?w=800&q=80">
                    <img src="https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?w=600&q=75" alt="Coffee art" />
                    <div class="gallery-overlay"><span>Latte Art</span></div>
                </div>
                <div class="gallery-item reveal-fade" style="--delay:0.16s" data-src="https://images.unsplash.com/photo-1442512595331-e89e73853f31?w=800&q=80">
                    <img src="https://images.unsplash.com/photo-1442512595331-e89e73853f31?w=600&q=75" alt="Brewing" />
                    <div class="gallery-overlay"><span>Proses Seduh</span></div>
                </div>
                <div class="gallery-item tall reveal-fade" style="--delay:0.08s" data-src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=800&q=80">
                    <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=600&q=75" alt="Outdoor seating" />
                    <div class="gallery-overlay"><span>Area Outdoor</span></div>
                </div>
                <div class="gallery-item reveal-fade" style="--delay:0.24s" data-src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=800&q=80">
                    <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=600&q=75" alt="Bar" />
                    <div class="gallery-overlay"><span>Coffee Bar</span></div>
                </div>
                <div class="gallery-item reveal-fade" style="--delay:0.32s" data-src="https://images.unsplash.com/photo-1511920170033-f8396924c348?w=800&q=80">
                    <img src="https://images.unsplash.com/photo-1511920170033-f8396924c348?w=600&q=75" alt="Barista" />
                    <div class="gallery-overlay"><span>Master Barista</span></div>
                </div>
            </div>

        </div>
    </section>

    <!-- ========== LIGHTBOX ========== -->
    <div id="lightbox" class="lightbox">
        <button id="lightboxClose" class="lightbox-close" aria-label="Tutup">✕</button>
        <button id="lightboxPrev" class="lightbox-arrow prev" aria-label="Sebelumnya">‹</button>
        <button id="lightboxNext" class="lightbox-arrow next" aria-label="Berikutnya">›</button>
        <div class="lightbox-content">
            <img id="lightboxImg" src="" alt="" />
            <p id="lightboxCaption" class="lightbox-caption"></p>
        </div>
    </div>


    <!-- ========== CTA BANNER ========== -->
    <section class="cta-banner">
        <div class="cta-bg">
            <img src="https://images.unsplash.com/photo-1445116572660-236099ec97a0?w=1600&q=80" alt="Cafe atmosphere" />
            <div class="cta-overlay"></div>
        </div>
        <div class="cta-content reveal-fade">
            <p class="cta-tag">✦ Jam Operasional ✦</p>
            <h2 class="cta-title">Buka Setiap Hari</h2>
            <p class="cta-desc">Kami siap melayani kamu setiap hari pukul 15.30 – 01.30. Datang kapan saja, nikmati suasana terbaik bersama kami.</p>
            <a href="https://wa.me/6283848498582" target="_blank" class="btn-cta">Reservasi Sekarang →</a>
        </div>
    </section>

    <!-- ========== CONTACT SECTION ========== -->
    <section id="contact" class="section-pad bg-cream">
        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center mb-14 reveal-fade">
                <div class="section-eyebrow">Get in Touch</div>
                <h2 class="section-title">Kunjungi Kami</h2>
            </div>

            <div class="reveal-left">
                <!-- Info cards -->
                <div class="contact-info-grid">
                    <div class="contact-info-card">
                        <div class="contact-icon">📍</div>
                        <div>
                            <strong>Alamat</strong>
                            <p>Jl. Pahlawan 1, Dukbulu, Leces, Kec. Leces, <br />Kabupaten Probolinggo, Jawa Timur 67273</p>
                        </div>
                    </div>
                    <div class="contact-info-card">
                        <div class="contact-icon">🕐</div>
                        <div>
                            <strong>Jam Buka</strong>
                            <p>Setiap Hari: 15.30 – 01.30</p>
                        </div>
                    </div>
                    <div class="contact-info-card">
                        <div class="contact-icon">💬</div>
                        <div>
                            <strong>WhatsApp</strong>
                            <p><a href="https://wa.me/6283848498582" target="_blank">+62 838-4849-8582</a></p>
                        </div>
                    </div>
                    <div class="contact-info-card">
                        <div class="contact-icon">📸</div>
                        <div>
                            <strong>Instagram</strong>
                            <p><a href="https://www.instagram.com/storycafe" target="_blank">@storycafe</a></p>
                        </div>
                    </div>
                </div>

                <!-- Maps Embed -->
                <div class="map-embed reveal-fade mt-8">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d686.2379814233278!2d113.22339007376476!3d-7.838656340683995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd6530040cb8661%3A0x7ff4a7e7fec6f437!2sstory%20cafe!5e1!3m2!1sid!2sid!4v1783915069207!5m2!1sid!2sid" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                </div>
            </div>

        </div>
    </section>

    <!-- ========== FOOTER ========== -->
    <footer class="footer">
        <div class="max-w-7xl mx-auto px-6">
            <div class="footer-top">

                <!-- Brand -->
                <div class="footer-brand">
                    <div class="footer-logo">
                        <span class="logo-icon">☕</span>
                        <div>
                            <span class="logo-main">Story</span>
                            <span class="logo-sub">Cafe</span>
                        </div>
                    </div>
                    <p>Merayakan kekayaan kopi Indonesia satu cangkir pada satu waktu.</p>
                    <!-- Socials -->
                    <div class="footer-socials">
                        <a href="https://www.instagram.com/storycafe" target="_blank" aria-label="Instagram" class="social-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z" />
                            </svg>
                        </a>
                        <a href="#" aria-label="TikTok" class="social-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.32 6.32 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.69a8.24 8.24 0 004.84 1.55V6.79a4.85 4.85 0 01-1.07-.1z" />
                            </svg>
                        </a>
                        <a href="#" aria-label="Facebook" class="social-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-col">
                    <h4>Navigasi</h4>
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#menu">Menu</a></li>
                        <li><a href="#gallery">Gallery</a></li>
                        <li><a href="#contact">Contact</a></li>
                        <li><a href="{{ route('login') }}">Login</a></li>
                    </ul>
                </div>

                <!-- Menu Highlights -->
                <div class="footer-col">
                    <h4>Jam Buka</h4>
                    <ul>
                        <li><a href="#">Setiap Hari</a></li>
                        <li><a href="#">15:30 - 01:30</a></li>
                    </ul>
                </div>

            </div>

            <div class="footer-bottom">
                <p>© 2025 Story Cafe. Crafted with ☕ in Probolinggo.</p>
                <p>All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Script -->
    @include('profile.script')
</body>

</html>
