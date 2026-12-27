<!DOCTYPE html>
<html lang="en">

<head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Gallery | World Travel Junctions</title>
        <meta name="description" content="Photos of our happy travellers on tours with World Travel Junctions, Nagpur.">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Inter:wght@400;500&display=swap"
                rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
        <!-- Same stylesheet links as index.php -->

        <link rel="stylesheet" href="css/header.css">
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/gallery.css">

        <!-- Stylesheets -->


</head>

<body>

        <!-- ===== HEADER: paste the same header code/include used in index.php ===== -->
               <?php include 'includes/header.php'; ?>
        <!-- ===== BANNER ===== -->
        <!-- <section class="gal-hero">
        <h1>Our Happy Travellers</h1>
        <p>Real moments from real trips with World Travel Junctions.</p>
    </section> -->
        <section class="gal-hero" id="gallery-top">
                <p class="gal-tag">Happy Travellers</p>
                <h1>Our Travellers, Their Memories</h1>
                <p>Real moments from real trips. Smiles, sunsets and group selfies from the people who travelled with
                        World
                        Travel Junctions.</p>
                <div class="gal-stats">
                        <div><strong>1000+</strong><span>Happy Customers</span></div>
                        <div><strong>500+</strong><span>Trips Completed</span></div>
                        <div><strong>12+</strong><span>Years Experience</span></div>
                </div>
        </section>

        <!-- ===== GALLERY ===== -->
        <!-- ===== GALLERY ===== -->
        <section class="gal-section">
                <div class="gal-grid" id="galGrid"></div>

                <div class="gal-more">
                        <p class="gal-count" id="galCount"></p>
                        <button type="button" class="gal-more-btn" id="galMore">Load More Photos</button>
                </div>
        </section>
        

        <!-- ===== LIGHTBOX ===== -->
        <div class="gal-lightbox" id="galLightbox" hidden>
                <button type="button" class="gal-lb-close" aria-label="Close">&times;</button>
                <button type="button" class="gal-lb-nav gal-lb-prev" aria-label="Previous">&#10094;</button>
                <figure>
                        <img src="" alt="" id="galLbImg">
                        <figcaption id="galLbCap"></figcaption>
                </figure>
                <button type="button" class="gal-lb-nav gal-lb-next" aria-label="Next">&#10095;</button>
        </div>

        <!-- ===== FOOTER: paste the same footer code/include used in index.php ===== -->


        <!-- ===== Lightbox script ===== -->
        <script>
                //         (function () {
                //                 var links = Array.prototype.slice.call(document.querySelectorAll('.gal-grid a'));
                //                 var lb = document.getElementById('galLightbox');
                //                 var img = document.getElementById('galLbImg');
                //                 var cap = document.getElementById('galLbCap');
                //                 var cur = 0;

                //                 function show(i) {
                //                         cur = (i + links.length) % links.length;
                //                         img.src = links[cur].getAttribute('href');
                //                         img.alt = links[cur].getAttribute('data-caption') || '';
                //                         cap.textContent = (links[cur].getAttribute('data-caption') || '') + '  (' + (cur + 1) + '/' + links.length + ')';
                //                 }
                //                 function open(i) {
                //                         lb.hidden = false;
                //                         document.body.style.overflow = 'hidden';
                //                         show(i);
                //                 }
                //                 function close() {
                //                         lb.hidden = true;
                //                         img.src = '';
                //                         document.body.style.overflow = '';
                //                 }

                //                 links.forEach(function (a, i) {
                //                         a.addEventListener('click', function (e) {
                //                                 e.preventDefault();
                //                                 open(i);
                //                         });
                //                 });

                //                 lb.querySelector('.gal-lb-close').addEventListener('click', close);
                //                 lb.querySelector('.gal-lb-prev').addEventListener('click', function () { show(cur - 1); });
                //                 lb.querySelector('.gal-lb-next').addEventListener('click', function () { show(cur + 1); });
                //                 lb.addEventListener('click', function (e) { if (e.target === lb) close(); });

                //                 document.addEventListener('keydown', function (e) {
                //                         if (lb.hidden) return;
                //                         if (e.key === 'Escape') close();
                //                         if (e.key === 'ArrowLeft') show(cur - 1);
                //                         if (e.key === 'ArrowRight') show(cur + 1);
                //                 });

                //                 /* swipe on phones */
                //                 var x0 = 0;
                //                 lb.addEventListener('touchstart', function (e) { x0 = e.changedTouches[0].clientX; }, { passive: true });
                //                 lb.addEventListener('touchend', function (e) {
                //                         var dx = e.changedTouches[0].clientX - x0;
                //                         if (Math.abs(dx) > 50) show(dx < 0 ? cur + 1 : cur - 1);
                //                 }, { passive: true });
                //         })();
        </script>

        <!-- ===== Gallery script (random order + load more + lightbox) ===== -->
        <script>
                (function () {
                        /* ---------- Settings: change these if needed ---------- */
                        var TOTAL = 116;                       // how many photos you have (tour (1) to tour (116))
                        var BATCH = 12;                        // photos shown first and on each click
                        var PREFIX = 'media/gallery/tour (';
                        var SUFFIX = ').jpeg';

                        var grid = document.getElementById('galGrid');
                        var btn = document.getElementById('galMore');
                        var count = document.getElementById('galCount');
                        var lb = document.getElementById('galLightbox');
                        var lbImg = document.getElementById('galLbImg');
                        var lbCap = document.getElementById('galLbCap');

                        var order = [];     // shuffled photo numbers
                        var next = 0;      // how many have been requested so far
                        var placed = [];    // photos successfully shown, in order
                        var cols = [];
                        var colCount = 0;
                        var cur = 0;

                        /* random order every time the page loads */
                        for (var n = 1; n <= TOTAL; n++) order.push(n);
                        for (var i = order.length - 1; i > 0; i--) {
                                var j = Math.floor(Math.random() * (i + 1));
                                var t = order[i]; order[i] = order[j]; order[j] = t;
                        }

                        function src(num) { return encodeURI(PREFIX + num + SUFFIX); }

                        function getCols() {
                                var w = window.innerWidth;
                                return w <= 360 ? 1 : (w <= 900 ? 2 : 3);
                        }

                        function buildCols() {
                                grid.innerHTML = '';
                                cols = [];
                                colCount = getCols();
                                for (var c = 0; c < colCount; c++) {
                                        var d = document.createElement('div');
                                        d.className = 'gal-col';
                                        grid.appendChild(d);
                                        cols.push(d);
                                }
                        }

                        /* new photos go into the shortest column, so columns stay balanced */
                        function shortest() {
                                var m = cols[0];
                                for (var k = 1; k < cols.length; k++) {
                                        if (cols[k].offsetHeight < m.offsetHeight) m = cols[k];
                                }
                                return m;
                        }

                        /* load one photo, resolve with a ready <a><img></a> (or null if the file is missing) */
                        function loadItem(path) {
                                return new Promise(function (resolve) {
                                        var a = document.createElement('a');
                                        a.href = path;
                                        a.setAttribute('data-src', path);
                                        var im = new Image();
                                        im.alt = 'Happy travellers on a World Travel Junctions tour';
                                        im.onload = function () { resolve(a); };
                                        im.onerror = function () { resolve(null); };
                                        im.src = path;
                                        a.appendChild(im);
                                });
                        }

                        function updateUI() {
                                var shown = Math.min(next, TOTAL);
                                count.textContent = 'Showing ' + shown + ' of ' + TOTAL + ' photos';
                                btn.disabled = false;
                                btn.hidden = next >= TOTAL;
                        }

                        function loadMore() {
                                btn.disabled = true;
                                btn.textContent = 'Loading...';
                                var paths = order.slice(next, next + BATCH).map(src);
                                next += BATCH;

                                Promise.all(paths.map(loadItem)).then(function (items) {
                                        items.forEach(function (a, idx) {
                                                if (!a) return;
                                                placed.push(paths[idx]);
                                                shortest().appendChild(a);
                                        });
                                        btn.textContent = 'Load More Photos';
                                        updateUI();
                                });
                        }

                        btn.addEventListener('click', loadMore);

                        /* rebuild columns if the screen size changes (rotate phone, resize window) */
                        var timer;
                        window.addEventListener('resize', function () {
                                clearTimeout(timer);
                                timer = setTimeout(function () {
                                        if (getCols() === colCount) return;
                                        buildCols();
                                        Promise.all(placed.map(loadItem)).then(function (items) {
                                                items.forEach(function (a) { if (a) shortest().appendChild(a); });
                                        });
                                }, 250);
                        });

                        /* ---------- Lightbox ---------- */
                        function show(i) {
                                cur = (i + placed.length) % placed.length;
                                lbImg.src = placed[cur];
                                lbImg.alt = 'Happy travellers photo ' + (cur + 1);
                                lbCap.textContent = (cur + 1) + ' / ' + placed.length;
                        }
                        function openLb(i) {
                                lb.hidden = false;
                                document.body.style.overflow = 'hidden';
                                show(i);
                        }
                        function closeLb() {
                                lb.hidden = true;
                                lbImg.src = '';
                                document.body.style.overflow = '';
                        }

                        grid.addEventListener('click', function (e) {
                                var a = e.target.closest('a');
                                if (!a) return;
                                e.preventDefault();
                                openLb(placed.indexOf(a.getAttribute('data-src')));
                        });

                        lb.querySelector('.gal-lb-close').addEventListener('click', closeLb);
                        lb.querySelector('.gal-lb-prev').addEventListener('click', function () { show(cur - 1); });
                        lb.querySelector('.gal-lb-next').addEventListener('click', function () { show(cur + 1); });
                        lb.addEventListener('click', function (e) { if (e.target === lb) closeLb(); });

                        document.addEventListener('keydown', function (e) {
                                if (lb.hidden) return;
                                if (e.key === 'Escape') closeLb();
                                if (e.key === 'ArrowLeft') show(cur - 1);
                                if (e.key === 'ArrowRight') show(cur + 1);
                        });

                        /* swipe on phones */
                        var x0 = 0;
                        lb.addEventListener('touchstart', function (e) { x0 = e.changedTouches[0].clientX; }, { passive: true });
                        lb.addEventListener('touchend', function (e) {
                                var dx = e.changedTouches[0].clientX - x0;
                                if (Math.abs(dx) > 50) show(dx < 0 ? cur + 1 : cur - 1);
                        }, { passive: true });

                        /* start */
                        buildCols();
                        loadMore();
                })();
        </script>

        
        <?php include 'includes/footer.php'; ?>
        <!-- Scripts -->
        <script src="js/header.js"></script>
        <script src="js/script.js"></script>
        <!--   <script src="/js/components.js" defer></script> --> 
        <script src="js/services.js"></script>
</body>

</html>