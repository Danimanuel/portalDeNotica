<?php
session_start();

if(!isset($_SESSION['administrador_id'])){
    header("Location: index.php");
    exit();
}

include '../php/conection.php';


$sql = "SELECT * FROM categorias ORDER BY id DESC"; 
$stmt = $conn->prepare($sql);
$stmt->execute();

$categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);


// Função para renderizar card
function renderCategoriaCard($categoria){

    return '
    
    <div class="flex items-center p-4 gap-4 border-b border-outline-variant hover:bg-surface-container-low transition-colors">
        
        <div class="w-12 h-12 flex-shrink-0 bg-primary-container/10 text-primary rounded-full flex items-center justify-center">
            <span class="material-symbols-outlined">category</span>
        </div>

        <div class="flex-grow min-w-0">

            <h3 class="font-bold text-on-background truncate mb-0.5">
                '.htmlspecialchars($categoria['nome_categoria']).'
            </h3>

            <p class="font-body-md text-body-md text-secondary truncate mb-1">
                '.htmlspecialchars($categoria['descricao']).'
            </p>

        </div>

        <div class="flex items-center gap-2">

            <!-- Editar -->
            <a href="editar-categoria.php?id='.$categoria['id'].'"
               class="w-10 h-10 rounded-lg bg-primary-container/20 text-primary flex items-center justify-center hover:bg-primary-container transition-colors">

                <span class="material-symbols-outlined text-[20px]">
                    edit
                </span>

            </a>

            <!-- Eliminar -->
            <a href="../php/delete-categoria.php?id='.$categoria['id'].'"
               onclick="return confirm(\'Tens certeza que desejas eliminar esta categoria?\')"
               class="w-10 h-10 rounded-lg border border-red-500 text-red-500 flex items-center justify-center hover:bg-red-500 hover:text-white transition-colors">

                <span class="material-symbols-outlined text-[20px]">
                    delete
                </span>

            </a>

        </div>

    </div>

    ';
}
?>
<?php


include '../php/conection.php';

$buscar = trim($_GET['buscar'] ?? '');

if(!empty($buscar)){

    // Pesquisa
    $sql = "SELECT * FROM categorias
            WHERE nome_categoria LIKE ?
            ORDER BY id DESC";

    $stmt = $conn->prepare($sql);
    $stmt->execute(["%".$buscar."%"]);

}else{

    // Mostrar tudo
    $sql = "SELECT * FROM categorias
            ORDER BY id DESC";

    $stmt = $conn->prepare($sql);
    $stmt->execute();

}

$categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="pt-BR"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>IPN | Gerenciar Categorias</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body {
            font-family: 'Sora', sans-serif;
            background-color: #fbf9f8;
        }
    </style>
