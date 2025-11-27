const hamburger = document.querySelector("#hamburger");
const menu = document.querySelector("#menu");
const menuText = document.querySelector("button span");
const dropdown = document.querySelector("#dropdown");

hamburger.addEventListener("click", () => {
  const isActive = hamburger.classList.toggle("active");
  hamburger.setAttribute("aria-expanded", isActive);

  menuText.textContent = isActive ? "Sluiten" : "Menu";

  dropdown.classList.toggle("invisible", !isActive);
  dropdown.classList.toggle("opacity-0", !isActive);
  dropdown.classList.toggle("-translate-y-3", !isActive);
  dropdown.style.maxHeight = isActive ? "100vh" : "0";


  const [bar1, bar2, bar3] = menu.children;

  bar1.classList.toggle("rotate-45", isActive);
  bar1.classList.toggle("translate-y-2", isActive);

  bar2.classList.toggle("opacity-0", isActive);

  bar3.classList.toggle("-rotate-45", isActive);
  bar3.classList.toggle("-translate-y-2", isActive);
});