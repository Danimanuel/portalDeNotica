<?php

session_start();

include '../php/conection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    header('Content-Type: application/json');

    try {

        // =========================
        // FORM TEXTO
        // =========================
        if (isset($_POST['titulo'])) {

            $titulo = trim($_POST['titulo'] ?? '');
            $descricao = trim($_POST['descricao'] ?? '');

            $sql = "UPDATE paginas 
                    SET titulo_pagina = :titulo,
                        conteudo = :descricao
                    WHERE id = 1";

            $stmt = $conn->prepare($sql);

            $stmt->bindParam(':titulo', $titulo);
            $stmt->bindParam(':descricao', $descricao);

            $stmt->execute();

            echo json_encode([
                "status" => "sucesso",
                "mensagem" => "Texto atualizado com sucesso!"
            ]);

            exit;
        }

        // =========================
        // FORM IMAGENS
        // =========================
        if (isset($_FILES['imageOne'])) {

            $imagem1 = $_FILES['imageOne'];
            $imagem2 = $_FILES['imageTwo'];

            if ($imagem1['error'] !== 0) {
                throw new Exception("Erro na imagem do diretor.");
            }

            if ($imagem2['error'] !== 0) {
                throw new Exception("Erro na imagem da secretária.");
            }

            $pasta = "../uploads/";

            if (!is_dir($pasta)) {
                mkdir($pasta, 0777, true);
            }

            $nome1 = time() . "_" . basename($imagem1['name']);
            $nome2 = time() . "_" . basename($imagem2['name']);

           if (!move_uploaded_file($imagem1['tmp_name'], $pasta . $nome1)) {
    throw new Exception("Erro ao enviar imagem 1");
}

if (!move_uploaded_file($imagem2['tmp_name'], $pasta . $nome2)) {
    throw new Exception("Erro ao enviar imagem 2");
}

            $sql = "UPDATE sobre_nos 
                    SET diretor_pedagogico = :d,
                        secretaria_administrativa = :s
                    WHERE id = 5";

            $stmt = $conn->prepare($sql);

            $stmt->bindValue(':d', $nome1);
            $stmt->bindValue(':s', $nome2);

            $stmt->execute();

            echo json_encode([
                "status" => "sucesso",
                "mensagem" => "Imagens atualizadas com sucesso!"
            ]);

            exit;
        }

        echo json_encode([
            "status" => "erro",
            "mensagem" => "Nenhum formulário reconhecido."
        ]);

        exit;

    } catch (Exception $e) {

        echo json_encode([
            "status" => "erro",
            "mensagem" => $e->getMessage()
        ]);

        exit;
    }
}
?>
<!doctype html>
<html lang="pt-BR">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Sobre Nós - IPN Portal de Notícias</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
      rel="stylesheet"
    />
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "surface-container-lowest": "#ffffff",
              secondary: "#565d7b",
              "on-primary-fixed": "#001551",
              "on-tertiary-fixed": "#380d00",
              "outline-variant": "#c5c5d2",
              "primary-fixed": "#dce1ff",
              error: "#ba1a1a",
              "surface-tint": "#465aa3",
              "on-primary-fixed-variant": "#2d4289",
              "on-surface": "#1b1b20",
              "on-primary-container": "#7b8edb",
              "surface-container": "#efedf4",
              "secondary-fixed-dim": "#bec5e8",
              "inverse-primary": "#b7c4ff",
              "surface-container-high": "#e9e7ee",
              "surface-dim": "#dbd9e0",
              "tertiary-fixed": "#ffdbcf",
              "surface-container-highest": "#e3e1e8",
              "on-secondary-container": "#595f7e",
              "on-tertiary": "#ffffff",
              "on-tertiary-fixed-variant": "#773216",
              "on-error-container": "#93000a",
              "secondary-container": "#d5dbff",
              "surface-container-low": "#1e293b",
              "tertiary-fixed-dim": "#ffb59b",
              "on-surface-variant": "#ffffff",
              "error-container": "#ffdad6",
              "tertiary-container": "#521700",
              "on-secondary-fixed": "#131a34",
              "primary-fixed-dim": "#b7c4ff",
              "surface-variant": "#e3e1e8",
              background: "#faf8ff",
              "on-secondary": "#ffffff",
              "inverse-surface": "#303035",
              "on-tertiary-container": "#d47a59",
              "on-primary": "#ffffff",
              surface: "#faf8ff",
              "inverse-on-surface": "#f2f0f7",
              "on-error": "#ffffff",
              outline: "#757682",
              "secondary-fixed": "#dce1ff",
              tertiary: "#300a00",
              "primary-container": "#0a246c",
              "on-background": "#1b1b20",
              "on-secondary-fixed-variant": "#3f4562",
              primary: "#001146",
              "surface-bright": "#faf8ff",
            },
            borderRadius: {
              DEFAULT: "0.125rem",
              lg: "0.25rem",
              xl: "0.5rem",
              full: "0.75rem",
            },
            spacing: {
              "stack-sm": "8px",
              "margin-page": "32px",
              "header-height": "64px",
              gutter: "24px",
              "sidebar-width": "260px",
              "stack-md": "16px",
              "stack-lg": "24px",
              "container-max": "1280px",
              base: "8px",
              "margin-desktop": "40px",
              "margin-mobile": "16px",
              "gutter-mobile": "16px",
              "gutter-desktop": "24px",
              "max-width": "1440px",
            },
            fontFamily: {
              "headline-sm": ["Inter"],
              "headline-lg": ["Inter"],
              "body-sm": ["Inter"],
              "label-md": ["Inter"],
              "body-md": ["Inter"],
              "headline-lg-mobile": ["Inter"],
              "body-lg": ["Inter"],
              "label-sm": ["Inter"],
              "headline-md": ["Inter"],
              "headline-xl": ["Inter"],
              headline: ["Inter"],
              display: ["Inter"],
              body: ["Inter"],
              label: ["Inter"],
            },
            fontSize: {
              "headline-sm": [
                "20px",
                { lineHeight: "28px", fontWeight: "600" },
              ],
              "headline-lg": [
                "32px",
                {
                  lineHeight: "40px",
                  letterSpacing: "-0.02em",
                  fontWeight: "700",
                },
              ],
              "body-sm": ["14px", { lineHeight: "20px", fontWeight: "400" }],
              "label-md": ["14px", { lineHeight: "20px", fontWeight: "500" }],
              "body-md": ["16px", { lineHeight: "24px", fontWeight: "400" }],
              "headline-lg-mobile": [
                "24px",
                {
                  lineHeight: "32px",
                  letterSpacing: "-0.01em",
                  fontWeight: "700",
                },
              ],
              "body-lg": ["18px", { lineHeight: "28px", fontWeight: "400" }],
              "label-sm": ["12px", { lineHeight: "16px", fontWeight: "600" }],
              "headline-md": [
                "24px",
                {
                  lineHeight: "32px",
                  letterSpacing: "-0.01em",
                  fontWeight: "600",
                },
              ],
              "headline-xl": [
                "30px",
                {
                  lineHeight: "38px",
                  letterSpacing: "-0.02em",
                  fontWeight: "700",
                },
              ],
            },
          },
        },
      };
    </script>
    <style>
      .material-symbols-outlined {
        font-variation-settings:
          "FILL" 0,
          "wght" 400,
          "GRAD" 0,
          "opsz" 24;
        vertical-align: middle;
      }
      body {
        font-family: "Inter", sans-serif;
      }
    </style>
    <style>
