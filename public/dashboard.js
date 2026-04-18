const dataAtual = new Date();
const header = document.getElementById("head");
const hoje = dataAtual.getFullYear();
const hora = dataAtual.getHours();
const carteira = document.getElementById("carteira");
const card = document.getElementById("card");
const saldo = document.getElementById("saldo");
const logout = document.getElementById("logout");
const msgBtn = document.getElementById("msg");

msgBtn.addEventListener("click", ()=>{
  window.location = "/views/chat.html";
});

carteira.addEventListener("click", () => {
  card.classList.remove("hidden");
  card.classList.add("card");
  saldo.classList.remove("hidden");
});

logout.addEventListener("click", ()=>{
    window.location = "/views/home.html";
});

/*header.innerHTML = `<p>${hoje}</p>`;
header.innerHTML = `<p>${hora}</p>`;*/
