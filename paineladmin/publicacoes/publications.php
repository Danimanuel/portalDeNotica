<?php
session_start();

if(!isset($_SESSION['administrador_id'])){
    header("Location: index.php");
    exit();
}
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../php/conection.php';

/*---------------------BUSCAR CATEGORIAS-----------------*/
$sqlCategorias = "
SELECT * 
FROM categorias 
ORDER BY nome_categoria ASC
";

$stmtCategorias = $conn->prepare($sqlCategorias);
$stmtCategorias->execute();

$categorias = $stmtCategorias->fetchAll(PDO::FETCH_ASSOC);

/*---------------- SALVAR NOTÍCIA----------------- */
if($_SERVER['REQUEST_METHOD'] == 'POST'){

    if(
        empty($_POST['titulo']) ||
        empty($_POST['conteudo']) ||
        empty($_POST['categoria_id']) ||
        empty($_POST['subcategoria_id'])
    ){
        $mensagem = "Preencha todos os campos!";
    } else {

        $categoria_id = $_POST['categoria_id'];
        
        $subcategoria_id = $_POST['subcategoria_id'];
        $titulo = trim($_POST['titulo']);
        $conteudo = trim($_POST['conteudo']);

        $url_noticia = strtolower(str_replace(" ", "-", $titulo));

        $nomeMedia = null;
        $mediaType = null;

        if(isset($_FILES['media']) && $_FILES['media']['error'] == 0){

            $pasta = __DIR__ . "/uploads/";

            if(!is_dir($pasta)){
                mkdir($pasta, 0777, true);
            }

            $extensao = strtolower(pathinfo($_FILES['media']['name'], PATHINFO_EXTENSION));

            $nomeMedia = time() . "." . $extensao;

            $videoExt = ['mp4', 'webm', 'ogg'];
            $imageExt = ['jpg', 'jpeg', 'png', 'gif'];

            if(in_array($extensao, $imageExt)){
                $mediaType = 'image';
            } elseif(in_array($extensao, $videoExt)){
                $mediaType = 'video';
            } else {
                die("Formato não permitido");
            }

            move_uploaded_file(
                $_FILES['media']['tmp_name'],
                $pasta . $nomeMedia
            );
        }

        $sql = "
            INSERT INTO noticias
            (
                titulo,
                categoria_id,
                subcategoria_id,
                conteudo,
                url_noticia,
                media,
                media_type,
                ativo
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, 1)
        ";

        $stmt = $conn->prepare($sql);

        if($stmt->execute([
            $titulo,
            $categoria_id,
            $subcategoria_id,
            $conteudo,
            $url_noticia,
            $nomeMedia,
            $mediaType
        ])){
            $mensagem = "Notícia publicada com sucesso!";
        } else {
            $mensagem = "Erro ao publicar.";
        }
    }
}

?>
<!DOCTYPE html>
<html lang="pt-BR"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>IPN | Adicionar Postagem</title>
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
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body {
            background-color: #f5f5f5;
        }
    </style>
</head>
<body class="font-body-md text-on-background">
<!-- SideNavBar -->
<aside class="fixed h-full w-[260px] left-0 top-0 bg-on-secondary-fixed dark:bg-inverse-surface border-r border-outline-variant flex flex-col z-50">
<div class="p-6">
<h1 class="font-display-lg text-headline-md font-bold text-white">IPN  <p class=" inline-block text-sm">PORTAL</p> </h1>