#notificacao {
    transition: all 0.3s ease;
}
</style>
  </head>
  <body class="bg-surface text-on-surface">
    <!-- Side Navigation Shell -->
    <aside
      class="fixed left-0 top-0 h-full w-[260px]  bg-surface-container-low flex flex-col py-stack-lg z-50"
    >
      <div class="px-stack-md mb-stack-lg">
        <h1 class="font-headline-lg text-headline-md text-white">IPN</h1>
        <p class="font-body-sm text-body-sm text-white">
          Portal de Notícias
        </p>
      </div>
      <nav class="flex-1 space-y-1">
        <a
          class="flex items-center gap-stack-md text-on-surface-variant px-stack-md py-stack-sm hover:bg-slate-600 transition-colors duration-200 ease-in-out"
          href="../dashboard.php"
        >
          <span class="material-symbols-outlined" data-icon="dashboard"
            >dashboard</span
          >
          <span class="font-body-md text-body-md">Painel Principal</span>
        </a>
        <!---Lista de Menus e SubMenus-->
        <li class="list-none">
          
        
        <button onclick="toggleSubmenu('submenuCategorias')"
          class="flex items-center gap-stack-md text-on-surface-variant px-stack-md py-stack-sm hover:bg-slate-600 transition-colors duration-200 ease-in-out"
          
        >
          <span class="material-symbols-outlined" data-icon="category"
            >category</span
          >
          <span class="font-body-md text-body-md">Categoria</span>
      </button>

      <ul id="submenuCategorias" class="max-h-0 overflow-hidden pl-10 transition-all duration-300"
    >
        <li>
          <a href="../categorias/gerenciar-categorias.php" class="flex items-center  text-on-surface-variant px-stack-md py-stack-sm hover:bg-slate-600 transition-colors duration-200 ease-in-out ml-6"
            >Gerenciar Categorias</a
          >
        </li>
        <li>
          <a href="../categorias/categorias.php" class="flex items-center gap-stack-md text-on-surface-variant px-stack-md py-stack-sm hover:bg-slate-600 transition-colors duration-200 ease-in-out ml-6"
            >Adicionar Categoria</a
          >
        </li>
      </ul>
      </li>
      <li>
        <button onclick="toggleSubmenu('submenuSubCategorias')"
          class="flex items-center gap-stack-md text-on-surface-variant px-stack-md py-stack-sm hover:bg-slate-600 transition-colors duration-200 ease-in-out"
          
        >
          <span class="material-symbols-outlined" data-icon="account_tree"
            >account_tree</span
          >
          <span class="font-body-md text-body-md">Sub Categoria</span>
        </button>
        <ul id="submenuSubCategorias"
    class="max-h-0 overflow-hidden pl-10 transition-all duration-300">
        <li>
          <a href="../subcategorias/gerenciar-subcategorias.php" class="flex items-center gap-stack-md text-on-surface-variant px-stack-md py-stack-sm hover:bg-slate-600 transition-colors duration-200 ease-in-out ml-6"
            >Gerenciar SubCategorias</a
          >
        </li>
        <li>
          <a href="../subcategorias/subcategorias.php" class="flex items-center gap-stack-md text-on-surface-variant px-stack-md py-stack-sm hover:bg-slate-600 transition-colors duration-200 ease-in-out ml-6"
            >Adicionar SubCategoria</a
          >
        </li>
        </ul>
      </li>
      <!---Publicações-->
      <li class="list-none">
 <button onclick="toggleSubmenu('submenuPublicacoes')"
          class="flex items-center gap-stack-md text-on-surface-variant px-stack-md py-stack-sm hover:bg-slate-600 transition-colors duration-200 ease-in-out"
        >
          <span class="material-symbols-outlined" data-icon="article"
            >article</span
          >
          <span class="font-body-md text-body-md">Publicação</span>
        </button>
        <!---Submenu--> 
        <ul id="submenuPublicacoes" class="max-h-0 overflow-hidden pl-10 transition-all duration-300"> 
          <li>
            <a href="../publicacoes/gerenciar-publicacoes.php" class="flex items-center gap-stack-md text-on-surface-variant px-stack-md py-stack-sm hover:bg-slate-600 transition-colors duration-200 ease-in-out ml-6"
            >Gerenciar Publicações</a
          >
        </li>
        <li>
          <a href="../publicacoes/publications.php" class="flex items-center gap-stack-md text-on-surface-variant px-stack-md py-stack-sm hover:bg-slate-600 transition-colors duration-200 ease-in-out ml-6"
            >Adicionar Publicação</a
          >
        </li>
           <li>
          <a href="../publicacoes/lixeira.php" class="flex items-center gap-stack-md text-on-surface-variant px-stack-md py-stack-sm hover:bg-slate-600 transition-colors duration-200 ease-in-out ml-6"
            >Lixeira</a
          >
        </li>
        </ul>
      </li>
      <!-- Paginas -->
       <li class="list-none" >
            <button onclick="toggleSubmenu('submenuPaginas')"
          class="flex items-center gap-stack-md text-green-400  border-l-4 border-green-600 px-stack-md py-stack-sm hover:bg-slate-600 transition-colors duration-200 ease-in-out"
        >
          <div class="flex items-center gap-stack-md">
            <span class="material-symbols-outlined" data-icon="description"
              >description</span
            >
            <span class="font-body-md text-body-md font-semibold">Página</span>
          </div>
        </button >
        <ul id="submenuPaginas" class="max-h-0 overflow-hidden pl-10 transition-all duration-300">
          <li>
            <a href="../pages/sobreNos.php" class="flex items-center gap-stack-md text-on-surface-variant px-stack-md py-stack-sm hover:bg-slate-600 transition-colors duration-200 ease-in-out ml-6"
            >Sobre Nós</a
          > </li>
          <li>
            <a href="../pages/faleConosco.php" class="flex items-center gap-stack-md text-on-surface-variant px-stack-md py-stack-sm hover:bg-slate-600 transition-colors duration-200 ease-in-out ml-6"
            >Contato</a>
          </li>
        </ul>
       </li>
       <!---Comentários-->
       <li class="list-none">
        <button onclick="toggleSubmenu('submenuComentarios')"
          class="flex items-center gap-stack-md text-on-surface-variant px-stack-md py-stack-sm hover:bg-slate-600 transition-colors duration-200 ease-in-out"
        >
          <span class="material-symbols-outlined" data-icon="comment"
            >comment</span
          >
          <span class="font-body-md text-body-md w-full">Comentários</span>
        </button >
        <ul id="submenuComentarios" class="max-h-0 overflow-hidden pl-10 transition-all duration-300">
          <li>
            <a href="../comentarios/gerenciar-comentarios.php" class="flex items-center gap-stack-md text-on-surface-variant px-stack-md py-stack-sm hover:bg-slate-600 transition-colors duration-200 ease-in-out ml-6">Gerenciar Comentários</a>
          </li>
        </ul>
       </li>
        <!-- LogOut-->
      </nav>
      <div
        class="px-stack-md pt-stack-md mt-auto border-t border-slate-600 flex items-center gap-3"
      >
       <a href="../php/controllers/logoutControllers.php" class="text-on-surface-variant hover:text-red-500 transition-colors duration-200">Logout</a>
       
      </div>
    </aside>
    <!-- Top Navigation Shell -->
    <header
      class="fixed top-0 right-0 w-[calc(100%-260px)] h-header-height z-40 bg-surface-container-lowest border-b border-outline-variant flex justify-between items-center px-margin-page"
    >
      <div class="flex items-center gap-stack-md w-1/3">
        <div class="relative w-full max-w-sm">
    
        </div>
      </div>
      <div class="flex items-center gap-6">
      <div id="notificacao" class="hidden fixed top-5 right-5 p-4 rounded-lg text-white shadow-lg z-50"></div>
  
        <div class="h-6 w-px bg-outline-variant"></div>
        <a href="../../contacto.php" class="font-label-md text-label-md text-primary  border-b hover:border-primary  font-bold"
          >Ir para a página Contato</a
        >
      </div>
    </header>
    <!-- Main Content Canvas -->
    <main class="ml-[260px] pt-header-height min-h-screen">
      <div class="max-w-[1280px] mx-auto p-margin-page">
        <!-- Breadcrumbs & Title -->
        <div class="flex justify-between items-end mb-stack-lg">
          <div>
            <h2 class="font-headline-xl text-headline-xl text-on-surface mb-1">
              Contato
            </h2>
            <nav class="flex items-center gap-2 font-label-sm text-label-sm">
              <span class="text-on-surface-variant">Páginas</span>
              <span
                class="material-symbols-outlined text-[12px] text-on-surface-variant"
                data-icon="chevron_right"
                >chevron_right</span
              >
            </nav>
          </div>
          
        </div>
        <!-- Bento Layout Content -->
        <div class="grid grid-cols-12 gap-gutter">
          <!-- Main Form Card -->
          <div class="col-span-12 lg:col-span-8 space-y-gutter">
            <div
              class="bg-surface-container-lowest border border-outline-variant rounded-xl p-stack-lg"
            >
              <div
                class="flex items-center gap-2 mb-stack-lg border-b border-outline-variant pb-stack-sm"
              >
                <span
                  class="material-symbols-outlined text-primary"
                  data-icon="edit_note"
                  >edit_note</span
                >
                <h3 class="font-headline-md text-headline-md text-on-surface">
                  Conteúdo da Página
                </h3>
              </div>
              <form class="space-y-stack-lg" method="POST" enctype="multipart/form-data" id="form1">
                <div>
                  <label
                    class="block font-label-md text-label-md text-on-surface-variant mb-2 uppercase tracking-wide"
                    >Título Página</label
                  >
                  <input
                    class="w-full border border-outline-variant p-stack-md rounded-lg focus:border-primary focus:ring-1 focus:ring-primary/20 transition-all font-body-md text-body-md"
                    placeholder="Ex: Nossa História"
                    type="text"
                    value="Sobre a Instituição"
                   name="titulo"/>
                </div>
                <div>
                  <label
                    class="block font-label-md text-label-md text-on-surface-variant mb-2 uppercase tracking-wide"
                    >Descrição da Página</label
                  >
                  <!-- Mock Rich Text Editor Container -->
                  <div
                    class="border border-outline-variant rounded-lg overflow-hidden focus-within:border-primary transition-all"
                  >
                    <div
                      class="bg-surface-container-low p-2 border-b border-outline-variant flex gap-2"
                    >
                    
                     <h2 class="font-bold text-lg text-white">Descrição da Página</h2>
                    </div>
                    <textarea
                      class="w-full p-stack-md border-none focus:ring-0 font-body-md text-body-md leading-relaxed bg-surface-container-lowest"
                      placeholder="Página sobre a nossa missão, valores e história..."
                      rows="12"
                    name="descricao"></textarea
                    >
                  </div>
                  <div class="flex gap-stack-sm mt-10">
            <button type="reset" 
              class="px-6 py-2 border border-outline text-slate-900 font-label-md hover:text-white text-label-md rounded-lg hover:bg-green-800 transition-colors"
            >
              Descartar Alterações
            </button>
            <button name="salvar_texto" type="submit" 
              class="px-6 py-2 bg-green-600 text-white font-label-md text-label-md rounded-lg hover:brightness-110 shadow-sm flex items-center gap-2 transition-transform active:scale-95"
            >
              <span
                class="material-symbols-outlined text-[18px]"
                data-icon="publish"
                >publish</span
              >
              Atualizar 
            </button>
          </div>
                  <p
                    class="mt-2 text-label-sm font-label-sm text-slate-500"
                  >
                    Dica: Use parágrafos curtos para melhor legibilidade em
                    dispositivos móveis.
                  </p>
                </div>
              </form>
            </div>
            <!-- SEO Optimization Card -->
          
          </div>
          <!-- Sidebar / Utility Cards -->
          <div class="col-span-12 lg:col-span-4 space-y-gutter">
            <!-- Status Card -->
            
            <!-- Featured Image Card -->
         
              <h4
                class="font-label-md text-label-md text-slate-500 mb-stack-md uppercase"
              >
                Imagem dos Resposáveis da Instituição
              </h4>
              <div
              class="relative w-full h-80   border border-outline-variant rounded-xl  flex items-center justify-center "
              >
                <form  id="form2"
    method="POST"
    enctype="multipart/form-data"
    class="space-y-stack-lg bg-white p-6 rounded-xl shadow-md"