<script id="tailwind-config">
     tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              "colors": {
                      "on-tertiary-container": "#a9363a",
                      "inverse-on-surface": "#f3f0f0",
                      "background": "#fbf9f8",
                      "on-background": "#1b1c1c",
                      "tertiary": "#a83639",
                      "on-surface-variant": "#3b494b",
                      "surface-dim": "#dcd9d9",
                      "on-secondary": "#ffffff",
                      "tertiary-fixed": "#ffdad8",
                      "surface-bright": "#fbf9f8",
                      "on-tertiary": "#ffffff",
                      "primary-container": "#1e293b",
                      "outline": "#6a7a7b",
                      "on-tertiary-fixed": "#410006",
                      "inverse-surface": "#303030",
                      "primary-fixed": "#7df4ff",
                      "surface-variant": "#e4e2e1",
                      "surface-container-high": "#eae8e7",
                      "error-container": "#ffdad6",
                      "tertiary-container": "#ffcecc",
                      "surface-container-low": "#f6f3f2",
                      "secondary-fixed": "#e6e1e1",
                      "primary-fixed-dim": "#00dbe9",
                      "on-surface": "#1b1c1c",
                      "on-secondary-fixed": "#1c1b1b",
                      "secondary-fixed-dim": "#c9c6c5",
                      "on-secondary-fixed-variant": "#484646",
                      "surface-tint": "#006970",
                      "on-primary-fixed-variant": "#004f54",
                      "surface-container-highest": "#e4e2e1",
                      "on-tertiary-fixed-variant": "#881d24",
                      "secondary": "#605e5e",
                      "on-primary-container": "#006970",
                      "tertiary-fixed-dim": "#ffb3b0",
                      "on-error": "#ffffff",
                      "surface-container": "#f0eded",
                      "on-error-container": "#93000a",
                      "outline-variant": "#b9cacb",
                      "on-primary-fixed": "#002022",
                      "surface-container-lowest": "#ffffff",
                      "error": "#ba1a1a",
                      "surface": "#fbf9f8",
                      "on-secondary-container": "#666464",
                      "on-primary": "#ffffff",
                      "inverse-primary": "#00dbe9",
                      "secondary-container": "#e6e1e1"
              },
              "borderRadius": {
                      "DEFAULT": "0.25rem",
                      "lg": "0.5rem",
                      "xl": "0.75rem",
                      "full": "9999px"
              },
              "spacing": {
                      "sidebar-width": "260px",
                      "stack-sm": "8px",
                      "stack-md": "16px",
                      "stack-lg": "24px",
                      "gutter": "24px",
                      "container-padding": "32px",
                      "header-height": "64px"
              },
              "fontFamily": {
                      "label-md": ["Sora"],
                      "headline-lg": ["Sora"],
                      "display-lg": ["Sora"],
                      "body-md": ["Sora"],
                      "headline-md": ["Sora"],
                      "body-lg": ["Sora"],
                      "button": ["Sora"]
              },
              "fontSize": {
                      "label-md": ["12px", {"lineHeight": "1", "letterSpacing": "0.05em", "fontWeight": "600"}],
                      "headline-lg": ["28px", {"lineHeight": "1.3", "fontWeight": "600"}],
                      "display-lg": ["40px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                      "body-md": ["14px", {"lineHeight": "1.5", "fontWeight": "400"}],
                      "headline-md": ["20px", {"lineHeight": "1.4", "fontWeight": "600"}],
                      "body-lg": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
                      "button": ["14px", {"lineHeight": "1", "fontWeight": "600"}]
              }
            },
          },
        }
</script>
</head>
<body class="bg-background text-on-background  overflow-x-hidden">
<!-- Top Navigation (Shell Component) -->
<header class="sticky top-0 w-full h-header-height z-40 bg-surface border-b border-outline-variant flex justify-between items-center px-6 md:ml-sidebar-width">
<div class="flex items-center gap-4">
<button class="md:hidden p-2 text-on-surface-variant">

</button>
<div class="p-2 m-2">
  <h2 class="font-headline-lg text-green-700 text-headline-lg">Gerenciar Categorias</h2>
  <p class="font-body-md text-body-md text-secondary">Organize e administre as sessões do seu portal de notícias.</p>
</div>
</div>

</header>
<!-- Side Navigation (Desktop Only) -->
<aside class="hidden md:flex fixed bg-primary-container  h-full w-sidebar-width left-0 top-0 bg-on-secondary-fixed border-r border-outline-variant flex-col">
<div class="p-6">
<div class=" font-bold text-white ">IPN | PORTAL </div>

</div>
<nav class="flex-grow mt-stack-lg">
<a class="text-white dark:text-outline p-4 flex items-center gap-3 hover:bg-on-surface-variant hover:text-on-primary transition-colors" href="../dashboard.php">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
<span class="font-body-md text-body-md">Painel Principal</span>
</a>
 <li class="list-none">

  <!-- Botão principal -->
  <button
    onclick="toggleSubmenu('submenuCategorias')"
    class="flex items-center justify-between w-full border-l-4 border-green-500 text-green-300 bg-surface-container-highest/10 gap-md py-md px-lg  transition-colors duration-200"
  >
    <div class="flex items-center m-2 gap-md">
      <span class="material-symbols-outlined">category</span>
      <span class="font-medium p-2 ">Categorias</span>
    </div>

    <span id="icon-submenuCategorias">⌄</span>
  </button>

  <!-- Submenu -->
  <ul
    id="submenuCategorias"
    class="max-h-0 overflow-hidden pl-10 transition-all duration-300"
  >
    <li>
      <a href="categorias.php" class="block text-white py-2 hover:text-green-400">
        Nova Categoria
      </a>
    </li>

    <li>
      <a href="gerenciar-categorias.php" class="block text-white py-2 hover:text-green-400">
        Gerenciar Categorias
      </a> 
    </li>
  </ul>

