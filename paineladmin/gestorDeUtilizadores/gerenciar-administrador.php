<?php
session_start();
include '../php/conection.php';

if (strlen($_SESSION['administrador_id']) == 0) {
    header('location:index.php');
    exit();
}

/* =========================
   MENSAGENS
========================= */
$msg = "";
$err = "";

/* =========================
   AÇÕES
========================= */

// Lixeira (soft delete)
if (isset($_GET['action']) && $_GET['action'] == 'del' && isset($_GET['rid'])) {
    $id = intval($_GET['rid']);
    $conn->query("UPDATE administradores SET ativo = 0 WHERE id = $id");
    $msg = "Administrador movido para a lixeira.";
}

// Restaurar
if (isset($_GET['action']) && $_GET['action'] == 'restore' && isset($_GET['rid'])) {
    $id = intval($_GET['rid']);
    $conn->query("UPDATE administradores SET ativo = 1 WHERE id = $id");
    $msg = "Administrador restaurado com sucesso!";
}

// Eliminar permanente
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['rid'])) {
    $id = intval($_GET['rid']);
    $conn->query("DELETE FROM administradores WHERE id = $id");
    $msg = "Administrador eliminado permanentemente.";
}

/* =========================
   LISTAGEM
========================= */

// ativos
$adminsAtivos = $conn->query("SELECT * FROM administradores WHERE ativo = 1 ORDER BY id DESC");

// lixeira
$adminsLixeira = $conn->query("SELECT * FROM administradores WHERE ativo = 0 ORDER BY id DESC");
?>

