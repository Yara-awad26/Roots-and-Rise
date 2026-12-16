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
