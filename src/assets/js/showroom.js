import "../scss/showroom.scss";
import "./resources/_global.js";

import "./resources/_artForm02.js";

import artSlider from "./resources/_artSlider.js";
import { moduloLluvia01 } from "./resources/_moduloLluvia01.js";

document.addEventListener("DOMContentLoaded", () => {
    artSlider();
    moduloLluvia01();
});
