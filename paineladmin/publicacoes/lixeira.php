<?php

include '../php/conection.php';

$limite = 10;

// página atual
$pagina = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;

if($pagina < 1){
    $pagina = 1;
}

// calcular início
$inicio = ($pagina - 1) * $limite;


// contar total de notícias na lixeira
$sqlTotal = "
SELECT COUNT(*) as total
FROM noticias
WHERE deleted_at IS NOT NULL
";

$stmtTotal = $conn->prepare($sqlTotal);
$stmtTotal->execute();

$totalRegistros = $stmtTotal->fetch(PDO::FETCH_ASSOC)['total'];


// calcular total de páginas
$totalPaginas = ceil($totalRegistros / $limite);


// buscar notícias da página atual
$sql = "
SELECT n.*, c.nome_categoria, s.nome_subcategoria
FROM noticias n
LEFT JOIN categorias c ON n.categoria_id = c.id
LEFT JOIN subcategorias s ON n.subcategoria_id = s.id
WHERE n.deleted_at IS NOT NULL
ORDER BY n.id DESC
LIMIT $inicio, $limite
";

$stmt = $conn->prepare($sql);
$stmt->execute();

$noticias = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="pt-BR"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>IPN | Lixeira</title>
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
                    "surface-container-lowest": "#ffffff",
                    "secondary-container": "#e6e1e1",
                    "inverse-surface": "#303030",
                    "surface-container-low": "#f6f3f2",
                    "surface-tint": "#006970",
                    "secondary": "#605e5e",
                    "on-primary-fixed-variant": "#004f54",
                    "on-tertiary": "#ffffff",
                    "primary": "#056d16",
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
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body {
            background-color: #f5f5f5;
        }
    </style>
</head>
<body class="font-body-md text-body-md text-on-surface">
<!-- SideNavBar -->
<aside class="fixed  w-sidebar-width left-0 top-0 bg-on-secondary-fixed dark:bg-inverse-surface border-r border-outline-variant flex flex-col h-full z-50">
<div class="p-6">
<h1 class="font-display-lg text-headline-md font-bold text-white dark:text-primary-container leading-tight">IPN  <p class="inline-block text-sm">PORTAL</p></h1>

</div>
<nav class="flex-1 mt-4">
<a class="text-white dark:text-outline p-4 flex items-center gap-3 hover:bg-on-surface-variant hover:text-on-primary transition-colors duration-150" href="../dashboard.php">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
<span class="font-body-md">Painel Principal</span>
</a>
<ul class="w-full text-white space-y-1">

  <!-- CATEGORIA -->
  <li class="list-none">

    <button
      onclick="toggleSubmenu('submenuCategorias')"
      class="flex items-center justify-between w-full p-4 hover:bg-on-surface-variant transition"
    >
      <div class="flex items-center gap-3">
        <span class="material-symbols-outlined">category</span>
        <span>Categoria</span>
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


  <!-- SUB CATEGORIA -->
  <li class="list-none">

    <button
      onclick="toggleSubmenu('submenuSubcategorias')"
      class="flex items-center justify-between w-full p-4 hover:bg-on-surface-variant transition"
    >
      <div class="flex items-center gap-3">
        <span class="material-symbols-outlined">account_tree</span>
        <span>Sub Categoria</span>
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


  <!-- PUBLICAÇÃO -->
  <li class="list-none">

    <button
      onclick="toggleSubmenu('submenuPublicacoes')"
      class="flex items-center justify-between w-full p-4 bg-slate-300/25 border-l-4 border-green-500 font-bold"
    >
      <div class="flex items-center gap-3">
        <span class="material-symbols-outlined">article</span>
        <span>Publicação</span>
      </div>

      <span id="icon-submenuPublicacoes">⌄</span>
    </button>

    <ul id="submenuPublicacoes" class="max-h-0 overflow-hidden pl-10 transition-all duration-300">
      <li>
        <a href="publications.php" class="block py-2 hover:text-green-500">
          Nova Publicação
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
<div class="p-4 mt-auto">
<a href="../php/controllers/logoutControllers.php" class="text-secondary dark:text-outline p-4 flex items-center gap-3 hover:bg-on-surface-variant hover:text-red-500 transition-colors duration-150" href="#">
<span class="material-symbols-outlined" data-icon="logout">logout</span>
<span class="font-body-md">Sair</span>
</a>
</div>
</aside>
<!-- TopNavBar -->
<header class="sticky top-0 w-full h-header-height z-40 bg-surface dark:bg-surface-dim border-b border-outline-variant flex justify-between items-center px-container-padding ml-sidebar-width" style="width: calc(100% - 260px);">
<div class="flex items-center gap-4 flex-1">
  <h2 class="font-display-lg text-headline-lg text-green-800 mb-2">Lixeira</h2>