<!DOCTYPE html><html class="light" lang="pt-PT"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>IPN Portal | Gerenciar Administradores</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Hanken+Grotesk:wght@600;700;800&amp;family=JetBrains+Mono&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "tertiary-fixed": "#65fade",
                        "inverse-surface": "#1e293b",
                        "on-secondary-fixed-variant": "#41474e",
                        "on-tertiary-container": "#f4fffa",
                        "on-secondary-container": "#5f656c",
                        "tertiary-container": "#008471",
                        "on-surface": "#191c1d",
                        "on-primary": "#ffffff",
                        "primary-fixed-dim": "#a3c9ff",
                        "surface-container-high": "#e7e8e9",
                        "on-error-container": "#93000a",
                        "surface-container-highest": "#e1e3e4",
                        "on-tertiary-fixed": "#00201b",
                        "surface-container": "#edeeef",
                        "error-container": "#ffdad6",
                        "surface-bright": "#f8f9fa",
                        "on-tertiary": "#ffffff",
                        "surface-dim": "#d9dadb",
                        "on-primary-fixed": "#001c39",
                        "secondary-fixed-dim": "#c1c7ce",
                        "surface": "#f8f9fa",
                        "tertiary": "#006859",
                        "on-primary-fixed-variant": "#004883",
                        "primary-container": "#0076d1",
                        "secondary-fixed": "#dde3eb",
                        "surface-container-low": "#f3f4f5",
                        "secondary": "#595f65",
                        "primary-fixed": "#d3e3ff",
                        "background": "#f8f9fa",
                        "on-primary-container": "#fdfcff",
                        "outline-variant": "#c0c7d5",
                        "outline": "#707785",
                        "on-surface-variant": "#404753",
                        "inverse-on-surface": "#f0f1f2",
                        "error": "#ba1a1a",
                        "surface-variant": "#e1e3e4",
                        "primary": "#005da7",
                        "on-error": "#ffffff",
                        "on-background": "#191c1d",
                        "secondary-container": "#dde3eb",
                        "inverse-primary": "#a3c9ff",
                        "on-tertiary-fixed-variant": "#005045",
                        "tertiary-fixed-dim": "#41ddc2",
                        "surface-tint": "#0060ab",
                        "on-secondary-fixed": "#161c22",
                        "on-secondary": "#ffffff"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "section-margin": "2.5rem",
                        "container-padding": "2rem",
                        "table-cell-padding": "1rem 1.5rem",
                        "element-gap": "1rem",
                        "sidebar-width": "260px"
                    },
                    "fontFamily": {
                        "title-sm": ["Hanken Grotesk"],
                        "headline-md": ["Hanken Grotesk"],
                        "body-md": ["Inter"],
                        "code-sm": ["JetBrains Mono"],
                        "display-lg": ["Hanken Grotesk"],
                        "body-sm": ["Inter"],
                        "label-caps": ["Inter"]
                    },
                    "fontSize": {
                        "title-sm": ["18px", {"lineHeight": "1.4", "fontWeight": "600"}],
                        "headline-md": ["24px", {"lineHeight": "1.3", "fontWeight": "600"}],
                        "body-md": ["14px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "code-sm": ["12px", {"lineHeight": "1.4", "fontWeight": "400"}],
                        "display-lg": ["32px", {"lineHeight": "1.2", "fontWeight": "700"}],
                        "body-sm": ["13px", {"lineHeight": "1.5", "fontWeight": "400"}],
                        "label-caps": ["11px", {"lineHeight": "1", "letterSpacing": "0.05em", "fontWeight": "700"}]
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
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar-indicator {
            position: absolute;
            left: 0;
            width: 4px;
            height: 100%;
            background-color: #005da7;
        }
        .bento-card {
            background-color: #ffffff;
            border: 1px solid #e9ecef;
            border-radius: 0.25rem;
            transition: all 0.2s ease;
        }
    </style>
</head>
<body class="text-on-surface">
<!-- SideNavBar (Execution from JSON) -->
<aside class="fixed left-0 top-0 h-screen w-[260px] bg-inverse-surface dark:bg-on-secondary-fixed-variant border-r border-outline-variant flex flex-col z-50">
<div class="p-6">
<h1 class="font-title-sm text-title-sm font-bold text-on-primary">IPN Portal</h1>

</div>
<nav class="flex-1 flex flex-col">

  <!-- Dashboard -->
  <a
    class="flex items-center gap-3 px-4 py-3 text-on-primary-container hover:text-on-primary hover:bg-primary-container/50 transition-colors font-label-md text-label-md"
    href="#"
  >
    <span class="material-symbols-outlined">dashboard</span>
    Painel Principal
  </a>

  <!-- Usuários -->
  <li class="list-none">
    <button
      onclick="toggleSubmenu('submenuUsuarios')"
      class="flex items-center gap-3 px-4 py-3 text-on-primary-container hover:text-on-primary hover:bg-primary-container/50 transition-colors font-label-md text-label-md"
    >
      <span class="material-symbols-outlined">group</span>
      Usuários
    </button>

    <ul
      id="submenuUsuarios"
      class="max-h-0 overflow-hidden text-white pl-20 transition-all duration-300"
    >
      <li>
        <a href="gerenciar-administrador.php" class="block py-2 hover:text-green-600 transition">
          Gerenciar Usuários
        </a>
      </li>
      <li>
        <a href="ad-administrador.php" class="block py-2 hover:text-green-600 transition">
          Adicionar Usuário
        </a>
      </li>
    </ul>
  </li>

  <!-- Categorias -->
  <li class="list-none">
    <button
      onclick="toggleSubmenu('submenuCategorias')"
      class="flex items-center gap-3 px-4 py-3 text-on-primary-container hover:text-on-primary hover:bg-primary-container/50 transition-colors font-label-md text-label-md"
    >
      <span class="material-symbols-outlined">category</span>
      Categorias
    </button>

    <ul
      id="submenuCategorias"
      class="max-h-0 overflow-hidden text-white pl-20 transition-all duration-300"
    >
      <li>
        <a href="../categorias/gerenciar-categorias.php" class="block py-2 hover:text-green-600 transition">
          Gerenciar Categorias
        </a>
      </li>
      <li>
        <a href="../categorias/ad-categorias.php" class="block py-2 hover:text-green-600 transition">
          Adicionar Categoria
        </a>
      </li>
    </ul>
  </li>

  <!-- Subcategorias -->
  <li class="list-none">
    <button
      onclick="toggleSubmenu('submenuSubcategorias')"
      class="flex items-center gap-3 px-4 py-3 text-on-primary-container hover:text-on-primary hover:bg-primary-container/50 transition-colors font-label-md text-label-md"
    >
      <span class="material-symbols-outlined">account_tree</span>
      Subcategorias
    </button>

    <ul
      id="submenuSubcategorias"
      class="max-h-0 overflow-hidden text-white pl-20 transition-all duration-300"
    >
      <li>
        <a href="../subcategorias/gerenciar-subcategorias.php" class="block py-2 hover:text-green-600 transition">
          Gerenciar Subcategorias
        </a>
      </li>
      <li>
        <a href="../subcategorias/ad-subcategorias.php" class="block py-2 hover:text-green-600 transition">
          Adicionar Subcategoria
        </a>
      </li>
    </ul>
  </li>

  <!-- Publicações -->
  <li class="list-none">
    <button
      onclick="toggleSubmenu('submenuPublicacoes')"
      class="flex items-center gap-3 px-4 py-3 text-on-primary-container hover:text-on-primary hover:bg-primary-container/50 transition-colors font-label-md text-label-md"
    >
      <span class="material-symbols-outlined">article</span>
      Publicações
    </button>

    <ul
      id="submenuPublicacoes"
      class="max-h-0 overflow-hidden pl-20 text-white transition-all duration-300"
    >
      <li>
        <a href="../publicacoes/gerenciar-publicacoes.php" class="block py-2 hover:text-green-600 transition">
          Gerenciar Publicações
        </a>
      </li>
      <li>
        <a href="../publicacoes/publications.php" class="block py-2 hover:text-green-600 transition">
          Adicionar Publicação
        </a>
      </li>
      <li>
        <a href="../publicacoes/lixeira.php" class="block py-2 hover:text-green-600 transition">
          Lixeira
        </a>
      </li>
    </ul>
  </li>

  <!-- Páginas -->
  <li class="list-none">
    <button
      onclick="toggleSubmenu('submenuPaginas')"
      class="flex items-center gap-3 px-4 py-3 text-on-primary-container hover:text-on-primary hover:bg-primary-container/50 transition-colors font-label-md text-label-md"
    >
      <span class="material-symbols-outlined">description</span>
      Páginas
    </button>

    <ul
      id="submenuPaginas"
      class="max-h-0 text-white overflow-hidden pl-20 transition-all duration-300"
    >
      <li>
        <a href="../paginas/gerenciar-paginas.php" class="block py-2 hover:text-green-600 transition">
          Contato
        </a>
      </li>
      <li>
        <a href="../paginas/ad-paginas.php" class="block py-2 hover:text-green-600 transition">
          Sobre Nós
        </a>
      </li>
    </ul>
  </li>

  <!-- Comentários -->
  <li class="list-none">
    <button
      onclick="toggleSubmenu('submenuComentarios')"
      class="flex items-center gap-3 px-4 py-3 text-on-primary-container hover:text-on-primary hover:bg-primary-container/50 transition-colors font-label-md text-label-md"
    >
      <span class="material-symbols-outlined">comment</span>
      Comentários
    </button>

    <ul
      id="submenuComentarios"
      class="max-h-0 overflow-hidden text-white pl-20 transition-all duration-300"
    >
      <li>
        <a href="../comentarios/gerenciar-comentarios.php" class="block py-2 hover:text-green-600 transition">
          Gerenciar Comentários
        </a>
      </li>
    </ul>
  </li>

</nav>
<div class="p-4 mt-auto">

<div class="border-t border-on-secondary-fixed-variant pt-4">

<a class="flex items-center gap-3 px-4 py-2 text-error hover:opacity-80 transition-opacity" href="#">
<span class="material-symbols-outlined text-[18px]">logout</span>
<span class="font-body-md text-body-md">Sair</span>
</a>
</div>
</div>
</aside>
<!-- TopAppBar (Execution from JSON) -->
<header class="fixed top-0 right-0 left-[260px] h-16 bg-surface dark:bg-surface-dim border-b border-surface-container-high flex items-center justify-between px-8 z-40">
<div class="flex items-center gap-4">
<span class="material-symbols-outlined text-on-surface-variant cursor-pointer lg:hidden">menu</span>
<div class="flex items-center gap-2 font-body-sm text-body-sm">
<span class="text-on-surface-variant">Admin</span>
<span class="text-outline-variant">/</span>
<span class="text-on-surface-variant">Administradores</span>
<span class="text-outline-variant">/</span>
<span class="text-primary font-semibold">Gerenciar</span>
</div>
</div>
<div class="flex items-center gap-6">
<div class="relative hidden md:block">

<div class="flex items-center gap-3">


<div class="h-8 w-8 rounded-full bg-surface-container-highest overflow-hidden border border-outline-variant">
<img alt="Foto do Administrador" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDQYLT4xL8bDZ5CqcdtO_l0tfQmn6zYJrEKYc-sHUk6yl4yladY5H-j3PmL_Dk8H5uvdBybWFVlnxGFVU0ytQGqdYnGW-t4FHn0-dvMcCZ-wHD_Ge_moE6aZSaFJu5SUoH1wJS04IiSywIDh33KoMI3HEj9lbC_H5Spzo_YWdgpSH7j8atCqXfkjaDpqiHKAVezP3Luflz-HuxtmJgYeJXHW6Dbi8DJLUueMQMhYrPMYOEIASHkBIj3aizk5_oYQwCSPjESGGAvoJs">
</div>
</div>
</div>
</header>
<!-- Content Canvas -->
<main class="ml-[260px] pt-16 min-h-screen">
<div class="p-8 max-w-7xl mx-auto">
<!-- Page Header -->
<div class="mb-8 flex justify-between items-end">
<div>
<h2 class="font-headline-md text-headline-md text-on-surface">Gerenciar Administradores</h2>
<p class="text-on-surface-variant text-body-sm mt-1">Visualize e edite as permissões dos administradores do sistema.</p>
</div>
</div>
<!-- Success Alert -->
<?php if($msg != ""): ?>
<div class="mb-8 p-4 bg-green-100 border border-green-300 rounded-lg flex items-center gap-4">
    <span class="material-symbols-outlined text-green-600">check_circle</span>
    <p class="text-green-800 font-semibold"><?= $msg ?></p>
</div>
<?php endif; ?>

</button>
</div>
<!-- Main Table Section -->
<div class="bento-card overflow-hidden">
<div class="p-6 border-b border-outline-variant bg-surface-container-lowest flex items-center justify-between">
<div class="flex items-center gap-4">
<button class="flex items-center gap-2 bg-tertiary text-on-tertiary px-6 py-2.5 rounded-lg font-body-md font-semibold shadow-sm hover:brightness-110 active:scale-95 transition-all">
<span class="material-symbols-outlined text-[20px]">add_circle</span>
                            Novo Administrador
                        </button>
</div>
<div class="flex items-center gap-4 text-body-sm text-on-surface-variant">
<span class="">Mostrar</span>
<select class="border-outline-variant rounded-lg text-body-sm px-3 py-1.5 focus:ring-primary focus:border-primary">
<option>10</option>
<option>25</option>
<option>50</option>
</select>
<span class="">entradas</span>
</div>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left">
<thead>
<tr class="bg-primary text-on-primary">
<th class="px-6 py-4 font-semibold text-body-md uppercase tracking-wider">
<div class="flex items-center gap-1 cursor-pointer">
                                        # <span class="material-symbols-outlined text-[14px]">unfold_more</span>
</div>
</th>
<th class="px-6 py-4 font-semibold text-body-md uppercase tracking-wider">
<div class="flex items-center gap-1 cursor-pointer">
                                        Utilizador <span class="material-symbols-outlined text-[14px]">unfold_more</span>
</div>
</th>
<th class="px-6 py-4 font-semibold text-body-md uppercase tracking-wider">
<div class="flex items-center gap-1 cursor-pointer">
                                        Email <span class="material-symbols-outlined text-[14px]">unfold_more</span>
</div>
</th>
<th class="px-6 py-4 font-semibold text-body-md uppercase tracking-wider">
<div class="flex items-center gap-1 cursor-pointer">
                                        Data de Criação <span class="material-symbols-outlined text-[14px]">unfold_more</span>
</div>
</th>
<th class="px-6 py-4 font-semibold text-body-md uppercase tracking-wider">
<div class="flex items-center gap-1 cursor-pointer">
                                        Atualização <span class="material-symbols-outlined text-[14px]">unfold_more</span>
</div>
</th>
<th class="px-6 py-4 font-semibold text-body-md uppercase tracking-wider text-center">Ações</th>
</tr>
</thead>
<tbody class="divide-y divide-outline-variant bg-white">
<?php while($row = $adminsAtivos->fetch(PDO::FETCH_ASSOC)): ?>
<tr class="hover:bg-surface-container-low transition-colors">

    <td class="px-6 py-4"><?= $row['id'] ?></td>

    <td class="px-6 py-4">
        <div class="flex items-center gap-3">
            <div class="h-8 w-8 rounded-full bg-primary-fixed text-primary flex items-center justify-center font-bold text-[12px]">
                <?= strtoupper(substr($row['nome_utilizador'],0,2)) ?>
            </div>
            <span class="font-semibold text-primary"><?= $row['nome_utilizador'] ?></span>
        </div>
    </td>

    <td class="px-6 py-4"><?= $row['email'] ?></td>
    <td class="px-6 py-4"><?= $row['data_criacao'] ?></td>
    <td class="px-6 py-4"><?= $row['data_atualizacao'] ?></td>

    <td class="px-6 py-4 text-center flex justify-center gap-2">

        <!-- Edit -->
        <a href="edit-admin.php?id=<?= $row['id'] ?>"
           class="h-9 w-9 flex items-center justify-center rounded-lg bg-blue-500 text-white">
            ✏️
        </a>

        <!-- Delete (para lixeira) -->
        <a href="?action=del&rid=<?= $row['id'] ?>"
           onclick="return confirm('Mover para lixeira?')"
           class="h-9 w-9 flex items-center justify-center rounded-lg bg-red-500 text-white">
            🗑️
        </a>

    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
<div class="p-6 border-t border-outline-variant bg-surface-container-lowest flex items-center justify-between">
<p class="text-body-sm text-on-surface-variant">Mostrando 1 a 1 de 1 entradas</p>
<div class="flex items-center gap-1">
<button class="px-3 py-1.5 rounded-lg border border-outline-variant text-on-surface-variant hover:bg-surface-container transition-all text-body-sm font-medium disabled:opacity-50" disabled="">Anterior</button>
<button class="px-3 py-1.5 rounded-lg bg-primary text-on-primary font-bold text-body-sm shadow-sm">1</button>
<button class="px-3 py-1.5 rounded-lg border border-outline-variant text-on-surface-variant hover:bg-surface-container transition-all text-body-sm font-medium disabled:opacity-50" disabled="">Próximo</button>
</div>
</div>
</div>
<!-- Bin View (Referenced in Image) -->
<div class="mt-12 flex items-center gap-2 text-on-surface-variant opacity-60 hover:opacity-100 cursor-pointer transition-all">
<span class="material-symbols-outlined">delete</span>
<h3 class="font-title-sm text-title-sm">Administradores na Lixeira</h3>
</div><div class="bento-card overflow-hidden mt-4">
    <div class="p-6 border-b border-outline-variant bg-surface-container-lowest flex items-center justify-between">
        <div class="flex items-center gap-4">
            <h4 class="font-title-sm text-title-sm text-on-surface">Itens na Lixeira</h4>
        </div>
        <div class="flex items-center gap-4 text-body-sm text-on-surface-variant">
            <span class="">Mostrar</span>
            <select class="border-outline-variant rounded-lg text-body-sm px-3 py-1.5 focus:ring-primary focus:border-primary">
                <option>10</option>
                <option>25</option>
                <option>50</option>
            </select>
            <span class="">entradas</span>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-primary text-on-primary">
                    <th class="px-6 py-4 font-semibold text-body-md uppercase tracking-wider">
                        <div class="flex items-center gap-1 cursor-pointer">
                            # <span class="material-symbols-outlined text-[14px]">unfold_more</span>
                        </div>
                    </th>
                    <th class="px-6 py-4 font-semibold text-body-md uppercase tracking-wider">
                        <div class="flex items-center gap-1 cursor-pointer">
                            Utilizador <span class="material-symbols-outlined text-[14px]">unfold_more</span>
                        </div>
                    </th>
                    <th class="px-6 py-4 font-semibold text-body-md uppercase tracking-wider">
                        <div class="flex items-center gap-1 cursor-pointer">
                            Email <span class="material-symbols-outlined text-[14px]">unfold_more</span>
                        </div>
                    </th>
                    <th class="px-6 py-4 font-semibold text-body-md uppercase tracking-wider">
                        <div class="flex items-center gap-1 cursor-pointer">
                            Data de Criação <span class="material-symbols-outlined text-[14px]">unfold_more</span>
                        </div>
                    </th>
                    <th class="px-6 py-4 font-semibold text-body-md uppercase tracking-wider">
                        <div class="flex items-center gap-1 cursor-pointer">
                            Atualização <span class="material-symbols-outlined text-[14px]">unfold_more</span>
                        </div>
                    </th>
                    <th class="px-6 py-4 font-semibold text-body-md uppercase tracking-wider text-center">Ações</th>
                </tr>
            </thead>
           <tbody class="divide-y divide-outline-variant bg-white">

<?php if($adminsLixeira->rowCount() > 0): ?>

<?php while($row = $adminsLixeira->fetch(PDO::FETCH_ASSOC)): ?>
<tr>

    <td class="px-6 py-4"><?= $row['id'] ?></td>
    <td class="px-6 py-4"><?= $row['nome_utilizador'] ?></td>
    <td class="px-6 py-4"><?= $row['email'] ?></td>
    <td class="px-6 py-4"><?= $row['data_criacao'] ?></td>
    <td class="px-6 py-4"><?= $row['data_atualizacao'] ?></td>

    <td class="px-6 py-4 text-center flex justify-center gap-2">

        <!-- Restaurar -->
        <a href="?action=restore&rid=<?= $row['id'] ?>"
           class="bg-green-500 text-white px-3 py-1 rounded">
            Restaurar
        </a>

        <!-- Delete definitivo -->
        <a href="?action=delete&rid=<?= $row['id'] ?>"
           onclick="return confirm('Eliminar permanentemente?')"
           class="bg-red-600 text-white px-3 py-1 rounded">
            Eliminar
        </a>

    </td>
</tr>
<?php endwhile; ?>

<?php else: ?>
<tr>
    <td colspan="6" class="text-center py-10 text-gray-500">
        A lixeira está vazia.
    </td>
</tr>
<?php endif; ?>

</tbody>
        </table>
    </div>
    <div class="p-6 border-t border-outline-variant bg-surface-container-lowest flex items-center justify-between">
        <p class="text-body-sm text-on-surface-variant">Mostrando 0 a 0 de 0 entradas</p>
        <div class="flex items-center gap-1">
            <button class="px-3 py-1.5 rounded-lg border border-outline-variant text-on-surface-variant hover:bg-surface-container transition-all text-body-sm font-medium disabled:opacity-50" disabled="">Anterior</button>
            <button class="px-3 py-1.5 rounded-lg border border-outline-variant text-on-surface-variant hover:bg-surface-container transition-all text-body-sm font-medium disabled:opacity-50" disabled="">Próximo</button>
        </div>
    </div>
</div>
</div>
</main>
        <script src="../js/menu.js"></script>


</body>
</html>