</div>
<nav class="flex-grow mt-4">
<a class="text-white p-4 flex items-center gap-3 hover:bg-on-surface-variant hover:text-on-primary transition-colors duration-150" href="../dashboard.php">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
<span class="font-body-md">Painel Principal</span>
</a>
<ul class="w-full text-white">

  <!-- CATEGORIAS -->
  <li class="list-none">

    <button
      onclick="toggleSubmenu('submenuCategorias')"
      class="flex items-center justify-between w-full p-4 hover:bg-on-surface-variant hover:text-on-primary transition-colors duration-200"
    >
      <div class="flex items-center gap-3">

        <span class="material-symbols-outlined">
          category
        </span>

        <span class="font-body-md">
          Categoria
        </span>

      </div>

      <span class="material-symbols-outlined text-sm">
        expand_more
      </span>

    </button>

    <ul
      id="submenuCategorias"
      class="submenu max-h-0 overflow-hidden pl-12 transition-all duration-300"
    >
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
      class="flex items-center justify-between w-full p-4 hover:bg-on-surface-variant hover:text-on-primary transition-colors duration-200"
    >
      <div class="flex items-center gap-3">

        <span class="material-symbols-outlined">
          account_tree
        </span>

        <span class="font-body-md">
          Sub Categoria
        </span>

      </div>

      <span class="material-symbols-outlined text-sm">
        expand_more
      </span>

    </button>

    <ul
      id="submenuSubcategorias"
      class="submenu max-h-0 overflow-hidden pl-12 transition-all duration-300"
    >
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


  <!-- PUBLICAÇÕES (ATIVO) -->
  <li class="list-none">

    <button
      onclick="toggleSubmenu('submenuPublicacoes')"
      class="flex items-center justify-between w-full bg-slate-300/25 border-l-4 border-green-500 font-bold p-4"
    >
      <div class="flex items-center gap-3">

        <span 
          class="material-symbols-outlined"
          style="font-variation-settings:'FILL' 1;"
        >
          article
        </span>

        <span class="font-body-md">
          Publicação
        </span>

      </div>

      <span class="material-symbols-outlined text-sm">
        expand_more
      </span>

    </button>

    <ul
      id="submenuPublicacoes"
      class="submenu max-h-0 overflow-hidden pl-12 transition-all duration-300"
    >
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
      class="flex items-center justify-between w-full p-4 hover:bg-on-surface-variant hover:text-on-primary transition-colors duration-200"
    >
      <div class="flex items-center gap-3">

        <span class="material-symbols-outlined">
          comment
        </span>

        <span class="font-body-md">
          Comentários
        </span>

      </div>

      <span class="material-symbols-outlined text-sm">
        expand_more
      </span>

    </button>

    <ul
      id="submenuComentarios"
      class="submenu max-h-0 overflow-hidden pl-12 transition-all duration-300"
    >
      <li>
        <a href="../comments/comentario.php" class="block py-2 hover:text-green-500">
          Gerenciar Comentários
        </a>
      </li>
    </ul>

  </li>

</ul>

</nav>
<div class="p-6 border-t border-on-secondary-fixed-variant">
<a class="text-secondary dark:text-outline flex items-center gap-3 hover:text-error transition-colors" href="#">
<span class="material-symbols-outlined" data-icon="logout">logout</span>
<span class="font-body-md">Sair</span>
</a>
</div>
</aside>
<!-- TopNavBar -->
<header class="fixed top-0 right-0 left-[260px] h-16 bg-surface dark:bg-surface-dim border-b border-outline-variant flex justify-between items-center px-8 z-40">
<div class="flex items-center gap-4 flex-grow max-w-xl">
  <h2 class=" font-bold  text-green-800">Adicionar Nova Postagem</h2>
<div class="relative w-full">
</div>
</div>
<div class="flex items-center gap-6">
   <a href="../../index.php"
            class="bg-green-800 text-on-primary px-lg p-3  rounded-lg font-body-md hover:opacity-90 active:scale-95 transition-all"
          >
           Ir para as Notícias
          </a>
<div class="flex items-center gap-3 border-l border-outline-variant pl-6">
  
<div class="text-right">
<p class="text-body-md font-bold text-on-surface leading-none">Administrador</p>

</div>
<img alt="User Profile" class="w-10 h-10 rounded-full border border-outline-variant object-cover" data-alt="A professional headshot of a middle-aged corporate executive with a friendly expression. The lighting is bright and clean, characteristic of a high-end office environment. The background is softly blurred to keep focus on the subject. The overall aesthetic is professional, modern, and high-trust, matching a corporate news portal interface." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCx5O9B3wPiu2I_EztXsUP2MrZS4CbhZpQERtWzHw6FKkepwI6AgksEtlVpnmswCbHghU1E4Qda03G6FGD57DYTTdS7_nszy_MUoqHfDU6q0n3sOGGycK2OqVDpJQUHMAjNE9MBaOxdjiJA85A4Xk3S7E5Kx_57ih9ndspEaVwU_gqSqow9BTMGMWpghOUI9zpXPyrM6vxRIcGe6r_Hp9-DAhAdVaWBhpMFLzkAPA3h_9j1SLhMDQKhLampImyRkn9od9mN0XxYlmQ"/>
</div>
</div>
</header>
<!-- Main Content -->
<main class="ml-[260px] pt-24 px-8 pb-12">
<div class="max-w-6xl mx-auto">
<!-- Header Section -->
<div class="mb-8 flex justify-between items-end">
<div>

