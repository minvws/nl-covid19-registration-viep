var accepted = 0;
var rejected = 0;

const updateAccRej = () => {
  const el = document.getElementById('acc_rej');
  if (el) {
    el.innerHTML = accepted + "/" + rejected;
  }
}

export const initScreening = () => {
  const allRadios = document.querySelectorAll('input[type="radio"]');

  allRadios.forEach(radio => {
    const tr = radio.closest('tr');

    if (response_data.hasOwnProperty(radio.name)) {
      if (response_data[radio.name] === "accept" && radio.id.endsWith('_accept')) {
        tr.classList.add('success');
        radio.checked = true;
        accepted++;
      }

      if (response_data[radio.name] === "reject" && radio.id.endsWith('_reject')) {
        tr.classList.add('danger');
        radio.checked = true;
        rejected++;
      }
    }

    radio.addEventListener('change', () => {
      if (radio.id.endsWith("_accept")) {
        if (tr.classList.contains('danger')) {
          tr.classList.remove('danger');
          rejected--;
        }
        tr.classList.add('success');
        accepted++;
      } else {
        if (tr.classList.contains('success')) {
          tr.classList.remove('success');
          accepted--;
        }

        tr.classList.add('danger');
        rejected++;
      }

      updateAccRej();
    });

    updateAccRej();
  });
};