</li>
<!-- Subcategorias -->
<li class="list-none">

  <!-- Botão principal -->
  <button
    onclick="toggleSubmenu('submenuSubcategorias')"
    class="flex items-center justify-between w-full gap-md py-md px-lg text-white hover:bg-slate-300/25 transition-colors duration-200"
  >

    <div class="flex items-center text-white p-2 dark:text-outline   gap-md">
      <span class="material-symbols-outlined" data-icon="account_tree">
        account_tree
      </span>

      <span class=" p-2 font-body-md">
        Subcategorias
      </span>
    </div>

    <span class="material-symbols-outlined text-sm">
      expand_more
    </span>

  </button>

  <!-- Submenu -->
  <ul
    id="submenuSubcategorias"
    class="max-h-0 overflow-hidden pl-10 transition-all duration-300"
  >
    <li>
      <a href="../subcategorias/ad-subcategorias.php" class="block text-white py-2 hover:text-green-400">
        Nova Subcategoria
      </a>
    </li>

    <li>
      <a href="../subcategorias/gerenciar-subcategorias.php" class="block text-white py-2 hover:text-green-400">
        Gerenciar Subcategorias
      </a>
    </li>
  </ul>

</li>
<!--Publicações-->
      <li class="list-none">

  <!-- Botão principal -->
  <button
    onclick="toggleSubmenu('submenuPublicacoes')"
    class="flex items-center justify-between w-full gap-md py-md px-lg text-white hover:bg-slate-300/25 transition-colors duration-200"
  >
    <div class="flex items-center text-white dark:text-outline  p-2 gap-md">
      <span class="material-symbols-outlined ">newspaper</span>
      <span class="font-body-md p-2">Publicações</span>
    </div>

    <span id="icon-submenuPublicacoes">⌄</span>
  </button>

  <!-- Submenu -->
  <ul
    id="submenuPublicacoes"
    class="max-h-0 overflow-hidden pl-10 transition-all duration-300"
  >
    <li>
      <a href="../publicacoes/publications.php" class="block text-white py-2 hover:text-green-400 transition">
        Adicionar Publicação
      </a>
    </li>

    <li>
      <a href="../publicacoes/gerenciar-publicacoes.php" class="block text-white py-2 hover:text-green-400 transition">
        Gerenciar Publicações
      </a>
    </li>

    <li>
      <a href="../publicacoes/lixeira.php" class="block text-white py-2 hover:text-green-400 transition">
        Lixeira
      </a>
    </li>
  </ul>

</li>
<!-- Comentários -->
      <li class="list-none">

  <!-- Botão principal -->
  <button
    onclick="toggleSubmenu('submenuComentarios')"
    class="flex items-center justify-between w-full gap-md py-md px-lg hover:bg-slate-300/25 transition-colors duration-200"
  >
    <div class="flex items-center text-white dark:text-outline  p-2 gap-md">
      <span class="material-symbols-outlined">comment</span>
      <span class="font-body-md p-2">Comentários</span>
    </div>

    <span id="icon-submenuComentarios">⌄</span>
  </button>

  <!-- Submenu -->
  <ul
    id="submenuComentarios"
    class="max-h-0 overflow-hidden pl-10 transition-all duration-300"
  >
   

    <li>
      <a href="..comments/comentario.php" class="block text-white py-2 hover:text-green-400 transition">
        Gerenciar Comentários
      </a>
    </li>
  </ul>

</li>
</nav>
<div class="p-6 border-t border-outline-variant/20">
<a class="mt-4 flex items-center gap-3 text-secondary hover:text-on-primary" href="#">
<span class="material-symbols-outlined" data-icon="logout">logout</span>
<span class="font-body-md text-body-md">Sair</span>
</a>
</div>
</aside>
<?php if(isset($_SESSION['mensagem_sucesso'])): ?>

<div id="toast"
     class="fixed top-5 right-5 bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg z-50">

    <?= $_SESSION['mensagem_sucesso']; ?>

</div>

<?php unset($_SESSION['mensagem_sucesso']); ?>

