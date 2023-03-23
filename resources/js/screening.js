const syncSubmit = async (form) => {
  await fetch(form.action, {
    method: 'POST',
    body: new URLSearchParams(new FormData(form)).toString(),
    headers: {
       'Content-Type': 'application/x-www-form-urlencoded'
    }
  });
};

const getPropFrom = (obj, prop) => {
  // Remove the first element of the prop array
  const props = prop.split('[');
  props.shift()
  props.forEach((p, k) => {
    props[k] = p.replace(']', '');
  });

  return props.reduce(function(p,prop) { return p[prop] || "" }, obj);
}

export const initScreening = () => {
  const allSelects = document.querySelectorAll('select');

  allSelects.forEach(elem => {
    const tr = elem.closest('tr');

    const v = getPropFrom(field_checks, elem.name);
    if (v) {
      if (v === "accept") {
        tr.classList.add('success');
        elem.value = "accept";
      } else if (v === "not_checked") {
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

  const stateChangeForms = Array.from(document.getElementsByClassName('js_state_change'));
  stateChangeForms.forEach(async (form) => {
    form.addEventListener('submit', async (evt) => {
      evt.preventDefault();

      // First, submit the checkform to the server and wait for response
      const checkForm = document.getElementById("screening-table-form");
      await syncSubmit(checkForm);

      const todoForm = document.getElementById("screening-todo-form");
      await syncSubmit(todoForm);

      form.submit();
    });
  });
};
