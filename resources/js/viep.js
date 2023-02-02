export const initPrintButton = () => {
  const printButton = document.querySelector("#executePrint");

  if (printButton) {
    printButton.addEventListener("click", function () {
      window.print();
    });
  }
};

export const initHistorableButtons = () => {
  const historableButtons = Array.from(document.getElementsByClassName('historable-button'));

  historableButtons.forEach(historableButton => {
    historableButton.addEventListener('click', e => {
      const clickedButton = e.target;
      if(clickedButton.dataset.fieldsetId){
        const fieldset = document.getElementById(clickedButton.dataset.fieldsetId);

        if(fieldset && fieldset.classList.contains('hidden')){
          // Show the historable fieldset container to be filled
          fieldset.classList.remove('hidden');
          // Dont submit form, give user the chance to fill in the history fields, and submit again
          e.preventDefault();
        }
      }
    });
  });
};

export const initAgbSelect = () => {
  let root = Array.from(document.getElementsByClassName('js_agbcode_select'));

  root.forEach(element => {
    element.addEventListener('change', e => {
      let target = document.getElementById('agbcode');
      target.value = e.target.value;
    });
  });
};

export const initToggleAll = () => {
  const toggleButton = document.querySelector("#toggle_all");

  if (toggleButton) {
    toggleButton.addEventListener("click", function () {
      var inputs = document.querySelectorAll("tbody input[type='checkbox']")
      for (var i = 0; i < inputs.length; i++) {
        inputs[i].checked = toggleButton.checked;
      }
    });
  }
};


export const initLoadHpkCodes = () => {
  let list = document.getElementsByClassName('js_hpkcodes');
  if (list.length === 0) {
    return;
  }

  fetch('/hpkcodes')
    .then(response => {
      if (response.ok) {
        return response.json();
      } else {
        throw new Error('Kan de hpkcodes niet ophalen', response.status);
      }
    })
    .then(codes => {
      let html = '';
      codes.hpk_codes.forEach(code => {
        html += `<option value="${code.lot_number}-${code.hpk_code}">${code.lot_number} ( ${code.product_name} ${code.entry_date}..${code.expiration_date} )</option>`;
      });

      list.forEach(element => {
        element.innerHTML = html;
      });
    });
}

export const initDataTriggers = () => {
  let triggers = document.querySelectorAll('[data-optional-trigger]');
  let root = document.querySelector('form');

  triggers.forEach(trigger => {
      trigger.addEventListener('input', e => {
          if (trigger.checked) {
              let value = trigger.value;
              let options = document.querySelectorAll('[data-optional]');
              options.forEach(optional => {
                  if (optional.dataset.optional === value || optional.dataset.optional === "*") {
                      if (optional.tagName === 'TEMPLATE') {
                          let clone = null;
                          if ( ! optional.content) { //IE11
                              clone = document.createElement('div');
                              clone.innerHTML = optional.innerHTML;
                          } else {
                              clone = optional.content.cloneNode(true);
                          }
                          let el = clone.firstElementChild;
                          el.dataset.optional = value;
                          root.appendChild(el);
                      } else {
                          // nothing to do, element is already in the dom
                      }
                  } else if (optional.tagName !== 'TEMPLATE') {
                      optional.remove();
                  }
              });
          }
      });
  });
};