<div class="relative w-full max-w-md">
</div>
</div>
<div class="flex items-center gap-stack-md">
<div class="h-8 w-8 rounded-full bg-surface-container-high overflow-hidden border border-outline-variant">
<img alt="User Profile" class="w-full h-full object-cover" data-alt="A professional headshot of a middle-aged male administrator with a confident expression, set against a clean, neutral office background. The lighting is soft and professional, reflecting a corporate leadership aesthetic. The image is crisp and follows a minimalist professional style consistent with a high-end SaaS dashboard." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBAT9VXfFvS0xiBGf8G_h930CXBTaEksIcDwFQhLO1nE9T5JDOKTI7gTF7CEfH6FVjcI2E4iDT5Mevdn4UdNBS39Zo4lWq1x5UfM_h7LtwUAMirOlPpDq2iEq13mnx0X9p2nb9Sd-Vz20SQ92WqNoxpZ01Fbnklv5ihUtltCEvpdS6MDAlfrqtjxC8IMLxvNcAv3VooDbcllxvuf4wMpw06Hs5kLnBqJdWckwsvjdLVuI2bFVkqBBoyOr_n7U1qwQVC4QuGxW77dTw"/>
</div>
</div>
</header>
<!-- Main Content Canvas -->
<main class="ml-sidebar-width p-container-padding min-h-screen">
<!-- Page Header -->
<div class="mb-stack-lg">
<div class="flex items-center gap-2 text-green-800 font-label-md uppercase tracking-wider mb-2">
<span class="material-symbols-outlined text-[18px]" data-icon="delete">delete</span>
<span>Gerenciamento de Resíduos</span>
</div>

<p class="text-secondary max-w-2xl font-body-lg">
                Gerencie as notícias e artigos excluídos recentemente. Você pode restaurar itens para suas categorias originais ou removê-los permanentemente do sistema.
            </p>
</div>
<!-- Dashboard Bento Grid Style for Actions/Stats -->
<div class="grid grid-cols-12 gap-gutter mb-stack-lg">
<div class="col-span-12 lg:col-span-8 bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
<div class="bg-on-secondary-fixed text-white px-6 py-3 flex justify-between items-center">
<h3 class="font-headline-md text-[16px]">Artigos Excluídos</h3>
<div class="flex gap-4">
<button class="text-label-md flex items-center gap-1 hover:text-primary-container transition-colors">
<span class="material-symbols-outlined text-[16px]" data-icon="restore_from_trash">restore_from_trash</span>
                            Restaurar Tudo
                        </button>
<button class="text-label-md flex items-center gap-1 hover:text-error transition-colors">
<span class="material-symbols-outlined text-[16px]" data-icon="delete_forever">delete_forever</span>
                            Esvaziar Lixeira
                        </button>
</div>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low border-b border-outline-variant">
<th class="px-6 py-4 font-label-md text-on-surface-variant uppercase">Título da Notícia</th>
<th class="px-6 py-4 font-label-md text-on-surface-variant uppercase">Categoria</th>
<th class="px-6 py-4 font-label-md text-on-surface-variant uppercase">Subcategoria</th>
<th class="px-6 py-4 font-label-md text-on-surface-variant uppercase text-right">Ações</th>
</tr>
</thead>
<tbody class="divide-y divide-outline-variant">

<?php foreach($noticias as $n): ?>

