const startBtn = document.getElementById("startBtn");
const container = document.getElementById("container");

startBtn.addEventListener("click", () => {
  container.style.transform = "translateY(-100vh)";

  // enable vertical scroll after slide animation
  setTimeout(() => {
    document.body.style.overflowY = "auto";
    document.documentElement.style.overflowY = "auto";
  }, 1000); // match transition time
});
