<?php get_header(); ?>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet" />


    <header class="site-header">
      <div class="container header-inner">
        <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Eiffel Quran Classes home">
          <img class="brand-logo" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/eiffel-quran-classes-logo.webp' ) ); ?>" alt="Eiffel Quran Classes" />
        </a>
        <nav class="nav" id="main-nav" aria-label="Primary navigation">
          <a href="#courses">Courses</a>
          <a href="#how-it-works">How It Works</a>
          <a href="#about">About</a>
          <a href="#faqs">FAQs</a>
          <a href="#trial-modal">Contact</a>
        </nav>
        <a class="trial-popup-trigger button button-primary header-cta" href="#trial-modal">Book a Free Trial</a>
        <button class="menu-toggle" id="menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav" aria-label="Open navigation">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16" /></svg>
        </button>
      </div>
    </header>

    <div class="mobile-cta-bar" id="mobile-cta-bar"><a class="trial-popup-trigger button button-primary" href="#trial-modal">Book free trial</a><a class="button button-light" href="https://wa.me/923143525182?text=Assalamu%20alaikum%2C%20I%27m%20interested%20in%20your%20Quran%20classes." target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp</a></div>

    <main>
      <section class="hero section" id="home">
        <div class="container">
          <div class="hero-grid">
            <div class="hero-copy">
              <span class="eyebrow">Live online Quran classes for every age</span>
              <h1>Learn the Quran online with <em>a dedicated teacher.</em></h1>
              <p>Personal Quran lessons for children and adults, with flexible timings and a simple way to begin with a free trial.</p>
              <div class="hero-actions">
                <a class="trial-popup-trigger button button-primary" href="#trial-modal">Book a Free Trial <span aria-hidden="true">↗</span></a>
                <a class="button button-primary" href="https://wa.me/923143525182?text=Assalamu%20alaikum%2C%20I%27m%20interested%20in%20your%20Quran%20classes." target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us</a>
              </div>
              <div class="hero-note">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 3 4 7v5c0 4.5 3.4 7.8 8 9 4.6-1.2 8-4.5 8-9V7l-8-4Z"/><path d="m8.5 12 2.2 2.2 4.8-5"/></svg>
                Start with a free trial and find a comfortable learning path.
              </div>
            </div>
            <div class="hero-art" aria-label="A child learning Quran online">
              <div class="ornament" aria-hidden="true"></div>
              <div class="hero-badge top">
                <span class="badge-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5v-15Z"/><path d="M4 20.5A2.5 2.5 0 0 1 6.5 18H20"/></svg></span>
                <span><strong>One-to-one lessons</strong><small>Attention for every learner</small></span>
              </div>
              <div class="photo-card">
                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-quran-v2.jpg' ) ); ?>" width="1536" height="1024" decoding="async" alt="Child learning Quran online with a teacher from home" onerror="this.style.display='none'; this.parentNode.classList.add('no-photo');" />
              </div>
              <div class="hero-badge bottom">
                <span class="badge-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="8.5"/><path d="M12 7v5l3.2 2"/></svg></span>
                <span><strong>Flexible timings</strong><small>Built around your routine</small></span>
              </div>
            </div>
          </div>
          <div class="hero-trust" aria-label="Eiffel Quran Classes benefits">
            <div class="trust-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M16 20v-1.6a3.4 3.4 0 0 0-3.4-3.4H6.4A3.4 3.4 0 0 0 3 18.4V20"/><circle cx="9.5" cy="7" r="3.5"/><path d="M17 11a3 3 0 1 0-1.3-5.7M21 20v-1.6a3.4 3.4 0 0 0-2.5-3.3"/></svg>Kids &amp; adults</div>
            <div class="trust-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5v-15Z"/><path d="M4 20.5A2.5 2.5 0 0 1 6.5 18H20"/></svg>One-to-one classes</div>
            <div class="trust-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="8.5"/><path d="M12 7v5l3.2 2"/></svg>Flexible timings</div>
            <div class="trust-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="15" rx="2"/><path d="M8 22h8M12 19v3"/></svg>Learn from home</div>
          </div>
        </div>
      </section>

      <section class="section" id="courses">
        <div class="container">
          <div class="section-heading">
            <div><span class="eyebrow">Find your starting point</span><h2 style="margin-top:17px">Online Quran courses for every level.</h2></div>
            <p>Compare the courses, choose a starting point, and use a free trial to find the right learning rhythm.</p>
          </div>
          <div class="course-feature">
            <div class="course-feature-media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/courses-quran-desk.jpg' ) ); ?>" width="1672" height="941" loading="lazy" decoding="async" alt="Open Quran, notebook, and tablet arranged for an online learning session" /></div>
            <div class="course-feature-copy"><span class="eyebrow">A thoughtful place to begin</span><h3>Choose a path that grows with you.</h3><p>Start with the basics, strengthen your reading, or build a consistent memorization routine. Every course can begin with a conversation about your current level.</p><div class="mini-tags"><span>Beginner friendly</span><span>Personal pace</span><span>Clear next steps</span></div><a class="trial-popup-trigger button button-primary" href="#trial-modal">Book a Free Trial <span aria-hidden="true">↗</span></a></div>
          </div>
          <section class="pricing-section" aria-labelledby="pricing-heading">
            <h3 id="pricing-heading">Monthly Plans</h3>
            <div class="pricing-tabs" role="tablist" aria-label="Course pricing categories">
              <button class="pricing-tab active" id="pricing-tab-qaida" role="tab" aria-selected="true" aria-controls="pricing-panel-qaida">Qaida, Quran Recitation</button>
              <button class="pricing-tab" id="pricing-tab-memorization" role="tab" aria-selected="false" aria-controls="pricing-panel-memorization" tabindex="-1">Quran Memorization</button>
              <button class="pricing-tab" id="pricing-tab-tafseer" role="tab" aria-selected="false" aria-controls="pricing-panel-tafseer" tabindex="-1">Tafseer / Arabic Language</button>
              <button class="pricing-tab" id="pricing-tab-islamic" role="tab" aria-selected="false" aria-controls="pricing-panel-islamic" tabindex="-1">Islamic Studies / New Muslim Course</button>
            </div>
            <?php
            $pricing_plans = array(
              'qaida' => array( 35, 45, 60 ),
              'memorization' => array( 45, 55, 75 ),
              'tafseer' => array( 60, 70, 100 ),
              'islamic' => array( 35, 45, 60 ),
            );
            foreach ( $pricing_plans as $key => $prices ) :
            ?>
              <div class="pricing-panel<?php echo 'qaida' === $key ? ' active' : ''; ?>" id="pricing-panel-<?php echo esc_attr( $key ); ?>" role="tabpanel" aria-labelledby="pricing-tab-<?php echo esc_attr( $key ); ?>"<?php echo 'qaida' === $key ? '' : ' hidden'; ?>>
                <div class="pricing-cards">
                  <?php foreach ( array( 2, 3, 5 ) as $index => $days ) : ?>
                    <article class="pricing-card">
                      <h4><?php echo esc_html( $days ); ?> Days/Week</h4>
                      <p class="pricing-price"><span class="pricing-currency"><?php echo do_shortcode( '[wpcs_price value=' . absint( $prices[ $index ] ) . ']' ); ?></span><span>/month</span></p>
                      <ul><li>Free Trial Class</li><li>30 Minutes Class</li><li><?php echo esc_html( array( 8, 12, 20 )[ $index ] ); ?> Classes Per Month</li></ul>
                      <a class="trial-popup-trigger button button-primary" href="#trial-modal">Register Now</a>
                    </article>
                  <?php endforeach; ?>
                </div>
                <p class="pricing-note">Note: The classes for the first week are offered as a trial with no strings attached and 100% free of cost.</p>
              </div>
            <?php endforeach; ?>
          </section>
          <div class="course-grid">
            <article class="course-card"><div class="icon-tile"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 19.5V4.8a1.8 1.8 0 0 1 1.8-1.8H19v15H6.8A1.8 1.8 0 0 0 5 19.8v-.3Z"/><path d="M5 19.5A1.8 1.8 0 0 1 6.8 18H19M9 7h6M9 10h6"/></svg></div><h3>Noorani Qaida</h3><p>Learn Arabic letters, pronunciation, and the foundations of Quran reading step by step.</p><a class="button button-primary course-cta" href="#trial-modal">Book a Free Trial <span aria-hidden="true">→</span></a></article>
            <article class="course-card"><div class="icon-tile"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5v-15Z"/><path d="M8 7h8M8 10h6"/></svg></div><h3>Quran Reading</h3><p>Build fluency with guided one-to-one practice and supportive correction at your pace.</p><a class="button button-primary course-cta" href="#trial-modal">Book a Free Trial <span aria-hidden="true">→</span></a></article>
            <article class="course-card"><div class="icon-tile"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3 4 7v5c0 4.5 3.4 7.8 8 9 4.6-1.2 8-4.5 8-9V7l-8-4Z"/><path d="m8.5 12 2.2 2.2 4.8-5"/></svg></div><h3>Quran with Tajweed</h3><p>Understand Tajweed rules and improve recitation with focused Makharij practice.</p><a class="button button-primary course-cta" href="#trial-modal">Book a Free Trial <span aria-hidden="true">→</span></a></article>
            <article class="course-card"><div class="icon-tile"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 19.5 12 3l8 16.5"/><path d="M7.4 13h9.2M5.5 19.5h13"/></svg></div><h3>Quran Memorization</h3><p>Follow a structured Hifz routine with revision support and a plan built around you.</p><a class="button button-primary course-cta" href="#trial-modal">Book a Free Trial <span aria-hidden="true">→</span></a></article>
            <article class="course-card"><div class="icon-tile"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="8.5"/><path d="M12 7.5v4.7l3 1.8"/></svg></div><h3>Islamic Studies</h3><p>Explore essential teachings, duas, salah, manners, and everyday Islamic knowledge.</p><a class="button button-primary course-cta" href="#trial-modal">Book a Free Trial <span aria-hidden="true">→</span></a></article>
            <article class="course-card"><div class="icon-tile"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 18V6M4 6h16M20 6v12M8 10h8M8 14h5"/></svg></div><h3>Arabic Basics</h3><p>Learn foundational Arabic skills that support Quranic vocabulary and pronunciation.</p><a class="button button-primary course-cta" href="#trial-modal">Book a Free Trial <span aria-hidden="true">→</span></a></article>
          </div>
        </div>
      </section>

      <section class="section minted" id="how-it-works">
        <div class="container">
          <div class="section-heading"><div><span class="eyebrow">A simple beginning</span><h2 style="margin-top:17px">Start learning Quran in 3 simple steps.</h2></div><p>Tell us where you are starting from. We’ll help you find a comfortable next step.</p></div>
          <div class="steps-grid">
            <article class="step-card"><div class="step-number">01 <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></div><h3>Choose your course</h3><p>Tell us whether you need beginner reading, Tajweed, memorization, or another course.</p></article>
            <article class="step-card"><div class="step-number">02 <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></div><h3>Meet your teacher</h3><p>Share the learner’s level and preferences so the first lesson starts in the right place.</p></article>
            <article class="step-card"><div class="step-number">03 <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg></div><h3>Start learning</h3><p>Choose a suitable schedule and continue with focused online Quran lessons.</p></article>
          </div>
          <div class="step-photo-band"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/family-online-learning.jpg' ) ); ?>" width="1672" height="941" loading="lazy" decoding="async" alt="Muslim family sharing an online Quran learning moment at home" /><div class="step-photo-copy"><span class="eyebrow">Learning from home</span><h3>A routine your family can return to.</h3><p>Set aside a calm corner, join from the device you already use, and make Quran learning a steady part of the week.</p><div class="hero-actions"><a class="trial-popup-trigger button button-primary" href="#trial-modal">Book a Free Trial <span aria-hidden="true">↗</span></a><a class="button button-light" href="https://wa.me/923143525182?text=Assalamu%20alaikum%2C%20I%27m%20interested%20in%20your%20Quran%20classes." target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp</a></div></div></div>
        </div>
      </section>

      <section class="section" id="why-us">
        <div class="container feature-layout">
          <div class="feature-intro"><span class="eyebrow">Why families choose a calmer routine</span><h2>Quran learning that fits real family life.</h2><p>Private lessons make room for questions, practice, and a pace that suits the learner. Eiffel Quran Classes brings a clear structure into a flexible online setting.</p><div class="feature-quote">“Small, consistent steps make it easier to keep learning.”</div><a class="trial-popup-trigger button button-primary" href="#trial-modal">Book a Free Trial <span aria-hidden="true">↗</span></a></div>
          <div class="feature-grid">
            <article class="feature-card"><div class="icon-tile"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M16 20v-1.6a3.4 3.4 0 0 0-3.4-3.4H6.4A3.4 3.4 0 0 0 3 18.4V20"/><circle cx="9.5" cy="7" r="3.5"/><path d="M17 11a3 3 0 1 0-1.3-5.7M21 20v-1.6a3.4 3.4 0 0 0-2.5-3.3"/></svg></div><h3>Personal attention</h3><p>Each lesson leaves room for questions, practice, and feedback at the learner’s level.</p></article>
            <article class="feature-card"><div class="icon-tile"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="8.5"/><path d="M12 7v5l3.2 2"/></svg></div><h3>Flexible timings</h3><p>Discuss a schedule that works around school, work, and family commitments.</p></article>
            <article class="feature-card"><div class="icon-tile"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5v-15Z"/><path d="M4 20.5A2.5 2.5 0 0 1 6.5 18H20"/></svg></div><h3>Kids and adults</h3><p>Lessons can be adjusted for age, confidence, and the learner’s current level.</p></article>
            <article class="feature-card"><div class="icon-tile"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3 4 7v5c0 4.5 3.4 7.8 8 9 4.6-1.2 8-4.5 8-9V7l-8-4Z"/><path d="M9 12h6M12 9v6"/></svg></div><h3>Tutor preference</h3><p>Share a male or female tutor preference during registration, subject to availability.</p></article>
            <article class="feature-card"><div class="icon-tile"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="15" rx="2"/><path d="M8 22h8M12 19v3"/></svg></div><h3>Learn from home</h3><p>Join from a phone, tablet, or computer with a stable internet connection.</p></article>
            <article class="feature-card"><div class="icon-tile"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 19.5 12 3l8 16.5"/><path d="M7.4 13h9.2M5.5 19.5h13"/></svg></div><h3>A pace that fits</h3><p>Teachers can adapt the lesson plan as the learner’s needs and goals develop.</p></article>
          </div>
        </div>
      </section>

      <section class="section tinted" id="about">
        <div class="container audience-grid">
          <article class="audience-card kids"><span class="eyebrow">For younger learners</span><h3>Online Quran classes for kids.</h3><p>Simple, engaging lessons help children build a strong foundation with a calm and patient routine.</p><div class="audience-list"><span>Noorani Qaida</span><span>Quran reading</span><span>Tajweed</span><span>Short Surahs</span><span>Du’as</span><span>Islamic manners</span></div><a class="button button-primary" href="https://wa.me/923143525182?text=Assalamu%20alaikum%2C%20I%27m%20interested%20in%20your%20Quran%20classes." target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp Us</a><img class="audience-photo" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/kids-quran-learning.jpg' ) ); ?>" width="1448" height="1086" loading="lazy" decoding="async" alt="Child reading Quran during an online lesson at home" /><div class="audience-orbit" aria-hidden="true"></div></article>
          <article class="audience-card adults"><span class="eyebrow">For every age</span><h3>Learn Quran at any stage of life.</h3><p>Start from the beginning or strengthen your current recitation with private lessons built around your schedule.</p><div class="audience-list"><span>Beginner friendly</span><span>Flexible scheduling</span><span>Tajweed improvement</span><span>Reading practice</span><span>Memorization support</span></div><a class="trial-popup-trigger button button-light" href="#trial-modal">Book a Free Trial</a><img class="audience-photo" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/adults-quran-learning.jpg' ) ); ?>" width="1448" height="1086" loading="lazy" decoding="async" alt="Adult woman learning Quran online from a home study corner" /><div class="audience-orbit" aria-hidden="true"></div></article>
        </div>
      </section>

      <section class="section" aria-labelledby="tutors-heading">
        <div class="container tutor-band">
          <div class="tutor-panel"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/tutor-quran-session.jpg' ) ); ?>" width="1448" height="1086" loading="lazy" decoding="async" alt="Quran teacher conducting a one-to-one online lesson" onerror="this.style.display='none';" /><div class="tutor-panel-label">A teacher and a plan that meet the learner where they are.</div></div>
          <div class="tutor-copy"><span class="eyebrow">A personal connection</span><h2 id="tutors-heading">Learn with dedicated Quran tutors.</h2><p>During registration, share the learner’s level, goals, availability, and tutor preference. We can use those details to guide the next conversation, subject to availability.</p><div class="tutor-points"><div class="tutor-point"><span class="check">✓</span><span>Lessons shaped around the learner’s current level</span></div><div class="tutor-point"><span class="check">✓</span><span>Clear practice between sessions</span></div><div class="tutor-point"><span class="check">✓</span><span>A comfortable online learning routine</span></div></div><div class="hero-actions"><a class="trial-popup-trigger button button-primary" href="#trial-modal">Book a Free Trial</a><a class="button button-light" href="https://wa.me/923143525182?text=Assalamu%20alaikum%2C%20I%27m%20interested%20in%20your%20Quran%20classes." target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp</a></div></div>
        </div>
      </section>

      <section class="trial-section" id="contact">
        <div class="container trial-grid">
          <div class="trial-copy"><span class="eyebrow">Your first step is simple</span><h2>Start your Quran learning journey today.</h2><p>Book a free trial and find a suitable Quran learning path for yourself or your child.</p><div class="trial-promise"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3 4 7v5c0 4.5 3.4 7.8 8 9 4.6-1.2 8-4.5 8-9V7l-8-4Z"/><path d="m8.5 12 2.2 2.2 4.8-5.2"/></svg> Your information will only be used to discuss Quran classes.</div></div>
          <div class="form-card">
            <h3>Book your free trial</h3>
            <p>Share your details and we’ll help you choose the right Quran course.</p>
            <?php echo do_shortcode( '[fluentform id="3"]' ); ?>
          </div>
        </div>
      </section>

      <section class="section testimonial-section" aria-labelledby="testimonials-heading">
        <div class="container">
          <div class="testimonial-heading"><span class="eyebrow">Stories from learners</span><h2 id="testimonials-heading">A little encouragement goes a long way.</h2><p>Personal, patient learning can make it easier to keep returning to the Quran each week.</p></div>
          <div class="testimonial-shell">
            <div class="testimonial-controls"><span class="testimonial-context">What learners and families are saying</span><div class="carousel-actions"><button class="carousel-button" id="testimonial-prev" type="button" aria-label="Show previous testimonials"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg></button><button class="carousel-button" id="testimonial-next" type="button" aria-label="Show next testimonials"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></button></div></div>
            <div class="testimonial-carousel" id="testimonial-carousel" aria-live="polite">
              <div class="testimonial-track" id="testimonial-track">
                <article class="testimonial-card"><span class="testimonial-course">Kids Quran</span><span class="testimonial-mark">“</span><p>“My daughter feels comfortable asking questions now, and the lessons have become a peaceful part of her week.”</p><div class="testimonial-person"><span class="testimonial-avatar" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="3.4"/><path d="M5.5 20a6.5 6.5 0 0 1 13 0"/></svg></span><span><strong>Ayesha R.</strong><span>Parent of a young learner</span></span></div></article>
                <article class="testimonial-card"><span class="testimonial-course">Noorani Qaida</span><span class="testimonial-mark">“</span><p>“I started from Noorani Qaida as an adult. The pace feels patient and clear, so I never feel embarrassed to begin again.”</p><div class="testimonial-person"><span class="testimonial-avatar" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="3.4"/><path d="M5.5 20a6.5 6.5 0 0 1 13 0"/></svg></span><span><strong>Farah K.</strong><span>Adult learner</span></span></div></article>
                <article class="testimonial-card"><span class="testimonial-course">Tajweed</span><span class="testimonial-mark">“</span><p>“The Tajweed lessons give us something specific to practise between sessions. That makes each class feel focused.”</p><div class="testimonial-person"><span class="testimonial-avatar" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="3.4"/><path d="M5.5 20a6.5 6.5 0 0 1 13 0"/></svg></span><span><strong>Hamza A.</strong><span>Quran reading student</span></span></div></article>
                <article class="testimonial-card"><span class="testimonial-course">Flexible learning</span><span class="testimonial-mark">“</span><p>“Finding a time that works around school was important for us. The one-to-one format keeps the lesson personal.”</p><div class="testimonial-person"><span class="testimonial-avatar" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="3.4"/><path d="M5.5 20a6.5 6.5 0 0 1 13 0"/></svg></span><span><strong>Sarah M.</strong><span>Parent of two learners</span></span></div></article>
                <article class="testimonial-card"><span class="testimonial-course">Kids Quran</span><span class="testimonial-mark">“</span><p>“The teacher adjusted the explanations for my son’s level, and he now joins the lesson with much more confidence.”</p><div class="testimonial-person"><span class="testimonial-avatar" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="3.4"/><path d="M5.5 20a6.5 6.5 0 0 1 13 0"/></svg></span><span><strong>Omar N.</strong><span>Parent of a young learner</span></span></div></article>
                <article class="testimonial-card"><span class="testimonial-course">Quran Reading</span><span class="testimonial-mark">“</span><p>“I wanted to improve my recitation without travelling to a class. Learning from home has made it easier to stay consistent.”</p><div class="testimonial-person"><span class="testimonial-avatar" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="3.4"/><path d="M5.5 20a6.5 6.5 0 0 1 13 0"/></svg></span><span><strong>Fatima H.</strong><span>Tajweed learner</span></span></div></article>
                <article class="testimonial-card"><span class="testimonial-course">Memorization</span><span class="testimonial-mark">“</span><p>“The memorization plan is broken into manageable steps. I know what to revise before the next lesson.”</p><div class="testimonial-person"><span class="testimonial-avatar" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="3.4"/><path d="M5.5 20a6.5 6.5 0 0 1 13 0"/></svg></span><span><strong>Yusuf T.</strong><span>Memorization student</span></span></div></article>
                <article class="testimonial-card"><span class="testimonial-course">One-to-one learning</span><span class="testimonial-mark">“</span><p>“It is helpful to have a private space where I can read, repeat, and ask for correction at my own pace.”</p><div class="testimonial-person"><span class="testimonial-avatar" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="3.4"/><path d="M5.5 20a6.5 6.5 0 0 1 13 0"/></svg></span><span><strong>Maryam S.</strong><span>Adult learner</span></span></div></article>
              </div>
            </div>
            <div class="testimonial-footer"><div class="testimonial-dots" id="testimonial-dots" aria-label="Choose testimonial group"></div><span id="testimonial-count">Showing 1–3 of 8</span></div>
            <div class="section-action"><a class="trial-popup-trigger button button-primary" href="#trial-modal">Book a Free Trial <span aria-hidden="true">↗</span></a></div>
          </div>
        </div>
      </section>

      <section class="section tinted" id="faqs">
        <div class="container faq-layout">
          <div class="faq-intro"><span class="eyebrow">Helpful answers</span><h2>Questions families often ask.</h2><p>Still unsure where to start? Share your question in the trial form and we can guide you.</p></div>
          <div class="faq-list">
            <div class="faq-item open"><button class="faq-question" type="button" aria-expanded="true">Who can join the Quran classes?<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg></button><div class="faq-answer"><p>Children, adults, beginners, and learners who want to improve Quran reading, Tajweed, memorization, or Islamic studies can enquire.</p></div></div>
            <div class="faq-item"><button class="faq-question" type="button" aria-expanded="false">How does the free trial work?<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg></button><div class="faq-answer"><p>Share your name, phone number, and preferred course. The academy can then discuss a suitable trial time and learning path.</p></div></div>
            <div class="faq-item"><button class="faq-question" type="button" aria-expanded="false">Can adults learn from beginner level?<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg></button><div class="faq-answer"><p>Yes. Adults can begin with Noorani Qaida or Quran reading according to their current level.</p></div></div>
            <div class="faq-item"><button class="faq-question" type="button" aria-expanded="false">What class timings are available?<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg></button><div class="faq-answer"><p>Timings can be discussed around the learner’s school, work, and family routine, subject to tutor availability.</p></div></div>
            <div class="faq-item"><button class="faq-question" type="button" aria-expanded="false">Can I request a male or female tutor?<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg></button><div class="faq-answer"><p>You can share a tutor preference during registration. Matching depends on availability.</p></div></div>
            <div class="faq-item"><button class="faq-question" type="button" aria-expanded="false">How long is each class?<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg></button><div class="faq-answer"><p>Class length can be discussed when arranging the trial so it suits the learner’s age, level, and routine.</p></div></div>
            <div class="faq-item"><button class="faq-question" type="button" aria-expanded="false">Do students need previous Quran knowledge?<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg></button><div class="faq-answer"><p>No. Beginners can start with Noorani Qaida, while experienced learners can focus on reading, Tajweed, or memorization.</p></div></div>
            <div class="faq-item"><button class="faq-question" type="button" aria-expanded="false">What device do I need?<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg></button><div class="faq-answer"><p>Students can usually attend using a computer, tablet, or smartphone with a stable internet connection.</p></div></div>
            <div class="faq-item"><button class="faq-question" type="button" aria-expanded="false">What happens after the trial class?<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg></button><div class="faq-answer"><p>After the trial, you can discuss the learner’s level, preferred schedule, and next steps with the academy.</p></div></div>
            <div class="faq-item"><button class="faq-question" type="button" aria-expanded="false">How can I contact the academy?<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg></button><div class="faq-answer"><p>Use the form, call +92 314 3525182, or message the academy on WhatsApp.</p></div></div>
          </div>
        </div>
      </section>

      <section class="final-cta"><div class="container"><div class="final-box"><div class="final-box-image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/calm-learning-space.jpg' ) ); ?>" width="1448" height="1086" loading="lazy" decoding="async" alt="Open Quran on a rehal in a calm home learning space" /></div><div><h2>Ready to start learning the Quran online?</h2><p>Book a free trial and find a suitable Quran learning path for yourself or your child.</p></div><div class="hero-actions"><a class="trial-popup-trigger button button-primary" href="#trial-modal">Book a Free Trial</a><a class="button button-light" href="https://wa.me/923143525182?text=Assalamu%20alaikum%2C%20I%27m%20interested%20in%20your%20Quran%20classes." target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp</a></div></div></section>
    </main>

    <footer>
      <div class="container">
        <div class="footer-top">
          <div class="footer-about"><a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Eiffel Quran Classes home"><img class="brand-logo" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/eiffel-quran-classes-logo.webp' ) ); ?>" alt="Eiffel Quran Classes" /></a><p>Live online Quran classes for kids and adults, with flexible timings and one-to-one attention.</p></div>
          <div class="footer-column"><h4>Explore</h4><a href="#courses">Courses</a><a href="#how-it-works">How It Works</a><a href="#why-us">Why Choose Us</a></div>
          <div class="footer-column"><h4>Learn</h4><a href="#about">For Kids &amp; Adults</a><a href="#faqs">FAQs</a><a class="trial-popup-trigger" href="#trial-modal" data-open-trial>Book a Trial</a></div>
          <div class="footer-column"><h4>Contact</h4><a href="https://wa.me/923143525182" target="_blank" rel="noopener">WhatsApp: +92 314 3525182</a><a href="tel:+923143525182">Phone: +92 314 3525182</a><a href="#trial-modal">Book a free trial</a></div>
        </div>
        <div class="footer-bottom"><span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> Eiffel Quran Classes. All rights reserved.</span><span>Privacy Policy &nbsp;·&nbsp; Terms</span></div>
      </div>
    </footer>
  
<?php get_footer(); ?>

