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
