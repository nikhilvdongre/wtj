<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description"
    content="Cruise Booking in Nagpur — World Travel Junctions helps you book domestic & international cruise packages with the best cabin deals and real support." />
  <title>Cruise Booking in Nagpur | World Travel Junctions</title>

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
    (Same as homepage / other service pages — "Services" set active)
  ============================================ -->


  <!-- ============================================
    SECTION: BREADCRUMB
  ============================================ -->
  <!-- <div class="wtj-breadcrumb">
    <div class="wtj-container wtj-breadcrumb-inner">
      <a href="index.php">Home</a>
      <i class="ti ti-chevron-right" aria-hidden="true"></i>
      <a href="services.php">Services</a>
      <i class="ti ti-chevron-right" aria-hidden="true"></i>
      <span>Cruise</span>
    </div>
  </div> -->


  <!-- ============================================
    SECTION: SERVICE HERO
  ============================================ -->
  <section class="wtj-service-hero" id="service-hero"
    style="background-image: linear-gradient(90deg, rgba(4,45,105,0.97) 0%, rgba(4,45,105,0.85) 40%, rgba(4,45,105,0.35) 70%, rgba(4,45,105,0.08) 100%), url('media/service-cruise.png');">
    <div class="wtj-container wtj-service-hero-inner">
      <div class="wtj-service-hero-text">
        <span class="wtj-service-hero-tag">
          <i class="ti ti-anchor" aria-hidden="true"></i> Cruise Booking
        </span>
        <h1>Set Sail With <span class="wtj-accent-yellow">Cruise Packages</span> Made For You</h1>
        <p>
          From weekend ocean getaways to international cruise itineraries, World Travel Junctions
          finds you the best cabin deals across top cruise lines — with real support planning every leg of the trip.
        </p>
        <div class="wtj-service-hero-buttons">
          <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20cruise%20booking"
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
  ============================================ -->
  <section class="wtj-enquiry-bar wtj-enquiry-bar-service" id="enquiry-bar">
    <div class="wtj-container">
      <form class="wtj-enquiry-form" id="wtjEnquiryForm" data-service="Cruise">

        <div class="wtj-enquiry-field">
          <label for="wtjDestination">
            <i class="ti ti-map-pin" aria-hidden="true"></i> Cruise Destination
          </label>
          <input type="text" id="wtjDestination" name="destination" placeholder="e.g. Singapore, Dubai, Goa" required />
        </div>

        <div class="wtj-enquiry-divider"></div>

        <div class="wtj-enquiry-field">
          <label for="wtjTravelDate">
            <i class="ti ti-calendar" aria-hidden="true"></i> Sailing Date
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
  ============================================ -->
  <section class="wtj-section" id="why-choose-us">
    <div class="wtj-container">

      <div class="wtj-section-heading">
        <h2>Why Book Your <span class="wtj-accent">Cruise</span> With Us</h2>
        <p>Best cabin rates, curated itineraries, and support that stays with you through the trip.</p>
      </div>

      <div class="wtj-why-grid">
        <div class="wtj-why-card">
          <div class="wtj-why-icon"><i class="ti ti-tag" aria-hidden="true"></i></div>
          <h3>Best Cabin Rates</h3>
          <p>We compare across cruise lines to get you the best deal on your preferred cabin category.</p>
        </div>
        <div class="wtj-why-card">
          <div class="wtj-why-icon"><i class="ti ti-world" aria-hidden="true"></i></div>
          <h3>Domestic &amp; International</h3>
          <p>From short coastal cruises to multi-country international itineraries, we book it all.</p>
        </div>
        <div class="wtj-why-card">
          <div class="wtj-why-icon"><i class="ti ti-headset" aria-hidden="true"></i></div>
          <h3>24/7 Support</h3>
          <p>Itinerary changes and onboard queries don't wait for business hours — neither do we.</p>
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
  ============================================ -->
  <section class="wtj-section wtj-section-alt" id="how-it-works">
    <div class="wtj-container">

      <div class="wtj-section-heading">
        <h2>How It <span class="wtj-accent">Works</span></h2>
        <p>Booking a cruise package with us takes four simple steps.</p>
      </div>

      <div class="wtj-steps-grid">
        <div class="wtj-step-card">
          <div class="wtj-step-number">1</div>
          <h3>Share Your Plan</h3>
          <p>Tell us your preferred destination, sailing dates, and number of travellers.</p>
        </div>
        <div class="wtj-step-card">
          <div class="wtj-step-number">2</div>
          <h3>Get Best Options</h3>
          <p>We share the best available cruise lines, cabin types, and itinerary options.</p>
        </div>
        <div class="wtj-step-card">
          <div class="wtj-step-number">3</div>
          <h3>Confirm &amp; Pay</h3>
          <p>Choose the option you like and confirm your booking securely.</p>
        </div>
        <div class="wtj-step-card">
          <div class="wtj-step-number">4</div>
          <h3>Receive Booking Voucher</h3>
          <p>Your cruise voucher lands straight in your inbox and WhatsApp — ready to sail.</p>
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
        <p>Quick answers about cruise booking with World Travel Junctions.</p>
      </div>

      <div class="wtj-faq-list">
        <div class="wtj-faq-item">
          <button class="wtj-faq-question" aria-expanded="false">
            Do you book international cruise packages too?
            <i class="ti ti-chevron-down" aria-hidden="true"></i>
          </button>
          <div class="wtj-faq-answer">
            <p>Yes, we book both domestic and international cruise packages across major cruise lines.</p>
          </div>
        </div>
        <div class="wtj-faq-item">
          <button class="wtj-faq-question" aria-expanded="false">
            What's included in the cruise package?
            <i class="ti ti-chevron-down" aria-hidden="true"></i>
          </button>
          <div class="wtj-faq-answer">
            <p>Inclusions vary by cruise line and cabin type — we share the full breakdown with your quote.</p>
          </div>
        </div>
        <div class="wtj-faq-item">
          <button class="wtj-faq-question" aria-expanded="false">
            Can you help with cabin upgrades?
            <i class="ti ti-chevron-down" aria-hidden="true"></i>
          </button>
          <div class="wtj-faq-answer">
            <p>Yes, we can arrange cabin upgrades and add-ons subject to availability on your sailing.</p>
          </div>
        </div>
        <div class="wtj-faq-item">
          <button class="wtj-faq-question" aria-expanded="false">
            Do you charge a service fee on top of the cruise fare?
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
        <a href="passport-support.php" class="wtj-related-card">
          <div class="wtj-related-icon"><i class="ti ti-id" aria-hidden="true"></i></div>
          <h3>Passport Support</h3>
        </a>
        <a href="train-tickets.php" class="wtj-related-card">
          <div class="wtj-related-icon"><i class="ti ti-train" aria-hidden="true"></i></div>
          <h3>Train Tickets</h3>
        </a>
        <a href="cruise.php" class="wtj-related-card wtj-related-active">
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
        <i class="ti ti-anchor" aria-hidden="true"></i>
      </div>

      <h2 class="wtj-cta-heading">Ready to Set Sail?</h2>
      <p class="wtj-cta-subtext">
        Share your travel plan with us today — best cabin deals, trusted service, zero hassle.
      </p>

      <div class="wtj-cta-buttons">
        <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20cruise%20booking"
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
    (Same as homepage / other service pages)
  ============================================ -->
  <?php include 'includes/footer.php'; ?>

  <!-- Scripts -->
  <script src="js/header.js"></script>
  <script src="js/script.js"></script>
   <!-- <script src="/js/components.js" defer></script> -->
  <script src="js/services.js"></script>

</body>

</html>