const carteira = document.getElementById("carteira");
const card = document.getElementById("card");
const saldo = document.getElementById("saldo");
const logout = document.getElementById("logout");
const msgBtn = document.getElementById("msg");

carteira.addEventListener("click", () => {
  card.classList.remove("hidden");
  card.classList.add("card");
  saldo.classList.remove("hidden");
});

logout.addEventListener("click", ()=>{
    window.location = "/views/home.html";
});

msgBtn.addEventListener("click", ()=>{
  window.location = "/views/chat.html";
});