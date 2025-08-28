const home = document.querySelector(".home"),
  formContainer = document.querySelector(".form_container"),
  // formCloseBtn = document.querySelector(".form_close"),
  signupBtn = document.querySelector("#signup"),
  loginBtn = document.querySelector("#login"),
  signupform = document.querySelector("#signupform"),
  loginform = document.querySelector("#loginform"),
  switchContainer = document.querySelector("#switchContainer"),
  pwShowHide = document.querySelectorAll(".pw_hide");
  infor = document.querySelectorAll(".information");

home.classList.add("show");
signupform.style.display ="none";
loginform.style.display ="none";
// formOpenBtn.addEventListener("click", () => home.classList.add("show"));
// formCloseBtn.addEventListener("click", () => home.classList.remove("show"));




signupBtn.addEventListener("click", (e) => {
  e.preventDefault();
  formContainer.classList.add("active");
  signupform.style.display ="";
loginform.style.display ="none";
switchContainer.style.display = "none";

});
loginBtn.addEventListener("click", (e) => {
  e.preventDefault();
  formContainer.classList.remove("active");
  signupform.style.display ="none";
loginform.style.display ="";
switchContainer.style.display = "none";
});


pwShowHide.forEach((icon) => {
  icon.addEventListener("click", () => {
    let getPwInput = icon.parentElement.querySelector("input");
    if (getPwInput.type === "password") {
      getPwInput.type = "text";
      icon.classList.replace("uil-eye-slash", "uil-eye");
    } else {
      getPwInput.type = "password";
      icon.classList.replace("uil-eye", "uil-eye-slash");
    }
  });
});


window.addEventListener("load", function () {
    // When the page is fully loaded, add the "loaded" class to the body
    document.body.classList.add("loaded");
});
