<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description"
    content="Flight Ticket Booking in Nagpur — World Travel Junctions helps you book domestic & international flight tickets at the best fares, with 24/7 support." />
  <title>Flight Ticket Booking in Nagpur | World Travel Junctions</title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Inter:wght@400;500&display=swap"
    rel="stylesheet">

  <!-- Tabler Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

  <!-- Stylesheets -->
  <link rel="stylesheet" href="css/header.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/services-offering.css">

</head>

<body>
  <?php include 'includes/header.php'; ?>
  <!-- ============================================
    SECTION 1: TOP BAR + HEADER / NAVBAR
    File: css/header.css | js/header.js
    (Same as homepage — "Services" set active)
  ============================================ -->


  <!-- ============================================
    SECTION: BREADCRUMB
    Modular — reused on every service page
    (Change only the current-page label)
  ============================================ -->
  <!-- <div class="wtj-breadcrumb">
    <div class="wtj-container wtj-breadcrumb-inner">
      <a href="index.php">Home</a>
      <i class="ti ti-chevron-right" aria-hidden="true"></i>
      <a href="services.php">Services</a>
      <i class="ti ti-chevron-right" aria-hidden="true"></i>
      <span>Flight Tickets</span>
    </div>
  </div> -->


  <!-- ============================================
    SECTION: SERVICE HERO
    Modular block — swap icon / heading / text / image per service
  ============================================ -->
  <section class="wtj-service-hero" id="service-hero">
    <div class="wtj-container wtj-service-hero-inner">
      <div class="wtj-service-hero-text">
        <span class="wtj-service-hero-tag">
          <i class="ti ti-plane-departure" aria-hidden="true"></i> Flight Ticket Booking
        </span>
        <h1>Domestic &amp; International <span class="wtj-accent-yellow">Flight Tickets</span> at the Best Fares</h1>
        <p>
          Whether it's a quick domestic hop or an international getaway, World Travel Junctions
          gets you the best available fares across all major airlines — with real humans handling
          your booking, not a confusing app. Share your travel plan and we'll take it from there.
        </p>
        <div class="wtj-service-hero-buttons">
          <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20flight%20ticket%20booking"
            class="wtj-btn-primary" target="_blank" rel="noopener">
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
    Reused as-is from homepage (id="wtjEnquiryForm" so
    existing js/script.js WhatsApp-submit logic just works)
  ============================================ -->
  <section class="wtj-enquiry-bar wtj-enquiry-bar-service" id="enquiry-bar">
    <div class="wtj-container">
      <form class="wtj-enquiry-form" id="wtjEnquiryForm" data-service="Flight Ticket">

        <div class="wtj-enquiry-field">
          <label for="wtjDestination">
            <i class="ti ti-map-pin" aria-hidden="true"></i> From &ndash; To
          </label>
          <input type="text" id="wtjDestination" name="destination" placeholder="e.g. Nagpur to Delhi" required />
        </div>

        <div class="wtj-enquiry-divider"></div>

        <div class="wtj-enquiry-field">
          <label for="wtjTravelDate">
            <i class="ti ti-calendar" aria-hidden="true"></i> Travel Date
          </label>
          <input type="date" id="wtjTravelDate" name="travelDate" required />
        </div>

        <div class="wtj-enquiry-divider"></div>

        <div class="wtj-enquiry-field">
          <label for="wtjPersons">
            <i class="ti ti-users" aria-hidden="true"></i> No. of Persons
          </label>
          <input type="number" id="wtjPersons" name="persons" min="1" max="50" placeholder="e.g. 2" required />
        </div>

        <button type="submit" class="wtj-enquiry-btn">
          <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> Send WhatsApp Enquiry
        </button>

      </form>
    </div>
  </section>


  <!-- ============================================
    SECTION: WHY CHOOSE US
    Modular grid — swap the 4 items per service
  ============================================ -->
  <section class="wtj-section" id="why-choose-us">
    <div class="wtj-container">

      <div class="wtj-section-heading">
        <h2>Why Book Your <span class="wtj-accent">Flight</span> With Us</h2>
        <p>Personal service, real support, and fares that don't come with hidden surprises.</p>
      </div>

      <div class="wtj-why-grid">
        <div class="wtj-why-card">
          <div class="wtj-why-icon"><i class="ti ti-tag" aria-hidden="true"></i></div>
          <h3>Best Fare Search</h3>
          <p>We compare across airlines to find you the most competitive fares for your route and dates.</p>
        </div>
        <div class="wtj-why-card">
          <div class="wtj-why-icon"><i class="ti ti-world" aria-hidden="true"></i></div>
          <h3>Domestic &amp; International</h3>
          <p>From short domestic hops to long-haul international flights, we book it all.</p>
        </div>
        <div class="wtj-why-card">
          <div class="wtj-why-icon"><i class="ti ti-headset" aria-hidden="true"></i></div>
          <h3>24/7 Support</h3>
          <p>Flight changes and cancellations don't wait for business hours — neither do we.</p>
        </div>
        <div class="wtj-why-card">
          <div class="wtj-why-icon"><i class="ti ti-user-check" aria-hidden="true"></i></div>
          <h3>Personal Assistance</h3>
          <p>A dedicated travel agent handles your booking end-to-end — no call centre runaround.</p>
        </div>
      </div>

    </div>
  </section>


  <!-- ============================================
    SECTION: HOW IT WORKS
    Modular step strip — swap step text per service
  ============================================ -->
  <section class="wtj-section wtj-section-alt" id="how-it-works">
    <div class="wtj-container">

      <div class="wtj-section-heading">
        <h2>How It <span class="wtj-accent">Works</span></h2>
        <p>Booking a flight ticket with us takes four simple steps.</p>
      </div>

      <div class="wtj-steps-grid">
        <div class="wtj-step-card">
          <div class="wtj-step-number">1</div>
          <h3>Share Your Plan</h3>
          <p>Tell us your route, travel dates, and number of passengers via WhatsApp or call.</p>
        </div>
        <div class="wtj-step-card">
          <div class="wtj-step-number">2</div>
          <h3>Get Best Options</h3>
          <p>We share the best available fares and flight timings across airlines.</p>
        </div>
        <div class="wtj-step-card">
          <div class="wtj-step-number">3</div>
          <h3>Confirm &amp; Pay</h3>
          <p>Choose the option you like and confirm your booking securely.</p>
        </div>
        <div class="wtj-step-card">
          <div class="wtj-step-number">4</div>
          <h3>Receive E-Ticket</h3>
          <p>Your ticket lands straight in your inbox and WhatsApp — ready to fly.</p>
        </div>
      </div>

    </div>
  </section>


  <!-- ============================================
    SECTION: FAQ
    Modular accordion — swap Q&A per service
    JS: js/services.js (toggle logic, shared across service pages)
  ============================================ -->
  <section class="wtj-section" id="faq">
    <div class="wtj-container wtj-faq-container">

      <div class="wtj-section-heading">
        <h2>Frequently Asked <span class="wtj-accent">Questions</span></h2>
        <p>Quick answers about flight ticket booking with World Travel Junctions.</p>
      </div>

      <div class="wtj-faq-list">
        <div class="wtj-faq-item">
          <button class="wtj-faq-question" aria-expanded="false">
            Do you book international flight tickets too?
            <i class="ti ti-chevron-down" aria-hidden="true"></i>
          </button>
          <div class="wtj-faq-answer">
            <p>Yes, we book both domestic and international flight tickets across all major airlines.</p>
          </div>
        </div>
        <div class="wtj-faq-item">
          <button class="wtj-faq-question" aria-expanded="false">
            How quickly will I get fare options?
            <i class="ti ti-chevron-down" aria-hidden="true"></i>
          </button>
          <div class="wtj-faq-answer">
            <p>Usually within a few minutes of sharing your travel details on WhatsApp or call.</p>
          </div>
        </div>
        <div class="wtj-faq-item">
          <button class="wtj-faq-question" aria-expanded="false">
            Can you help with last-minute flight bookings?
            <i class="ti ti-chevron-down" aria-hidden="true"></i>
          </button>
          <div class="wtj-faq-answer">
            <p>Yes, we regularly assist with urgent and last-minute flight bookings, subject to availability.</p>
          </div>
        </div>
        <div class="wtj-faq-item">
          <button class="wtj-faq-question" aria-expanded="false">
            Do you charge a service fee on top of the airfare?
            <i class="ti ti-chevron-down" aria-hidden="true"></i>
          </button>
          <div class="wtj-faq-answer">
            <p>Any applicable service charge is shared upfront with your fare quote — no hidden costs.</p>
          </div>
        </div>
      </div>

    </div>
  </section>


  <!-- ============================================
    SECTION: RELATED SERVICES
    Modular grid — reused on every service page, current
    service card gets the "active" state, rest link out
  ============================================ -->
  <section class="wtj-section wtj-section-alt" id="related-services">
    <div class="wtj-container">

      <div class="wtj-section-heading">
        <h2>Explore Our Other <span class="wtj-accent">Services</span></h2>
        <p>Everything you need for your journey, handled under one roof.</p>
      </div>

      <div class="wtj-related-grid">
        <a href="flight-tickets.php" class="wtj-related-card wtj-related-active">
          <div class="wtj-related-icon"><i class="ti ti-plane-departure" aria-hidden="true"></i></div>
          <h3>Flight Tickets</h3>
        </a>
        <a href="visa-support.php" class="wtj-related-card">
          <div class="wtj-related-icon"><i class="ti ti-file-certificate" aria-hidden="true"></i></div>
          <h3>Visa Support</h3>
        </a>
        <a href="passport-support.php" class="wtj-related-card">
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
    Reused as-is from homepage
  ============================================ -->
  <section class="wtj-cta-banner" id="cta-banner">
    <div class="wtj-container wtj-cta-inner">

      <div class="wtj-cta-icon">
        <i class="ti ti-plane-departure" aria-hidden="true"></i>
      </div>

      <h2 class="wtj-cta-heading">Ready to Book Your Flight?</h2>
      <p class="wtj-cta-subtext">
        Share your travel plan with us today — best fares, trusted service, zero hassle.
      </p>

      <div class="wtj-cta-buttons">
        <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20flight%20ticket%20booking"
          class="wtj-cta-btn wtj-cta-btn-whatsapp" target="_blank" rel="noopener">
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
    (Same as homepage)
  ============================================ -->
  <?php include 'includes/footer.php'; ?>

  <!-- Scripts -->
  <script src="js/header.js"></script>
  <script src="js/script.js"></script>
   <!-- <script src="/js/components.js" defer></script> -->
  <script src="js/services.js"></script>

</body>

</html>