<?php
session_start();

if(!isset($_SESSION['administrador_id'])){
    header("Location: index.php");
    exit();
}
include '../php/conection.php';

// Comentários pendentes
$sqlPendentes = "SELECT c.*, n.titulo 
FROM comentarios c
INNER JOIN noticias n ON c.noticia_id = n.id
WHERE c.estado = 0
ORDER BY c.data_comentario DESC";

$stmt = $conn->prepare($sqlPendentes);
$stmt->execute();
$pendentes = $stmt->fetchAll(PDO::FETCH_ASSOC);


// Comentários aprovados
$sqlAprovados = "SELECT c.*, n.titulo 
FROM comentarios c
INNER JOIN noticias n ON c.noticia_id = n.id
WHERE c.estado = 1
ORDER BY c.data_comentario DESC";

$stmt = $conn->prepare($sqlAprovados);
$stmt->execute();
$aprovados = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>IPN News Portal - Pending Comments</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "on-error-container": "#93000a",
                    "surface-container-highest": "#e4e2e3",
                    "on-primary-fixed-variant": "#3c475a",
                    "tertiary-fixed": "#fadfb8",
                    "surface-container": "#f0edef",
                    "primary-container": "#1e293b",
                    "on-tertiary-fixed": "#271902",
                    "surface-dim": "#dcd9db",
                    "on-surface-variant": "#45474c",
                    "primary-fixed-dim": "#bcc7de",
                    "tertiary-fixed-dim": "#ddc39d",
                    "secondary-fixed-dim": "#4edea3",
                    "secondary-container": "#6cf8bb",
                    "surface-bright": "#fbf8fa",
                    "on-tertiary": "#ffffff",
                    "primary-fixed": "#d8e3fb",
                    "surface-container-high": "#eae7e9",
                    "secondary-fixed": "#6ffbbe",
                    "on-tertiary-container": "#a38c6a",
                    "inverse-surface": "#303032",
                    "on-primary": "#ffffff",
                    "tertiary-container": "#35260c",
                    "surface-container-low": "#f5f3f4",
                    "on-error": "#ffffff",
                    "background": "#fbf8fa",
                    "surface-variant": "#e4e2e3",
                    "inverse-on-surface": "#f3f0f2",
                    "surface": "#fbf8fa",
                    "on-secondary": "#ffffff",
                    "on-tertiary-fixed-variant": "#564427",
                    "on-primary-fixed": "#111c2d",
                    "outline-variant": "#c5c6cd",
                    "on-secondary-fixed": "#002113",
                    "error": "#ba1a1a",
                    "on-surface": "#1b1b1d",
                    "error-container": "#ffdad6",
                    "on-secondary-fixed-variant": "#005236",
                    "secondary": "#006c49",
                    "primary": "#056d16",
                    "tertiary": "#1e1200",
                    "on-secondary-container": "#00714d",
                    "outline": "#75777d",
                    "on-primary-container": "#8590a6",
                    "on-background": "#1b1b1d",
                    "inverse-primary": "#bcc7de",
                    "surface-tint": "#545f73",
                    "surface-container-lowest": "#ffffff"
            },
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "spacing": {
                    "xs": "8px",
                    "xl": "32px",
                    "md": "16px",
                    "lg": "24px",
                    "max-content-width": "1440px",
                    "sidebar-width": "260px",
                    "sm": "12px",
                    "base": "4px"
            },
            "fontFamily": {
                    "body-md": ["Inter"],
                    "stat-value": ["Inter"],
                    "h2": ["Inter"],
                    "body-lg": ["Inter"],
                    "h1": ["Inter"],
                    "h3": ["Inter"],
                    "label-caps": ["Inter"]
            },
            "fontSize": {
                    "body-md": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                    "stat-value": ["28px", {"lineHeight": "32px", "fontWeight": "700"}],
                    "h2": ["24px", {"lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                    "body-lg": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                    "h1": ["30px", {"lineHeight": "38px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "h3": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                    "label-caps": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600"}]
            }
          },
        },
      }
    </script>
