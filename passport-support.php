<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="description" content="Passport Support in Nagpur — World Travel Junctions helps with new passport applications, renewals, tatkal service, and document guidance."/>
  <title>Passport Application & Renewal Support in Nagpur | World Travel Junctions</title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">

  <!-- Tabler Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

  <!-- Stylesheets -->
  <link rel="stylesheet" href="css/header.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/services-offering.css">

</head>
<body>

  <!-- ============================================
    SECTION 1: TOP BAR + HEADER / NAVBAR
    File: css/header.css | js/header.js
    (Same as homepage / other service pages — "Services" set active)
  ============================================ -->

  <?php include 'includes/header.php'; ?>



  <!-- ============================================
    SECTION: BREADCRUMB
  ============================================ -->
  <!-- <div class="wtj-breadcrumb">
    <div class="wtj-container wtj-breadcrumb-inner">
      <a href="index.php">Home</a>
      <i class="ti ti-chevron-right" aria-hidden="true"></i>
      <a href="services.php">Services</a>
      <i class="ti ti-chevron-right" aria-hidden="true"></i>
      <span>Passport Support</span>
    </div>
  </div> -->


  <!-- ============================================
    SECTION: SERVICE HERO
  ============================================ -->
  <section class="wtj-service-hero" id="service-hero" style="background-image: linear-gradient(90deg, rgba(4,45,105,0.97) 0%, rgba(4,45,105,0.85) 40%, rgba(4,45,105,0.35) 70%, rgba(4,45,105,0.08) 100%), url('media/service-passport-support.png');">
    <div class="wtj-container wtj-service-hero-inner">
      <div class="wtj-service-hero-text">
        <span class="wtj-service-hero-tag">
          <i class="ti ti-id" aria-hidden="true"></i> Passport Support
        </span>
        <h1>New Passport, Renewal &amp; Tatkal <span class="wtj-accent-yellow">Made Simple</span></h1>
        <p>
          From form filling to police verification follow-up, World Travel Junctions guides you
          through the entire passport process — clear steps, honest advice, no last-minute surprises.
        </p>
        <div class="wtj-service-hero-buttons">
          <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20passport%20support" class="wtj-btn-primary" target="_blank" rel="noopener">
            <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> Enquire on WhatsApp
          </a>
          <a href="tel:+919028523165" class="wtj-btn-secondary">
            <i class="ti ti-phone" aria-hidden="true"></i> Call Us
          </a>
        </div>
      </div>
    </div>
  </section>


  <!-- ============================================
    SECTION: QUICK ENQUIRY BAR
  ============================================ -->
  <section class="wtj-enquiry-bar wtj-enquiry-bar-service" id="enquiry-bar">
    <div class="wtj-container">
      <form class="wtj-enquiry-form" id="wtjEnquiryForm" data-service="Passport Support">

        <div class="wtj-enquiry-field">
          <label for="wtjApplicationType">
            <i class="ti ti-id" aria-hidden="true"></i> Application Type
          </label>
          <input
            type="text"
            id="wtjApplicationType"
            name="applicationType"
            placeholder="e.g. New / Renewal / Tatkal"
            required
          />
        </div>

        <div class="wtj-enquiry-divider"></div>

        <div class="wtj-enquiry-field">
          <label for="wtjAppointmentDate">
            <i class="ti ti-calendar" aria-hidden="true"></i> Preferred Appointment Date
          </label>
          <input
            type="date"
            id="wtjAppointmentDate"
            name="appointmentDate"
            required
          />
        </div>

        <div class="wtj-enquiry-divider"></div>

        <div class="wtj-enquiry-field">
          <label for="wtjPersons">
            <i class="ti ti-users" aria-hidden="true"></i> No. of Applicants
          </label>
          <input
            type="number"
            id="wtjPersons"
            name="persons"
            min="1"
            max="50"
            placeholder="e.g. 2"
            required
          />
        </div>

        <button type="submit" class="wtj-enquiry-btn">
          <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> Send WhatsApp Enquiry
        </button>

      </form>
    </div>
  </section>


  <!-- ============================================
    SECTION: WHY CHOOSE US
  ============================================ -->
  <section class="wtj-section" id="why-choose-us">
    <div class="wtj-container">

      <div class="wtj-section-heading">
        <h2>Why Choose Us For Your <span class="wtj-accent">Passport Application</span></h2>
        <p>Accurate documentation, honest timelines, and real people who follow up on your behalf.</p>
      </div>

      <div class="wtj-why-grid">
        <div class="wtj-why-card">
          <div class="wtj-why-icon"><i class="ti ti-checklist" aria-hidden="true"></i></div>
          <h3>Document Expertise</h3>
          <p>We know exactly what the Passport Seva Kendra expects, so your file is complete the first time.</p>
        </div>
        <div class="wtj-why-card">
          <div class="wtj-why-icon"><i class="ti ti-id" aria-hidden="true"></i></div>
          <h3>New, Renewal &amp; Tatkal</h3>
          <p>We handle fresh applications, renewals, and urgent tatkal cases alike.</p>
        </div>
        <div class="wtj-why-card">
          <div class="wtj-why-icon"><i class="ti ti-headset" aria-hidden="true"></i></div>
          <h3>24/7 Support</h3>
          <p>Appointment slots, form corrections, or status queries — we're available round the clock.</p>
        </div>
        <div class="wtj-why-card">
          <div class="wtj-why-icon"><i class="ti ti-user-check" aria-hidden="true"></i></div>
          <h3>Personal Assistance</h3>
          <p>A dedicated agent tracks your application end-to-end — no call centre runaround.</p>
        </div>
      </div>

    </div>
  </section>


  <!-- ============================================
    SECTION: HOW IT WORKS
  ============================================ -->
  <section class="wtj-section wtj-section-alt" id="how-it-works">
    <div class="wtj-container">

      <div class="wtj-section-heading">
        <h2>How It <span class="wtj-accent">Works</span></h2>
        <p>Applying for your passport with us takes four simple steps.</p>
      </div>

      <div class="wtj-steps-grid">
        <div class="wtj-step-card">
          <div class="wtj-step-number">1</div>
          <h3>Share Your Details</h3>
          <p>Tell us whether it's a new passport, renewal, or tatkal case via WhatsApp or call.</p>
        </div>
        <div class="wtj-step-card">
          <div class="wtj-step-number">2</div>
          <h3>Document Checklist</h3>
          <p>We share a clear checklist and review your documents before submission.</p>
        </div>
        <div class="wtj-step-card">
          <div class="wtj-step-number">3</div>
          <h3>Application &amp; Appointment</h3>
          <p>We fill your online application and book your Passport Seva Kendra appointment.</p>
        </div>
        <div class="wtj-step-card">
          <div class="wtj-step-number">4</div>
          <h3>Verification &amp; Delivery</h3>
          <p>We follow up on police verification and track your status until it's delivered.</p>
        </div>
      </div>

    </div>
  </section>


  <!-- ============================================
    SECTION: FAQ
  ============================================ -->
  <section class="wtj-section" id="faq">
    <div class="wtj-container wtj-faq-container">

      <div class="wtj-section-heading">
        <h2>Frequently Asked <span class="wtj-accent">Questions</span></h2>
        <p>Quick answers about passport support with World Travel Junctions.</p>
      </div>

      <div class="wtj-faq-list">
        <div class="wtj-faq-item">
          <button class="wtj-faq-question" aria-expanded="false">
            Do you help with tatkal (urgent) passport applications?
            <i class="ti ti-chevron-down" aria-hidden="true"></i>
          </button>
          <div class="wtj-faq-answer">
            <p>Yes, we assist with both normal and tatkal applications, including guidance on the extra documents tatkal requires.</p>
          </div>
        </div>
        <div class="wtj-faq-item">
          <button class="wtj-faq-question" aria-expanded="false">
            How long does passport processing take?
            <i class="ti ti-chevron-down" aria-hidden="true"></i>
          </button>
          <div class="wtj-faq-answer">
            <p>Timelines depend on application type and police verification; we share a realistic estimate once we review your case.</p>
          </div>
        </div>
        <div class="wtj-faq-item">
          <button class="wtj-faq-question" aria-expanded="false">
            Do you help book the Passport Seva Kendra appointment?
            <i class="ti ti-chevron-down" aria-hidden="true"></i>
          </button>
          <div class="wtj-faq-answer">
            <p>Yes, we handle appointment slot booking as part of the application process.</p>
          </div>
        </div>
        <div class="wtj-faq-item">
          <button class="wtj-faq-question" aria-expanded="false">
            What if there are objections during police verification?
            <i class="ti ti-chevron-down" aria-hidden="true"></i>
          </button>
          <div class="wtj-faq-answer">
            <p>We guide you on the documents needed and follow up with the concerned office to help resolve it.</p>
          </div>
        </div>
      </div>

    </div>
  </section>


  <!-- ============================================
    SECTION: RELATED SERVICES
  ============================================ -->
  <section class="wtj-section wtj-section-alt" id="related-services">
    <div class="wtj-container">

      <div class="wtj-section-heading">
        <h2>Explore Our Other <span class="wtj-accent">Services</span></h2>
        <p>Everything you need for your journey, handled under one roof.</p>
      </div>

      <div class="wtj-related-grid">
        <a href="flight-tickets.php" class="wtj-related-card">
          <div class="wtj-related-icon"><i class="ti ti-plane-departure" aria-hidden="true"></i></div>
          <h3>Flight Tickets</h3>
        </a>
        <a href="visa-support.php" class="wtj-related-card">
          <div class="wtj-related-icon"><i class="ti ti-file-certificate" aria-hidden="true"></i></div>
          <h3>Visa Support</h3>
        </a>
        <a href="passport-support.php" class="wtj-related-card wtj-related-active">
          <div class="wtj-related-icon"><i class="ti ti-id" aria-hidden="true"></i></div>
          <h3>Passport Support</h3>
        </a>
        <a href="train-tickets.php" class="wtj-related-card">
          <div class="wtj-related-icon"><i class="ti ti-train" aria-hidden="true"></i></div>
          <h3>Train Tickets</h3>
        </a>
        <a href="cruise.php" class="wtj-related-card">
          <div class="wtj-related-icon"><i class="ti ti-anchor" aria-hidden="true"></i></div>
          <h3>Cruise</h3>
        </a>
      </div>

    </div>
  </section>


  <!-- ============================================
    SECTION: CTA BANNER
  ============================================ -->
  <section class="wtj-cta-banner" id="cta-banner">
    <div class="wtj-container wtj-cta-inner">

      <div class="wtj-cta-icon">
        <i class="ti ti-id" aria-hidden="true"></i>
      </div>

      <h2 class="wtj-cta-heading">Ready to Start Your Passport Application?</h2>
      <p class="wtj-cta-subtext">
        Share your details with us today — accurate documentation, trusted service, zero hassle.
      </p>

      <div class="wtj-cta-buttons">
        <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20passport%20support" class="wtj-cta-btn wtj-cta-btn-whatsapp" target="_blank" rel="noopener">
          <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> WhatsApp Us
        </a>
        <a href="tel:+919028523165" class="wtj-cta-btn wtj-cta-btn-call">
          <i class="ti ti-phone" aria-hidden="true"></i> Call Now
        </a>
      </div>

    </div>
  </section>


  <!-- ============================================
    SECTION: FOOTER
    (Same as homepage / other service pages)
  ============================================ -->
<?php include 'includes/footer.php'; ?>


 

  <!-- Scripts -->
  <script src="js/header.js"></script>
  <script src="js/script.js"></script>
  <script src="js/services.js"></script>

</body>
</html>
