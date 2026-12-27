/* ============================================
   WORLD TRAVEL JUNCTIONS — INTERNATIONAL TOURS PAGE
   File: js/international-tours.js
   - Mobile destination drawer (floating button)
   - Highlights the destination currently in view
============================================ */
(function () {
  'use strict';

  var sidebarList = document.querySelector('.wtj-dest-sidebar .wtj-dest-list');
  var fab = document.getElementById('wtjDestFab');
  var drawer = document.getElementById('wtjDestDrawer');
  var overlay = document.getElementById('wtjDestOverlay');
  var drawerBody = document.getElementById('wtjDestDrawerBody');
  var closeBtn = document.getElementById('wtjDestClose');

  if (!sidebarList) return;

  /* Reuse the sidebar list inside the mobile drawer (one list to maintain) */
  if (drawerBody) drawerBody.appendChild(sidebarList.cloneNode(true));

  var links = document.querySelectorAll('.wtj-dest-list a[href^="#dest-"]');

  function setActive(id) {
    links.forEach(function (a) {
      var on = a.getAttribute('href') === '#' + id;
      a.classList.toggle('wtj-active', on);
      if (on) { a.setAttribute('aria-current', 'true'); }
      else { a.removeAttribute('aria-current'); }
    });
  }

  /* ── Drawer open / close ── */
  function openDrawer() {
    if (!drawer) return;
    drawer.classList.add('wtj-open');
    overlay.classList.add('wtj-open');
    fab.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
    if (closeBtn) closeBtn.focus();
  }
  function closeDrawer(returnFocus) {
    if (!drawer) return;
    drawer.classList.remove('wtj-open');
    overlay.classList.remove('wtj-open');
    fab.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
    if (returnFocus) fab.focus();
  }

  if (fab) fab.addEventListener('click', openDrawer);
  if (closeBtn) closeBtn.addEventListener('click', function () { closeDrawer(true); });
  if (overlay) overlay.addEventListener('click', function () { closeDrawer(true); });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && drawer && drawer.classList.contains('wtj-open')) closeDrawer(true);
  });

  /* Clicking a destination: highlight it, close the drawer, browser scrolls to the section */
  links.forEach(function (a) {
    a.addEventListener('click', function () {
      setActive(a.getAttribute('href').slice(1));
      closeDrawer(false);
    });
  });

  /* ── Highlight the destination in view while scrolling ── */
  var sections = document.querySelectorAll('.wtj-dest-section');
  if ('IntersectionObserver' in window && sections.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) setActive(entry.target.id);
      });
    }, { rootMargin: '-20% 0px -65% 0px' });
    sections.forEach(function (s) { io.observe(s); });
  }

  /* Initial state: hash in URL, otherwise first destination */
  var initial = window.location.hash.replace('#', '');
  setActive(document.getElementById(initial) ? initial : (sections[0] && sections[0].id));
})();

/* Check Details modal (Google Drive image / PDF) */
(function () {
  'use strict';

  var modal = document.getElementById('wtjDriveModal');
  if (!modal) return;
  var body = document.getElementById('wtjDriveModalBody');
  var title = document.getElementById('wtjDriveModalTitle');
  var openLink = document.getElementById('wtjDriveModalOpen');
  var lastTrigger = null;

  function driveId(url) {
    var m = (url || '').match(/\/d\/([\w-]+)/) || (url || '').match(/[?&]id=([\w-]+)/);
    return m ? m[1] : null;
  }
  function status(msg) {
    body.innerHTML = '';
    var d = document.createElement('div');
    d.className = 'wtj-modal-status';
    d.textContent = msg;
    body.appendChild(d);
  }

  function open(trigger, id) {
    lastTrigger = trigger;
    title.textContent = trigger.getAttribute('data-title') || 'Tour details';
    openLink.href = 'https://drive.google.com/file/d/' + id + '/view';
    status('Loading details…');
    modal.classList.add('wtj-open');
    document.body.style.overflow = 'hidden';
    modal.querySelector('.wtj-modal-close').focus();

    if (trigger.getAttribute('data-type') === 'pdf') {
      var f = document.createElement('iframe');
      f.src = 'https://drive.google.com/file/d/' + id + '/preview';
      f.title = title.textContent;
      f.onload = function () { var s = body.querySelector('.wtj-modal-status'); if (s) s.remove(); };
      body.appendChild(f);
      return;
    }

    var img = new Image();
    img.alt = title.textContent + ' details';
    img.onload = function () { body.innerHTML = ''; body.appendChild(img); };
    img.onerror = function () {
      img.onerror = function () {
        status('Could not load the image. Check that the file is shared as "Anyone with the link", or open it in Google Drive.');
      };
      img.src = 'https://drive.google.com/uc?export=view&id=' + id; /* fallback */
    };
    img.src = 'https://lh3.googleusercontent.com/d/' + id + '=w1600';
  }

  function close() {
    modal.classList.remove('wtj-open');
    body.innerHTML = '';
    document.body.style.overflow = '';
    if (lastTrigger) lastTrigger.focus();
  }

  document.addEventListener('click', function (e) {
    console.log('1111');
    var t = e.target.closest('a[data-drive-modal]');
    if (t) {
      var id = driveId(t.getAttribute('href'));
      if (id) { e.preventDefault(); open(t, id); }   /* no valid ID: link opens normally */
      return;
    }
    if (e.target.closest('[data-modal-close]')) close();
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && modal.classList.contains('wtj-open')) close();
  });
})();

/* ===== Tour image viewer (Check Details) ===== */
(function () {
  var box = document.getElementById('wtjImgBox');
  var img = document.getElementById('wtjImgView');
  var title = document.getElementById('wtjImgTitle');
  var dl = document.getElementById('wtjImgDownload');
  var close = document.getElementById('wtjImgClose');
  if (!box) return;

  function openBox(src, name) {
    img.src = src;
    img.alt = name || 'Tour details';
    title.textContent = name || '';
    dl.href = src;
    dl.setAttribute('download', src.split('/').pop());  // saves with the file's own name
    box.hidden = false;
    document.body.style.overflow = 'hidden';
    close.focus();
  }

  function closeBox() {
    box.hidden = true;
    img.src = '';
    document.body.style.overflow = '';
  }

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-tour-image]');
    if (btn) {
      e.preventDefault();
      openBox(
        btn.getAttribute('data-tour-image'),
        btn.getAttribute('data-title')
      );
    }
  });

  close.addEventListener('click', closeBox);

  box.addEventListener('click', function (e) {
    if (e.target === box || e.target.classList.contains('wtj-imgbox-stage')) closeBox();
  });

  document.addEventListener('keydown', function (e) {
    if (!box.hidden && e.key === 'Escape') closeBox();
  });
})();