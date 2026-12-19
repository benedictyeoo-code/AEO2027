<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About AEO | Asian English Olympics 2027</title>

    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo e(asset('images/AEOlogo/2027.png')); ?>?v=2027">
    <link rel="shortcut icon" href="<?php echo e(asset('favicon.ico')); ?>?v=2027">
    <link rel="apple-touch-icon" href="<?php echo e(asset('images/AEOlogo/2027.png')); ?>?v=2027">

    <?php echo app('Illuminate\Foundation\Vite')([
        'resources/css/navbar.css',
        'resources/css/aboutUs.css',
        'resources/css/footer.css',
        'resources/css/CP.css',
        'resources/js/Footer.js',
        'resources/js/History.js',
        'resources/js/CP.js',
    ]); ?>
</head>
<body>
    <nav>
        <a class="logo" href="<?php echo e(route('home')); ?>">
            <img src="<?php echo e(asset('images/AEOlogo/2027.png')); ?>" alt="AEO Logo">
        </a>

        <ul class="Navlinks">
            <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
            <li><a href="<?php echo e(route('aboutUs')); ?>">About Us</a></li>
            <li><a href="<?php echo e(route('competitions')); ?>">Competitions</a></li>
            <li><a href="#contact">Contact</a></li>
            <li><a href="<?php echo e(route('home')); ?>#faq">FAQ</a></li>
        </ul>
    </nav>

    <section id="about" class="aboutAEO">
        <div class="about-grid">

            <!-- Kolom Kiri -->
            <div class="about-content">
                <span class="badge-light">ABOUT AEO</span>
                <h1 class="about-title">What is Asian English Olympics?</h1>
                <p class="about-desc">
                    Asian English Olympics (AEO) is an annual event focusing on English
                    language competitions organized by Bina Nusantara English Club (BNEC),
                    an English student organization of BINUS University. Open to students
                    aged 15 to 23, AEO provides a platform for young people across Asia to
                    showcase their talents through various English-based competitions,
                    including Debate, Speech, Storytelling, Newscasting, Spelling Bee,
                    Short Story Writing, and Radio Drama.
                </p>

                <div class="stats-row">
                    <div class="stat-card">
                        <div class="stat-value">15+</div>
                        <div class="stat-label">Years Legacy</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">7</div>
                        <div class="stat-label">Competition Fields</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value dark">Asia+</div>
                        <div class="stat-label">Global Reach</div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan -->
            <div class="theme-card">
                <span class="badge-glass">OUR THEME</span>
                <h2 class="theme-title">Convey Your Essence</h2>
                <p class="theme-text">
                    In a world where people are often influenced by expectations and
                    comparisons, AEO 2027 invites everyone to embrace what makes them
                    unique.
                </p>
                <p class="theme-text">
                    <strong>Convey Your Essence</strong> encourages individuals to step
                    forward with confidence, authenticity, and courage. It is not about
                    becoming someone new, but about revealing the creativity, personality,
                    and potential that already lie within.
                </p>
                <p class="theme-quote">
                    "At AEO 2027, your individuality is your greatest strength. Let the
                    world see what makes you, YOU."
                </p>
            </div>

        </div>
    </section>

    <section id="pm-word" class="pm-section">
        <h2 class="pm-heading">A Word From Our Project Manager</h2>

        <div class="pm-card">
            <div class="pm-photo-wrapper">
                <img src="<?php echo e(asset('images/PM.png')); ?>" alt="Nala Praya, Project Manager of AEO 2027" class="pm-photo">
            </div>

            <div class="pm-content">
                <p class="pm-quote">
                    After everything that has gone into preparing this year's event, it
                    means a lot to us to finally welcome participants from different
                    backgrounds, places, and stories. With this year's theme, “Convey Your
                    Essence,” we hope you will find the confidence to be yourself, embrace
                    your individuality, and share what makes you, you. We believe that every
                    participant has something special to bring, and we look forward to
                    seeing all the different perspectives, ideas, and personalities come
                    together throughout this journey.
                </p>

                <hr class="pm-divider">

                <div class="pm-author">
                    <div class="pm-name">Nala Praya</div>
                    <div class="pm-role">Project Manager of AEO 2027</div>
                </div>
            </div>
        </div>
    </section>

    <section id="history" class="history-section">
        <div class="history-header">
            <span class="badge-light">AEO JOURNEY THROUGH THE YEARS</span>
            <h2 class="history-heading">History of AEO</h2>
            <p class="history-subtitle">
                Tracing our 16-year legacy through the evolution of Asian English Olympics since 2012
            </p>
        </div>

        <div class="zigzag-timeline" id="zigzagTimeline"></div>
    </section>

    <section id="contact" class="contact-section" aria-labelledby="contact-heading">
        <div class="contact-container">
            <header class="contact-header">
            <h2 id="contact-heading" class="contact-title">Have Questions? We're Here to Help!</h2>
            <p class="contact-subtitle">
                For registration or general inquiries, feel free to contact our organizing committee.
            </p>
            </header>

            <div class="contact-grid">
            <!-- Kategori 1: 2 Orang -->
            <article class="contact-card">
                <h3 class="contact-role">National Registration</h3>

                <div class="contact-people">
                <div class="contact-person">
                    <p class="contact-name">Jemi</p>
                    <div class="contact-meta-row">
                    <p class="contact-meta">
                        Email: <a href="annajmifayruzzahwa@gmail.com">annajmifayruzzahwa@gmail.com</a>
                    </p>
                    <button
                        type="button"
                        class="copy-btn"
                        data-copy="annajmifayruzzahwa@gmail.com"
                        aria-label="Copy competition contact 1 email"
                    >
                        Copy
                    </button>
                    </div>
                    <div class="contact-meta-row">
                    <p class="contact-meta">
                        Phone: <a href="https://wa.me/6281229294435">+62 812-2929-4435</a>
                    </p>
                    <button
                        type="button"
                        class="copy-btn"
                        data-copy="+6281229294435"
                        aria-label="Copy competition contact 1 phone"
                    >
                        Copy
                    </button>
                    </div>
                </div>

                <hr class="contact-divider" />

                <div class="contact-person">
                    <p class="contact-name">Nasya</p>
                    <div class="contact-meta-row">
                    <p class="contact-meta">
                        Email: <a href="nasyadzakiyah@gmail.com">nasyadzakiyah@gmail.com</a>
                    </p>
                    <button
                        type="button"
                        class="copy-btn"
                        data-copy="nasyadzakiyah@gmail.com"
                        aria-label="Copy competition contact 2 email"
                    >
                        Copy
                    </button>
                    </div>
                    <div class="contact-meta-row">
                    <p class="contact-meta">
                        Phone: <a href="https://wa.me/6281517735955">+62 815-1773-5955</a>
                    </p>
                    <button
                        type="button"
                        class="copy-btn"
                        data-copy="+6281517735955"
                        aria-label="Copy competition contact 2 phone"
                    >
                        Copy
                    </button>
                    </div>
                </div>
                </div>
            </article>

            <!-- Kategori 2: 2 Orang -->
            <article class="contact-card">
                <h3 class="contact-role">International Registration</h3>

                <div class="contact-people">
                <div class="contact-person">
                    <p class="contact-name">Farhan</p>
                    <div class="contact-meta-row">
                    <p class="contact-meta">
                        Email: <a href="mfathanarsyad19@gmail.com">mfathanarsyad19@gmail.com</a>
                    </p>
                    <button
                        type="button"
                        class="copy-btn"
                        data-copy="mfathanarsyad19@gmail.com"
                        aria-label="Copy registration contact 1 email"
                    >
                        Copy
                    </button>
                    </div>
                    <div class="contact-meta-row">
                    <p class="contact-meta">
                        Phone: <a href="https://wa.me/628111226265">+62 811-1226-265</a>
                    </p>
                    <button
                        type="button"
                        class="copy-btn"
                        data-copy="+628111226265"
                        aria-label="Copy registration contact 1 phone"
                    >
                        Copy
                    </button>
                    </div>
                </div>

                <hr class="contact-divider" />

                <div class="contact-person">
                    <p class="contact-name">Ji Hyun</p>
                    <div class="contact-meta-row">
                    <p class="contact-meta">
                        Email: <a href="hongjihyunkeiko@gmail.com">hongjihyunkeiko@gmail.com</a>
                    </p>
                    <button
                        type="button"
                        class="copy-btn"
                        data-copy="hongjihyunkeiko@gmail.com"
                        aria-label="Copy registration contact 2 email"
                    >
                        Copy
                    </button>
                    </div>
                    <div class="contact-meta-row">
                    <p class="contact-meta">
                        Phone: <a href="https://wa.me/6281295576022">+62 812-9557-6022</a>
                    </p>
                    <button
                        type="button"
                        class="copy-btn"
                        data-copy="+6281295576022"
                        aria-label="Copy registration contact 2 phone"
                    >
                        Copy
                    </button>
                    </div>
                </div>
                </div>
            </article>
            </div>
        </div>
    </section>

    <footer class="aeo-footer">
        <div class="footer-container">
            <div class="footer-top">

                <!-- Kolom Kiri: Brand & Socials -->
                <div class="footer-brand">
                    <div class="footer-title">ASIAN ENGLISH OLYMPICS 2027</div>
                    <p class="footer-tagline">Convey Your Essence.</p>
                    <div class="footer-socials" aria-label="Social media link">
                        <a href="https://www.instagram.com/asianenglisholympics?jplx=MTZncWJkdjNrMnpreg==" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                            <img src="<?php echo e(asset('images/otherLogo/ig.png')); ?>" alt="Instagram Logo" class="footer-social-icon">
                        </a>
                        <a href="https://www.tiktok.com/@binusenglishclub?_r=1&_t=ZS-9CMVgzSG6kv" target="_blank" rel="noopener noreferrer" aria-label="TikTok">
                            <img src="<?php echo e(asset('images/otherLogo/tiktok.png')); ?>" alt="TikTok Logo" class="footer-social-icon">
                        </a>
                        <a href="https://share.google/nPHxYVJQ91WbTugC9" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
                            <img src="<?php echo e(asset('images/otherLogo/linkedin.png')); ?>" alt="LinkedIn Logo" class="footer-social-icon">
                        </a>
                        <a href="https://youtube.com/@binusenglishclubchannel?si=-bm1gLZJ0c4gERMF" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                            <img src="<?php echo e(asset('images/otherLogo/youtube.png')); ?>" alt="YouTube Logo" class="youtube-social-icon">
                        </a>
                        <a href="https://mybnec.org" target="_blank" rel="noopener noreferrer" aria-label="BNEC">
                            <img src="<?php echo e(asset('images/otherLogo/bnec.png')); ?>" alt="BNEC Logo" class="footer-social-icon">
                        </a>
                    </div>
                </div>

                <!-- Kolom Tengah: Navigasi -->
                <div class="footer-col">
                    <h3 class="footer-heading">Explore</h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
                        <li><a href="<?php echo e(route('aboutUs')); ?>">About Us</a></li>
                        <li><a href="<?php echo e(route('competitions')); ?>">Competitions</a></li>
                        <li><a href="#contact">Contact</a></li>
                        <li><a href="<?php echo e(route('home')); ?>#faq">FAQ</a></li>
                    </ul>
                </div>

                <!-- Kolom Kanan: Organizer -->
                <div class="footer-col">
                    <h3 class="footer-heading">Organizer</h3>
                    <p class="footer-org-name">BINUS English Club (BNEC)</p>
                    <p class="footer-org-sub">BINUS University, Indonesia.</p>
                    <a href="#about" class="footer-top-btn">Back to Top &uarr;</a>
                </div>

            </div>

            <div class="footer-bottom">
                <span>&copy; 2027 Asian English Olympics. All rights reserved.</span>
                <span class="footer-credit">Organized by BNEC</span>
            </div>
        </div>
    </footer>
    
</body>
</html>
<?php /**PATH C:\Users\LENOVO LEGION\Downloads\AEO2027-main\AEO2027-main\resources\views/aboutUs.blade.php ENDPATH**/ ?>