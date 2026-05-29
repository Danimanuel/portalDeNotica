<?php
session_start();

if(!isset($_SESSION['administrador_id'])){
    header("Location: index.php");
    exit();
}
include '../php/conection.php';

/* QUANTOS REGISTOS POR PÁGINA */
$porPagina = 15;

/* PÁGINA ATUAL */
$paginaAtual = isset($_GET['page']) ? (int) $_GET['page'] : 1;

if($paginaAtual < 1){
    $paginaAtual = 1;
}

/* OFFSET */
$inicio = ($paginaAtual - 1) * $porPagina;

/* TOTAL DE REGISTOS */
$totalRegistos = $conn->query("
    SELECT COUNT(*) FROM subcategorias
")->fetchColumn();

/* TOTAL DE PÁGINAS */
$totalPaginas = ceil($totalRegistos / $porPagina);

/* QUERY PAGINADA */
$sql = "
    SELECT 
        s.id,
        s.nome_subcategoria,
        s.descricao,
        s.data_publicacao,
        s.data_atualizacao,
        s.ativo,
        c.nome_categoria AS categoria
    FROM subcategorias s
    LEFT JOIN categorias c 
        ON s.categoria_id = c.id
    ORDER BY s.id ASC
    LIMIT $inicio, $porPagina
";

$stmt = $conn->prepare($sql);
$stmt->execute();

$subcategorias = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="pt-BR"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>IPN | Gerenciar Subcategorias</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
<script>
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              primary: "#34d399", // Green from the screenshots
              secondary: "#60a5fa", // Blue from the screenshots
              "background-light": "#f9fafb",
              "background-dark": "#111827",
              "sidebar-dark": "#1e293b",
            },
            fontFamily: {
              display: ["Inter", "sans-serif"],
            },
            borderRadius: {
              DEFAULT: "0.5rem",
            },
          },
        },
      };
    </script>
