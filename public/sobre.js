const btnSair = document.getElementById("sair");
const corpo = document.getElementById("corpo");

btnSair.addEventListener("click", ()=>{
    corpo.classList.add("animate__fadeOut");
    window.location = "../views/home.html";
});