import {initVaccineBatchesOverview} from "./vaccine-batches";

document.addEventListener("DOMContentLoaded", () => {
  if (document.getElementById("vaccine-batches-overview")) {
    initVaccineBatchesOverview();
  }
});
