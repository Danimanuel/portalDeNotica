<?php
session_start();

if(!isset($_SESSION['administrador_id'])){
    header("Location: index.php");
    exit();
}
include '../php/conection.php';

/* BUSCAR CATEGORIAS */
$sqlCategorias = "SELECT id, nome_categoria FROM categorias WHERE ativo = 1 ORDER BY id ASC";

$stmtCategorias = $conn->prepare($sqlCategorias);
$stmtCategorias->execute();

$categorias = $stmtCategorias->fetchAll(PDO::FETCH_ASSOC);


/* SALVAR SUBCATEGORIA */
if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $categoria_id = $_POST['categoria_id'];
    $nome_subcategoria = trim($_POST['nome_subcategoria']);
    $descricao = trim($_POST['descricao']);

    if(
        !empty($categoria_id) &&
        !empty($nome_subcategoria) &&
        !empty($descricao)
    ){

        $sqlInsert = "
            INSERT INTO subcategorias (
                categoria_id,
                nome_subcategoria,
                descricao,
                ativo
            )
            VALUES (?, ?, ?, 1)
        ";

        $stmtInsert = $conn->prepare($sqlInsert);

        $stmtInsert->execute([
            $categoria_id,
            $nome_subcategoria,
            $descricao
        ]);

        header("Location: ad-subcategorias.php?success=1");
        exit();

    }

}
?>
<!DOCTYPE html>
<html lang="pt-br"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Adicionar Subcategoria | IPN</title>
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
                        "surface-container-high": "#eae8e7",
                        "on-primary-container": "#006970",
                        "secondary-container": "#e6e1e1",
                        "inverse-primary": "#00dbe9",
                        "surface-container-lowest": "#ffffff",
                        "tertiary-fixed-dim": "#ffb3b0",
                        "tertiary": "#a83639",
                        "on-primary": "#ffffff",
                        "surface-variant": "#e4e2e1",
                        "surface-container-low": "#f6f3f2",
                        "error": "#ba1a1a",
                        "surface-tint": "#006970",
                        "surface-dim": "#dcd9d9",
                        "on-error": "#ffffff",
                        "surface-bright": "#fbf9f8",
                        "on-surface": "#1b1c1c",
                        "primary-container": "#1e293b",
                        "error-container": "#ffdad6",
                        "on-secondary-fixed-variant": "#1e293b",
                        "secondary-fixed": "#e6e1e1",
                        "on-tertiary-fixed": "#410006",
                        "primary-fixed": "#7df4ff",
                        "outline": "#6a7a7b",
                        "on-primary-fixed-variant": "#004f54",
                        "on-primary-fixed": "#002022",
                        "surface-container-highest": "#e4e2e1",
                        "on-secondary-container": "#666464",
                        "on-background": "#1b1c1c",
                        "inverse-surface": "#303030",
                        "on-secondary-fixed": "#1c1b1b",
                        "surface-container": "#f0eded",
                        "primary": "#006970",
                        "inverse-on-surface": "#f3f0f0",
                        "on-surface-variant": "#3b494b",
                        "on-error-container": "#93000a",
                        "secondary": "#605e5e",
                        "on-secondary": "#ffffff",
                        "background": "#fbf9f8",
                        "on-tertiary-fixed-variant": "#881d24",
                        "primary-fixed-dim": "#00dbe9",
                        "tertiary-fixed": "#ffdad8",
                        "outline-variant": "#b9cacb",
                        "surface": "#fbf9f8",
                        "tertiary-container": "#ffcecc",
                        "secondary-fixed-dim": "#c9c6c5",
                        "on-tertiary": "#ffffff",
                        "on-tertiary-container": "#a9363a"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "stack-md": "16px",
                        "stack-lg": "24px",
                        "gutter": "24px",
                        "stack-sm": "8px",
                        "container-padding": "32px",
                        "sidebar-width": "260px",
                        "header-height": "64px"
                    },
                    "fontFamily": {
                        "body-lg": ["Sora"],
                        "display-lg": ["Sora"],
                        "label-md": ["Sora"],
                        "headline-md": ["Sora"],
                        "headline-lg": ["Sora"],
                        "button": ["Sora"],
                        "body-md": ["Sora"]
                    },
                    "fontSize": {
                        "body-lg": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "display-lg": ["40px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "label-md": ["12px", {"lineHeight": "1", "letterSpacing": "0.05em", "fontWeight": "600"}],
                        "headline-md": ["20px", {"lineHeight": "1.4", "fontWeight": "600"}],
                        "headline-lg": ["28px", {"lineHeight": "1.3", "fontWeight": "600"}],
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
            background-color: #fbf9f8;
        }
    </style>
</head>
<body class="font-body-md text-on-background selection:bg-primary-container selection:text-on-primary-container">
<!-- SideNavBar -->
<aside class="fixed h-full w-[260px] left-0 top-0 bg-primary-container dark:bg-inverse-surface border-r border-outline-variant flex flex-col z-50">
<div class="p-container-padding">
<h1 class=" font-bold text-white">IPN | PORTAL </h1>

</div>
<nav class="flex-1 flex flex-col mt-stack-lg">
  <a class="text-white dark:text-outline p-4 flex items-center gap-3 hover:bg-on-surface-variant hover:text-on-primary transition-colors" href="../dashboard.php">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
<span class="font-body-md text-body-md">Painel Principal</span>
</a>
<ul class="w-full text-white">

  <!-- CATEGORIAS -->
  <li class="list-none">

    <button
      onclick="toggleSubmenu('submenuCategorias')"
      class="flex items-center justify-between w-full p-4 hover:bg-on-surface-variant transition-colors duration-200"
    >
      <div class="flex items-center gap-3">
        <span class="material-symbols-outlined">category</span>
        <span>Categorias</span>
      </div>

      <span class="material-symbols-outlined">
        expand_more
      </span>
    </button>

    <ul
      id="submenuCategorias"
      class="submenu max-h-0 overflow-hidden pl-12 transition-all duration-300"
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


  <!-- SUBCATEGORIAS -->
  <li class="list-none">

    <button
      onclick="toggleSubmenu('submenuSubcategorias')"
      class="flex items-center justify-between w-full p-4 bg-surface-container-highest/10 border-l-4 border-green-500 font-bold"
    >
      <div class="flex items-center gap-3">
        <span class="material-symbols-outlined">
          account_tree
        </span>

        <span>Sub Categorias</span>
      </div>

      <span class="material-symbols-outlined">
        expand_more
      </span>
    </button>

    <ul
      id="submenuSubcategorias"
      class="submenu max-h-0 overflow-hidden pl-12 transition-all duration-300"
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


  <!-- PUBLICAÇÕES -->
  <li class="list-none">

    <button
      onclick="toggleSubmenu('submenuPublicacoes')"
      class="flex items-center justify-between w-full p-4 hover:bg-on-surface-variant transition-colors duration-200"
    >
      <div class="flex items-center gap-3">
        <span class="material-symbols-outlined">
          article
        </span>

        <span>Publicações</span>
      </div>

      <span class="material-symbols-outlined">
        expand_more
      </span>
    </button>

    <ul
      id="submenuPublicacoes"
      class="submenu max-h-0 overflow-hidden pl-12 transition-all duration-300"
    >
      <li>
        <a href="../publicacoes/publications.php" class="block py-2 hover:text-green-400">
          Nova Publicação
        </a>
      </li>

      <li>
        <a href="../publicacoes/gerenciar-publicacoes.php" class="block py-2 hover:text-green-400">
          Gerenciar Publicações
        </a>
      </li>
      <li><a href="" class="block py-2 hover:text-green-400">Lixeira</a></li>
    </ul>

  </li>


  <!-- COMENTÁRIOS -->
  <li class="list-none">

    <button
      onclick="toggleSubmenu('submenuComentarios')"
      class="flex items-center justify-between w-full p-4 hover:bg-on-surface-variant transition-colors duration-200"
    >
      <div class="flex items-center gap-3">
        <span class="material-symbols-outlined">
          comment
        </span>

        <span>Comentários</span>
      </div>

      <span class="material-symbols-outlined">
        expand_more
      </span>
    </button>

    <ul
      id="submenuComentarios"
      class="submenu max-h-0 overflow-hidden pl-12 transition-all duration-300"
    >
      <li>
        <a href="../comentarios/gerenciar-comentarios.php" class="block py-2 hover:text-green-400">
          Gerenciar Comentários
        </a>
      </li>
    </ul>

  </li>

</ul>



</nav>
<div class="mt-auto p-4 flex flex-col gap-4">
<a class="text-secondary dark:text-outline p-4 flex items-center gap-3 hover:bg-on-surface-variant hover:text-on-primary transition-colors duration-150" href="#">
<span class="material-symbols-outlined" data-icon="logout">logout</span>
<span class="font-body-md">Sair</span>
</a>
</div>
</aside>
<!-- TopNavBar -->
<header class="sticky top-0 w-full h-[64px] z-40 bg-surface dark:bg-surface-dim border-b border-outline-variant flex justify-between items-center px-container-padding ml-[260px] max-w-[calc(100%-260px)]">
<div class="h-8 w-px bg-outline-variant"></div>
<div class="flex items-center gap-3">
<img alt="User Profile" class="w-10 h-10 rounded-full border border-outline-variant object-cover" data-alt="A professional headshot of a modern corporate executive in a crisp white shirt, set against a clean, out-of-focus office background. The lighting is soft and flattering, emphasizing a bright, high-key light-mode aesthetic. The composition is tight and centered, conveying confidence and professional authority within a sleek tech environment." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDELCnYTe64amKTZZmYDqHq6FcxYsMA8M7WXdObZBQKCG5rjksv6lB055RSaBKCd-7ieyLWBXrCUQ2WUkZNrCCkcM0wUgvkwF250z7TBSx6kSCe76kudlCvv3OfRvL4UrIRfxGBzKb_PKP8bEiC8LlW7Me8-looptWkxEEIOvaSaf60oyFVt8Lf46OPos0RzOUW3JRfOQccBtpb6c9tRSsL3DAb7L95L7iHdeiyXxvsmeyLvE2BabU5maWucx8FQhT4lJ1L9KWH4AM"/>
</div>
</div>
</header>
<!-- Main Content -->
<main class="ml-[260px] p-container-padding min-h-[calc(100vh-124px)] flex flex-col items-center">
<div class="w-full max-w-4xl">
<!-- Header Section -->
<div class="mb-stack-lg">
<h2 class="font-headline-lg text-headline-lg text-on-surface mb-2">Adicionar Subcategoria</h2>
<p class="font-body-md text-on-surface-variant">Crie uma nova subcategoria para organizar melhor o seu conteúdo no portal.</p>
</div>
<!-- Form Card -->
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-stack-lg shadow-sm">
    <?php if(isset($_GET['success'])): ?>

    <div 
        id="notification"
        class="mb-6 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg flex items-center justify-between shadow-sm"
    >

        <div class="flex items-center gap-2">

            <span class="material-symbols-outlined">
                check_circle
            </span>

            <span>
                Subcategoria adicionada com sucesso.
            </span>

        </div>

        <button onclick="fecharNotificacao()">

            <span class="material-symbols-outlined">
                close
            </span>

        </button>

    </div>

<?php endif; ?>
<form method="POST" class="flex flex-col gap-stack-lg">
<!-- Parent Category -->
<div class="flex flex-col gap-stack-sm">
<label class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Categoria Pai</label>
<div class="relative">
<select
    name="categoria_id"
    class="w-full h-12 bg-surface-container-lowest border border-outline-variant rounded-lg px-4"
    required
>

    <option value="" selected disabled>
        Selecione uma categoria...
    </option>

    <?php foreach($categorias as $categoria): ?>

        <option value="<?= $categoria['id'] ?>">

            <?= htmlspecialchars($categoria['nome_categoria']) ?>

        </option>

    <?php endforeach; ?>

</select>
<span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant" data-icon="expand_more">expand_more</span>
</div>
</div>
<!-- Subcategory Name -->
<div class="flex flex-col gap-stack-sm">
<label class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Nome da Subcategoria</label>
<input class="w-full h-12 bg-surface-container-lowest border border-outline-variant rounded-lg px-4 font-body-md focus:ring-2 focus:ring-primary-container focus:border-primary-container transition-all outline-none" placeholder="Ex: Inteligência Artificial" name="nome_subcategoria" type="text"/>
</div>
<!-- Description -->
<div class="flex flex-col gap-stack-sm">
<label class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Descrição</label>
<textarea class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg p-4 font-body-md focus:ring-2 focus:ring-primary-container focus:border-primary-container transition-all outline-none resize-none" placeholder="Descreva brevemente o propósito desta subcategoria..." rows="5" name="descricao"></textarea>
</div>
<!-- Divider -->
<div class="h-px bg-outline-variant my-2"></div>
<!-- Actions -->
<div class="flex items-center justify-end gap-stack-md">
<button class="px-6 h-12 border border-on-secondary-fixed text-on-secondary-fixed font-button text-button rounded-lg hover:bg-surface-container-high transition-colors" type="reset">
                            Cancelar
                        </button>
<button class="px-8 h-12 bg-green-800 text-white font-button text-button rounded-lg hover:bg-green-700 transition-all flex items-center gap-2" type="submit">
<span class="material-symbols-outlined" data-icon="save">save</span>
                            Salvar Subcategoria
                        </button>
</div>
</form>
</div>
</div>
</div>
</main>
<!-- Footer -->
<footer class="ml-[260px] w-[calc(100%-260px)] py-4 text-center bg-surface-container-low dark:bg-surface-container-highest border-t border-outline-variant flex justify-center gap-gutter">
<p class="font-body-md text-body-md text-on-surface-variant">2026 © IPN-Todos os direitos reservados</p>
<div class="flex gap-4">
<a class="font-body-md text-secondary hover:underline transition-colors" href="#">Privacidade</a>
<a class="font-body-md text-secondary hover:underline transition-colors" href="#">Termos</a>
<a class="font-body-md text-secondary hover:underline transition-colors" href="#">Suporte</a>
</div>
</footer>
<script>
function toggleSubmenu(id){

    let submenus = document.querySelectorAll(".submenu");

    submenus.forEach(menu => {

        if(menu.id !== id){
            menu.style.maxHeight = "0px";
        }

    });

    let submenu = document.getElementById(id);

    if(submenu.style.maxHeight && submenu.style.maxHeight !== "0px"){
        submenu.style.maxHeight = "0px";
    }else{
        submenu.style.maxHeight = submenu.scrollHeight + "px";
    }

}
</script>
<script>

function fecharNotificacao(){

    let notification = document.getElementById("notification");

    if(notification){
        notification.remove();
    }

}

/* fechar automaticamente após 4 segundos */
setTimeout(() => {

    let notification = document.getElementById("notification");

    if(notification){
        notification.remove();
    }

}, 4000);

</script>
</body></html>