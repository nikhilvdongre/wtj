<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description"
    content="World Travel Junctions - Your trusted travel partner in Nagpur. Domestic & International tour packages, honeymoon trips, group tours and more." />
  <title>World Travel Junctions | Tour & Travel Agency in Nagpur</title>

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

</head>

<body>

 
  <?php include 'includes/header.php'; ?>

  <!-- ============================================
    SECTION 2: HERO
    - Full screen background image with overlay
    - Headline + subheadline
    - 2 CTA buttons: WhatsApp Enquiry + View Packages
    - Trust badges row: 500+ trips, 10+ years, 1000+ happy customers
    Status: PLACEHOLDER — build next
  ============================================ -->
  <!-- ============================================
  SECTION 2: HERO
  Status: COMPLETED ✅
============================================ -->
  <section class="wtj-hero" id="hero">
    <div class="wtj-hero-overlay"></div>

    <div class="wtj-container wtj-hero-content">
      <span class="wtj-hero-tag">
        <i class="ti ti-map-pin" aria-hidden="true"></i> Trusted Travel Agency in Nagpur
      </span>

      <h1 class="wtj-hero-heading">
        Discover the World, <span class="wtj-accent-yellow">One Journey</span> at a Time
      </h1>

      <p class="wtj-hero-subtext">
        From dreamy beaches to majestic mountains — we plan every detail of your
        trip so you can simply pack your bags and go. Personalized itineraries,
        best prices, zero hassle.
      </p>

      <div class="wtj-hero-buttons">

        <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20a%20tour%20package"
          class="wtj-btn-primary" target="_blank" rel="noopener">
          <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> Enquire on WhatsApp
        </a>
        <a href="#packages" class="wtj-btn-outline-white">
          <i class="ti ti-suitcase" aria-hidden="true"></i> View Packages
        </a>
      </div>

      <!-- TRUST BADGES -->
      <div class="wtj-hero-badges">
        <div class="wtj-hero-badge">
          <i class="ti ti-route" aria-hidden="true"></i>
          <div>
            <h3>500+</h3>
            <p>Trips Completed</p>
          </div>
        </div>
        <div class="wtj-hero-badge">
          <i class="ti ti-calendar-stats" aria-hidden="true"></i>
          <div>
            <h3>12+</h3>
            <p>Years Experience</p>
          </div>
        </div>
        <div class="wtj-hero-badge">
          <i class="ti ti-mood-smile" aria-hidden="true"></i>
          <div>
            <h3>1000+</h3>
            <p>Happy Customers</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Scroll down indicator -->
    <a href="#enquiry-bar" class="wtj-hero-scroll" aria-label="Scroll down">
      <i class="ti ti-chevron-down" aria-hidden="true"></i>
    </a>
  </section>


  <!-- ============================================
    SECTION 3: SEARCH / QUICK ENQUIRY BAR
    - Floating bar below hero
    - Fields: Destination, Travel Date, No. of Persons
    - Button: Send WhatsApp Enquiry
    Status: PLACEHOLDER
  ============================================ -->
  <!-- ============================================
  SECTION 3: QUICK ENQUIRY BAR
  Status: COMPLETED ✅
============================================ -->
  <section class="wtj-enquiry-bar" id="enquiry-bar">
    <div class="wtj-container">
      <form class="wtj-enquiry-form" id="wtjEnquiryForm">

        <div class="wtj-enquiry-field">
          <label for="wtjDestination">
            <i class="ti ti-map-pin" aria-hidden="true"></i> Destination
          </label>
          <input type="text" id="wtjDestination" name="destination" placeholder="e.g. Goa, Bali, Kerala" required />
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
    SECTION 4: POPULAR DESTINATIONS
    - Section heading: "Popular Destinations"
    - Card grid (2 rows x 3 cols on desktop, 1 col mobile)
    - Each card: destination image, name, short tag (e.g. "5 Days · 4 Nights")
    - Hover overlay with WhatsApp enquiry button
    - "View All Destinations" button at bottom
    Status: PLACEHOLDER
  ============================================ -->
  <!-- ============================================
  SECTION 4: POPULAR DESTINATIONS
  Status: COMPLETED ✅