<tr class="hover:bg-surface-container transition-colors group">

  <td class="px-6 py-4">
    <div class="flex flex-col">
      <span class="font-semibold text-on-surface">
        <?= htmlspecialchars($n['titulo']) ?>
      </span>
      <span class="text-[12px] text-outline">
        ID: <?= $n['id'] ?>
      </span>
    </div>
  </td>

  <td class="px-6 py-4">
    <span class="px-3 py-1 bg-secondary-container text-on-secondary-container rounded-full text-[12px] font-bold">
      <?= htmlspecialchars($n['nome_categoria'] ?? 'Sem categoria') ?>
    </span>
  </td>

  <td class="px-6 py-4 text-secondary">
    <?= htmlspecialchars($n['nome_subcategoria'] ?? '---') ?>
  </td>

  <td class="px-6 py-4 text-right">

    <div class="flex justify-end gap-2">

      <!-- ♻️ RECUPERAR -->
      <a href="restaurar.php?id=<?= $n['id'] ?>"
         class="w-8 h-8 flex items-center justify-center rounded-lg border hover:bg-primary-container transition"
         title="Restaurar">
        <span class="material-symbols-outlined">settings_backup_restore</span>
      </a>

      <!-- ❌ DELETE DEFINITIVO -->
      <a href="excluir-definitivo.php?id=<?= $n['id'] ?>"
         onclick="return confirm('Eliminar definitivamente?')"
         class="w-8 h-8 flex items-center justify-center rounded-lg border hover:bg-red-600 hover:text-white transition"
         title="Eliminar Permanentemente">
        <span class="material-symbols-outlined">delete_forever</span>
      </a>

    </div>

  </td>

</tr>

<?php endforeach; ?>

</tbody>
</table>
</div>
<div class="bg-surface-container-low px-6 py-4 flex items-center justify-between border-t border-outline-variant">
<span class="text-label-md text-secondary"><?php

$inicioMostrado = ($pagina - 1) * $limite + 1;

$fimMostrado = min($pagina * $limite, $totalRegistros);

?><?php echo $inicioMostrado; ?> - <?php echo $fimMostrado; ?> de <?php echo $totalRegistros; ?> itens</span>
<div class="flex gap-2">
<div class="px-6 py-4 bg-surface-container-low flex justify-between items-center border-t border-outline-variant">

    <p>
        Mostrando 
        <?= $inicioMostrado ?> - <?= $fimMostrado ?>
        de <?= $totalRegistros ?> resultados
    </p>


    <div class="flex gap-2">

        <!-- anterior -->
        <?php if($pagina > 1): ?>
            <a href="?pagina=<?= $pagina - 1 ?>"
               class="px-4 py-2 border rounded-lg">
                Anterior
            </a>
        <?php endif; ?>


        <!-- próxima -->
        <?php if($pagina < $totalPaginas): ?>
            <a href="?pagina=<?= $pagina + 1 ?>"
               class="px-4 py-2 border rounded-lg">
                Próxima
            </a>
        <?php endif; ?>

    </div>

</div>
</div>
</div>
</div>
<div class="col-span-12 lg:col-span-4 flex flex-col gap-gutter">
</div>
</div>
</main>
<!-- Footer -->
<footer class="ml-sidebar-width flex justify-center gap-gutter w-full py-4 text-center bg-surface-container-low dark:bg-surface-container-highest border-t border-outline-variant">
<p class="font-body-md text-body-md text-on-surface-variant">2026 © IPN-Todos os direitos reservados</p>
<div class="flex gap-4">
<a class="text-secondary font-body-md hover:underline hover:text-primary transition-colors" href="#">Privacidade</a>
<a class="text-secondary font-body-md hover:underline hover:text-primary transition-colors" href="#">Termos</a>
<a class="text-secondary font-body-md hover:underline hover:text-primary transition-colors" href="#">Suporte</a>
</div>
</footer>
<script>
function toggleSubmenu(id) {

    let submenu = document.getElementById(id);
    let icon = document.getElementById("icon-" + id);

    // fechar todos os outros
    document.querySelectorAll("ul[id^='submenu']").forEach(menu => {
        
        if(menu.id !== id){
            menu.style.maxHeight = "0px";

            let otherIcon = document.getElementById("icon-" + menu.id);

            if(otherIcon){
                otherIcon.textContent = "⌄";
            }
        }

    });

    // abrir ou fechar atual
    if(submenu.style.maxHeight && submenu.style.maxHeight !== "0px"){
        
        submenu.style.maxHeight = "0px";
        icon.textContent = "⌄";

    } else {

        submenu.style.maxHeight = submenu.scrollHeight + "px";
        icon.textContent = "⌃";

    }

}
</script>
</body>
</html>