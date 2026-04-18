const btnSair = document.getElementById("sair");
const main = document.getElementById("corpo");

btnSair.addEventListener("click", ()=>{
    main.classList.add("animate__fadeOut");
    window.location = "../views/dashboard.html";
});