============================================ -->
  <section class="wtj-section" id="destinations">
    <div class="wtj-container">

      <div class="wtj-section-heading">
        <h2>Popular <span class="wtj-accent">Destinations</span></h2>
        <p>Explore some of our most-loved destinations — handpicked for
          unforgettable experiences.</p>
      </div>

      <div class="wtj-destination-grid">

        <!-- CARD 1 -->
        <div class="wtj-destination-card">
          <img src="media/destination-goa.png" alt="Goa beaches" />
          <div class="wtj-destination-overlay">
            <div class="wtj-destination-info">
              <h3>Goa</h3>
              <span><i class="ti ti-calendar" aria-hidden="true"></i> 4D / 3N</span>
            </div>
            <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20a%20Goa%20tour%20package"
              class="wtj-destination-btn" target="_blank" rel="noopener">
              <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> Enquire Now
            </a>
          </div>
        </div>

        <!-- CARD 2 -->
        <div class="wtj-destination-card">
          <img src="media/destination-kerala.png" alt="Kerala backwaters" />
          <div class="wtj-destination-overlay">
            <div class="wtj-destination-info">
              <h3>Kerala</h3>
              <span><i class="ti ti-calendar" aria-hidden="true"></i> 6D / 5N</span>
            </div>
            <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20a%20Kerala%20tour%20package"
              class="wtj-destination-btn" target="_blank" rel="noopener">
              <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> Enquire Now
            </a>
          </div>
        </div>

        <!-- CARD 3 -->
        <div class="wtj-destination-card">
          <img src="media/destination-manali.png" alt="Manali mountains" />
          <div class="wtj-destination-overlay">
            <div class="wtj-destination-info">
              <h3>Manali</h3>
              <span><i class="ti ti-calendar" aria-hidden="true"></i> 5D / 4N</span>
            </div>
            <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20a%20Manali%20tour%20package"
              class="wtj-destination-btn" target="_blank" rel="noopener">
              <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> Enquire Now
            </a>
          </div>
        </div>

        <!-- CARD 4 -->
        <div class="wtj-destination-card">
          <img src="media/package-bali.png" alt="Bali Indonesia" />
          <div class="wtj-destination-overlay">
            <div class="wtj-destination-info">
              <h3>Bali</h3>
              <span><i class="ti ti-calendar" aria-hidden="true"></i> 6D / 5N</span>
            </div>
            <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20a%20Bali%20tour%20package"
              class="wtj-destination-btn" target="_blank" rel="noopener">
              <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> Enquire Now
            </a>
          </div>
        </div>

        <!-- CARD 5 -->
        <div class="wtj-destination-card">
          <img src="media/package-thailand.png" alt="Maldives islands" />
          <div class="wtj-destination-overlay">
            <div class="wtj-destination-info">
              <h3>Maldives</h3>
              <span><i class="ti ti-calendar" aria-hidden="true"></i> 5D / 4N</span>
            </div>
            <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20a%20Maldives%20tour%20package"
              class="wtj-destination-btn" target="_blank" rel="noopener">
              <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> Enquire Now
            </a>
          </div>
        </div>

        <!-- CARD 6 -->
        <div class="wtj-destination-card">
          <img src="media/package-dubai.png" alt="Dubai skyline" />
          <div class="wtj-destination-overlay">
            <div class="wtj-destination-info">
              <h3>Dubai</h3>
              <span><i class="ti ti-calendar" aria-hidden="true"></i> 5D / 4N</span>
            </div>
            <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20a%20Dubai%20tour%20package"
              class="wtj-destination-btn" target="_blank" rel="noopener">
              <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> Enquire Now
            </a>
          </div>
        </div>

        <!-- CARD 7 -->
        <div class="wtj-destination-card">
          <img src="media/destination-vietnam.png" alt="Vietnam" />
          <div class="wtj-destination-overlay">
            <div class="wtj-destination-info">
              <h3>Vietnam</h3>
              <span><i class="ti ti-calendar" aria-hidden="true"></i> 5D / 4N</span>
            </div>
            <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20a%20Dubai%20tour%20package"
              class="wtj-destination-btn" target="_blank" rel="noopener">
              <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> Enquire Now
            </a>
          </div>
        </div>

        <!-- CARD 8 -->
        <div class="wtj-destination-card">
          <img src="media/destination-thailand.png" alt="thailand" />
          <div class="wtj-destination-overlay">
            <div class="wtj-destination-info">
              <h3>Thailand</h3>
              <span><i class="ti ti-calendar" aria-hidden="true"></i> 5D / 4N</span>
            </div>
            <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20a%20Dubai%20tour%20package"
              class="wtj-destination-btn" target="_blank" rel="noopener">
              <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> Enquire Now
            </a>
          </div>
        </div>

        <!-- CARD 9 -->
        <div class="wtj-destination-card">
          <img src="media/destination-singapore.png" alt="singapore" />
          <div class="wtj-destination-overlay">
            <div class="wtj-destination-info">
              <h3>Singapore</h3>
              <span><i class="ti ti-calendar" aria-hidden="true"></i> 5D / 4N</span>
            </div>
            <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20a%20Dubai%20tour%20package"
              class="wtj-destination-btn" target="_blank" rel="noopener">
              <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> Enquire Now
            </a>
          </div>
        </div>

      </div>

      <!-- VIEW ALL BUTTON -->
      <!--  <div class="wtj-destination-cta">
      <a href="destinations.php" class="wtj-btn-secondary">
        <i class="ti ti-world" aria-hidden="true"></i> View All Destinations
      </a>
    </div>  -->
    </div>
  </section>


  <!-- ============================================
    SECTION 5: TOUR PACKAGES
    - Section heading: "Our Tour Packages"
    - Tab filter: All · International · Domestic · Honeymoon · Adventure
    - Card grid: Package image, name, duration, highlights, price "Starting from ₹XX,XXX"
    - Each card CTA: "Enquire on WhatsApp"
    - "View All Packages" button
    Status: PLACEHOLDER
  ============================================ -->
  <!-- ============================================
  SECTION 5: TOUR PACKAGES
  Status: COMPLETED ✅