>

    <!-- IMAGEM DIRETOR -->
    <div class="bg-slate-100 p-4 rounded-xl">
        <label class="block mb-2 font-semibold text-gray-700">
            Foto do Diretor Pedagógico
        </label>

        <input
            type="file"
            name="imageOne"
            accept="image/*"
            required
            class="w-full border border-gray-300 rounded-lg p-3 bg-white"
        >
    </div>

    <!-- IMAGEM SECRETARIA -->
    <div class="bg-slate-100 p-4 rounded-xl">
        <label class="block mb-2 font-semibold text-gray-700">
            Foto da Secretária Administrativa
        </label>

        <input
            type="file"
            name="imageTwo"
            accept="image/*"
            required
            class="w-full border border-gray-300 rounded-lg p-3 bg-white"
        >
    </div>
  <button type="reset"class="bg-primary hover:bg-primary/80 text-white font-bold py-2 px-4 rounded">
    Cancelar
  </button>
    
  <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
    Atualizar
  </button>
</form>
                
               
              
            </div>
            <!-- Quick Info / Help -->
            
              <!-- Abstract bg shape -->
              <div
                class="absolute -right-8 -bottom-8 w-32 h-32 bg-surface-tint opacity-20 rounded-full blur-2xl"
              ></div>
            </div>
          </div>
        </div>
      </div>
    </main>
    <!-- Footer Shell -->
    <footer
      class="ml-[260px] bg-surface-container-lowest border-t border-outline-variant w-[calc(100%-260px)] py-stack-md"
    >
      <div class="flex justify-between items-center px-margin-page w-full">
        <div class="flex gap-stack-lg">
          <span class="font-label-md text-label-md font-bold text-primary"
            >IPN</span
          >
          <p class="font-label-sm text-label-sm text-slate-500">
            © 2024 IPN Portal de Notícias. Todos os direitos reservados.
          </p>
        </div>
        <div class="flex gap-stack-md">
          <a
            class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary transition-opacity opacity-80 hover:opacity-100 hover:underline"
            href="#"
            >Privacidade</a
          >
          <a
            class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary transition-opacity opacity-80 hover:opacity-100 hover:underline"
            href="#"
            >Termos de Uso</a
          >
          <a
            class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary transition-opacity opacity-80 hover:opacity-100 hover:underline"
            href="#"
            >Suporte</a
          >
        </div>
      </div>
    </footer>
<!-- Script para lidar com o envio do formulário -->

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
<!-- Função para mostrar notificações -->
<script src="../js/notificacaopage.js" ></script>
     
  </body>
</html>
