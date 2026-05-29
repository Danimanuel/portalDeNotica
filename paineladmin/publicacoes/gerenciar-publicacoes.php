<?php
session_start();

if(!isset($_SESSION['administrador_id'])){
    header("Location: index.php");
    exit();
}
include '../php/conection.php';

$sqlTotal = "SELECT COUNT(*) AS total FROM noticias WHERE ativo = 1";
$stmtTotal = $conn->prepare($sqlTotal);
$stmtTotal->execute();
$totalPosts = $stmtTotal->fetch(PDO::FETCH_ASSOC)['total'];


$sql = "
SELECT n.id, n.titulo, n.imagem, n.categoria_id, n.subcategoria_id,
       c.nome_categoria, s.nome_subcategoria
FROM noticias n
LEFT JOIN categorias c ON n.categoria_id = c.id
LEFT JOIN subcategorias s ON n.subcategoria_id = s.id
WHERE n.ativo = 1 AND n.deleted_at IS NULL
ORDER BY n.id DESC
";

$stmt = $conn->prepare($sql);
$stmt->execute();
$noticias = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="pt-BR"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-surface-variant": "#3b494b",
                        "on-primary": "#ffffff",
                        "tertiary-fixed": "#ffdad8",
                        "surface-bright": "#fbf9f8",
                        "on-error": "#ffffff",
                        "on-tertiary-container": "#a9363a",
                        "on-secondary-fixed": "#1e293b",
                        "secondary-fixed-dim": "#c9c6c5",
                        "background": "#fbf9f8",
                        "tertiary-container": "#ffcecc",
                        "on-secondary-fixed-variant": "#484646",
                        "error-container": "#ffdad6",
                        "primary-container": "#00f0ff",
                        "secondary-container": "#e6e1e1",
                        "inverse-surface": "#303030",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#f6f3f2",
                        "surface-tint": "#006970",
                        "secondary": "#605e5e",
                        "on-primary-fixed-variant": "#004f54",
                        "on-tertiary": "#ffffff",
                        "primary": "#006970",
                        "on-secondary-container": "#666464",
                        "on-surface": "#1b1c1c",
                        "tertiary-fixed-dim": "#ffb3b0",
                        "surface-container-high": "#eae8e7",
                        "surface": "#fbf9f8",
                        "on-primary-fixed": "#002022",
                        "on-error-container": "#93000a",
                        "on-tertiary-fixed-variant": "#881d24",
                        "inverse-on-surface": "#f3f0f0",
                        "primary-fixed": "#7df4ff",
                        "outline": "#6a7a7b",
                        "inverse-primary": "#00dbe9",
                        "surface-variant": "#e4e2e1",
                        "error": "#ba1a1a",
                        "on-background": "#1b1c1c",
                        "surface-dim": "#dcd9d9",
                        "surface-container": "#f0eded",
                        "secondary-fixed": "#e6e1e1",
                        "on-primary-container": "#006970",
                        "surface-container-highest": "#e4e2e1",
                        "tertiary": "#a83639",
                        "on-secondary": "#ffffff",
                        "outline-variant": "#b9cacb",
                        "primary-fixed-dim": "#00dbe9",
                        "on-tertiary-fixed": "#410006"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "gutter": "24px",
                        "stack-lg": "24px",
                        "header-height": "64px",
                        "container-padding": "32px",
                        "stack-md": "16px",
                        "sidebar-width": "260px",
                        "stack-sm": "8px"
                    },
                    "fontFamily": {
                        "display-lg": ["Sora"],
                        "label-md": ["Sora"],
                        "headline-lg": ["Sora"],
                        "headline-md": ["Sora"],
                        "body-lg": ["Sora"],
                        "button": ["Sora"],
                        "body-md": ["Sora"]
                    },
                    "fontSize": {
                        "display-lg": ["40px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "label-md": ["12px", {"lineHeight": "1", "letterSpacing": "0.05em", "fontWeight": "600"}],
                        "headline-lg": ["28px", {"lineHeight": "1.3", "fontWeight": "600"}],
                        "headline-md": ["20px", {"lineHeight": "1.4", "fontWeight": "600"}],
                        "body-lg": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "button": ["14px", {"lineHeight": "1", "fontWeight": "600"}],
                        "body-md": ["14px", {"lineHeight": "1.5", "fontWeight": "400"}]
                    }
                },
            },
        }
    </script>