============================================ -->
  <section class="wtj-section wtj-section-alt" id="packages">
    <div class="wtj-container">

      <div class="wtj-section-heading">
        <h2>Our Tour <span class="wtj-accent">Packages</span></h2>
        <p>Handpicked packages across India and abroad — perfect for every kind
          of traveller and budget.</p>
      </div>

      <!-- TAB FILTERS -->
      <div class="wtj-package-tabs" id="wtjPackageTabs">
        <button class="wtj-tab active" data-filter="all">All</button>
        <button class="wtj-tab" data-filter="international">International</button>
        <button class="wtj-tab" data-filter="domestic">Domestic</button>
        <button class="wtj-tab" data-filter="honeymoon">Honeymoon</button>
        <button class="wtj-tab" data-filter="adventure">Adventure</button>
      </div>

      <!-- PACKAGE CARDS -->
      <div class="wtj-package-grid" id="wtjPackageGrid">

        <!-- CARD 1 -->
        <div class="wtj-package-card" data-category="international">
          <div class="wtj-package-image">
            <img src="media/package-bali.png" alt="Bali honeymoon package" />
            <span class="wtj-package-badge">International</span>
          </div>
          <div class="wtj-package-body">
            <h3>Bali Honeymoon Escape</h3>
            <div class="wtj-package-duration">
              <i class="ti ti-calendar" aria-hidden="true"></i> 6 Days / 5 Nights
            </div>
            <ul class="wtj-package-highlights">
              <li><i class="ti ti-check" aria-hidden="true"></i> Private pool villa stay</li>
              <li><i class="ti ti-check" aria-hidden="true"></i> Candlelight dinner included</li>
              <li><i class="ti ti-check" aria-hidden="true"></i> Airport transfers &amp; sightseeing</li>
            </ul>
            <div class="wtj-package-footer">
              <!--  <div class="wtj-package-price">
              <span>Starting from</span>
              <h4>₹65,000</h4>
            </div>  -->
              <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20the%20Bali%20Honeymoon%20Escape%20package"
                class="wtj-package-btn" target="_blank" rel="noopener">
                <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> Enquire
              </a>
            </div>
          </div>
        </div>

        <!-- CARD 2 -->
        <div class="wtj-package-card" data-category="domestic">
          <div class="wtj-package-image">
            <img src="media/package-goa.png" alt="Goa beach tour package" />
            <span class="wtj-package-badge">Domestic</span>
          </div>
          <div class="wtj-package-body">
            <h3>Goa Beach Holiday</h3>
            <div class="wtj-package-duration">
              <i class="ti ti-calendar" aria-hidden="true"></i> 4 Days / 3 Nights
            </div>
            <ul class="wtj-package-highlights">
              <li><i class="ti ti-check" aria-hidden="true"></i> Beachside resort stay</li>
              <li><i class="ti ti-check" aria-hidden="true"></i> North &amp; South Goa sightseeing</li>
              <li><i class="ti ti-check" aria-hidden="true"></i> Breakfast &amp; dinner included</li>
            </ul>
            <div class="wtj-package-footer">
              <!--    <div class="wtj-package-price">
              <span>Starting from</span>
              <h4>₹14,999</h4>
            </div> -->
              <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20the%20Goa%20Beach%20Holiday%20package"
                class="wtj-package-btn" target="_blank" rel="noopener">
                <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> Enquire
              </a>
            </div>
          </div>
        </div>

        <!-- CARD 3 -->
        <div class="wtj-package-card" data-category="adventure">
          <div class="wtj-package-image">
            <img src="media/package-manali.png" alt="Manali adventure tour package" />
            <span class="wtj-package-badge">Adventure</span>
          </div>
          <div class="wtj-package-body">
            <h3>Manali Adventure Trip</h3>
            <div class="wtj-package-duration">
              <i class="ti ti-calendar" aria-hidden="true"></i> 5 Days / 4 Nights
            </div>
            <ul class="wtj-package-highlights">
              <li><i class="ti ti-check" aria-hidden="true"></i> Solang Valley &amp; Rohtang Pass</li>
              <li><i class="ti ti-check" aria-hidden="true"></i> River rafting &amp; paragliding</li>
              <li><i class="ti ti-check" aria-hidden="true"></i> Cozy mountain resort stay</li>
            </ul>
            <div class="wtj-package-footer">
              <!-- <div class="wtj-package-price">
              <span>Starting from</span>
              <h4>₹17,499</h4>
            </div>  -->
              <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20the%20Manali%20Adventure%20Trip%20package"
                class="wtj-package-btn" target="_blank" rel="noopener">
                <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> Enquire
              </a>
            </div>
          </div>
        </div>

        <!-- CARD 4 -->
        <div class="wtj-package-card" data-category="honeymoon">
          <div class="wtj-package-image">
            <img src="media/package-maldives.png" alt="Maldives honeymoon package" />
            <span class="wtj-package-badge">Honeymoon</span>
          </div>
          <div class="wtj-package-body">
            <h3>Maldives Romantic Getaway</h3>
            <div class="wtj-package-duration">
              <i class="ti ti-calendar" aria-hidden="true"></i> 5 Days / 4 Nights
            </div>
            <ul class="wtj-package-highlights">
              <li><i class="ti ti-check" aria-hidden="true"></i> Overwater villa with sea view</li>
              <li><i class="ti ti-check" aria-hidden="true"></i> Sunset cruise &amp; snorkeling</li>
              <li><i class="ti ti-check" aria-hidden="true"></i> All meals included</li>
            </ul>
            <div class="wtj-package-footer">
              <!--   <div class="wtj-package-price">
              <span>Starting from</span>
              <h4>₹89,000</h4>
            </div>  -->
              <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20the%20Maldives%20Romantic%20Getaway%20package"
                class="wtj-package-btn" target="_blank" rel="noopener">
                <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> Enquire
              </a>
            </div>
          </div>
        </div>

        <!-- CARD 5 -->
        <div class="wtj-package-card" data-category="domestic">
          <div class="wtj-package-image">
            <img src="media/package-kerala.png" alt="Kerala backwaters tour package" />
            <span class="wtj-package-badge">Domestic</span>
          </div>
          <div class="wtj-package-body">
            <h3>Kerala Backwaters Tour</h3>
            <div class="wtj-package-duration">
              <i class="ti ti-calendar" aria-hidden="true"></i> 6 Days / 5 Nights
            </div>
            <ul class="wtj-package-highlights">
              <li><i class="ti ti-check" aria-hidden="true"></i> Overnight houseboat stay</li>
              <li><i class="ti ti-check" aria-hidden="true"></i> Munnar &amp; Alleppey sightseeing</li>
              <li><i class="ti ti-check" aria-hidden="true"></i> All transfers included</li>
            </ul>
            <div class="wtj-package-footer">
              <!--  <div class="wtj-package-price">
              <span>Starting from</span>
              <h4>₹22,999</h4>
            </div> -->
              <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20the%20Kerala%20Backwaters%20Tour%20package"
                class="wtj-package-btn" target="_blank" rel="noopener">
                <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> Enquire
              </a>
            </div>
          </div>
        </div>

        <!-- CARD 6 -->
        <div class="wtj-package-card" data-category="international">
          <div class="wtj-package-image">
            <img src="media/package-thailand.png" alt="Thailand tour package" />
            <span class="wtj-package-badge">International</span>
          </div>
          <div class="wtj-package-body">
            <h3>Thailand Group Tour</h3>
            <div class="wtj-package-duration">
              <i class="ti ti-calendar" aria-hidden="true"></i> 6 Days / 5 Nights
            </div>
            <ul class="wtj-package-highlights">
              <li><i class="ti ti-check" aria-hidden="true"></i> Bangkok &amp; Pattaya stay</li>
              <li><i class="ti ti-check" aria-hidden="true"></i> Island hopping tour included</li>
              <li><i class="ti ti-check" aria-hidden="true"></i> Daily breakfast &amp; dinner</li>
            </ul>
            <div class="wtj-package-footer">
              <!--   <div class="wtj-package-price">
              <span>Starting from</span>
              <h4>₹42,999</h4>
            </div> -->
              <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20the%20Thailand%20Group%20Tour%20package"
                class="wtj-package-btn" target="_blank" rel="noopener">
                <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> Enquire
              </a>
            </div>
          </div>
        </div>

      </div>

      <!-- VIEW ALL BUTTON -->
      <!-- <div class="wtj-package-cta">
      <a href="packages.php" class="wtj-btn-secondary">
        <i class="ti ti-suitcase" aria-hidden="true"></i> View All Packages
      </a>
    </div> -->

    </div>
  </section>


  <!-- ============================================
    SECTION 6: WHY CHOOSE US
    - Section heading: "Why Travel With Us?"
    - 4 feature boxes with icon, title, short description
    - Features: Trusted Agency · Best Price Guarantee · Customised Tours · 24/7 Support
    Status: PLACEHOLDER
  ============================================ -->
  <!-- ============================================
  SECTION 6: WHY CHOOSE US
  Status: COMPLETED ✅
