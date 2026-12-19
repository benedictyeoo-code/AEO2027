<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Competitions Information | Asian English Olympics 2027</title>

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
        'resources/css/competitions.css',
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
            <li><a href="<?php echo e(route('home')); ?>#faq">FAQ</a></li>
        </ul>
    </nav>

    <section id="fields" class="fields-section" aria-labelledby="fields-heading">
        <div class="fields-container" data-recycle>
            <header class="fields-header">
                <span class="fields-badge">Competition Fields</span>
                <h2 id="fields-heading" class="fields-title">Find Your Stage. Show Your Essence.</h2>
                <p class="fields-subtitle">
                    Choose your field, challenge your abilities, and showcase what makes you unique!
                </p>
            </header>

            <div class="fields-actions" role="group" aria-label="Competition actions">
                <a href="https://drive.google.com/drive/folders/1-v1QPlbVGIXNNFkOuDdEFzM8YRjBhX0H " class="fields-btn fields-btn--primary">
                    COMPETITION TIMELINE
                </a>
                <a href="https://drive.google.com/drive/folders/15_6fA-M-VDKVxMZkfeU7x3-tKFq3ZOGB" class="fields-btn fields-btn--secondary">
                    COMPETITION RULEBOOK
                </a>
            </div>

            <div class="fields-grid">
                
                <article class="field-card">
                    <div class="field-card-top">
                        <div class="field-identity">
                            <span class="field-icon" aria-hidden="true">
                                <img src="<?php echo e(asset('images/otherLogo/Debate.png')); ?>" alt="Debate Icon" class="field-icon-img">
                            </span>
                            <div class="field-titles">
                                <span class="field-number">Field #1</span>
                                <h3 class="field-name">Debate</h3>
                            </div>
                        </div>
                        <span class="field-mode">Online Zoom</span>
                    </div>

                    <p class="field-desc">
                        Challenge ideas, defend your arguments, and engage in meaningful discussions. Develop your critical thinking, public speaking, and negotiation skills through competitive debate.
                    </p>

                    <div class="field-fee-box">
                        <span class="field-fee-label">Early Bird Registration Fee:</span>
                        <strong class="field-fee-value">IDR 500.000 / Team</strong>
                    </div>

                    <div class="field-meta">
                        <span class="field-meta-label">Format:</span>
                        <strong class="field-meta-value">Team of 2</strong>
                    </div>
                </article>

                
                <article class="field-card">
                    <div class="field-card-top">
                        <div class="field-identity">
                            <span class="field-icon" aria-hidden="true">
                                <img src="<?php echo e(asset('images/otherLogo/Storytelling.png')); ?>" alt="Storytelling Icon" class="field-icon-img">
                            </span>
                            <div class="field-titles">
                                <span class="field-number">Field #2</span>
                                <h3 class="field-name">Storytelling</h3>
                            </div>
                        </div>
                        <span class="field-mode">Online Zoom</span>
                    </div>

                    <p class="field-desc">
                        Bring stories to life through creativity, expression, and captivating delivery. Let your imagination take the spotlight and connect with your audience.
                    </p>

                    <div class="field-fee-box">
                        <span class="field-fee-label">Early Bird Registration Fee:</span>
                        <strong class="field-fee-value">IDR 320.000 / Participant</strong>
                    </div>

                    <div class="field-meta">
                        <span class="field-meta-label">Format:</span>
                        <strong class="field-meta-value">Individual</strong>
                    </div>
                </article>

                
                <article class="field-card">
                    <div class="field-card-top">
                        <div class="field-identity">
                            <span class="field-icon" aria-hidden="true">
                                <img src="<?php echo e(asset('images/otherLogo/SpellingBee.png')); ?>" alt="Spelling Bee Icon" class="field-icon-img">
                            </span>
                            <div class="field-titles">
                                <span class="field-number">Field #3</span>
                                <h3 class="field-name">Spelling Bee</h3>
                            </div>
                        </div>
                        <span class="field-mode">Online Zoom</span>
                    </div>

                    <p class="field-desc">
                        Showcase your vocabulary and spelling accuracy in a challenging competition that tests your knowledge, focus, and confidence.
                    </p>

                    <div class="field-fee-box">
                        <span class="field-fee-label">Early Bird Registration Fee:</span>
                        <strong class="field-fee-value">IDR 320.000 / Participant</strong>
                    </div>

                    <div class="field-meta">
                        <span class="field-meta-label">Format:</span>
                        <strong class="field-meta-value">Individual</strong>
                    </div>
                </article>

                
                <article class="field-card">
                    <div class="field-card-top">
                        <div class="field-identity">
                            <span class="field-icon" aria-hidden="true">
                                <img src="<?php echo e(asset('images/otherLogo/Speech.png')); ?>" alt="Speech Icon" class="field-icon-img">
                            </span>
                            <div class="field-titles">
                                <span class="field-number">Field #4</span>
                                <h3 class="field-name">Speech</h3>
                            </div>
                        </div>
                        <span class="field-mode">Online Zoom</span>
                    </div>

                    <p class="field-desc">
                        Express your thoughts, deliver meaningful messages, and inspire others through the power of spoken English.
                    </p>

                    <div class="field-fee-box">
                        <span class="field-fee-label">Early Bird Registration Fee:</span>
                        <strong class="field-fee-value">IDR 300.000 / Participant</strong>
                    </div>

                    <div class="field-meta">
                        <span class="field-meta-label">Format:</span>
                        <strong class="field-meta-value">Individual</strong>
                    </div>
                </article>

                
                <article class="field-card">
                    <div class="field-card-top">
                        <div class="field-identity">
                            <span class="field-icon" aria-hidden="true">
                                <img src="<?php echo e(asset('images/otherLogo/Newscasting.png')); ?>" alt="Newcasting Icon" class="field-5-icon-img">
                            </span>
                            <div class="field-titles">
                                <span class="field-number">Field #5</span>
                                <h3 class="field-name">Newcasting</h3>
                            </div>
                        </div>
                        <span class="field-mode">Online Zoom</span>
                    </div>

                    <p class="field-desc">
                        Step into the role of a news presenter! Demonstrate your communication skills, confidence, and ability to deliver information clearly and professionally.
                    </p>

                    <div class="field-fee-box">
                        <span class="field-fee-label">Early Bird Registration Fee:</span>
                        <strong class="field-fee-value">IDR 300.000 / Participant</strong>
                    </div>

                    <div class="field-meta">
                        <span class="field-meta-label">Format:</span>
                        <strong class="field-meta-value">Individual</strong>
                    </div>
                </article>

                
                <article class="field-card">
                    <div class="field-card-top">
                        <div class="field-identity">
                            <span class="field-icon" aria-hidden="true">
                                <img src="<?php echo e(asset('images/otherLogo/ShortStoryWriting.png')); ?>" alt="Short Story Writing Icon" class="field-icon-img">
                            </span>
                            <div class="field-titles">
                                <span class="field-number">Field #6</span>
                                <h3 class="field-name">Short Story Writing</h3>
                            </div>
                        </div>
                        <span class="field-mode">Online Submission</span>
                    </div>

                    <p class="field-desc">
                        Craft compelling narratives, vivid characters, and unforgettable worlds through creative written English.
                    </p>

                    <div class="field-fee-box">
                        <span class="field-fee-label">Early Bird Registration Fee:</span>
                        <strong class="field-fee-value">IDR 250.000 / Participant</strong>
                    </div>

                    <div class="field-meta">
                        <span class="field-meta-label">Format:</span>
                        <strong class="field-meta-value">Individual</strong>
                    </div>
                </article>

                
                <article class="field-card field-card--centered">
                    <div class="field-card-top">
                        <div class="field-identity">
                            <span class="field-icon" aria-hidden="true">
                                <img src="<?php echo e(asset('images/otherLogo/RadioDrama.png')); ?>" alt="Radio Drama Icon" class="field-icon-img">
                            </span>
                            <div class="field-titles">
                                <span class="field-number">Field #7</span>
                                <h3 class="field-name">Radio Drama</h3>
                            </div>
                        </div>
                        <span class="field-mode">Online Submission</span>
                    </div>

                    <p class="field-desc">
                        Collaborate to produce an immersive audio story combining voice acting, scriptwriting, and dynamic sound effects.
                    </p>

                    <div class="field-fee-box">
                        <span class="field-fee-label">Early Bird Registration Fee:</span>
                        <strong class="field-fee-value">IDR 350.000 / Team</strong>
                    </div>

                    <div class="field-meta">
                        <span class="field-meta-label">Format:</span>
                        <strong class="field-meta-value">Team of 4–5</strong>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section id="timeline" class="timeline-section" aria-labelledby="timeline-heading">
        <div class="timeline-container" data-recycle>
            <header class="timeline-header">
                <span class="timeline-badge">General Timeline</span>
                <h2 id="timeline-heading" class="timeline-title">Mark Your Calendar!</h2>
                <p class="timeline-subtitle">
                    Stay updated with the important dates of AEO 2027.
                </p>
            </header>

            <ol class="timeline-list">
                <li class="timeline-item">
                    <span class="timeline-step" aria-hidden="true">1</span>
                    <div class="timeline-card">
                        <div class="timeline-content">
                            <h3 class="timeline-event">Registration Opens</h3>
                            <p class="timeline-desc">Early bird registration period for all fields</p>
                        </div>
                        <span class="timeline-date">
                            <svg class="timeline-date-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <path d="M16 2v4M8 2v4M3 10h18" />
                            </svg>
                            20 December 2026
                        </span>
                    </div>
                </li>

                <li class="timeline-item">
                    <span class="timeline-step" aria-hidden="true">2</span>
                    <div class="timeline-card">
                        <div class="timeline-content">
                            <h3 class="timeline-event">Registration Closes</h3>
                            <p class="timeline-desc">Final deadline for registration</p>
                        </div>
                        <span class="timeline-date">
                            <svg class="timeline-date-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <path d="M16 2v4M8 2v4M3 10h18" />
                            </svg>
                            25 January 2026
                        </span>
                    </div>
                </li>

                <li class="timeline-item">
                    <span class="timeline-step" aria-hidden="true">3</span>
                    <div class="timeline-card">
                        <div class="timeline-content">
                            <h3 class="timeline-event">Pre-Competition Activities</h3>
                            <p class="timeline-desc">Includes Technical Meetings and Coaching Clinic for ZOOM format competitions</p>
                        </div>
                        <span class="timeline-date">
                            <svg class="timeline-date-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <path d="M16 2v4M8 2v4M3 10h18" />
                            </svg>
                            8–15 February 2027
                        </span>
                    </div>
                </li>

                <li class="timeline-item">
                    <span class="timeline-step" aria-hidden="true">4</span>
                    <div class="timeline-card">
                        <div class="timeline-content">
                            <h3 class="timeline-event">Opening Ceremony</h3>
                            <p class="timeline-desc">Officially opens the 2027 ASIAN ENGLISH OLYMPICS</p>
                        </div>
                        <span class="timeline-date">
                            <svg class="timeline-date-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <path d="M16 2v4M8 2v4M3 10h18" />
                            </svg>
                            16 February 2027
                        </span>
                    </div>
                </li>

                <li class="timeline-item is-highlight">
                    <span class="timeline-step" aria-hidden="true">5</span>
                    <div class="timeline-card">
                        <div class="timeline-content">
                            <h3 class="timeline-event">Competition Days</h3>
                            <p class="timeline-desc">Days where the competitions from all fields take place</p>
                        </div>
                        <span class="timeline-date timeline-date--accent">
                            <svg class="timeline-date-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <path d="M16 2v4M8 2v4M3 10h18" />
                            </svg>
                            17 – 26 February 2027
                        </span>
                    </div>
                </li>

                <li class="timeline-item is-closing">
                    <span class="timeline-step" aria-hidden="true">6</span>
                    <div class="timeline-card">
                        <div class="timeline-content">
                            <h3 class="timeline-event">Closing Ceremony</h3>
                            <p class="timeline-desc">Winner announcement and official closing of the 2027 ASIAN ENGLISH OLYMPICS</p>
                        </div>
                        <span class="timeline-date timeline-date--muted">
                            <svg class="timeline-date-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <path d="M16 2v4M8 2v4M3 10h18" />
                            </svg>
                            27 February 2027
                        </span>
                    </div>
                </li>
            </ol>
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
</html><?php /**PATH C:\Users\LENOVO LEGION\Downloads\AEO2027-main\AEO2027-main\resources\views/competitions.blade.php ENDPATH**/ ?>