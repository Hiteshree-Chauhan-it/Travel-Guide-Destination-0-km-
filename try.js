document.addEventListener("DOMContentLoaded", () => {
  const faqButtons = document.querySelectorAll(".faq-question");

  faqButtons.forEach(button => {
    button.addEventListener("click", () => {
      const answer = button.nextElementSibling;
      answer.style.display = answer.style.display === "block" ? "none" : "block";
    });
  });

  const slider = document.getElementById("sliderRange");
  const sliderValue = document.getElementById("sliderValue");

  slider.addEventListener("input", () => {
    sliderValue.textContent = slider.value;
  });
});

function closeBanner() {
  document.getElementById("notification").style.display = "none";
}  