============================================ -->
  <section class="wtj-section" id="why-us">
    <div class="wtj-container">

      <div class="wtj-section-heading">
        <h2>Why Choose <span class="wtj-accent">World Travel Junctions</span>?</h2>
        <p>We make travel planning simple, affordable, and worry-free — here's why
          hundreds of travellers trust us with their journeys.</p>
      </div>

      <div class="wtj-why-grid">

        <!-- BOX 1 -->
        <div class="wtj-why-card">
          <div class="wtj-why-icon">
            <i class="ti ti-shield-check" aria-hidden="true"></i>
          </div>
          <h3>Trusted Agency</h3>
          <p>12+ years of experience and hundreds of happy travellers who keep
            coming back to us for every trip.</p>
        </div>

        <!-- BOX 2 -->
        <div class="wtj-why-card">
          <div class="wtj-why-icon">
            <i class="ti ti-currency-rupee" aria-hidden="true"></i>
          </div>
          <h3>Best Price Guarantee</h3>
          <p>Transparent pricing with no hidden charges — we ensure you always
            get the best value for your money.</p>
        </div>

        <!-- BOX 3 -->
        <div class="wtj-why-card">
          <div class="wtj-why-icon">
            <i class="ti ti-route" aria-hidden="true"></i>
          </div>
          <h3>Customised Tours</h3>
          <p>Every itinerary is tailored to your preferences, budget, and travel
            style — no two trips are the same.</p>
        </div>

        <!-- BOX 4 -->
        <div class="wtj-why-card">
          <div class="wtj-why-icon">
            <i class="ti ti-headset" aria-hidden="true"></i>
          </div>
          <h3>24/7 Support</h3>
          <p>Our team is just a call or WhatsApp message away — before, during,
            and after your trip.</p>
        </div>

      </div>
    </div>
  </section>


  <!-- ============================================
    SECTION 7: ABOUT US (HOMEPAGE SNIPPET)
    - Section heading: "About World Travel Junctions"
    - Left: image of team / office
    - Right: short paragraph, 3 stats (Years, Trips, Customers), "Read More" button
    Status: PLACEHOLDER
  ============================================ -->
  <!-- ============================================
  SECTION 7: ABOUT US (SNIPPET)
  Status: COMPLETED ✅