<style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar-active { background-color: rgba(255, 255, 255, 0.1); border-left: 4px solid #34d399; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #4b5563; border-radius: 10px; }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-gray-800 dark:text-gray-200 transition-colors duration-200">
<aside class="fixed inset-y-0 left-0 w-64 bg-sidebar-dark text-white hidden md:flex flex-col z-50">
<div class="p-6 border-b border-gray-700">
<h1 class="text-xl font-bold tracking-tight text-white">IPN <span class="text-sm font-normal text-white"> PORTAL</span></h1>
</div>
<nav class="flex-1  px-4 py-6 space-y-2 overflow-y-auto  custom-scrollbar">

<a class="flex items-center px-4 py-3 text-white hover:bg-slate-300/25 rounded-lg transition-all group" href="../dashboard.php">
<span class="material-icons text-xl mr-3 group-hover:text-primary">dashboard</span>
<span class="font-medium">Painel Principal</span>
</a>
 <ul class="w-64 text-white">

  <li class="list-none m-1  p-2 hover:bg-gray-800 rounded-lg transition-all">

  <!-- Botão principal -->
  <button
    onclick="toggleSubmenu('submenuCategorias')"
    class="flex items-center    justify-between w-full gap-md py-md  rounded-lg transition-all group px-lg text-on-primary-container/70 hover:bg-slate-300/25  duration-200"
  >
    <div class="flex items-center gap-md ">
     <span class="material-icons text-xl mr-3  ">category</span>
<span class="font-medium  py-4">Categoria</span>
    <span id="icon-submenuCategorias"></span>
  </button>

  <!-- Submenu -->
  <ul
    id="submenuCategorias"
    class="max-h-0 overflow-hidden pl-10 transition-all duration-300"
  >
    <li>
      <a href="../categorias/categorias.php" class="block py-2 hover:text-green-400">
        Nova Categoria
      </a>
    </li>

    <li>
      <a href="../categorias/gerenciar-categorias.php" class="block py-2 hover:text-green-400">
        Gerenciar Categorias
      </a>
    </li>
  </ul>

</li>

</div>
<!-- Subcategorias -->
<li class="list-none  p-2 bg-gray-900 rounded-lg transition-all">

  <!-- Botão principal -->
  <button
    onclick="toggleSubmenu('submenuSubcategorias')"
    class="flex items-center justify-between w-full  gap-md py-md px-lg text-on-primary-container/70  transition-colors duration-200"
  >

    <div class="flex items-center gap-md">
      <span class="material-icons text-xl mr-3 text-primary">list_alt</span>
<span class="font-medium">Sub Categoria</span>
    </div>

   <span class="material-icons text-sm">chevron_right</span>

  </button>

  <!-- Submenu -->
  <ul
    id="submenuSubcategorias"
    class="max-h-0 overflow-hidden pl-10 transition-all duration-300"
  >
    <li>
      <a href="ad-subcategorias.php" class="block py-2 hover:text-green-400">
        Nova Subcategoria
      </a>
    </li>

    <li>
      <a href="gerenciar-subcategorias.php" class="block py-2 hover:text-green-400">
        Gerenciar Subcategorias
      </a>
    </li>
  </ul>

</li>

</div>
<!--Publicações-->
      <li class="list-none  hover:bg-gray-800 rounded-lg transition-all">

  <!-- Botão principal -->
  <button
    onclick="toggleSubmenu('submenuPublicacoes')"
    class="flex items-center justify-between w-full gap-md py-md m-5 px-lg text-on-primary-container/70 hover:text-on-primary-container transition-colors duration-200"
  >
    <div class="flex items-center gap-md">
      <span class="material-icons text-xl mr-3 hover:text-primary">description</span>
<span class="font-medium">Publicação</span>
    </div>
<span class="material-icons text-sm">chevron_right</span>
  </button>

  <!-- Submenu -->
  <ul
    id="submenuPublicacoes"
    class="max-h-0 overflow-hidden pl-10 transition-all duration-300"
  >
    <li>
      <a href="../publicacoes/publications.php" class="block py-2 hover:text-green-400 transition">
        Adicionar Publicação
      </a>
    </li>

    <li>
      <a href="../publicacoes/gerenciar-publicacoes.php" class="block py-2 hover:text-green-400 transition">
        Gerenciar Publicações
      </a>
    </li>

    <li>
      <a href="../publicacoes/lixeira.php" class="block py-2 hover:text-green-400 transition">
        Lixeira
      </a>
    </li>
  </ul>

</li>
</a>
<!-- Comentários -->
      <li class="list-none p-2 hover:bg-gray-800 rounded-lg transition-all">

  <!-- Botão principal -->
  <button
    onclick="toggleSubmenu('submenuComentarios')"
    class="flex items-center justify-between w-full gap-md py-md px-lg text-on-primary-container/70 hover:text-on-primary-container transition-colors duration-200"
  >
    <div class="flex items-center gap-md">
    <span class="material-icons text-xl mr-3 group-hover:text-primary">comment</span>
<span class="font-medium">Comentários</span>
    </div>

   <span class="material-icons text-sm">chevron_right</span>
  </button>

  <!-- Submenu -->
  <ul
    id="submenuComentarios"
    class="max-h-0 overflow-hidden pl-10 transition-all duration-300"
  >
  

    <li>
      <a href="../comments/comentario.php" class="block py-2 hover:text-green-400 transition">
        Gerenciar Comentários
      </a>
    </li>
  </ul>

</li>
</a>
</nav>
</aside>
<main class="md:ml-64 min-h-screen flex flex-col">
<header class="h-16 bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800 flex items-center justify-between px-8 sticky top-0 z-40">
<div class="flex items-center">
<button class="md:hidden mr-4 p-2 text-gray-500">
<span class="material-icons">menu</span>
</button>
<h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Gerenciar Subcategorias</h2>
</div>

</header>
<section class="p-8 flex-1">
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
<div>
<h1 class="text-2xl font-bold text-gray-900 dark:text-white">Lista de Subcategorias</h1>
<p class="text-gray-500 dark:text-gray-400 mt-1">Gerencie as divisões das suas categorias de notícias.</p>
</div>
<a href="ad-subcategorias.php" class="bg-green-800 hover:bg-emerald-500 text-white px-6 py-2.5 rounded-lg font-semibold flex items-center justify-center shadow-lg  dark:shadow-none transition-all">
<span class="material-icons text-sm mr-2">add</span>
                    Adicionar Subcategoria
</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
<div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 flex items-center">
<div class="p-3 bg-emerald-50 dark:bg-emerald-900/30 text-primary rounded-xl mr-4">
<span class="material-icons">inventory_2</span>
</div>
<div>
<p class="text-sm text-gray-500 dark:text-gray-400">Total Subcategorias</p>
<p class="text-2xl font-bold">
  
  <?php
    $totalSubcategorias = $conn->query("
    SELECT COUNT(*) FROM subcategorias
")->fetchColumn();
  ?>
  <?= $totalSubcategorias ?>
</p>
</div>
</div>
</div>
<div>

</div>
</div>
<div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 flex items-center">
<div class="p-3 bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-300 rounded-xl mr-4">
<span class="material-icons">search</span>
</div>
<div class="w-full">
<input 
    id="buscarSubcategoria"
    class="w-full bg-transparent border-none focus:ring-0 text-sm"
    placeholder="Filtrar subcategoria..."
    type="text"
/>
</div>
</div>
</div>
<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-gray-50 dark:bg-gray-700/50">
<th class="px-6 py-4 text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">#</th>
<th class="px-6 py-4 text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Categoria Pai</th>
<th class="px-6 py-4 text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Subcategoria</th>
<th class="px-6 py-4 text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Descrição</th>
<th class="px-6 py-4 text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Data</th>
<th class="px-6 py-4 text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Atualização</th>
<th class="px-6 py-4 text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider text-center">Ação</th>
</tr>
</thead>
<tbody id="listaSubcategorias" >
<?php foreach ($subcategorias as $row): ?>
<tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">

    <td class="px-6 py-4 text-sm text-gray-500">
        <?= $row['id'] ?>
    </td>

    <td class="px-6 py-4 text-sm font-medium text-gray-700">
        <?= htmlspecialchars($row['categoria'] ?? 'Sem categoria') ?>
    </td>

    <td class="px-6 py-4 text-sm text-gray-700">
        <?= htmlspecialchars($row['nome_subcategoria']) ?>
    </td>

    <td class="px-6 py-4 text-sm text-gray-500">
        <?= htmlspecialchars($row['descricao']) ?>
    </td>

    <td class="px-6 py-4 text-sm text-gray-500">
        <?= $row['data_publicacao'] ?>
    </td>

    <td class="px-6 py-4 text-sm text-gray-500">
        <?= $row['data_atualizacao'] ?? '-' ?>
    </td>

    <td class="px-6 py-4 text-center">
        <?php if ($row['ativo'] == 1): ?>
            <span class="text-green-600 font-bold">Ativa</span>
        <?php else: ?>
            <span class="text-red-600 font-bold">Inativa</span>
        <?php endif; ?>
    </td>

</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700 flex items-center justify-between">
<p class="text-sm text-gray-500 dark:text-gray-400">Mostrando página <?= $paginaAtual ?> de <?= $totalPaginas ?></p>
<div class="flex justify-between items-center mt-6">

    <!-- ANTERIOR -->
    <?php
    
     
    if ($paginaAtual > 1): ?>
        <a href="?page=<?= $paginaAtual - 1 ?>" 
           class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
            Anterior
        </a>
    <?php else: ?>
        <span class="px-4 py-2 bg-gray-100 text-gray-400 rounded-lg">
            Anterior
        </span>
    <?php endif; ?>

    <!-- INFO -->
    <p class="text-sm text-gray-500">
        Página <?= $paginaAtual ?> de <?= $totalPaginas ?>
    </p>

    <!-- PRÓXIMO -->
    <?php if ($paginaAtual < $totalPaginas): ?>
        <a href="?page=<?= $paginaAtual + 1 ?>" 
           class="px-4 py-2 bg-primary text-white rounded-lg hover:opacity-90">
            Próximo
        </a>
    <?php else: ?>
        <span class="px-4 py-2 bg-gray-100 text-gray-400 rounded-lg">
            Próximo
        </span>
    <?php endif; ?>

</div>
</div>
</div>
</section>
<footer class="p-6 text-center border-t border-gray-200 dark:border-gray-800 text-sm text-gray-500 dark:text-gray-400">
            2026 © IPN - Todos os direitos reservados
        </footer>
</main>
<button class="md:hidden fixed bottom-8 right-8 w-14 h-14 bg-primary text-white rounded-full shadow-2xl flex items-center justify-center z-50">
<span class="material-icons text-3xl">add</span>
</button>
<script>

const campoBusca = document.getElementById("buscarSubcategoria");
const lista = document.getElementById("listaSubcategorias");

const listaOriginal = lista.innerHTML;

campoBusca.addEventListener("keyup", async function(){

    const valor = this.value.trim();

    // se apagar a pesquisa → volta lista normal
    if(valor === ""){
        lista.innerHTML = listaOriginal;
        return;
    }

    const response = await fetch(
        `buscar-subcategorias.php?busca=${encodeURIComponent(valor)}`
    );

    const html = await response.text();

    // limpa a tabela e mostra resultados encontrados
    lista.innerHTML = html;

});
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
</body></html>