<style>
        body { font-family: 'Sora', sans-serif; background-color: #f5f5f5; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .sidebar-active-indicator { position: absolute; left: 0; width: 4px; height: 100%; background-color: #00f0ff; }
    </style>
</head>
<body class="bg-background text-on-surface">
<!-- SideNavBar -->
<aside class="fixed h-full w-sidebar-width left-0 top-0 bg-on-secondary-fixed dark:bg-inverse-surface border-r border-outline-variant flex flex-col z-50">
<div class="p-6 flex flex-col gap-2">
<h1 class="font-display-lg text-headline-md font-bold text-white">IPN  <p class=" inline-block text-sm">PORTAL</p> </h1>

</div>
<nav class="flex-1 mt-4 ">
<a class=" text-white dark:text-outline p-4 flex items-center gap-3 hover:bg-on-surface-variant hover:text-on-primary transition-colors duration-150" href="../dashboard.php">
<span class="material-symbols-outlined" data-icon="dashboard" >dashboard</span>
<span class="font-body-md  text-white">Painel Principal</span>
</a>
<ul class="w-full text-white space-y-1">

  <!-- CATEGORIAS -->
  <li class="list-none">

    <button
      onclick="toggleSubmenu('submenuCategorias')"
      class="flex items-center justify-between w-full p-4 hover:bg-on-surface-variant transition"
    >
      <div class="flex items-center gap-3">
        <span class="material-symbols-outlined">category</span>
        <span>Categorias</span>
      </div>

      <span id="icon-submenuCategorias">⌄</span>
    </button>

    <ul id="submenuCategorias" class="max-h-0 overflow-hidden pl-10 transition-all duration-300">
      <li>
        <a href="../categorias/categorias.php" class="block py-2 hover:text-green-500">
          Nova Categoria
        </a>
      </li>

      <li>
        <a href="../categorias/gerenciar-categorias.php" class="block py-2 hover:text-green-500">
          Gerenciar Categorias
        </a>
      </li>
    </ul>

  </li>

  <!-- SUBCATEGORIAS -->
  <li class="list-none">

    <button
      onclick="toggleSubmenu('submenuSubcategorias')"
      class="flex items-center justify-between w-full p-4 hover:bg-on-surface-variant transition"
    >
      <div class="flex items-center gap-3">
        <span class="material-symbols-outlined">account_tree</span>
        <span>Subcategorias</span>
      </div>

      <span id="icon-submenuSubcategorias">⌄</span>
    </button>

    <ul id="submenuSubcategorias" class="max-h-0 overflow-hidden pl-10 transition-all duration-300">
      <li>
        <a href="../subcategorias/ad-subcategorias.php" class="block py-2 hover:text-green-500">
          Nova Subcategoria
        </a>
      </li>

      <li>
        <a href="../subcategorias/gerenciar-subcategorias.php" class="block py-2 hover:text-green-500">
          Gerenciar Subcategorias
        </a>
      </li>
    </ul>

  </li>

  <!-- PUBLICAÇÕES -->
  <li class="list-none">

    <button
      onclick="toggleSubmenu('submenuPublicacoes')"
      class="flex items-center justify-between w-full p-4 bg-slate-300/25 border-l-4 border-green-500 font-bold"
    >
      <div class="flex items-center gap-3">
        <span class="material-symbols-outlined">article</span>
        <span>Publicações</span>
      </div>

      <span id="icon-submenuPublicacoes">⌄</span>
    </button>

    <ul id="submenuPublicacoes" class="max-h-0 overflow-hidden pl-10 transition-all duration-300">
      <li>
        <a href="publications.php" class="block py-2 hover:text-green-500">
          Adicionar Publicação
        </a>
      </li>

      <li>
        <a href="gerenciar-publicacoes.php" class="block py-2 hover:text-green-500">
          Gerenciar Publicações
        </a>
      </li>

      <li>
        <a href="lixeira.php" class="block py-2 hover:text-green-500">
          Lixeira
        </a>
      </li>
    </ul>

  </li>

  <!-- COMENTÁRIOS -->
  <li class="list-none">

    <button
      onclick="toggleSubmenu('submenuComentarios')"
      class="flex items-center justify-between w-full p-4 hover:bg-on-surface-variant transition"
    >
      <div class="flex items-center gap-3">
        <span class="material-symbols-outlined">comment</span>
        <span>Comentários</span>
      </div>

      <span id="icon-submenuComentarios">⌄</span>
    </button>

    <ul id="submenuComentarios" class="max-h-0 overflow-hidden pl-10 transition-all duration-300">
     
      <li>
        <a href="../comments/comentario.php" class="block py-2 hover:text-green-500">
          Gerenciar Comentários
        </a>
      </li>
    </ul>

  </li>

</ul>
</nav>
<div class="p-4 border-t border-on-secondary-fixed-variant">
<a class="text-secondary dark:text-outline p-4 flex items-center gap-3 hover:text-error transition-colors" href="#">
<span class="material-symbols-outlined" data-icon="logout">logout</span>
<span class="font-body-md text-body-md">Sair</span>
</a>
</div>
</aside>
<!-- Main Content Shell -->
<div class="ml-sidebar-width flex flex-col min-h-screen">
<!-- TopNavBar -->
<header class="sticky top-0 w-full h-header-height z-40 bg-surface dark:bg-surface-dim border-b border-outline-variant flex justify-between items-center px-container-padding">
<div class="flex items-center gap-4 flex-1">
<div class="relative w-full max-w-md">

<h2 class="font-headline-lg text-headline-lg text-green-800">Gerenciar Posts</h2>
</div>
</div>
<div class="flex items-center gap-6">
<div class="flex items-center gap-3 border-l border-outline-variant pl-6">
<div class="text-right">
<p class="font-label-md text-label-md text-on-surface">Adminstrador</p>

</div>
<img alt="User Profile" class="w-10 h-10 rounded-full border-2 border-green-500" data-alt="Professional corporate headshot of a smiling middle-aged man with dark hair in a clean, high-key office environment. The lighting is soft and professional, reflecting a modern corporate SaaS aesthetic with bright whites and subtle cyan highlights in the background. The mood is trustworthy and authoritative." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDffiuV9_PKu6EbEioR1nRtCUieaDXggLgrrJpsJwmDVT7tPQzjSDASi0U6WsPuEQrycJwayBMXi3O9wyTkQtDwqFIL5grmL0OBUqC0OOZsWJz4s-NBQfgB23NOPLBbpQdzguGszlLzawicpUFBtcvMzVOV6ppRKl0gboZeVifUZ0s5uNp2KdzyUW6hX0pMwKF2gCDgTpOAADgaSsxUxaipJP0zNyloqPmZLXtx70E3fC4n7n5o411_LaGumZYx6rJXbEyqiORCCbI"/>
</div>
</div>
</header>
<!-- Content Canvas -->
<main class="flex-1 p-container-padding">
<div class="flex justify-between items-center mb-stack-lg">
<div>
<p class="font-body-md text-body-md text-on-surface-variant">Visualize e organize todas as publicações do portal.</p>
</div>
<a  href="publications.php" class="bg-green-800 text-white px-6 py-3 rounded-lg font-button flex items-center gap-2 hover:bg-green-700 transition-colors shadow-sm">
<span class="material-symbols-outlined" data-icon="add">add</span>
                    Novo Post
</a>
</div>
<!-- Bento-style Dashboard Stats (Visual context) -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter mb-stack-lg">
<div class="bg-white p-6 rounded-xl border border-outline-variant flex items-center gap-4">
<div class="w-12 h-12 rounded-lg bg-primary-container/20 flex items-center justify-center text-primary">
<span class="material-symbols-outlined" data-icon="article">article</span>
</div>
<div>
<p class="text-label-md font-label-md text-outline">TOTAL DE POSTS</p>
<p class="text-headline-md font-headline-md">
    <?= $totalPosts ?>
</p>
</div>
</div>
<div class=" p-6 rounded-xl  flex items-center gap-4">

<div>

</div>
</div>
</div>
<!-- Table Container -->
<div class="bg-white rounded-xl border border-outline-variant overflow-hidden">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead class="bg-on-secondary-fixed text-white">
<tr>
<th class="px-6 py-4 font-button text-button uppercase tracking-wider">Título</th>
<th class="px-6 py-4 font-button text-button uppercase tracking-wider">Categoria</th>
<th class="px-6 py-4 font-button text-button uppercase tracking-wider">Subcategoria</th>
<th class="px-6 py-4 font-button text-button uppercase tracking-wider text-right">Ações</th>
</tr>
</thead>
<tbody class="divide-y divide-outline-variant">

<?php foreach($noticias as $n): ?>

<tr class="hover:bg-surface-container-low transition-colors group">

    <!-- TÍTULO -->
    <td class="px-6 py-5">
        <div class="flex items-center gap-3">

            <div class="w-10 h-10 rounded bg-surface-container overflow-hidden">
                <?php if($n['imagem']): ?>
                    <img src="../uploads/<?= $n['imagem'] ?>" class="w-full h-full object-cover">
                <?php endif; ?>
            </div>

            <span class="font-semibold">
                <?= htmlspecialchars($n['titulo']) ?>
            </span>

        </div>
    </td>

    <!-- CATEGORIA -->
    <td class="px-6 py-5">
        <span class="px-3 py-1 rounded-full bg-secondary-container">
            <?= htmlspecialchars($n['nome_categoria']) ?>
        </span>
    </td>

    <!-- SUBCATEGORIA -->
    <td class="px-6 py-5">
        <?= htmlspecialchars($n['nome_subcategoria']) ?>
    </td>

    <!-- AÇÕES -->
    <td class="px-6 py-5 text-right">

        <div class="flex justify-end gap-2">

            <!-- EDITAR -->
            <a href="editar.php?id=<?= $n['id'] ?>"
               class="p-2 hover:text-primary hover:bg-primary-container/10 rounded-lg">
                <span class="material-symbols-outlined">edit</span>
            </a>

            <!-- ELIMINAR -->
            <a href="eliminar.php?id=<?= $n['id'] ?>"
               onclick="return confirm('Tens certeza que queres eliminar?')"
               class="p-2 hover:text-error hover:bg-error-container/10 rounded-lg">
                <span class="material-symbols-outlined">delete</span>
            </a>

        </div>

    </td>

</tr>

<?php endforeach; ?>

</tbody>
</table>
</div>
<!-- Pagination -->
<div class="px-6 py-4 bg-surface-container-low flex justify-between items-center border-t border-outline-variant">
<p class="font-body-md text-body-md text-on-surface-variant">Mostrando 1-10 de 1.284 resultados</p>
<div class="flex gap-2">
<button class="px-4 py-2 border border-outline-variant rounded-lg font-button text-button hover:bg-white transition-colors disabled:opacity-50" disabled="">Anterior</button>
<button class="px-4 py-2 border border-outline-variant rounded-lg font-button text-button hover:bg-white transition-colors">Próxima</button>
</div>
</div>
</div>
</main>
<!-- Footer -->
<footer class="w-full py-4 text-center bg-surface-container-low dark:bg-surface-container-highest border-t border-outline-variant flex justify-center gap-gutter">
<p class="font-body-md text-body-md text-on-surface-variant">2026 © IPN-Todos os direitos reservados</p>
<div class="flex gap-4">
<a class="font-body-md text-body-md text-secondary hover:underline" href="#">Privacidade</a>
<a class="font-body-md text-body-md text-secondary hover:underline" href="#">Termos</a>
<a class="font-body-md text-body-md text-secondary hover:underline" href="#">Suporte</a>
</div>
</footer>
</div>
<script>

function toggleSubmenu(id) {
    let submenu = document.getElementById(id);
    let icon = document.getElementById("icon-" + id);

    if (submenu.style.maxHeight && submenu.style.maxHeight !== "0px") {
        submenu.style.maxHeight = "0px";
        if (icon) icon.textContent = "⌄";
    } else {
        submenu.style.maxHeight = submenu.scrollHeight + "px";
        if (icon) icon.textContent = "⌃";
    }

    // fecha outros menus
    document.querySelectorAll("ul[id^='submenu']").forEach(menu => {
        if (menu.id !== id) {
            menu.style.maxHeight = "0px";
        }
    });
}
</script>
</body>
</html>