============================================ -->
  <section class="wtj-section wtj-section-alt" id="about-snippet">
    <div class="wtj-container">
      <div class="wtj-about-grid">

        <!-- LEFT: IMAGE -->
        <div class="wtj-about-image-wrap">
          <img src="media/about-us-home.png" alt="World Travel Junctions team helping travellers plan their trips"
            class="wtj-about-image" />
        </div>

        <!-- RIGHT: CONTENT -->
        <div class="wtj-about-content">
          <span class="wtj-section-tag">
            <i class="ti ti-users" aria-hidden="true"></i> About Us
          </span>

          <h2 class="wtj-about-heading">
            Your Trusted Travel Partner — <span class="wtj-accent">Right Here in Nagpur</span>
          </h2>

          <p class="wtj-about-text">
            At World Travel Junctions, we believe travel should be simple, joyful,
            and stress-free. From quick weekend getaways to dream international
            vacations, our experienced team handles every detail — flights, hotels,
            transport, and sightseeing — so you can focus on making memories.
          </p>

          <p class="wtj-about-text">
            With a decade of experience and hundreds of happy travellers, we're
            proud to be a name locals trust for honest pricing and personalized
            itineraries.
          </p>

          <!-- STATS -->
          <div class="wtj-about-stats">
            <div class="wtj-about-stat">
              <i class="ti ti-calendar-stats" aria-hidden="true"></i>
              <div>
                <h3 data-count="12">0</h3>
                <p>Years Experience</p>
              </div>
            </div>
            <div class="wtj-about-stat">
              <i class="ti ti-route" aria-hidden="true"></i>
              <div>
                <h3 data-count="500">0</h3>
                <p>Trips Completed</p>
              </div>
            </div>
            <div class="wtj-about-stat">
              <i class="ti ti-mood-smile" aria-hidden="true"></i>
              <div>
                <h3 data-count="1000">0</h3>
                <p>Happy Customers</p>
              </div>
            </div>
          </div>

          <a href="about.php" class="wtj-btn-primary">
            <i class="ti ti-arrow-right" aria-hidden="true"></i> Know More About Us
          </a>
        </div>

      </div>
    </div>
  </section>


  <!-- ============================================
    SECTION 8: TESTIMONIALS
    - Section heading: "What Our Travellers Say"
    - Slider / grid of 3 review cards
    - Each card: star rating, review text, customer name, trip name
    Status: PLACEHOLDER
  ============================================ -->
  <!-- ============================================
  SECTION 8: TESTIMONIALS
  Status: COMPLETED ✅
