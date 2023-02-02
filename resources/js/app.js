import {initVaccineBatchesOverview} from "./vaccine-batches";
import {initScreening} from "./screening";
import {initGeneralNotifications} from "./general-notifications";
import {
  initAgbSelect,
  initDataTriggers,
  initHistorableButtons,
  initLoadHpkCodes,
  initPrintButton,
  initToggleAll
} from "./viep";

document.addEventListener("DOMContentLoaded", () => {
  if (document.getElementById("vaccine-batches-overview")) {
    initVaccineBatchesOverview();
  }

  if (document.getElementById("screening-table")) {
    initScreening();
  }

  initGeneralNotifications();
  initHistorableButtons();
  initPrintButton();
  initAgbSelect();
  initToggleAll();
  initLoadHpkCodes();
  initDataTriggers();
});
