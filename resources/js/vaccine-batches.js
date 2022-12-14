export const initVaccineBatchesOverview = () => {
  const checkAllCheckbox = document.getElementById('check-all');
  checkAllCheckbox.addEventListener("change", function(){
    const checkboxes = document.getElementsByClassName('hpk-code-checked');
    for(var i=0, n=checkboxes.length;i<n;i++) {
      checkboxes[i].checked = checkAllCheckbox.checked;
    }
  });
};
