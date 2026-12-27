<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description"
    content="Get in touch with World Travel Junctions, Nagpur. Call, WhatsApp, or visit us to plan your next trip." />
  <title>Contact Us | World Travel Junctions</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Inter:wght@400;500&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
  <link rel="stylesheet" href="css/header.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/contact.css">
</head>

<body>

 <?php include 'includes/header.php'; ?>
  <!-- ============================================
       PAGE BANNER
  ============================================ -->
  <section class="wtj-page-banner">
    <div class="wtj-page-banner-overlay"></div>
    <div class="wtj-container wtj-page-banner-content">
      <h1>Contact Us</h1>
      <div class="wtj-breadcrumb">
        <a href="index.php">Home</a>
        <i class="ti ti-chevron-right" aria-hidden="true"></i>
        <span>Contact</span>
      </div>
    </div>
  </section>


  <!-- ============================================
       CONTACT INFO CARDS
  ============================================ -->
  <section class="wtj-section">
    <div class="wtj-container">
      <div class="wtj-contact-info-grid">

        <div class="wtj-contact-info-card">
          <div class="wtj-contact-info-icon"><i class="ti ti-phone" aria-hidden="true"></i></div>
          <h3>Call Us</h3>
          <p>Mon - Sat, 10 AM - 7 PM</p>
          <a href="tel:+919028523165">+91 90285 23165</a>
        </div>

        <div class="wtj-contact-info-card">
          <div class="wtj-contact-info-icon"><i class="ti ti-brand-whatsapp" aria-hidden="true"></i></div>
          <h3>WhatsApp</h3>
          <p>Quick replies, anytime</p>
          <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20a%20tour%20package" target="_blank"
            rel="noopener">Chat with Us</a>
        </div>

        <div class="wtj-contact-info-card">
          <div class="wtj-contact-info-icon"><i class="ti ti-mail" aria-hidden="true"></i></div>
          <h3>Email Us</h3>
          <p>We reply within 24 hours</p>
          <a href="mailto:worldtraveljunctions@gmail.com">worldtraveljunctions@gmail.com</a>
        </div>

        <div class="wtj-contact-info-card">
          <div class="wtj-contact-info-icon"><i class="ti ti-map-pin" aria-hidden="true"></i></div>
          <h3>Visit Us</h3>
          <p>Building No. A1, near Union Bank of India, Govinda Gourkhede Complex, Seminary Hills, Nagpur, Maharashtra
            440006</p>
          <a href="https://maps.app.goo.gl/GWo1uedgp8ss8Rvm7" target="_blank" rel="noopener">Get
            Directions</a>
        </div>

      </div>
    </div>
  </section>


  <!-- ============================================
       CONTACT FORM + MAP
  ============================================ -->
  <section class="wtj-section wtj-section-alt">
    <div class="wtj-container">
      <div class="wtj-contact-grid">

        <!-- FORM -->
        <div class="wtj-contact-form-wrap">
          <span class="wtj-section-tag"><i class="ti ti-send" aria-hidden="true"></i> Get In Touch</span>
          <h2 class="wtj-about-heading">Send Us Your <span class="wtj-accent">Travel Enquiry</span></h2>
          <p class="wtj-about-text">
            Fill in your details below and hit send — we'll receive your enquiry
            directly on WhatsApp and get back to you shortly.
          </p>

          <form class="wtj-contact-form" id="wtjContactForm">
            <div class="wtj-form-row">
              <div class="wtj-form-group">
                <label for="wtjName">Full Name</label>
                <input type="text" id="wtjName" name="name" placeholder="Your name" required />
              </div>
              <div class="wtj-form-group">
                <label for="wtjPhone">Phone Number</label>
                <input type="tel" id="wtjPhone" name="phone" placeholder="+91 XXXXX XXXXX" required />
              </div>
            </div>

            <div class="wtj-form-row">
              <div class="wtj-form-group">
                <label for="wtjEmail">Email Address</label>
                <input type="email" id="wtjEmail" name="email" placeholder="you@example.com" />
              </div>
              <div class="wtj-form-group">
                <label for="wtjDestinationContact">Destination of Interest</label>
                <input type="text" id="wtjDestinationContact" name="destination" placeholder="e.g. Goa, Bali, Kerala" />
              </div>
            </div>

            <div class="wtj-form-group">
              <label for="wtjMessage">Message</label>
              <textarea id="wtjMessage" name="message" rows="4" placeholder="Tell us about your travel plans..."
                required></textarea>
            </div>

            <button type="submit" class="wtj-btn-primary wtj-form-submit">
              <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> Send via WhatsApp
            </button>
          </form>
        </div>

        <!-- MAP -->
        <div class="wtj-contact-map-wrap">
          <iframe class="wtj-contact-map"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3720.5690803111943!2d79.03828377508492!3d21.169540680515226!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bd4c1c9685971ad%3A0x8a509aeb8b075f3c!2sWorld%20Travel%20Junctions!5e0!3m2!1sen!2sin!4v1785067570234!5m2!1sen!2sin"
            loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="World Travel Junctions Location"></iframe>

          <div class="wtj-contact-hours">
            <h3><i class="ti ti-clock" aria-hidden="true"></i> Office Hours</h3>
            <ul>
              <li><span>Monday - Saturday</span><span>10:00 AM - 7:00 PM</span></li>
              <li><span>Sunday</span><span>Closed</span></li>
            </ul>
          </div>
        </div>

      </div>
    </div>
  </section>


  <!-- ============================================
       CTA BANNER (reused)
  ============================================ -->
  <section class="wtj-cta-banner" id="cta-banner">
    <div class="wtj-container wtj-cta-inner">
      <div class="wtj-cta-icon"><i class="ti ti-plane-departure" aria-hidden="true"></i></div>
      <h2 class="wtj-cta-heading">Still Have Questions?</h2>
      <p class="wtj-cta-subtext">
        Our travel experts are just a message away — reach out and let's start
        planning your perfect trip together.
      </p>
      <div class="wtj-cta-buttons">
        <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20a%20tour%20package"
          class="wtj-cta-btn wtj-cta-btn-whatsapp" target="_blank" rel="noopener">
          <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> WhatsApp Us
        </a>
        <a href="tel:+919028523165" class="wtj-cta-btn wtj-cta-btn-call">
          <i class="ti ti-phone" aria-hidden="true"></i> Call Now
        </a>
      </div>
    </div>
  </section>


  
  <?php include 'includes/footer.php'; ?>

  <script src="js/contact.js"></script>

  <!-- Scripts -->
  <script src="js/header.js"></script>
  <script src="js/script.js"></script>
  <!--  <script src="/js/components.js" defer></script> --> 
</body>

</html>