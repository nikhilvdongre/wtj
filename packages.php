<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description"
        content="Honeymoon, adventure and spiritual tour packages from Nagpur — World Travel Junctions plans stays, transfers and sightseeing for you. Check details and book on WhatsApp." />
    <title>Tour Packages from Nagpur | Honeymoon, Adventure &amp; Spiritual | World Travel Junctions</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Inter:wght@400;500&display=swap"
        rel="stylesheet">

    <!-- Tabler Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

    <!-- Stylesheets (same files as the international and domestic pages) -->
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/services-offering.css">
    <link rel="stylesheet" href="css/international-tours.css">

</head>

<body>

    <!-- ============================================
       HEADER
  ============================================ -->
   
<?php include 'includes/header.php'; ?>

    <!-- ============================================
    SECTION: HERO
    (change the background image to a packages one, e.g. media/service-packages.png)
  ============================================ -->
    <section class="wtj-service-hero" id="service-hero"
        style="background-image: linear-gradient(90deg, rgba(4,45,105,0.97) 0%, rgba(4,45,105,0.85) 40%, rgba(4,45,105,0.35) 70%, rgba(4,45,105,0.08) 100%), url('media/service-visa-support.png');">
        <div class="wtj-container wtj-service-hero-inner">
            <div class="wtj-service-hero-text">
                <span class="wtj-service-hero-tag">
                    <i class="ti ti-package" aria-hidden="true"></i> Tour Packages
                </span>
                <h1>Find the Perfect <span class="wtj-accent-yellow">Tour Package</span> for Your Trip</h1>
                <p>
                    Honeymoon escapes, adventure trips and spiritual journeys, with stays, transfers and sightseeing
                    planned
                    for you. Pick a package type, check the details and book on WhatsApp.
                </p>
                <div class="wtj-service-hero-buttons">
                    <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20your%20tour%20packages"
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
    SECTION: PACKAGES
    Files: css/international-tours.css | js/international-tours.js
  ============================================ -->
    <section class="wtj-intl-section" id="packages">
        <div class="wtj-container">

            <div class="wtj-intl-head">
                <h2>Tour Packages from Nagpur</h2>
                <p>Choose a package type to see its tours. Check the full itinerary, then book your tour on WhatsApp.
                </p>
            </div>

            <div class="wtj-intl-layout">

                <!-- Sticky list (desktop). Mobile gets the floating button below. -->
                <aside class="wtj-dest-sidebar" aria-label="Packages by type">
                    <h2 class="wtj-dest-sidebar-title">Packages by Type</h2>
                    <ul class="wtj-dest-list">
                        <li><a href="#pkg-honeymoon" class="wtj-dest-chip">Honeymoon</a></li>
                        <li><a href="#pkg-adventure" class="wtj-dest-chip">Adventure</a></li>
                        <li><a href="#pkg-spiritual" class="wtj-dest-chip">Spiritual</a></li>
                        <!-- To add a new type: add a <li> here, then add a matching <section id="pkg-..."> below -->
                    </ul>
                </aside>

                <div class="wtj-dest-content">

                    <!-- ============ HONEYMOON (example: 1 tour card + 1 coming-soon card) ============ -->
                    <section class="wtj-dest-section" id="pkg-honeymoon">
                        <div class="wtj-dest-heading">
                            <i class="ti ti-heart" aria-hidden="true"></i>
                            <h2>Honeymoon Packages</h2>
                        </div>
                        <div class="wtj-tour-grid wtj-tour-grid-2">

                            <!-- ===== TOUR CARD ===== -->
                            <article class="wtj-tour2-card">
                                <div class="wtj-tour2-media">
                                    <img src="media/tour-honeymoon-1.jpg" alt="Bali honeymoon package from Nagpur"
                                        loading="lazy" onerror="this.style.display='none'" />
                                    <span class="wtj-tour2-duration"><i class="ti ti-calendar-time"
                                            aria-hidden="true"></i> 6 Days / 5
                                        Nights</span>
                                </div>
                                <div class="wtj-tour2-body">
                                    <h3 class="wtj-tour2-title">Bali Honeymoon Escape</h3>

                                    <ul class="wtj-tour2-info">
                                        <li><span class="wtj-tour2-info-label">Duration :</span> 5 Nights / 6 Days</li>
                                        <li><span class="wtj-tour2-info-label">Destinations Covered :</span> Ubud,
                                            Seminyak, Kuta</li>
                                        <li><span class="wtj-tour2-info-label">Tour Activities :</span> Private Pool
                                            Villa, Candlelight
                                            Dinner, Sunset at Tanah Lot</li>
                                        <li><span class="wtj-tour2-info-label">Tour Themes :</span> Romance &amp;
                                            Beaches</li>
                                    </ul>

                                    <div class="wtj-tour2-actions">
                                        <!-- Book Your Tour: your WhatsApp link -->
                                        <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20the%20Bali%20Honeymoon%20Escape%20package"
                                            class="wtj-tour2-btn wtj-tour2-btn-book" target="_blank" rel="noopener">Book
                                            Your Tour</a>
                                        <!-- Check Details: image path (upload to media/tour-packages/) -->
                                        <a href="media/tour-packages/bali-honeymoon-escape.jpg"
                                            class="wtj-tour2-btn wtj-tour2-btn-details"
                                            data-tour-image="media/tour-packages/bali-honeymoon-escape.jpg"
                                            data-title="Bali Honeymoon Escape">Check Details</a>
                                    </div>
                                </div>
                            </article>

                            <!-- ===== COMING SOON CARD (delete when you add a second tour) ===== -->
                            <article class="wtj-soon-card">
                                <div class="wtj-soon-icon"><i class="ti ti-plane-departure" aria-hidden="true"></i>
                                </div>
                                <div class="wtj-soon-text">
                                    <h3>More Honeymoon Tours Coming Soon</h3>
                                    <p>New packages are on the way. Ask us for more details or a customised plan.</p>
                                </div>
                                <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20more%20honeymoon%20packages"
                                    class="wtj-soon-btn" target="_blank" rel="noopener">
                                    <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> Enquire Now
                                </a>
                            </article>

                        </div>
                    </section>

                    <!-- ============ ADVENTURE ============ -->
                    <section class="wtj-dest-section" id="pkg-adventure">
                        <div class="wtj-dest-heading">
                            <i class="ti ti-mountain" aria-hidden="true"></i>
                            <h2>Adventure Packages</h2>
                        </div>
                        <div class="wtj-tour-grid wtj-tour-grid-2">
                            <article class="wtj-soon-card wtj-soon-full">
                                <div class="wtj-soon-icon"><i class="ti ti-plane-departure" aria-hidden="true"></i>
                                </div>
                                <div class="wtj-soon-text">
                                    <h3>Adventure Tours Are Coming Soon</h3>
                                    <p>We're putting together the best adventure packages for you. Ask us for the latest
                                        details,
                                        dates and prices, and we'll plan a tour to suit you.</p>
                                </div>
                                <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20adventure%20packages"
                                    class="wtj-soon-btn" target="_blank" rel="noopener">
                                    <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> Enquire Now
                                </a>
                            </article>
                        </div>
                    </section>

                    <!-- ============ SPIRITUAL ============ -->
                    <section class="wtj-dest-section" id="pkg-spiritual">
                        <div class="wtj-dest-heading">
                            <i class="ti ti-sparkles" aria-hidden="true"></i>
                            <h2>Spiritual Packages</h2>
                        </div>
                        <div class="wtj-tour-grid wtj-tour-grid-2">
                            <article class="wtj-soon-card wtj-soon-full">
                                <div class="wtj-soon-icon"><i class="ti ti-plane-departure" aria-hidden="true"></i>
                                </div>
                                <div class="wtj-soon-text">
                                    <h3>Spiritual Tours Are Coming Soon</h3>
                                    <p>We're putting together the best spiritual packages for you. Ask us for the latest
                                        details,
                                        dates and prices, and we'll plan a tour to suit you.</p>
                                </div>
                                <a href="https://wa.me/919028523165?text=Hi%2C%20I%27m%20interested%20in%20spiritual%20packages"
                                    class="wtj-soon-btn" target="_blank" rel="noopener">
                                    <i class="ti ti-brand-whatsapp" aria-hidden="true"></i> Enquire Now
                                </a>
                            </article>
                        </div>
                    </section>

                </div>

            </div>
        </div>
    </section>


    <!-- MOBILE: floating button + bottom sheet (list is copied from the sidebar by JS) -->
    <button type="button" class="wtj-dest-fab" id="wtjDestFab" aria-haspopup="dialog" aria-controls="wtjDestDrawer"
        aria-expanded="false">
        <i class="ti ti-map-pin" aria-hidden="true"></i> Packages
    </button>
    <div class="wtj-dest-overlay" id="wtjDestOverlay"></div>
    <div class="wtj-dest-drawer" id="wtjDestDrawer" role="dialog" aria-modal="true" aria-label="Packages by type">
        <div class="wtj-dest-drawer-head">
            <h2>Packages by Type</h2>
            <button type="button" class="wtj-dest-close" id="wtjDestClose" aria-label="Close list">
                <i class="ti ti-x" aria-hidden="true"></i>
            </button>
        </div>
        <div id="wtjDestDrawerBody"></div>
    </div>

    <!-- Google Drive popup (kept so the shared JS finds it; not used by the image viewer) -->
    <div class="wtj-modal" id="wtjDriveModal" role="dialog" aria-modal="true" aria-labelledby="wtjDriveModalTitle">
        <div class="wtj-modal-backdrop" data-modal-close></div>
        <div class="wtj-modal-box">
            <div class="wtj-modal-head">
                <h2 id="wtjDriveModalTitle">Tour details</h2>
                <button type="button" class="wtj-modal-close" data-modal-close aria-label="Close">
                    <i class="ti ti-x" aria-hidden="true"></i>
                </button>
            </div>
            <div class="wtj-modal-body" id="wtjDriveModalBody"></div>
            <div class="wtj-modal-foot">
                <a href="#" id="wtjDriveModalOpen" target="_blank" rel="noopener">Open in Google Drive</a>
            </div>
        </div>
    </div>


    <!-- ============================================
       FOOTER
  ============================================ -->
    
<?php include 'includes/footer.php'; ?>

    <!-- ===== TOUR IMAGE VIEWER ===== -->
    <div class="wtj-imgbox" id="wtjImgBox" role="dialog" aria-modal="true" aria-label="Tour details" hidden>
        <div class="wtj-imgbox-bar">
            <span class="wtj-imgbox-title" id="wtjImgTitle"></span>
            <div class="wtj-imgbox-actions">
                <a href="#" class="wtj-imgbox-btn wtj-imgbox-download" id="wtjImgDownload" download>
                    <i class="ti ti-download" aria-hidden="true"></i> Download
                </a>
                <button type="button" class="wtj-imgbox-btn wtj-imgbox-close" id="wtjImgClose" aria-label="Close">
                    <i class="ti ti-x" aria-hidden="true"></i>
                </button>
            </div>
        </div>
        <div class="wtj-imgbox-stage">
            <img src="" alt="" id="wtjImgView">
        </div>
    </div>


    <!-- Scripts -->
    <script src="js/international-tours.js"></script>
    <script src="js/header.js"></script>
    <script src="js/script.js"></script>
    <!--   <script src="/js/components.js" defer></script> --> 

</body>

</html>