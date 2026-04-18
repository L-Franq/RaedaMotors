const btnAinda = document.getElementById("ainda");
const formLogin = document.getElementById("formLogin");
const btnEntrar = document.getElementById("logar");
const email = document.getElementById("email");
const senha = document.getElementById("senha");

btnAinda.addEventListener("click", () => {
  formLogin.classList.add("animate__bounceOutRight");
  window.location = "../views/cadastro.html";
});

btnEntrar.addEventListener("click", () => {
  window.location = "../views/dashboard.html";
});
