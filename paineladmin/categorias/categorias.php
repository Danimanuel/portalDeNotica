<?php
session_start();

if(!isset($_SESSION['administrador_id'])){
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>

<html class="light" lang="es"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&amp;display=swap" rel="stylesheet"/>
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
                    "primary": "#091426",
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
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>
<body class="bg-background font-body-md text-on-background">
<!-- SideNavBar Shell -->
<aside class="fixed left-0 top-0  w-sidebar-width bg-primary-container dark:bg-primary flex flex-col h-full overflow-y-auto">
<!-- Brand Header -->
<div class="p-lg flex flex-col gap-base">
<div class="flex items-center gap-md">


<h1 class="text-h3 font-h3 font-bold text-white dark:text-primary-fixed">IPN Portal</h1>
</div>

</div>
<!-- Main Navigation -->
<nav class="flex-grow py-md">
<!-- Panel -->
<a class="flex items-center gap-md py-md px-lg text-white hover:bg-slate-300/25  duration-200 scale-100 active:scale-95 transition-transform" href="../dashboard.php">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
<span class="font-body-md text-body-md ">Paniel</span>
</a>
  <li class="list-none">
  <!---Botao usuarios----> 

    <button
    onclick="toggleSubmenu('submenuCategorias')"
    class="flex items-center justify-between w-full border-l-4 border-secondary text-green-400 bg-surface-container-highest/10 gap-md py-md px-lg   transition-colors duration-200"
  
    <div class="flex items-center gap-md">
      <span class="material-symbols-outlined">category</span>
      <span class="font-medium">Categorias</span>
    </div>

    <span id="icon-submenuCategorias">⌄</span>
  </button>
  <li>
 <li class="list-none">

  <!-- Botão principal --> 
  <button
    onclick="toggleSubmenu('submenuCategorias')"
    class="flex items-center justify-between w-full border-l-4 border-secondary text-green-400 bg-surface-container-highest/10 gap-md py-md px-lg   transition-colors duration-200"
  
    <div class="flex items-center gap-md">
      <span class="material-symbols-outlined">category</span>
      <span class="font-medium">Categorias</span>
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

    <div class="flex items-center gap-md">
      <span class="material-symbols-outlined" data-icon="account_tree">
        account_tree
      </span>

      <span class="font-body-md">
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
    <div class="flex items-center gap-md">
      <span class="material-symbols-outlined">newspaper</span>
      <span class="font-body-md">Publicações</span>
    </div>

    <span id="icon-submenuPublicacoes">⌄</span>
  </button>

  <!-- Submenu -->
  <ul
    id="submenuPublicacoes"
    class="max-h-0 overflow-hidden pl-10 transition-all duration-300"
  > pausar vai
    <li>
      <a href="../publicacoes/adicionar.php" class="block text-white py-2 hover:text-green-400 transition">
        Adicionar Publicação
      </a>
    </li>

    <li>
      <a href="../publicacoes/gerenciar.php" class="block text-white py-2 hover:text-green-400 transition">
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
    class="flex items-center justify-between w-full gap-md py-md px-lg text-white hover:bg-slate-300/25 transition-colors duration-200"
  >
    <div class="flex items-center gap-md">
      <span class="material-symbols-outlined">comment</span>
      <span class="font-body-md">Comentários</span>
    </div>

    <span id="icon-submenuComentarios">⌄</span>
  </button>

  <!-- Submenu -->
  <ul
    id="submenuComentarios"
    class="max-h-0 overflow-hidden pl-10 transition-all duration-300"
  >
    <li>
      <a href="../comments/comentario.php" class="block text-white py-2 hover:text-green-400 transition">
        Gerenciar Comentários
      </a>
    </li>
  </ul>

</li>
<!-- Footer Navigation -->
<div class="mt-[25rem] py-md">

<a class="flex items-center gap-md py-md px-lg text-on-primary-container/70 hover:text-red-500 hover:bg-surface-container-highest/5 transition-colors duration-200" href="#">
<span class="material-symbols-outlined" data-icon="logout">logout</span>
<span class="font-body-md text-body-md">Logout</span>
</a>
</div>
</aside>
<!-- Content Area Container -->
<div class="ml-[260px] min-h-screen flex flex-col">
<!-- TopAppBar Shell -->
<header class="fixed top-0 right-0 w-[calc(100%-260px)]  z-40 bg-surface/95 backdrop-blur-md flex justify-between items-center h-xl p-9 border-b border-outline-variant dark:border-outline shadow-sm dark:shadow-none">
<div class="flex items-center m-9 gap-lg">
<h2 class="font-h1 text-h1 m-9  text-green-900">Nova Categoria</h2>
</div>
<div class="flex items-center gap-lg">

<div class="flex items-center gap-sm border-l border-outline-variant pl-lg">
<img alt="Administrator Profile" class="w-md h-md rounded-full bg-surface-container-highest object-cover" data-alt="A professional headshot of a corporate administrator in a clean office setting, featuring neutral tones, soft professional lighting, and a focused, reliable atmosphere consistent with high-end management software." src="https://lh3.googleusercontent.com/aida-public/AB6AXuB2Y_RvIcK-Xv2qQUEyPmnj0ILI3LclPeQ37vnEafWoXLZFRHJ_iSfgiygGzomYK2vb6kxBQ0JfzueiV3lKEoBKXlustpUyUX4Ib7b0mSwkUcAyf6lPLxbcjaCO7fIIS-w6-OsEGExFsFXH92H2vsgFlzERUU0JGOV0sO6wpvkg7N9htOcd-ZYq2aVwCmbOZQXUd9nszsrvm6-6mjtRAcSYBsvohmFl90PvlEcAPgQC75PgYRiBm2Nkg1Jh4AUanDNI_yGxn7Vfx2M"/>
<span class="font-body-md text-body-md font-bold text-primary">Admin</span>
</div>
</div>
</header>
<!-- Main Content Canvas -->
<main class="mt-xl p-xl flex-grow bg-background">
<!-- Header Section -->
<div class="mb-lg flex justify-between items-end">
<div>
<nav class="flex items-center gap-xs text-on-surface-variant mb-xs">

</nav>


</div>
</div>
<!-- Form Layout: Asymmetric Bento Style -->
<div class="grid grid-cols-12 gap-lg">
<!-- Main Form Card -->
<div class="col-span-8 bg-surface-container-lowest border border-outline-variant rounded-xl p-xl shadow-[0_1px_3px_0_rgba(0,0,0,0.05),0_1px_2px_0_rgba(0,0,0,0.03)]">
        <div 
    id="notification"
    class="hidden fixed top-5 right-5 bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-all"
>
    Categoria adicionada com sucesso!
</div>
<form class="flex flex-col gap-lg" action="../php/ad-categorias.php" method="post">
<!-- Field Group: Name -->
<div class="flex flex-col gap-xs">
<label class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider" for="category-name">Nome da Categoria</label>
<input class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg p-md focus:ring-2 focus:ring-primary/50 focus:border-primary outline-none transition-all font-body-lg text-body-lg" id="category-name" name="ad-categorias" placeholder="Ex: Política" required="" type="text"/>
<p class="text-on-surface-variant/60 font-body-md text-[12px]">Este nome aparecerá publicamente no menu de navegação do portal.</p>
</div>
<!-- Field Group: Description -->
<div class="flex flex-col gap-xs">
        <label class="font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider" for="category-desc">Descrição</label>
        <textarea class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg p-md focus:ring-2 focus:ring-primary/50 focus:border-primary outline-none transition-all font-body-lg text-body-lg resize-none" id="category-desc" name="description" placeholder="Breve descrição da categoria..." rows="6"></textarea>
        <div class="flex justify-between">
        <p class="text-on-surface-variant/60 font-body-md text-[12px]">Use uma descrição clara para auxiliar os moderadores de conteúdo.</p>
        <span class="text-on-surface-variant/40 font-body-md text-[12px]">0 / 500</span>
        </div>
        </div>
        <!-- Submit Section -->
        <div class="mt-md pt-lg border-t border-outline-variant flex items-center justify-between">
        <button class="text-on-surface-variant font-body-md font-bold hover:text-primary transition-colors" type="reset" >
                                        Descartar Alterações
                                    </button>
        <button class="bg-secondary text-white px-xl py-md rounded-lg font-body-lg text-body-lg font-bold hover:opacity-90 shadow-sm transition-all flex items-center gap-md" type="submit" name="submit">
        <span class="material-symbols-outlined" data-icon="check_circle">check_circle</span>
                                        Salvar Categoria
                                    </button>

</div>
</form>
</div>
<!-- Contextual Sidebar / Preview Card -->
<div class="col-span-4 flex flex-col gap-lg">
<!-- Guidelines Card -->
<div class="bg-primary-container text-on-primary-container p-lg rounded-xl shadow-lg relative overflow-hidden">
<div class="relative z-10">
<h3 class="font-h3 text-h3 mb-md flex items-center gap-xs">
<span class="material-symbols-outlined" data-icon="info">info</span>
                                Diretrizes
                            </h3>
<ul class="flex flex-col gap-md font-body-md text-body-md opacity-90">
<li class="flex gap-sm">
<span class="material-symbols-outlined text-secondary-fixed text-sm" data-icon="done">done</span>
<span>Nomes curtos e objetivos (1-2 palavras) funcionam melhor.</span>
</li>
<li class="flex gap-sm">
<span class="material-symbols-outlined text-secondary-fixed text-sm" data-icon="done">done</span>
<span>Evite caracteres especiais ou emojis no título.</span>
</li>
<li class="flex gap-sm">
<span class="material-symbols-outlined text-secondary-fixed text-sm" data-icon="done">done</span>
<span>As categorias podem ser reorganizadas após a criação.</span>
</li>
</ul>
</div>
<!-- Abstract background element -->
<div class="absolute -bottom-xl -right-xl w-40 h-40 bg-secondary/10 rounded-full blur-3xl"></div>
</div>
<!-- Visual Preview Card -->
<div class="bg-surface-container-low border border-outline-variant rounded-xl p-lg flex flex-col gap-md">
<span class="font-label-caps text-label-caps text-on-surface-variant uppercase">Visualização Prévia</span>
<div class="bg-white p-lg rounded-lg border border-outline-variant flex flex-col gap-sm">
<div class="w-fit bg-secondary-container/30 text-secondary px-sm py-xs rounded-full font-label-caps text-[10px] uppercase font-bold tracking-widest">
                                TAG DA CATEGORIA
                            </div>
<h4 class="font-h3 text-h3 text-primary" id="preview-title">Ex: Política</h4>
<p class="font-body-md text-on-surface-variant line-clamp-2" id="preview-desc">A descrição aparecerá aqui para dar contexto aos leitores do portal.</p>
<div class="h-[1px] bg-outline-variant w-full my-xs"></div>
<div class="flex gap-md">
<div class="w-12 h-2 bg-surface-container rounded-full"></div>
<div class="w-20 h-2 bg-surface-container rounded-full"></div>
</div>
</div>
<p class="font-body-md text-[11px] text-on-surface-variant italic text-center">Este é um exemplo de como o card de categoria aparecerá no front-end.</p>
</div>
</div>
</div>
<!-- System Stats Section (Subtle Footer) -->
<div class="mt-xl grid grid-cols-4 gap-lg">


</div>
</main>
</div>
<script>
    const params = new URLSearchParams(window.location.search);
    const notification = document.getElementById("notification");

    if(params.get("success") === "1"){
        
        notification.classList.remove("hidden");

        setTimeout(() => {
            notification.classList.add("hidden");
        }, 3000);

        // Limpar URL
        window.history.replaceState({}, document.title, window.location.pathname);
    }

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