/* ==========================================================================
   main.js — behaviour shared by every page
   Owner: Member 1 only.
   Loaded with "defer" by includes/footer.php, so the page is already
   built when this runs. Page-specific scripts load after it.
   ========================================================================== */

/* ---------- 1. Navbar: open / close the mobile menu ---------- */
function initNavbar() {
  const toggle = document.querySelector('.navbar__toggle');
  const menu = document.getElementById('navbar-menu');
  if (!toggle || !menu) return;

  // One function that opens or closes the menu and keeps aria-expanded in sync
  function setMenuOpen(isOpen) {
    toggle.setAttribute('aria-expanded', String(isOpen));
    menu.classList.toggle('is-open', isOpen);
  }

  // Button click: flip the current state
  toggle.addEventListener('click', function () {
    const isOpen = toggle.getAttribute('aria-expanded') === 'true';
    setMenuOpen(!isOpen);
  });

  // Escape closes the menu and gives focus back to the button
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && menu.classList.contains('is-open')) {
      setMenuOpen(false);
      toggle.focus();
    }
  });

  // Clicking a link inside the menu, or anywhere outside the navbar, closes it
  document.addEventListener('click', function (event) {
    const clickedInsideNavbar = event.target.closest('.navbar');
    const clickedMenuLink = event.target.closest('#navbar-menu a');
    if (!clickedInsideNavbar || clickedMenuLink) {
      setMenuOpen(false);
    }
  });

  // Reset when the screen grows to desktop width (the menu is always visible there)
  const desktopQuery = window.matchMedia('(min-width: 992px)');
  desktopQuery.addEventListener('change', function (event) {
    if (event.matches) setMenuOpen(false);
  });
}

/* ---------- 2. Print buttons ----------
   Any element with the attribute data-print opens the print dialog.
   Used by the medical report page:  <button type="button" data-print>طباعة</button> */
function initPrintButtons() {
  const buttons = document.querySelectorAll('[data-print]');
  buttons.forEach(function (button) {
    button.addEventListener('click', function () {
      window.print();
    });
  });
}

/* ---------- 3. Confirm before a delete ----------
   A form with data-confirm="..." asks first, and is only sent if the user agrees.
   Example:  <form data-confirm="هل تريدين الحذف؟"> */
function initConfirm() {
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (!window.confirm(form.dataset.confirm)) {
        event.preventDefault();
      }
    });
  });
}

/* ---------- 4. Send a form when a select changes ----------
   A <select data-autosubmit> sends its form as soon as the choice changes.
   Without JS the form shows an update button instead (inside <noscript>). */
function initAutosubmit() {
  document.querySelectorAll('select[data-autosubmit]').forEach(function (select) {
    select.addEventListener('change', function () {
      select.form.requestSubmit();
    });
  });
}

initNavbar();
initPrintButtons();
initConfirm();
initAutosubmit();
