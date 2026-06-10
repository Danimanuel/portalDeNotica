//Toggle submenu
let abertoAtual = null;

function toggleSubmenu(id) {
  const submenu = document.getElementById(id);

  // se clicar no mesmo que já está aberto → fecha
  if (abertoAtual === id) {
    submenu.style.maxHeight = "0px";
    abertoAtual = null;
    return;
  }

  // fecha o anterior
  if (abertoAtual) {
    const antigo = document.getElementById(abertoAtual);
    if (antigo) {
      antigo.style.maxHeight = "0px";
    }
  }

  // abre o novo
  submenu.style.maxHeight = submenu.scrollHeight + "px";
  abertoAtual = id;
}

//Tamanho de numero no input telefone
const telefoneInput = document.getElementById("telefone");
telefoneInput.addEventListener("input", function () {
  if (this.value.length > 9) {
    this.value = this.value.slice(0, 9);
  } else {
    this.value = this.value.replace(/\D/g, ""); // Remove caracteres não numéricos
  }
});