/* ==========================================================================
   vaccine-tracker.js — small helper for the vaccination list   Owner: Member 3
   PHP draws the list and saves it. This script only shows the date field of
   a vaccine while its checkbox is ticked (without JS every date field stays
   visible, so the page still works).
   ========================================================================== */
(function () {
  document.querySelectorAll('#vaccine-form .vaccine').forEach(function (row) {
    const check = row.querySelector('.vaccine__check');
    const box = row.querySelector('[data-date-box]');
    if (!check || !box) return;
    const hasError = box.querySelector('.form-error') !== null;

    function update() {
      box.hidden = !check.checked && !hasError;
    }
    check.addEventListener('change', update);
    update();
  });
})();
