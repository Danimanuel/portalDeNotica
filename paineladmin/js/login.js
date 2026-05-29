const form = document.getElementById("loginForm");
const mensagem = document.getElementById("mensagem-login");

form.addEventListener("submit", async function(e){

    e.preventDefault();


    const dados = new FormData(form);


    const resposta = await fetch(
        "php/controllers/loginControllers.php",
        {
            method: "POST",
            body: dados
        }
    );


    const resultado = await resposta.json();


    if(resultado.status === "erro"){

        mensagem.className =
            "bg-red-100 text-red-600 p-3 rounded-lg text-center font-bold";

        mensagem.innerText = resultado.mensagem;

        return;
    }


    mensagem.className =
        "bg-green-100 text-green-600 p-3 rounded-lg text-center font-bold";

    mensagem.innerText = resultado.mensagem;


    setTimeout(()=>{

        window.location.href = "./dashboard.php";

    }, 1500);

}); 