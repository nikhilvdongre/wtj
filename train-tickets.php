<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description"
    content="Train Ticket Booking in Nagpur — World Travel Junctions helps you book confirmed train tickets, Tatkal, and group railway bookings with real support." />
  <title>Train Ticket Booking in Nagpur | World Travel Junctions</title>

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
  <script src="js/header.js" defer></script>
</head>

<body>
  <?php include 'includes/header.php'; ?>
   <!-- ============================================
    SECTION 1: TOP BAR + HEADER / NAVBAR
    File: css/header.css | js/header.js
    (Same as homepage / other service pages — "Services" set active)
  ============================================ -->

  <!-- <div class="wtj-topbar">
    <div class="wtj-topbar-inner">
      <div class="wtj-topbar-left">
        <a href="tel:+919028523165" class="wtj-topbar-item">
          <i class="ti ti-phone" aria-hidden="true"></i>
          +91 90285 23165
        </a>
        <a href="mailto:worldtraveljunctions@gmail.com" class="wtj-topbar-item wtj-hide-sm">
          <i class="ti ti-mail" aria-hidden="true"></i>
          worldtraveljunctions@gmail.com
        </a>
        <span class="wtj-topbar-item wtj-hide-sm">
          <i class="ti ti-map-pin" aria-hidden="true"></i>
          Nagpur, India
        </span>
      </div>
      <div class="wtj-topbar-right">
        <a href="#" class="wtj-social" aria-label="Facebook">
          <i class="ti ti-brand-facebook" aria-hidden="true"></i>
        </a>
        <a href="#" class="wtj-social" aria-label="Instagram">
          <i class="ti ti-brand-instagram" aria-hidden="true"></i>
        </a>
        <a href="#" class="wtj-social" aria-label="YouTube">
          <i class="ti ti-brand-youtube" aria-hidden="true"></i>
        </a>
      </div>
    </div>
  </div> -->

  <!-- <nav class="wtj-navbar" role="navigation" aria-label="Main navigation">
    <div class="wtj-nav-inner">
      <a href="index.php" class="wtj-logo" aria-label="World Travel Junctions Home">
        <img src="media/logo.jpeg" alt="World Travel Junctions Logo" class="wtj-logo-img"/>
        <div class="wtj-logo-text">
          <div class="wtj-logo-line1">
            <span class="wtj-world">WORLD </span><span class="wtj-travel">TRAVEL</span>
          </div>
          <div class="wtj-logo-line2">JUNCTIONS</div>
        </div>
      </a>

      <ul class="wtj-nav-links" role="list">
        <li><a href="index.php">Home</a></li>
        <li class="wtj-dropdown">
          <a href="#">Destinations <i class="ti ti-chevron-down" aria-hidden="true"></i></a>
          <div class="wtj-dropdown-menu" role="menu">
            <a href="destinations.php#international" role="menuitem"><i class="ti ti-world" aria-hidden="true"></i> International Tours</a>
            <a href="destinations.php#domestic" role="menuitem"><i class="ti ti-map" aria-hidden="true"></i> Domestic Tours</a>
            <a href="destinations.php#adventure" role="menuitem"><i class="ti ti-mountain" aria-hidden="true"></i> Adventure Trips</a>
            <a href="destinations.php#honeymoon" role="menuitem"><i class="ti ti-heart" aria-hidden="true"></i> Honeymoon Packages</a>
          </div>
        </li>
        <li class="wtj-dropdown">
          <a href="#">Packages <i class="ti ti-chevron-down" aria-hidden="true"></i></a>
          <div class="wtj-dropdown-menu" role="menu">
            <a href="packages.php#group" role="menuitem"><i class="ti ti-users" aria-hidden="true"></i> Group Tours</a>
            <a href="packages.php#family" role="menuitem"><i class="ti ti-home-heart" aria-hidden="true"></i> Family Packages</a>
            <a href="packages.php#budget" role="menuitem"><i class="ti ti-tag" aria-hidden="true"></i> Budget Tours</a>
          </div>
        </li>

        <li class="wtj-dropdown active-item">
          <a href="services.php" class="active">Services <i class="ti ti-chevron-down" aria-hidden="true"></i></a>
          <div class="wtj-dropdown-menu" role="menu">
            <a href="flight-tickets.php" role="menuitem"><i class="ti ti-plane-departure" aria-hidden="true"></i> Flight Tickets</a>
            <a href="visa-support.php" role="menuitem"><i class="ti ti-file-certificate" aria-hidden="true"></i> Visa Support</a>
            <a href="passport-support.php" role="menuitem"><i class="ti ti-id" aria-hidden="true"></i> Passport Support</a>
            <a href="train-tickets.php" role="menuitem" class="active"><i class="ti ti-train" aria-hidden="true"></i> Train Tickets</a>
            <a href="cruise.php" role="menuitem"><i class="ti ti-anchor" aria-hidden="true"></i> Cruise</a>
          </div>
        </li>

        <li><a href="about.php">About Us</a></li>
        <li><a href="contact.php">Contact</a></li>
      </ul>

      <div class="wtj-nav-cta">
        <a href="tel:+919028523165" class="wtj-btn-call">
          <i class="ti ti-phone" aria-hidden="true"></i> Call Us
        </a>
        <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20train%20ticket%20booking" class="wtj-btn-whatsapp" target="_blank" rel="noopener">
          <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> WhatsApp
        </a>
      </div>

      <button class="wtj-hamburger" aria-label="Toggle mobile menu" aria-expanded="false" aria-controls="wtjMobileMenu" onclick="wtjToggleMenu(this)">
        <span></span><span></span><span></span>
      </button>
    </div>

    <div class="wtj-mobile-menu" id="wtjMobileMenu" role="menu">
      <ul class="wtj-mobile-links">
        <li><a href="index.php">Home <i class="ti ti-arrow-right" aria-hidden="true"></i></a></li>
        <li><a href="destinations.php">Destinations <i class="ti ti-arrow-right" aria-hidden="true"></i></a></li>
        <li><a href="packages.php">Packages <i class="ti ti-arrow-right" aria-hidden="true"></i></a></li>
        <li><a href="services.php">Services <i class="ti ti-arrow-right" aria-hidden="true"></i></a></li>
        <li><a href="about.php">About Us <i class="ti ti-arrow-right" aria-hidden="true"></i></a></li>
        <li><a href="contact.php">Contact <i class="ti ti-arrow-right" aria-hidden="true"></i></a></li>
      </ul>
      <div class="wtj-mobile-cta">
        <a href="tel:+919028523165" class="wtj-mob-call"><i class="ti ti-phone" aria-hidden="true"></i> Call Us</a>
        <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20train%20ticket%20booking" class="wtj-mob-wa" target="_blank" rel="noopener"><i class="ti ti-brand-whatsapp" aria-hidden="true"></i> WhatsApp</a>
      </div>
    </div>
  </nav> -->


  <!-- ============================================
    SECTION: BREADCRUMB
  ============================================ -->
  <!-- <div class="wtj-breadcrumb">
    <div class="wtj-container wtj-breadcrumb-inner">
      <a href="index.php">Home</a>
      <i class="ti ti-chevron-right" aria-hidden="true"></i>
      <a href="services.php">Services</a>
      <i class="ti ti-chevron-right" aria-hidden="true"></i>
      <span>Train Tickets</span>
    </div>
  </div> -->


  <!-- ============================================
    SECTION: SERVICE HERO
  ============================================ -->
  <section class="wtj-service-hero" id="service-hero"
    style="background-image: linear-gradient(90deg, rgba(4,45,105,0.97) 0%, rgba(4,45,105,0.85) 40%, rgba(4,45,105,0.35) 70%, rgba(4,45,105,0.08) 100%), url('media/service-train-tickets.png');">
    <div class="wtj-container wtj-service-hero-inner">
      <div class="wtj-service-hero-text">
        <span class="wtj-service-hero-tag">
          <i class="ti ti-train" aria-hidden="true"></i> Train Ticket Booking
        </span>
        <h1>Confirmed &amp; Tatkal <span class="wtj-accent-yellow">Train Tickets</span>, Booked Hassle-Free</h1>
        <p>
          From general reservations to urgent Tatkal bookings, World Travel Junctions handles
          your railway ticketing end-to-end — real support, no app confusion, no waiting in queues.
        </p>
        <div class="wtj-service-hero-buttons">
          <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20train%20ticket%20booking"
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
      <form class="wtj-enquiry-form" id="wtjEnquiryForm" data-service="Train Ticket">

        <div class="wtj-enquiry-field">
          <label for="wtjDestination">
            <i class="ti ti-map-pin" aria-hidden="true"></i> From &ndash; To
          </label>
          <input type="text" id="wtjDestination" name="destination" placeholder="e.g. Nagpur to Mumbai" required />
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
            <i class="ti ti-users" aria-hidden="true"></i> No. of Passengers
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
        <h2>Why Book Your <span class="wtj-accent">Train Ticket</span> With Us</h2>
        <p>Confirmed seats, quick Tatkal handling, and real people who track your booking.</p>
      </div>

      <div class="wtj-why-grid">
        <div class="wtj-why-card">
          <div class="wtj-why-icon"><i class="ti ti-clock" aria-hidden="true"></i></div>
          <h3>Fast Tatkal Booking</h3>
          <p>We're ready the moment the Tatkal window opens, maximising your chance of a confirmed seat.</p>
        </div>
        <div class="wtj-why-card">
          <div class="wtj-why-icon"><i class="ti ti-users-group" aria-hidden="true"></i></div>
          <h3>Group &amp; Family Bookings</h3>
          <p>We handle bulk seat coordination for families, groups, and corporate travel together.</p>
        </div>
        <div class="wtj-why-card">
          <div class="wtj-why-icon"><i class="ti ti-headset" aria-hidden="true"></i></div>
          <h3>24/7 Support</h3>
          <p>Schedule changes, cancellations, or waitlist tracking — we're available round the clock.</p>
        </div>
        <div class="wtj-why-card">
          <div class="wtj-why-icon"><i class="ti ti-user-check" aria-hidden="true"></i></div>
          <h3>Personal Assistance</h3>
          <p>A dedicated agent manages your booking end-to-end — no call centre runaround.</p>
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
        <p>Booking a train ticket with us takes four simple steps.</p>
      </div>

      <div class="wtj-steps-grid">
        <div class="wtj-step-card">
          <div class="wtj-step-number">1</div>
          <h3>Share Your Plan</h3>
          <p>Tell us your route, travel date, and number of passengers via WhatsApp or call.</p>
        </div>
        <div class="wtj-step-card">
          <div class="wtj-step-number">2</div>
          <h3>Get Best Options</h3>
          <p>We check availability and class options and share the best route and timing.</p>
        </div>
        <div class="wtj-step-card">
          <div class="wtj-step-number">3</div>
          <h3>Confirm &amp; Pay</h3>
          <p>Choose the option you like and confirm your booking securely.</p>
        </div>
        <div class="wtj-step-card">
          <div class="wtj-step-number">4</div>
          <h3>Receive E-Ticket</h3>
          <p>Your ticket lands straight in your inbox and WhatsApp — ready to travel.</p>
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
        <p>Quick answers about train ticket booking with World Travel Junctions.</p>
      </div>

      <div class="wtj-faq-list">
        <div class="wtj-faq-item">
          <button class="wtj-faq-question" aria-expanded="false">
            Do you book Tatkal train tickets?
            <i class="ti ti-chevron-down" aria-hidden="true"></i>
          </button>
          <div class="wtj-faq-answer">
            <p>Yes, we book Tatkal tickets the moment the booking window opens, subject to availability.</p>
          </div>
        </div>
        <div class="wtj-faq-item">
          <button class="wtj-faq-question" aria-expanded="false">
            Can you book tickets for a large group?
            <i class="ti ti-chevron-down" aria-hidden="true"></i>
          </button>
          <div class="wtj-faq-answer">
            <p>Yes, we coordinate seat allocation for families, groups, and corporate travel bookings.</p>
          </div>
        </div>
        <div class="wtj-faq-item">
          <button class="wtj-faq-question" aria-expanded="false">
            What if my ticket is waitlisted?
            <i class="ti ti-chevron-down" aria-hidden="true"></i>
          </button>
          <div class="wtj-faq-answer">
            <p>We track your waitlist status and keep you updated, and suggest alternatives if needed.</p>
          </div>
        </div>
        <div class="wtj-faq-item">
          <button class="wtj-faq-question" aria-expanded="false">
            Do you charge a service fee on top of the ticket fare?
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
        <a href="train-tickets.php" class="wtj-related-card wtj-related-active">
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
        <i class="ti ti-train" aria-hidden="true"></i>
      </div>

      <h2 class="wtj-cta-heading">Ready to Book Your Train Ticket?</h2>
      <p class="wtj-cta-subtext">
        Share your travel plan with us today — confirmed seats, trusted service, zero hassle.
      </p>

      <div class="wtj-cta-buttons">
        <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20train%20ticket%20booking"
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
  <!-- <script src="js/header.js"></script> -->
  <script src="js/script.js"></script>
  <!--   <script src="/js/components.js" defer></script> --> 
  <script src="js/services.js"></script>

</body>

</html>