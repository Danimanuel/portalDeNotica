<?php
session_start();

if(!isset($_SESSION['administrador_id'])){
    header("Location: index.php");
    exit();
}


include 'php/conection.php';

/* 🔥 FUNÇÃO GLOBAL SEGURA */
function countTable($conn, $sql) {
    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['total'] : 0;
    } catch (Exception $e) {
        return 0;
    }
}

/** Categorias Config */
$totalCategorias = countTable(
    $conn,
    "SELECT COUNT(*) AS total FROM categorias WHERE ativo = '1'"
);

/** Subcategorias Config */
$totalSubcategorias = countTable(
    $conn,
    "SELECT COUNT(*) AS total FROM subcategorias WHERE ativo = '1'"
);

/** Noticias Config */
$totalNoticias = countTable(
    $conn,
    "SELECT COUNT(*) AS total FROM noticias WHERE ativo = '1'"
);

/** Noticias Apagadas Config */
$totalNoticiasApagadas = countTable(
    $conn,
    "SELECT COUNT(*) AS total FROM noticias WHERE ativo = '0'"
);
?>

<!doctype html>
<html class="light" lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>IPN Portal - News Administration</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&amp;display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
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
              background: "#fbf8fa",
              "surface-variant": "#e4e2e3",
              "inverse-on-surface": "#f3f0f2",
              surface: "#fbf8fa",
              "on-secondary": "#ffffff",
              "on-tertiary-fixed-variant": "#564427",
              "on-primary-fixed": "#111c2d",
              "outline-variant": "#c5c6cd",
              "on-secondary-fixed": "#002113",
              error: "#ba1a1a",
              "on-surface": "#1b1b1d",
              "error-container": "#ffdad6",
              "on-secondary-fixed-variant": "#005236",
              secondary: "#006c49",
              primary: "#091426",
              tertiary: "#1e1200",
              "on-secondary-container": "#00714d",
              outline: "#75777d",
              "on-primary-container": "#8590a6",
              "on-background": "#1b1b1d",
              "inverse-primary": "#bcc7de",
              "surface-tint": "#545f73",
              "surface-container-lowest": "#ffffff",
            },
            borderRadius: {
              DEFAULT: "0.25rem",
              lg: "0.5rem",
              xl: "0.75rem",
              full: "9999px",
            },
            spacing: {
              xs: "8px",
              xl: "32px",
              md: "16px",
              lg: "24px",
              "max-content-width": "1440px",
              "sidebar-width": "260px",
              sm: "12px",
              base: "4px",
            },
            fontFamily: {
              "body-md": ["Inter"],
              "stat-value": ["Inter"],
              h2: ["Inter"],
              "body-lg": ["Inter"],
              h1: ["Inter"],
              h3: ["Inter"],
              "label-caps": ["Inter"],
            },
            fontSize: {
              "body-md": ["14px", { lineHeight: "20px", fontWeight: "400" }],
              "stat-value": ["28px", { lineHeight: "32px", fontWeight: "700" }],
              h2: [
                "24px",
                {
                  lineHeight: "32px",
                  letterSpacing: "-0.01em",
                  fontWeight: "600",
                },
              ],
              "body-lg": ["16px", { lineHeight: "24px", fontWeight: "400" }],
              h1: [
                "30px",
                {
                  lineHeight: "38px",
                  letterSpacing: "-0.02em",
                  fontWeight: "700",
                },
              ],
              h3: ["20px", { lineHeight: "28px", fontWeight: "600" }],
              "label-caps": [
                "12px",
                {
                  lineHeight: "16px",
                  letterSpacing: "0.05em",
                  fontWeight: "600",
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
      }
      body {
        background-color: #fbf8fa;
      }
    </style>
  </head>
  <body class="font-body-md text-on-surface">
    <!-- SideNavBar Component -->
    <aside
      class="fixed left-0 top-0 h-screen w-sidebar-width bg-primary-container flex flex-col z-50"
    >
      <div class="p-lg">
        <h1 class="text-h3 font-h3 font-bold text-white">
          IPN Portal
        </h1>
       
      </div>
      <nav class="flex-grow mt-md overflow-y-auto">
        <a
          class="flex items-center gap-md py-md px-lg border-l-4 border-secondary text-secondary-fixed bg-surface-container-highest/10 transition-colors duration-200"
          href="dashboard.php"
        >
          <span class="material-symbols-outlined" data-icon="dashboard"
            >dashboard</span
          >
          <span class="font-body-md">Painel</span>
        </a>
        <ul class="w-64 text-white">


        <li class="list-none">
          <button
            onclick="toggleSubmenu('submenuUsuarios')"
            class="flex items-center gap-md py-md px-lg text-white hover:bg-slate-300/25 transition-colors duration-200"
          >
            <span class="material-symbols-outlined">people</span>
            <span class="font-body-md">Usuários</span>
          </button>

          <ul
            id="submenuUsuarios"
            class="max-h-0 overflow-hidden pl-20 transition-all duration-300"   >
            <li>
              <a href="gestorDeUtilizadores/gerenciar-administrador.php" class="block py-2 hover:text-green-600 transition">
                Gerenciar Usuários
              </a>
              </li>
              <li>
              <a href="gestorDeUtilizadores/ad-administrador.php" class="block py-2 hover:text-green-600 transition">
                Adicionar Usuário
              </a>
            </li>
          </ul>
        </li>
  <li class="list-none">

  <!-- Botão principal -->
  <button
    onclick="toggleSubmenu('submenuCategorias')"
    class="flex items-center justify-between w-full gap-md py-md px-lg text-white hover:bg-slate-300/25 transition-colors duration-200"
  >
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
      <a href="categorias/categorias.php" class="block py-2 hover:text-green-600 transition">
        Nova Categoria
      </a>
    </li>

    <li>
      <a href="categorias/gerenciar-categorias.php" class="block py-2 hover:text-green-600 transition">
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
      <a href="subcategorias/ad-subcategorias.php" class="block py-2 hover:text-green-600 transition">
        Nova Subcategoria
      </a>
    </li>

    <li>
      <a href="subcategorias/gerenciar-subcategorias.php" class="block py-2 hover:text-green-600 transition">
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
  >
    <li>
      <a href="publicacoes/publications.php" class="block py-2 hover:text-green-600 transition">
        Adicionar Publicação
      </a>
    </li>

    <li>
      <a href="publicacoes/gerenciar-publicacoes.php" class="block py-2 hover:text-green-600 transition">
        Gerenciar Publicações
      </a>
    </li>

    <li>
      <a href="publicacoes/lixeira.php" class="block py-2 hover:text-green-600 transition">
        Lixeira
      </a>
    </li>
  </ul>

</li>
<!-- Paginas -->
<li class="list-none">

  <!-- Botão principal -->
  <button
    onclick="toggleSubmenu('submenuPaginas')"
    class="flex items-center justify-between w-full gap-md py-md px-lg text-white hover:bg-slate-300/25 transition-colors duration-200"
  >

    <div class="flex items-center gap-md">
      <span class="material-symbols-outlined" data-icon="account_tree">
        account_tree
      </span>

      <span class="font-body-md">
        Paginas
      </span>
    </div>

    <span class="material-symbols-outlined text-sm">
      expand_more
    </span>

  </button>

  <!-- Submenu -->
  <ul
    id="submenuPaginas"
    class="max-h-0 overflow-hidden pl-10 transition-all duration-300"
  >
    <li>
      <a href="pages/faleConosco.php" class="block py-2 hover:text-green-600 transition">
       Contatos
      </a>
    </li>

    <li>
      <a href="pages/SobreNos.php" class="block py-2 hover:text-green-600 transition">
        Sobre Nós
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
      <a href="comments/comentario.php" class="block py-2 hover:text-green-600 transition">
        Gerenciar Comentários
      </a>
    </li>
  </ul>

</li>
           
      
      </nav>
     
       
        <a
          class="flex items-center gap-md py-md px-lg text-on-primary-container/70 hover:text-on-primary-container transition-colors duration-200"
          href="php/controllers/logoutControllers.php"
        >
          <span class="material-symbols-outlined" data-icon="logout"
            >logout</span
          >
          <span class="font-body-md">Logout</span>
        </a>
      </div>
    </aside>
    <!-- Main Content Shell -->
    <main class="ml-sidebar-width min-h-screen">
      <!-- TopAppBar Component -->
      <header
        class="sticky top-0 right-0 z-40 bg-surface/95 backdrop-blur-md border-b border-outline-variant flex justify-between items-center h-[72px] px-xl"
      >
        <div class="flex items-center gap-xl flex-grow">
          <h1 class="font-h1 text-h1 text-on-surface">Dashboard</h1>
          <p class="text-on-surface-variant text-body-lg">
            Bem-vindo(a) de volta, Administrador(a)!
          </p>
        </div>
        <div class="flex items-center gap-lg">
         
          <a href="publicacoes/publications.php"
            class="bg-green-800 text-on-primary px-lg py-xs rounded-lg font-body-md hover:opacity-90 active:scale-95 transition-all"
          >
            Nova Publicação
          </a>
             <a href="../index.php"
            class="bg-green-800 text-on-primary px-lg py-xs rounded-lg font-body-md hover:opacity-90 active:scale-95 transition-all"
          >
           Ir para as Notícias
          </a>
          <div class="flex items-center gap-sm ml-md">
            <div class="text-right">
              <p class="font-body-md font-bold text-on-surface leading-none">
                Admin
              </p>
            
            </div>
            <img
              alt="Administrator Profile"
              class="w-10 h-10 rounded-full object-cover ring-2 ring-outline-variant"
              data-alt="A professional headshot of a middle-aged man with short dark hair and a neat beard, wearing a formal navy blue suit. The background is a soft-focus corporate office with warm lighting and deep blue accents. The style is sharp, professional, and consistent with high-end corporate photography."
              src="https://lh3.googleusercontent.com/aida-public/AB6AXuBR4dtWDgb3zpVEVQ9Sc-ysWS_4uYDCa6wXlQLp2oJcXeBo5hijTtMx0zsCp7syhXTYl7J9w2KuVX6pb5Liaxtip1DCE3aHIkOuZvACrKp10puabAZtxKAoHE0nbTLDEVdMqgw9TWxPwt_1TgTUqnrhKmvD4NMoY89GDXxdes23pqE7U3D1g31xvSrI0jCL2mRyHt6hpVWC3oDssTplh1cbCVUNRkE05RPyAkzd_Vkzd2AEOvUyoOzaaGz8B1PLB6DqBCL74aclU_g"
            />
          </div>
        </div>
      </header>
      <!-- Dashboard Canvas -->
      <div class="p-xl max-w-max-content-width mx-auto">
        <!-- Bento Grid Statistics Section -->
        <div
          class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-lg mb-xl"
        >
          <!-- Active Categories -->
         <a href="categorias/gerenciar-categorias.php"> <div
            class="bg-surface-container-lowest p-lg rounded-xl border border-outline-variant shadow-sm hover:shadow-lg transition-shadow"
          >
            <div class="flex justify-between items-start mb-md">
              <div class="bg-primary-fixed-dim/20 p-sm rounded-lg">
                <span
                  class="material-symbols-outlined text-primary"
                  data-icon="category"
                  >category</span
                >
              </div>
            
            </div>
            <p class="text-on-surface-variant text-label-caps uppercase">
              Categorias Ativas
            </p>
          
 <?php
$totalCategorias = countTable($conn, "SELECT COUNT(*) AS total FROM categorias WHERE ativo = 1");
?>
<p class="font-stat-value text-stat-value text-on-surface mt-xs">
  <?= $totalCategorias ?>
</p>
          </div></a>
          <!-- Active Subcategories -->
          <a href="subcategorias/gerenciar-subcategorias.php"> <div
            class="bg-surface-container-lowest p-lg rounded-xl border border-outline-variant shadow-sm hover:shadow-lg transition-shadow"
          >
            <div class="flex justify-between items-start mb-md">
              <div class="bg-tertiary-fixed-dim/20 p-sm rounded-lg">
                <span
                  class="material-symbols-outlined text-tertiary"
                  data-icon="account_tree"
                  >account_tree</span
                >
              </div>
             
               
             
            </div>
            <p class="text-on-surface-variant text-label-caps uppercase">
              Subcategorias Ativas
            </p>
           
  <?php
$totalSubcategorias = countTable($conn, "SELECT COUNT(*) AS total FROM subcategorias WHERE ativo = 1");
?>
<p class="font-stat-value text-stat-value text-on-surface mt-xs">
  <?= $totalSubcategorias ?>
</p>
          </div></a>
          <!-- Published News -->
          <a href="publicacoes/gerenciar-publicacoes.php"> <div
            class="bg-surface-container-lowest p-lg rounded-xl border border-outline-variant shadow-sm hover:shadow-lg transition-shadow"
          >
            <div class="flex justify-between items-start mb-md">
              <div class="bg-secondary-container/20 p-sm rounded-lg">
                <span
                  class="material-symbols-outlined text-secondary"
                  data-icon="newspaper"
                  >newspaper</span
                >
              </div>
             
                
            </div>
            <p class="text-on-surface-variant text-label-caps uppercase">
              Notícias Publicadas
            </p>
          
 <?php
$totalNoticias = countTable($conn, "SELECT COUNT(*) AS total FROM noticias WHERE ativo = 1");
?>
<p class="font-stat-value text-stat-value text-on-surface mt-xs">
  <?= $totalNoticias ?>
</p>
          </div></a>
          <!-- Deleted News -->
          <a href="publicacoes/lixeira.php"> <div
            class="bg-surface-container-lowest p-lg rounded-xl border border-outline-variant shadow-sm hover:shadow-lg transition-shadow"
          >
            <div class="flex justify-between items-start mb-md">
              <div class="bg-error-container/20 p-sm rounded-lg">
                <span
                  class="material-symbols-outlined text-error"
                  data-icon="delete_outline"
                  >delete_outline</span
                >
              </div>
             
            </div>
            <p class="text-on-surface-variant text-label-caps uppercase">
              Notícias Apagadas
            </p>
          
 <?php
$totalNoticiasApagadas = countTable($conn, "SELECT COUNT(*) AS total FROM noticias WHERE ativo = 0");
?>
<p class="font-stat-value text-stat-value text-on-surface mt-xs">
  <?= $totalNoticiasApagadas ?>
</p>
          </div></a>
        </div>
        <!-- Detailed Analysis Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-lg">
          <!-- Content Distribution Table -->
       
           
            <div class="overflow-x-auto">
       
            </div>
          </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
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
