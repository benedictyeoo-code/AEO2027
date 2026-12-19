<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | Asian English Olympics 2027</title>

    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo e(asset('images/AEOlogo/2027.png')); ?>?v=2027">
    <link rel="shortcut icon" href="<?php echo e(asset('favicon.ico')); ?>?v=2027">
    <link rel="apple-touch-icon" href="<?php echo e(asset('images/AEOlogo/2027.png')); ?>?v=2027">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <?php echo app('Illuminate\Foundation\Vite')([
        'resources/css/navbar.css',
        'resources/css/aboutUs.css',
        'resources/css/footer.css',
        'resources/css/home.css',
        'resources/css/CP.css',
        'resources/js/home.js',
        'resources/js/Footer.js',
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
            <li><a href="#faq">FAQ</a></li>
        </ul>
    </nav>

    <section id="hero-section" class="hero-section" aria-labelledby="hero-heading">
        <div class="hero-container" data-recycle>
            <p class="hero-eyebrow">WELCOME TO</p>

            <h1 id="hero-heading" class="hero-title">
                ASIAN ENGLISH OLYMPICS <span class="hero-year">2027</span>
            </h1>

            <p class="hero-tagline">CONVEY YOUR ESSENCE.</p>

            <div class="hero-actions">
                <a href="https://docs.google.com/forms/d/e/1FAIpQLSergS-MR_UgvrQqFXOhRUQndqN9AcaKZ_iQSlU7jqrSsqyL8w/viewform?usp=header" class="hero-btn hero-btn--primary">
                    Register to a Competition <span aria-hidden="true">&rarr;</span>
                </a>

                <a href="https://docs.google.com/forms/d/e/1FAIpQLSdGaHPCQ6PAkHHeILnvZ71eAUsUGSwTTOZKU8XeRx3g-Y-dcw/viewform?usp=header" class="hero-btn hero-btn--secondary">
                    <svg class="hero-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    Request Invitation Letter
                </a>
            </div>

            <div class="hero-period-pill" role="note">
                <svg class="hero-period-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="18" rx="2" />
                    <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18" />
                </svg>
                <span>
                    <strong>Registration Period:</strong> 20 December, 2026 &ndash; 25 January, 2027
                </span>
            </div>
        </div>
    </section>

    <section id="faq" class="faq-section" aria-labelledby="faq-heading">
        <div class="faq-container" data-recycle>
            <header class="faq-header">
                <span class="faq-badge">FAQ</span>
                <h2 id="faq-heading" class="faq-title">Frequently Asked Questions</h2>
                <p class="faq-subtitle">
                    Quick answers about registration, eligibility, rules, and competition formats.
                </p>
            </header>

            <div class="faq-list" data-faq-accordion>
                <article class="faq-item">
                    <button type="button" class="faq-trigger" aria-expanded="false">
                        <span class="faq-question">1. Who can participate in AEO 2027?</span>
                        <span class="faq-chevron" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6" />
                            </svg>
                        </span>
                    </button>
                    <div class="faq-panel">
                        <div class="faq-answer">
                            AEO 2027 is open to students aged 15&ndash;23 years old from schools and educational institutions, subject to the eligibility requirements of each competition.
                        </div>
                    </div>
                </article>

                <article class="faq-item">
                    <button type="button" class="faq-trigger" aria-expanded="false">
                        <span class="faq-question">2. Can international students participate?</span>
                        <span class="faq-chevron" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6" />
                            </svg>
                        </span>
                    </button>
                    <div class="faq-panel">
                        <div class="faq-answer">
                            Yes! AEO welcomes participants from across Asia and beyond, subject to the event&rsquo;s registration requirements.
                        </div>
                    </div>
                </article>

                <article class="faq-item">
                    <button type="button" class="faq-trigger" aria-expanded="false">
                        <span class="faq-question">3. Can I participate in more than one competition?</span>
                        <span class="faq-chevron" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6" />
                            </svg>
                        </span>
                    </button>
                    <div class="faq-panel">
                        <div class="faq-answer">
                            Yes! Participants may register for multiple competition fields, provided that their schedules do not overlap.
                        </div>
                    </div>
                </article>

                <article class="faq-item">
                    <button type="button" class="faq-trigger" aria-expanded="false">
                        <span class="faq-question">4. How do I register?</span>
                        <span class="faq-chevron" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6" />
                            </svg>
                        </span>
                    </button>
                    <div class="faq-panel">
                        <div class="faq-answer">
                            Click the Register to a Competition button on our website and complete the registration form. Please follow the instructions provided in the form.
                        </div>
                    </div>
                </article>

                <article class="faq-item">
                    <button type="button" class="faq-trigger" aria-expanded="false">
                        <span class="faq-question">5. Where can I find the competition rules?</span>
                        <span class="faq-chevron" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6" />
                            </svg>
                        </span>
                    </button>
                    <div class="faq-panel">
                        <div class="faq-answer">
                            Each competition field has its own downloadable rulebook available in the Competition Fields section.
                        </div>
                    </div>
                </article>

                <article class="faq-item">
                    <button type="button" class="faq-trigger" aria-expanded="false">
                        <span class="faq-question">6. How can I obtain an invitation letter for my institution?</span>
                        <span class="faq-chevron" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6" />
                            </svg>
                        </span>
                    </button>
                    <div class="faq-panel">
                        <div class="faq-answer">
                            You can submit an invitation letter request through the Request Invitation Letter action on our website.
                        </div>
                    </div>
                </article>

                <article class="faq-item">
                    <button type="button" class="faq-trigger" aria-expanded="false">
                        <span class="faq-question">7. Where will the competitions take place?</span>
                        <span class="faq-chevron" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6" />
                            </svg>
                        </span>
                    </button>
                    <div class="faq-panel">
                        <div class="faq-answer">
                            Debate and Scrabble will be conducted offline, while Storytelling, Spelling Bee, Speech, and Newscasting will be conducted online.
                        </div>
                    </div>
                </article>

                <article class="faq-item">
                    <button type="button" class="faq-trigger" aria-expanded="false">
                        <span class="faq-question">8. How can I contact the organizing committee?</span>
                        <span class="faq-chevron" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6" />
                            </svg>
                        </span>
                    </button>
                    <div class="faq-panel">
                        <div class="faq-answer">
                            You can reach our team through the contact information provided in the Contacts section.
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section id="invitation-letter" class="invitation-section" aria-labelledby="invitation-heading" data-recycle="fade-up">
        <div class="invitation-container">
            <div class="invitation-card">
                <div class="invitation-content">
                    <span class="invitation-badge">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <path d="M14 2v6h6M8 13h8M8 17h5" />
                        </svg>
                        Official Documentation
                    </span>

                    <h2 id="invitation-heading" class="invitation-title">
                        Request an Invitation Letter
                    </h2>

                    <p class="invitation-lead">
                        Need an official invitation letter for your school or institution?
                    </p>

                    <p class="invitation-desc">
                        AEO 2027 provides invitation letters for participants who require official documentation to inform their educational institutions about their participation. Simply complete the request form via the button provided, and our team will assist you.
                    </p>
                </div>

                <div class="invitation-action">
                    <a
                        href="<?php echo e(config('aeo.invitation_letter_url', 'https://docs.google.com/forms/d/e/1FAIpQLSdGaHPCQ6PAkHHeILnvZ71eAUsUGSwTTOZKU8XeRx3g-Y-dcw/viewform?usp=header')); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="invitation-btn"
                    >
                        <span>Request Invitation Letter</span>
                        <span class="invitation-btn-arrow" aria-hidden="true">-&gt;</span>
                    </a>
                </div>
            </div>
        </div>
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
                        <li><a href="#hero-section">Home</a></li>
                        <li><a href="<?php echo e(route('aboutUs')); ?>">About Us</a></li>
                        <li><a href="<?php echo e(route('competitions')); ?>">Competitions</a></li>
                        <li><a href="#contact">Contact</a></li>
                        <li><a href="#faq">FAQ</a></li>
                    </ul>
                </div>

                <!-- Kolom Kanan: Organizer -->
                <div class="footer-col">
                    <h3 class="footer-heading">Organizer</h3>
                    <p class="footer-org-name">BINUS English Club (BNEC)</p>
                    <p class="footer-org-sub">BINUS University, Indonesia.</p>
                    <a href="#home" class="footer-top-btn">Back to Top &uarr;</a>
                </div>

            </div>

            <div class="footer-bottom">
                <span>&copy; 2027 Asian English Olympics. All rights reserved.</span>
                <span class="footer-credit">Organized by BNEC</span>
            </div>
        </div>
    </footer>
</body>
</html><?php /**PATH C:\Users\LENOVO LEGION\Downloads\AEO2027-main\AEO2027-main\resources\views/home.blade.php ENDPATH**/ ?>