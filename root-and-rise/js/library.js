/* ==========================================================================
   library.js — closes the filter dropdown   Owner: Member 2
   The dropdown is a native <details> element, so it opens and closes without
   JS. This script only adds Escape and "click outside" to close it.
   The filtering itself is done by PHP (pages/library.php) from the address bar.
   ========================================================================== */
(function () {
  const menu = document.querySelector('.filter-menu');
  if (!menu) return;

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && menu.open) {
      menu.open = false;
      menu.querySelector('summary').focus();
    }
  });
  document.addEventListener('click', function (event) {
    if (menu.open && !event.target.closest('.filter-menu')) menu.open = false;
  });
})();
