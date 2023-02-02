export const initVaccineBatchesOverview = () => {
  const checkAllCheckbox = document.getElementById('check-all');
  const checkboxes = Array.from(document.getElementsByClassName('hpk-code-checked'));
  checkAllCheckbox.addEventListener("change", function(){
    checkboxes.forEach((checkbox) => {
      checkbox.checked = checkAllCheckbox.checked;
      // Trigger change event
      checkbox.dispatchEvent(new Event("change"));
    });
  });

  const synchronizeButton = document.getElementById('synchronize');
  checkboxes.forEach((checkbox) => {
    checkbox.addEventListener('change', () => {
      const checkedCount = [...checkboxes].filter((cb) => cb.checked);
      synchronizeButton.disabled = checkedCount.length < 1;
    });
  });
};
