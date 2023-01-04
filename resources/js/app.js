import {initVaccineBatchesOverview} from "./vaccine-batches";
import {initScreening} from "./screening";

document.addEventListener("DOMContentLoaded", () => {
  if (document.getElementById("vaccine-batches-overview")) {
    initVaccineBatchesOverview();
  }

  if (document.getElementById("screening-table")) {
    initScreening();
  }
});