============================================ -->
  <section class="wtj-section" id="testimonials">
    <div class="wtj-container">

      <div class="wtj-section-heading">
        <i class="ti ti-quote wtj-quote-icon" aria-hidden="true"></i>
        <h2>What Our <span class="wtj-accent">Travellers</span> Say</h2>
        <p>Real stories from real travellers who explored the world with us.</p>
      </div>

      <div class="wtj-testimonial-wrapper">
        <div class="wtj-testimonial-track" id="wtjTestimonialTrack">

          <!-- CARD 1 -->
          <div class="wtj-testimonial-card">
            <div class="wtj-testimonial-stars">
              <i class="ti ti-star-filled" aria-hidden="true"></i>
              <i class="ti ti-star-filled" aria-hidden="true"></i>
              <i class="ti ti-star-filled" aria-hidden="true"></i>
              <i class="ti ti-star-filled" aria-hidden="true"></i>
              <i class="ti ti-star-filled" aria-hidden="true"></i>
            </div>
            <p class="wtj-testimonial-text">
              "Our Goa trip was perfectly planned from start to finish. Hotels, cabs,
              and sightseeing were all sorted — we just had to enjoy! Highly recommend
              World Travel Junctions for hassle-free vacations."
            </p>
            <div class="wtj-testimonial-author">
              <div class="wtj-testimonial-avatar">
                <i class="ti ti-user-circle" aria-hidden="true"></i>
              </div>
              <div class="wtj-testimonial-info">
                <h4>Rohit Sharma</h4>
                <span>Goa Beach Tour · 5 Days</span>
              </div>
            </div>
          </div>

          <!-- CARD 2 -->
          <div class="wtj-testimonial-card">
            <div class="wtj-testimonial-stars">
              <i class="ti ti-star-filled" aria-hidden="true"></i>
              <i class="ti ti-star-filled" aria-hidden="true"></i>
              <i class="ti ti-star-filled" aria-hidden="true"></i>
              <i class="ti ti-star-filled" aria-hidden="true"></i>
              <i class="ti ti-star-filled" aria-hidden="true"></i>
            </div>
            <p class="wtj-testimonial-text">
              "Booked our honeymoon package to Bali through them and it was magical.
              Every detail was taken care of and the team was always available on
              WhatsApp for any queries. Truly a memorable trip!"
            </p>
            <div class="wtj-testimonial-author">
              <div class="wtj-testimonial-avatar">
                <i class="ti ti-user-circle" aria-hidden="true"></i>
              </div>
              <div class="wtj-testimonial-info">
                <h4>Priya &amp; Aman Verma</h4>
                <span>Bali Honeymoon Package · 6 Days</span>
              </div>
            </div>
          </div>

          <!-- CARD 3 -->
          <div class="wtj-testimonial-card">
            <div class="wtj-testimonial-stars">
              <i class="ti ti-star-filled" aria-hidden="true"></i>
              <i class="ti ti-star-filled" aria-hidden="true"></i>
              <i class="ti ti-star-filled" aria-hidden="true"></i>
              <i class="ti ti-star-filled" aria-hidden="true"></i>
              <i class="ti ti-star-half-filled" aria-hidden="true"></i>
            </div>
            <p class="wtj-testimonial-text">
              "We took a family trip to Kerala and it exceeded all expectations.
              Great houseboat stay, friendly local guides, and excellent price for
              the value. Will definitely book again for our next vacation."
            </p>
            <div class="wtj-testimonial-author">
              <div class="wtj-testimonial-avatar">
                <i class="ti ti-user-circle" aria-hidden="true"></i>
              </div>
              <div class="wtj-testimonial-info">
                <h4>Sunita Deshmukh</h4>
                <span>Kerala Family Tour · 7 Days</span>
              </div>
            </div>
          </div>

        </div>

        <!-- DOTS NAVIGATION -->
        <div class="wtj-testimonial-dots" id="wtjTestimonialDots"></div>
      </div>

    </div>
  </section>


  <!-- ============================================
    SECTION 9: CALL TO ACTION BANNER
    - Full-width navy background banner
    - Heading: "Ready to Plan Your Dream Trip?"
    - Subtext: "Contact us today — we'll craft the perfect itinerary for you."
    - 2 buttons: WhatsApp Us · Call Now
    Status: PLACEHOLDER
  ============================================ -->
  <!-- ============================================
  SECTION 9: CTA BANNER
  Status: COMPLETED ✅
============================================ -->
  <section class="wtj-cta-banner" id="cta-banner">
    <div class="wtj-container wtj-cta-inner">

      <div class="wtj-cta-icon">
        <i class="ti ti-plane-departure" aria-hidden="true"></i>
      </div>

      <h2 class="wtj-cta-heading">Ready to Plan Your Dream Trip?</h2>
      <p class="wtj-cta-subtext">
        Contact us today — we'll craft the perfect itinerary just for you.
        Best prices, trusted service, unforgettable memories.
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

  <!-- Scripts -->
  <script src="js/header.js"></script>
  <script src="js/script.js"></script>
  <!--   <script src="/js/components.js" defer></script> --> 
</body>

</html>