<style>
        body { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-background text-on-background min-h-screen">
        <?php if(isset($_SESSION['success'])): ?>
    
    <div id="toast"
         class="fixed top-5 right-5 z-50 bg-green-600 text-white px-5 py-3 rounded-lg shadow-lg">
         
         <?= $_SESSION['success'] ?>

    </div>

    <script>
        setTimeout(() => {
            const toast = document.getElementById("toast");
            if(toast){
                toast.style.opacity = "0";
                setTimeout(() => toast.remove(), 500);
            }
        }, 3000);
    </script>

    <?php unset($_SESSION['success']); ?>

<?php endif; ?>
<!-- SideNavBar Shell -->
<aside class="fixed left-0 top-0  w-sidebar-width bg-primary-container dark:bg-primary flex flex-col h-full overflow-y-auto z-50">
<div class="px-lg py-xl">
<h1 class="text-h3 font-h3 font-bold text-white dark:text-primary-fixed">IPN Portal</h1>

</div>
<nav class="flex-1 flex flex-col ">
<!-- Navigation Items Mapping -->
<a class="flex items-center gap-md py-md px-lg text-white hover:bg-surface-container-highest/5  duration-200 scale-100 active:scale-95 transition-transform" href="../dashboard.php">
<span class="material-symbols-outlined">dashboard</span>
<span class="font-body-md text-body-md">Paniel Principal</span>
</a>
<<ul class="flex flex-col ">

  <!-- CATEGORIAS -->
  <li class="list-none">

    <button
      onclick="toggleSubmenu('submenuCategorias')"
      class="flex items-center justify-between w-full py-md px-lg text-white hover:bg-surface-container-highest/5 transition-all"
    >

      <div class="flex items-center gap-md">
        <span class="material-symbols-outlined">category</span>
        <span class="font-body-md">Categorias</span>
      </div>

      <span class="material-symbols-outlined">
        expand_more
      </span>

    </button>

    <ul id="submenuCategorias"
        class="submenu max-h-0 overflow-hidden pl-10 transition-all duration-300">

      <li>
        <a href="../categorias/categorias.php" class="block py-2 text-white hover:text-green-500">
          Nova Categoria
        </a>
      </li>

      <li>
        <a href="../categorias/gerenciar-categorias.php" class="block py-2 text-white hover:text-green-500">
          Gerenciar Categorias
        </a>
      </li>

    </ul>

  </li>


  <!-- SUBCATEGORIAS -->
  <li class="list-none">

    <button
      onclick="toggleSubmenu('submenuSubcategorias')"
      class="flex items-center justify-between w-full py-md px-lg text-white hover:bg-slate-500/50 transition-all"
    >

      <div class="flex items-center gap-md">
        <span class="material-symbols-outlined">account_tree</span>
        <span class="font-body-md">Subcategorias</span>
      </div>

      <span class="material-symbols-outlined">
        expand_more
      </span>

    </button>

    <ul id="submenuSubcategorias"
        class="submenu max-h-0 overflow-hidden pl-10 transition-all duration-300">

      <li>
        <a href="../subcategorias/ad-subcategorias.php" class="block py-2 text-white hover:text-green-500">
          Nova Subcategoria
        </a>
      </li>

      <li>
        <a href="../subcategorias/gerenciar-subcategorias.php" class="block py-2 text-white hover:text-green-500">
          Gerenciar Subcategorias
        </a>
      </li>

    </ul>

  </li>


  <!-- PUBLICAÇÕES -->
  <li class="list-none">

    <button
      onclick="toggleSubmenu('submenuPublicacoes')"
      class="flex items-center justify-between w-full py-md px-lg text-white hover:bg-slate-500/50 transition-all"
    >

      <div class="flex items-center gap-md">
        <span class="material-symbols-outlined">newspaper</span>
        <span class="font-body-md">Publicações</span>
      </div>

      <span class="material-symbols-outlined">
        expand_more
      </span>

    </button>

    <ul id="submenuPublicacoes"
        class="submenu max-h-0 overflow-hidden pl-10 transition-all duration-300">

      <li>
        <a href="../publicacoes/publications.php" class="block py-2 text-white hover:text-green-500">
          Adicionar Publicação
        </a>
      </li>

      <li>
        <a href="../publicacoes/gerenciar-publicacoes.php" class="block py-2 text-white hover:text-green-500">
          Gerenciar Publicações
        </a>
      </li>

      <li>
        <a href="../publicacoes/lixeira.php" class="block py-2 text-white hover:text-green-500">
          Lixeira
        </a>
      </li>

    </ul>

  </li>


  <!-- COMENTÁRIOS -->
  <li class="list-none">

    <button
      onclick="toggleSubmenu('submenuComentarios')"
      class="flex items-center justify-between w-full py-md px-lg border-l-4 border-secondary bg-slate-300/25 text-white"
    >

      <div class="flex items-center gap-md">
        <span class="material-symbols-outlined">comment</span>
        <span class="font-body-md">Comentários</span>
      </div>

      <span class="material-symbols-outlined">
        expand_more
      </span>

    </button>

    <ul id="submenuComentarios"
        class="submenu max-h-0 overflow-hidden pl-10 transition-all duration-300">

      <li>
        <a href="comentario.php" class="block py-2 text-white hover:text-green-500">
          Gerenciar Comentários
        </a>
      </li>

    </ul>

  </li>

</ul>
</nav>
<div class="mt-auto border-t border-on-primary-container/10 p-md">

<a class="flex items-center gap-md py-md px-lg text-on-primary-container/70 hover:text-on-primary-container hover:bg-surface-container-highest/5 transition-colors duration-200" href="#">
<span class="material-symbols-outlined">logout</span>
<span class="font-body-md text-body-md">Logout</span>
</a>
</div>
</aside>
<!-- Main Content Area -->
<main class="ml-[260px] min-h-screen">
<!-- TopAppBar -->
<header class="fixed top-0 h-11 right-0 w-[calc(100%-260px)] z-40 flex justify-between items-center h-xl px-xl bg-surface/95 backdrop-blur-md border-b border-outline-variant dark:border-outline shadow-sm dark:shadow-none">
<div class="flex items-center gap-xl w-1/2">
<div class="relative w-full max-w-md ">
  <h2 class="font-h1 text-h1 text-green-800 ">Comentários</h2>
</div>
</div>
<div class="flex items-center gap-lg">
<div class="flex items-center gap-md">

</div>

<div class="flex items-center gap-sm pl-md border-l border-outline-variant">
<img alt="Administrator Profile" class="w-8 h-8 rounded-full bg-surface-container-highest" data-alt="A professional close-up headshot of a corporate administrator in a modern office environment. The person has a friendly but authoritative expression. The lighting is soft and natural, emphasizing a high-end light-mode aesthetic with clean architectural lines in the background. The color palette uses subtle professional blues and warm neutrals to signify reliability and modern leadership." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBzzrOMZ0TwF_4kbT6a6KY5hyPXFSHOVqoMnkrD8t4TC2f4W7-dAegxfFjCJNb27Tdxt50LreHYXYGZcSGBTEiwfbvHGXNwQBbEkZnR-oWUAlTS3eOsrZ395nA-jA4jiNzqWKEAQ6FSh60z0o4r4QsINjiWOvlGtqxm4SP3khsuZBR2eSQu3pSUKS-CWo7rJ7S0zYVdFvfL317dTm9-kek6zvNtclaslO_YCijpgNsvjlZCyaAvXLeQq6IZapx8QQYcN135Zowb-ro"/>
<div class="hidden lg:block">
<p class="font-body-md text-body-md font-bold leading-tight">Administrador</p>

</div>
</div>
</div>
</header>
<!-- Content Canvas -->
<section class="pt-[80px] p-xl">
<!-- Header Section -->
<div class="mb-xl flex flex-col md:flex-row md:items-end justify-between gap-md">
<div>

<p class="font-body-lg text-body-lg text-on-surface-variant mt-xs">Analise os comentários antes de conseder a aprovação do IPN portal.</p>
</div>
<div class="flex gap-sm">
</div>
</div>
<?php if (isset($_SESSION['success'])): ?>
    <div id="toast"
         class="fixed top-5 right-5 bg-green-600 text-white px-4 py-3 rounded-lg shadow-lg">
        <?= $_SESSION['success'] ?>
    </div>

    <script>
        setTimeout(() => {
            document.getElementById('toast').style.display = 'none';
        }, 3000);
    </script>

    <?php unset($_SESSION['success']); ?>
<?php endif; ?>
<!-- Table Container -->
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm">
<div class="overflow-x-auto scrollbar-hide">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low border-b border-outline-variant">
<th class="px-lg py-md font-label-caps text-label-caps text-on-surface-variant">#</th>
<th class="px-lg py-md font-label-caps text-label-caps text-on-surface-variant">Name</th>
<th class="px-lg py-md font-label-caps text-label-caps text-on-surface-variant">Email</th>
<th class="px-lg py-md font-label-caps text-label-caps text-on-surface-variant">Comentário</th>
<th class="px-lg py-md font-label-caps text-label-caps text-on-surface-variant text-center">Estado</th>
<th class="px-lg py-md font-label-caps text-label-caps text-on-surface-variant">Título da Notícia</th>
<th class="px-lg py-md font-label-caps text-label-caps text-on-surface-variant">Data</th>
<th class="px-lg py-md font-label-caps text-label-caps text-on-surface-variant text-right">Ação</th>
</tr>
</thead>
<tbody class="divide-y divide-outline-variant">
<?php foreach($pendentes as $comentario): ?>
<tr>

    <td><?= $comentario['id'] ?></td>
    <td><?= $comentario['nome'] ?></td>
    <td><?= $comentario['email'] ?></td>
    <td><?= $comentario['comentario'] ?></td>

    <td>
        <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full">
            Pendente
        </span>
    </td>

    <td><?= $comentario['titulo'] ?></td>
    <td><?= $comentario['data_comentario'] ?></td>

    <td>

        <a href="aprovar-comentario.php?id=<?= $comentario['id'] ?>" class="bg-green-800 p-2 text-white rounded-lg hover:bg-green-700 transition-colors">
            Aprovar
        </a>

    </td>

</tr>
<?php endforeach; ?>
<h2 class=" font-bold p-1 text-green-700">
    Comentários Aprovados
</h2>

<?php foreach($aprovados as $comentario): ?>

<div class="border-orange-200 shadow rounded-lg p-4 mb-3">

    <p class="font-bold">
        <?= $comentario['nome'] ?>
    </p>

    <p class="text-gray-600 mt-2">
        <?= $comentario['comentario'] ?>
    </p>

    <p class="text-sm text-gray-500 mt-2">
        <?= $comentario['titulo'] ?>
    </p>

</div>

<?php endforeach; ?>
</tbody>
</table>
</div>
<!-- Pagination Footer -->
<div class="bg-surface-container px-lg py-md flex items-center justify-between border-t border-outline-variant">
<p class="font-body-md text-body-md text-on-surface-variant">Showing <span class="font-bold text-primary">1 - 5</span> of <span class="font-bold text-primary">42</span> comments</p>
<div class="flex gap-xs">
<button class="w-10 h-10 rounded-lg flex items-center justify-center bg-surface-container-lowest border border-outline-variant text-on-surface-variant hover:bg-surface-container-low transition-colors">
<span class="material-symbols-outlined">chevron_left</span>
</button>
<button class="w-10 h-10 rounded-lg flex items-center justify-center bg-primary text-on-primary font-bold">1</button>
<button class="w-10 h-10 rounded-lg flex items-center justify-center bg-surface-container-lowest border border-outline-variant text-on-surface-variant hover:bg-surface-container-low transition-colors">2</button>
<button class="w-10 h-10 rounded-lg flex items-center justify-center bg-surface-container-lowest border border-ou-tline-variant text-on-surface-variant hover:bg-surface-container-low transition-colors">3</button>
<button class="w-10 h-10 rounded-lg flex items-center justify-center bg-surface-container-lowest border border-outline-variant text-on-surface-variant hover:bg-surface-container-low transition-colors">
<span class="material-symbols-outlined">chevron_right</span>
</button>
</div>
</div>
</div>
</section>
</main>
<script>
function toggleSubmenu(menuId){

    const allMenus = document.querySelectorAll('.submenu');

    allMenus.forEach(menu => {

        if(menu.id !== menuId){
            menu.style.maxHeight = "0px";
        }

    });

    const currentMenu = document.getElementById(menuId);

    if(currentMenu.style.maxHeight && currentMenu.style.maxHeight !== "0px"){
        currentMenu.style.maxHeight = "0px";
    } else {
        currentMenu.style.maxHeight = currentMenu.scrollHeight + "px";
    }

}
</script>
</body>
</html>