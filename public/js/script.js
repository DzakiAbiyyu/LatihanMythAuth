// document.addEventListener("DOMContentLoaded", function () {
// const hamburger = document.querySelector(".hamburger");
// const navMenu = document.querySelector(".nav-links");
// hamburger.addEventListener("click", function (e) {
// e.preventDefault();
// navMenu.classList.toggle("show");
// e.stopPropagation();
// });
//
// document.addEventListener("click", function (e) {
// if (!navMenu.contains(e.target) && !hamburger.contains(e.target)) {
// navMenu.classList.remove("show");
// }
// });
// });

document.addEventListener("DOMContentLoaded", function () {
  const toggles = document.querySelectorAll(".password-toggle");

  toggles.forEach((toggle) => {
    toggle.addEventListener("click", function () {
      // ambil input password yang ada di dalam parent .form-group
      const input = this.previousElementSibling;

      if (input && input.type === "password") {
        input.type = "text";
        this.innerHTML = '<i class="fas fa-eye-slash"></i>'; // ubah icon
      } else if (input) {
        input.type = "password";
        this.innerHTML = '<i class="fas fa-eye"></i>';
      }
    });
  });
  // function togglePassword(inputId) {
  // const input = document.getElementById(inputId);
  // const icon = input.nextElementSibling.querySelector("i");
  //
  // if (input.type === "password") {
  // input.type = "text";
  // icon.classList.remove("fa-eye");
  // icon.classList.add("fa-eye-slash");
  // } else {
  // input.type = "password";
  // icon.classList.remove("fa-eye-slash");
  // icon.classList.add("fa-eye");
  // }
  // }
});
