/* ==========================================================================
   child-form.js — makes the add-child form adapt to the child's age
   Owner: Member 1.
   PHP already draws the whole form and checks everything again on save.
   This script only hides what does not fit the age typed in "تاريخ الميلاد":
   - groups of vaccines that are older than the child (a 3-month-old cannot
     have had the 18-month vaccines)
   - the whole vaccine list for older children (the schedule ends at
     data-max-months)
   Hidden fields are still sent, so nothing already recorded is lost.
   ========================================================================== */
(function () {
  const birth = document.getElementById('child-birth');
  const fieldset = document.getElementById('vaccine-fieldset');
  if (!birth || !fieldset) return;

  const maxMonths = Number(fieldset.dataset.maxMonths);

  // Whole months between the birth date and today
  function ageInMonths(isoDate) {
    const b = new Date(isoDate + 'T00:00:00');
    const n = new Date();
    let months = (n.getFullYear() - b.getFullYear()) * 12 + (n.getMonth() - b.getMonth());
    if (n.getDate() < b.getDate()) months -= 1;
    return Math.max(0, months);
  }

  function update() {
    if (!birth.value) return;
    const months = ageInMonths(birth.value);
    fieldset.hidden = months >= maxMonths;
    fieldset.querySelectorAll('.vaccine-details').forEach(function (group) {
      group.hidden = Number(group.dataset.ageMonths) > months;
    });
  }

  birth.addEventListener('change', update);
  birth.addEventListener('input', update);
  update();
})();
