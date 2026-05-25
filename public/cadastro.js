const nome = document.getElementById("nome");
const greet = document.getElementById("greet");
const btnJa = document.getElementById("ja");
const formCadastro = document.getElementById("cadastro");

nome.addEventListener("input", () => {
  const user = nome.value;
  greet.innerText = `Bem-Vindo! Senhor(a) ${user}`;
});

btnJa.addEventListener("click", () => {
    formCadastro.classList.add("animate__fadeOutLeft");
  window.location = "/views/login.html";
});

formCadastro.addEventListener("submit", (e)=>{
  e.preventDefault();

});
