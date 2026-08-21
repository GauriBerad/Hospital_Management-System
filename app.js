<<<<<<< HEAD
// Select all menu triggers
const moves = document.querySelectorAll(".panel .move1");

// Select all hidden menus
const allHiddenMenus = document.querySelectorAll("[class^='hidemove']");

moves.forEach(move => {
  const targetNum = move.getAttribute("data-target"); // e.g. "1", "2", "3"...
  if (!targetNum) return; // skip items like Blogs that don’t have dropdowns

  const hideMenu = document.querySelector(`.hidemove${targetNum}`);

  // Open menu
  move.addEventListener("click", (e) => {
    e.stopPropagation(); // stop click from bubbling up
    // First close all menus
    allHiddenMenus.forEach(menu => menu.style.display = "none");
    // Then open the one we clicked
    hideMenu.style.display = "block";
  });

  // Close with X button
  const closeBtn = hideMenu.querySelector(".close");
  closeBtn.addEventListener("click", (e) => {
    e.stopPropagation();
    hideMenu.style.display = "none";
  });
});

// Close when clicking outside
document.addEventListener("click", (e) => {
  // if the click is not inside any menu or trigger, close all
  if (!e.target.closest(".hidemove1, .hidemove2, .hidemove3, .hidemove4, .move1")) {
    allHiddenMenus.forEach(menu => menu.style.display = "none");
  }
});

// Show success message if redirected after appointment booking
const urlParams = new URLSearchParams(window.location.search);
if (urlParams.get("success") === "1") {
  alert("✅ Appointment booked successfully!");
}
  // Function to check URL params
  function getParameterByName(name) {
    const url = window.location.href;
    name = name.replace(/[\[\]]/g, "\\$&");
    const regex = new RegExp("[?&]" + name + "(=([^&#]*)|&|#|$)"),
      results = regex.exec(url);
    if (!results) return null;
    if (!results[2]) return '';
    return decodeURIComponent(results[2].replace(/\+/g, " "));
  }
 window.onload = function () {
    const params = new URLSearchParams(window.location.search);
    if (params.get("success") === "1") {
      alert("✅ Appointment booked successfully!");
      // Clean URL (remove ?success=1 after showing alert)
      window.history.replaceState({}, document.title, window.location.pathname);
    }
  };
  
=======
// Select all menu triggers
const moves = document.querySelectorAll(".panel .move1");

// Select all hidden menus
const allHiddenMenus = document.querySelectorAll("[class^='hidemove']");

moves.forEach(move => {
  const targetNum = move.getAttribute("data-target"); // e.g. "1", "2", "3"...
  if (!targetNum) return; // skip items like Blogs that don’t have dropdowns

  const hideMenu = document.querySelector(`.hidemove${targetNum}`);

  // Open menu
  move.addEventListener("click", (e) => {
    e.stopPropagation(); // stop click from bubbling up
    // First close all menus
    allHiddenMenus.forEach(menu => menu.style.display = "none");
    // Then open the one we clicked
    hideMenu.style.display = "block";
  });

  // Close with X button
  const closeBtn = hideMenu.querySelector(".close");
  closeBtn.addEventListener("click", (e) => {
    e.stopPropagation();
    hideMenu.style.display = "none";
  });
});

// Close when clicking outside
document.addEventListener("click", (e) => {
  // if the click is not inside any menu or trigger, close all
  if (!e.target.closest(".hidemove1, .hidemove2, .hidemove3, .hidemove4, .move1")) {
    allHiddenMenus.forEach(menu => menu.style.display = "none");
  }
});

// Show success message if redirected after appointment booking
const urlParams = new URLSearchParams(window.location.search);
if (urlParams.get("success") === "1") {
  alert("✅ Appointment booked successfully!");
}
  // Function to check URL params
  function getParameterByName(name) {
    const url = window.location.href;
    name = name.replace(/[\[\]]/g, "\\$&");
    const regex = new RegExp("[?&]" + name + "(=([^&#]*)|&|#|$)"),
      results = regex.exec(url);
    if (!results) return null;
    if (!results[2]) return '';
    return decodeURIComponent(results[2].replace(/\+/g, " "));
  }
 window.onload = function () {
    const params = new URLSearchParams(window.location.search);
    if (params.get("success") === "1") {
      alert("✅ Appointment booked successfully!");
      // Clean URL (remove ?success=1 after showing alert)
      window.history.replaceState({}, document.title, window.location.pathname);
    }
  };
  
>>>>>>> 31f65aba9326af5182e534bb705216aafc93de0a