<p class="text-body-md text-on-surface-variant">Crie e publique conteúdos de alta relevância para o portal.</p>
</div>
</div>
<!-- Form Container -->
 <?php if(isset($mensagem)): ?>

<div class="mb-6 bg-green-100 text-green-800 px-4 py-3 rounded-lg">
    <?= $mensagem ?>
</div>

<?php endif; ?>
<form 
     id="formPublicacao" 
    method="POST"
    enctype="multipart/form-data"
    class="grid grid-cols-1 lg:grid-cols-12 gap-8"
>
<!-- Left Column: Main Content -->
<div class="lg:col-span-8 space-y-6">
<!-- Title & Content Card -->
<div class="bg-surface-container-lowest border border-outline-variant rounded-lg p-6">
<div class="space-y-6">
<div class="flex flex-col gap-2">
<label for="titulo" class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Título da Postagem</label>
<input class="w-full px-4 py-3 bg-white border border-outline-variant rounded focus:border-green-800 focus:ring-2 focus:ring-green-800/20 outline-none transition-all text-body-lg font-bold" placeholder="Insira um título impactante..." name="titulo" id="titulo" type="text" required/>
</div>
<div class="flex flex-col gap-2">
<label for="conteudo" class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Conteúdo da Postagem</label>
<!-- Rich Text Toolbar Mockup -->
<div class="border border-outline-variant rounded overflow-hidden">
<div class="bg-surface-container-low border-b border-outline-variant px-4 py-2 flex gap-4">
<button class="material-symbols-outlined text-on-surface-variant hover:text-primary" type="button">format_bold</button>
<button class="material-symbols-outlined text-on-surface-variant hover:text-primary" type="button">format_italic</button>
<button class="material-symbols-outlined text-on-surface-variant hover:text-primary" type="button">format_list_bulleted</button>
<button class="material-symbols-outlined text-on-surface-variant hover:text-primary" type="button">link</button>
<button class="material-symbols-outlined text-on-surface-variant hover:text-primary" type="button">format_quote</button>
<div class="w-px h-6 bg-outline-variant"></div>
<button class="material-symbols-outlined text-on-surface-variant hover:text-primary" type="button">image</button>
<button class="material-symbols-outlined text-on-surface-variant hover:text-primary" type="button">code</button>
</div>
<textarea class="w-full p-4 bg-white border-none focus:ring-0 outline-none resize-none font-body-md leading-relaxed" placeholder="Comece a escrever sua história aqui..." name="conteudo" id="conteudo" rows="18" required></textarea>
</div>
</div>
</div>
</div>
</div>
<!-- Right Column: Settings & Media -->
<div class="lg:col-span-4 space-y-6">
<!-- Taxonomy Card -->
<div class="bg-surface-container-lowest border border-outline-variant rounded-lg p-6">
<h3 class="font-headline-md text-headline-md mb-6 border-b border-outline-variant pb-2 flex items-center gap-2">
<span class="material-symbols-outlined" data-icon="settings">settings</span>
                            Organização
                        </h3>
<div class="space-y-6">
<div class="flex flex-col gap-2">
<label class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Categoria</label>
<select
    id="categoria"
    name="categoria_id"
    class="w-full px-4 py-2 bg-white border border-outline-variant rounded"
    required
>

    <option value="">
        Selecione uma categoria
    </option>

    <?php foreach($categorias as $categoria): ?>

        <option value="<?= $categoria['id'] ?>">
            <?= htmlspecialchars($categoria['nome_categoria']) ?>
        </option>

    <?php endforeach; ?>

</select>
</div>
<div class="flex flex-col gap-2">
<label class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Subcategoria</label>
<select
    id="subcategoria"
    name="subcategoria_id"
    class="w-full px-4 py-2 bg-white border border-outline-variant rounded"
    required
>

    <option value="">
        Primeiro selecione uma categoria
    </option>

</select>
</div>
</div>
</div>
<!-- Featured Image Card -->
<div class="bg-surface-container-lowest border border-outline-variant rounded-lg p-6">
<h3 class="font-headline-md text-headline-md mb-6 border-b border-outline-variant pb-2 flex items-center gap-2">
<span class="material-symbols-outlined" data-icon="image">image</span>
                            Imagem de Destaque
                        </h3>
