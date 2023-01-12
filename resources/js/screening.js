export const initScreening = () => {
  const allSelects = document.querySelectorAll('select');

  allSelects.forEach(elem => {
    const tr = elem.closest('tr');

    if (field_checks[elem.name]) {
      if (field_checks[elem.name] === "accept") {
        tr.classList.add('success');
        elem.value = "accept";
      } else if (field_checks[elem.name] === "not_checked") {
        tr.classList.add('warn');
        elem.value = "not_checked";
      }
    }

    elem.addEventListener('change', () => {
      tr.classList.remove('success');
      tr.classList.remove('warn');

      if (elem.value === "accept") {
        tr.classList.add('success');
      }
      if (elem.value === "not_checked") {
        tr.classList.add('warn');
      }
    });
  });
};