<?php endif; ?>
<!-- Main Content -->
<main class="md:ml-sidebar-width p-container-padding min-h-[calc(100vh-128px)]">
<!-- Action Header -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-stack-md mb-stack-lg">
<div>

</div>
<a href="categorias.php" class="hidden md:flex items-center gap-2 bg-green-900 text-white px-6 py-3 rounded-lg font-button text-button hover:bg-green-600 transition-colors shadow-sm">
<span class="material-symbols-outlined" data-icon="add">add</span>
            Nova Categoria
</a>
</div>
<!-- Search & Filter Area -->
<div class="bg-surface-container-low p-4 rounded-xl mb-stack-lg border border-outline-variant flex gap-stack-md items-center">
<div class="relative flex-grow">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline" data-icon="search">search</span>
<form method="GET" class="flex gap-stack-md items-center w-full">

    <div class="relative flex-grow">

        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">
            search
        </span>

        <input 
            type="text"
            name="buscar"
            value="<?= $_GET['buscar'] ?? '' ?>"
            placeholder="Buscar categorias..."
            class="w-full bg-white border border-outline-variant rounded-lg py-2 pl-10 pr-4"
        >

    </div>

    <button type="submit" class="bg-primary text-white px-4 rounded">
        Buscar
    </button>

</form>
</div>
<button class="bg-white border border-outline-variant p-2 rounded-lg text-on-surface-variant hover:bg-surface-variant transition-colors">
<span class="material-symbols-outlined" data-icon="filter_list">filter_list</span>
</button>
</div>
<!-- Compact List Container -->
<div class="bg-white rounded-xl border border-outline-variant overflow-hidden">

    <?php
        
        foreach($categorias as $categoria){
            echo renderCategoriaCard($categoria);
        }

    ?>

</div>

<!-- Mobile FAB -->
<button class="md:hidden fixed bottom-6 right-6 w-14 h-14 rounded-full bg-primary-container text-on-background shadow-xl flex items-center justify-center active:scale-95 transition-transform z-50">
<span class="material-symbols-outlined text-[28px]" data-icon="add">add</span>
</button>
</main>
<!-- Footer Shell -->
 <!-- MODAL DELETE -->
<div id="modalDelete"
     class="hidden fixed inset-0 bg-black/60 items-center justify-center z-50">

    <div class="bg-white p-6 rounded-lg w-[420px] shadow-xl">

        <h2 class="text-xl font-bold mb-3 text-red-600">
            Eliminar Categoria
        </h2>

        <p class="text-gray-700 mb-4">
            Tens a certeza que desejas eliminar esta categoria?<br><br>

            ⚠️ Isto pode afetar:
            <br>• Publicações associadas
            <br>• Subcategorias ligadas
        </p>

        <div class="flex justify-end gap-3">

            <button onclick="fecharModal()"
                    class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                Cancelar
            </button>

            <a id="confirmDeleteBtn"
               href="#"
               class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                Confirmar
            </a>

        </div>

    </div>
    <script>
function abrirModal(id){
    const modal = document.getElementById('modalDelete');
    modal.classList.remove('hidden');
    modal.classList.add('flex');

    document.getElementById('confirmDeleteBtn').href =
        '../php/delete-categoria.php?id=' + id;
}

function fecharModal(){
    const modal = document.getElementById('modalDelete');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>

</div>
<footer class="ml-0 md:ml-sidebar-width w-full py-4 text-center bg-surface-container-low border-t border-outline-variant flex justify-center gap-gutter">
<p class="font-body-md text-body-md text-on-surface-variant">2026 © IPN-Todos os direitos reservados</p>
<div class="hidden sm:flex gap-4">
<a class="font-body-md text-body-md text-secondary hover:underline" href="#">Privacidade</a>
<a class="font-body-md text-body-md text-secondary hover:underline" href="#">Termos</a>
<a class="font-body-md text-body-md text-secondary hover:underline" href="#">Suporte</a>
</div>
</footer>
<script>
    setTimeout(() => {
        const toast = document.getElementById("toast");

        if(toast){
            toast.style.opacity = "0";
            toast.style.transition = "0.5s";

            setTimeout(()=>{
                toast.remove();
            },500);
        }

    },3000);
</script>
 <script>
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
</script>
</body>
</html>