<div class="relative group">
<div class="w-full aspect-video border-2 border-dashed border-outline-variant rounded-lg flex flex-col items-center justify-center gap-3 bg-surface-container-low group-hover:bg-surface-container-high transition-colors cursor-pointer">
<span class="material-symbols-outlined text-4xl text-outline" data-icon="cloud_upload">cloud_upload</span>
<div class="text-center">
<p class="font-button text-button text-on-surface">Clique para upload</p>
<p class="text-[10px] text-on-surface-variant mt-1">PNG, JPG ou WEBP (Max 5MB)/Videos de 100MB</p>
</div>
</div>
<input 
  class="absolute inset-0 opacity-0 cursor-pointer"
  name="media"
  accept="image/*,video/*"
  type="file"
  id="mediaInput"
/>
</div>
<div class="mt-4 p-4 bg-primary-container/10 rounded-lg flex gap-3 items-start">
<span class="material-symbols-outlined text-primary" data-icon="info">info</span>
<p class="text-label-md text-primary leading-tight">Recomendamos imagens com proporção 16:9 para melhor visualização no portal.</p>
</div>
</div>
<!-- Action Buttons for Mobile/Small Screens visibility -->
<div class="lg:hidden flex flex-col gap-3 mt-6">
<button class="w-full py-4 bg-green-800 text-on-primary-container font-button text-button rounded-lg hover:brightness-95 transition-all shadow-sm" type="submit">
                            Salvar e Publicar
                        </button>
<button class="w-full py-4 border border-tertiary text-tertiary font-button text-button rounded-lg hover:bg-tertiary/5 transition-all" type="reset">
                            Limpar
                        </button>
</div>
</div>
</form>
</div>
</main>
<!-- Sticky Footer Actions (Desktop Only) -->
<div class="fixed bottom-0 left-[260px] right-0 bg-surface border-t border-outline-variant px-8 py-4 z-40 hidden lg:block">
<div class="max-w-6xl mx-auto flex justify-between items-center">
<div class="flex items-center gap-3 text-on-surface-variant">
<span class="material-symbols-outlined" data-icon="save">save</span>
<span class="text-body-md italic">Rascunho salvo automaticamente às 14:30</span>
</div>
<div class="flex gap-4">
<button class="px-8 py-3 border border-tertiary text-tertiary font-button text-button rounded hover:bg-tertiary/5 transition-all" type="reset" form="formPublicacao">
                    Limpar
                </button>
<button class="px-10 py-3 bg-green-800 text-white font-button text-button rounded hover:bg-green-700 transition-all shadow-sm flex items-center gap-2" type="submit" form="formPublicacao">
<span class="material-symbols-outlined text-[20px]">send</span>
                    Salvar e Publicar
                </button>
</div>
</div>
</div>
<!-- Global Footer (As per requirements but adjusted for administrative shell) -->
<footer class="ml-[260px] flex justify-center gap- gutter w-full py-4 text-center bg-surface-container-low dark:bg-surface-container-highest border-t border-outline-variant text-on-surface-variant font-body-md text-body-md mb-20 lg:mb-20">
<span>2026 © IPN-Todos os direitos reservados</span>
<div class="flex gap-4 ml-4">
<a class="hover:underline" href="#">Privacidade</a>
<a class="hover:underline" href="#">Termos</a>
<a class="hover:underline" href="#">Suporte</a>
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
    }
    else{
        submenu.style.maxHeight = submenu.scrollHeight + "px";
    }

}

</script>
<script>

let categoria = document.getElementById("categoria");

categoria.addEventListener("change", function(){

    let categoriaID = this.value;

    fetch("buscar-subcategorias.php?categoria_id=" + categoriaID)

    .then(response => response.json())

    .then(data => {

        let subcategoria = document.getElementById("subcategoria");

        subcategoria.innerHTML = "";

        if(data.length === 0){

            subcategoria.innerHTML =
            `<option value="">Nenhuma subcategoria encontrada</option>`;

            return;
        }

        subcategoria.innerHTML =
        `<option value="">Selecione uma subcategoria</option>`;

        data.forEach(item => {

            subcategoria.innerHTML += `
                <option value="${item.id}">
                    ${item.nome_subcategoria}
                </option>
            `;

        });

    });

});

</script>
<script>
document.getElementById("mediaInput").addEventListener("change", function () {
    const file = this.files[0];

    if (file) {
        const maxSize = 100 * 1024 * 1024; // 100MB

        if (file.size > maxSize) {
            alert("O arquivo excede o limite de 100MB.");
            this.value = "";
        }
    }
});
</script>
</body>
</html>