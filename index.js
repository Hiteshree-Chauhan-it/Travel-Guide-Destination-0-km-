document.addEventListener("DOMContentLoaded", () => {
  const hamburger = document.getElementById("hamburger");
  const navMenu = document.getElementById("nav-menu");

  // Toggle menu when hamburger is clicked
  hamburger.addEventListener("click", (e) => {
    e.stopPropagation();
    navMenu.classList.toggle("show");
  });

  // Close menu on outside click
  document.addEventListener("click", (e) => {
    if (
      window.innerWidth < 697 &&
      !navMenu.contains(e.target) &&
      !hamburger.contains(e.target)
    ) {
      navMenu.classList.remove("show");
    }
  });

  // Reset menu on resize
  window.addEventListener("resize", () => {
    if (window.innerWidth >= 697) {
      navMenu.classList.remove("show");
    }
  });

  // ✅ Show Adventures Button (Session Based)
  const adventureBtn = document.getElementById("adventureBtn");

  if (adventureBtn) {
    adventureBtn.addEventListener("click", () => {
      fetch("session_check.php")
        .then(res => res.text())
        .then(data => {
          if (data.trim() === "LOGGED_IN") {
            window.location.href = "main.php";  // ✅ user logged in
          } else {
            window.location.href = "login.html"; // ✅ user NOT logged in
          }
        })
        .catch(err => console.error("Error:", err));
    });
  }
});
