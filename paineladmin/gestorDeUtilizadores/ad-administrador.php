<?php
session_start();

if (!isset($_SESSION['administrador_id'])) {
    header("Location: index.php");
    exit();
}

include '../php/conection.php';

$msg = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nome_utilizador = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    // Verificar se todos os campos foram preenchidos
    if (empty($nome_utilizador) || empty($email) || empty($senha)) {

        $error = "Todos os campos são obrigatórios.";

    }
    // Validar o formato do e-mail
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Por favor, introduza um e-mail válido.";

    }
    else {

        try {

            // Verificar se já existe um utilizador com o mesmo nome ou e-mail
            $sqlVerifica = "SELECT id FROM administradores 
                            WHERE nome_utilizador = :nome 
                            OR email = :email";

            $stmtVerifica = $conn->prepare($sqlVerifica);
            $stmtVerifica->execute([
                ':nome'  => $nome_utilizador,
                ':email' => $email
            ]);

            if ($stmtVerifica->fetch()) {

                $error = "Já existe um administrador com este nome de utilizador ou e-mail.";

            } else {

                // Criptografar a senha
                $palavra_passe = password_hash($senha, PASSWORD_DEFAULT);

                $ativo = 1;

                $sql = "INSERT INTO administradores
                        (nome_utilizador, palavra_passe, email, ativo)
                        VALUES
                        (:nome, :senha, :email, :ativo)";

                $stmt = $conn->prepare($sql);

                $query = $stmt->execute([
                    ':nome'  => $nome_utilizador,
                    ':senha' => $palavra_passe,
                    ':email' => $email,
                    ':ativo' => $ativo
                ]);

                if ($query) {
                    $msg = "Administrador cadastrado com sucesso!";
                } else {
                    $error = "Algo correu mal. Por favor tente novamente.";
                }

                $stmt = null;
            }

            $stmtVerifica = null;

        } catch (PDOException $e) {

            $error = "Erro na base de dados: " . $e->getMessage();

        }
    }
}
?>


<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Cadastrar Administrador | IPN Admin</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;600;700;900&amp;family=Inter:wght@400;600&amp;display=swap"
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
              "secondary-container": "#58fdc8",
              "on-surface": "#191c1e",
              "tertiary-fixed": "#c9e6ff",
              "secondary-fixed": "#58fdc8",
              "on-primary-fixed-variant": "#3c475a",
              error: "#ba1a1a",
              "on-primary": "#ffffff",
              "inverse-primary": "#bcc7de",
              "on-primary-container": "#8590a6",
              "on-primary-fixed": "#111c2d",
              "secondary-fixed-dim": "#2ee0ad",
              "surface-variant": "#e0e3e5",
              "primary-fixed": "#d8e3fb",
              "on-tertiary-container": "#0099d9",
              "surface-container-highest": "#e0e3e5",
              "on-background": "#191c1e",
              "primary-container": "#1e293b",
              "tertiary-container": "#002c42",
              "on-secondary-fixed": "#002116",
              "inverse-surface": "#2d3133",
              secondary: "#006c51",
              "on-secondary-container": "#007256",
              "surface-container-low": "#f2f4f6",
              "outline-variant": "#c5c6cd",
              "on-tertiary": "#ffffff",
              "surface-container": "#eceef0",
              "surface-container-lowest": "#ffffff",
              tertiary: "#001624",
              "surface-tint": "#545f73",
              "surface-container-high": "#e6e8ea",
              "on-error-container": "#93000a",
              primary: "#091426",
              "on-tertiary-fixed": "#001e2f",
              "on-error": "#ffffff",
              "on-tertiary-fixed-variant": "#004c6e",
              outline: "#75777d",
              "on-surface-variant": "#45474c",
              surface: "#f7f9fb",
              "surface-bright": "#f7f9fb",
              "primary-fixed-dim": "#bcc7de",
              "inverse-on-surface": "#eff1f3",
              "on-secondary-fixed-variant": "#00513c",
              "tertiary-fixed-dim": "#89ceff",
              "error-container": "#ffdad6",
              "surface-dim": "#d8dadc",
              background: "#f7f9fb",
              "on-secondary": "#ffffff",
            },
            borderRadius: {
              DEFAULT: "0.125rem",
              lg: "0.25rem",
              xl: "0.5rem",
              full: "0.75rem",
            },
            spacing: {
              "stack-sm": "12px",
              gutter: "24px",
              "stack-md": "24px",
              "stack-lg": "48px",
              unit: "8px",
              "container-padding": "32px",
            },
            fontFamily: {
              "headline-xl": ["Hanken Grotesk"],
              "headline-lg": ["Hanken Grotesk"],
              caption: ["Inter"],
              "label-md": ["Inter"],
              "body-md": ["Inter"],
              "body-lg": ["Inter"],
              "headline-md": ["Hanken Grotesk"],
            },
            fontSize: {
              "headline-xl": [
                "40px",
                {
                  lineHeight: "1.2",
                  letterSpacing: "-0.02em",
                  fontWeight: "700",
                },
              ],
              "headline-lg": [
                "32px",
                { lineHeight: "1.25", fontWeight: "600" },
              ],
              caption: ["12px", { lineHeight: "1.4", fontWeight: "400" }],
              "label-md": ["14px", { lineHeight: "1", fontWeight: "600" }],
              "body-md": ["16px", { lineHeight: "1.5", fontWeight: "400" }],
              "body-lg": ["18px", { lineHeight: "1.6", fontWeight: "400" }],
              "headline-md": ["24px", { lineHeight: "1.3", fontWeight: "600" }],
            },
          },
        },
      };
    </script>
    <style>
      body {
        background-color: #f7f9fb;
        font-family: "Inter", sans-serif;
        margin: 0;
        -webkit-font-smoothing: antialiased;
      }
      .material-symbols-outlined {
        font-variation-settings:
          "FILL" 0,
          "wght" 400,
          "GRAD" 0,
          "opsz" 20;
        vertical-align: middle;
      }
      .form-input-focus:focus {
        outline: none;
        border-color: #58fdc8;
        box-shadow: 0 0 0 3px rgba(88, 253, 200, 0.15);
      }
    </style>
  </head>
  <body class="bg-background text-on-background">
    <!-- SideNavBar -->
    <aside
      class="w-[280px] h-full fixed left-0 top-0 bg-primary dark:bg-primary flex flex-col py-stack-md z-50"
    >
      <div class="px-6 mb-8">
        <h1
          class="font-headline-md text-headline-md text-on-primary font-bold tracking-tight"
        >
          IPN Admin
        </h1>
      </div>
      <nav class="flex-1 flex flex-col">
        <a
          class="flex items-center gap-3 px-4 py-3 text-on-primary-container hover:text-on-primary hover:bg-primary-container/50 transition-colors font-label-md text-label-md"
          href="../dashboard.php"
        >
          <span class="material-symbols-outlined">dashboard</span>
          Painel Principal
        </a>
        <!-- button Prinpal Usuarios -->
         <ul class="w-64 text-white">
                <li class="list-none">
          <button
            onclick="toggleSubmenu('submenuUsuarios')"
            class="flex items-center gap-3 px-4 py-3 text-green-500 border-l-4 border-green-500 hover:text-on-primary hover:bg-primary-container/50 transition-colors font-label-md text-label-md"
          >
            <span class="material-symbols-outlined">people</span>
            <span class="font-body-md">Usuários</span>
          </button>

          <ul
            id="submenuUsuarios"
            class="max-h-0 overflow-hidden pl-20 transition-all duration-300"   >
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
        <!--Categorias-->
        <li class="list-none">
            <button
                onclick="toggleSubmenu('submenuCategorias')"
                class="flex items-center gap-3 px-4 py-3 text-on-primary-container   hover:text-on-primary hover:bg-primary-container/50 transition-colors font-label-md text-label-md"
            >
                <span class="material-symbols-outlined">category</span>
                <span class="font-body-md">Categorias</span>
            </button>
    
            <ul
                id="submenuCategorias"
                class="max-h-0 overflow-hidden pl-20 transition-all duration-300"   >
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

            
         </li>
          </ul>
            <!-- Subcategorias -->
                 <li class="list-none">
            <button
                onclick="toggleSubmenu('submenuSubcategorias')"
                class="flex items-center gap-3 px-4 py-3 text-on-primary-container   hover:text-on-primary hover:bg-primary-container/50 transition-colors font-label-md text-label-md"
            >
                
                 <span class="material-symbols-outlined">account_tree</span>
          Subcategoria
            </button>
    
            <ul
                id="submenuSubcategorias"
                class="max-h-0 overflow-hidden pl-20 transition-all duration-300"   >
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
       
          <!---Publicações-->
                <li class="list-none">
            <button
                onclick="toggleSubmenu('submenuPublicacoes')"
                class="flex items-center gap-3 px-4 py-3 text-on-primary-container   hover:text-on-primary hover:bg-primary-container/50 transition-colors font-label-md text-label-md"
            >
                <span class="material-symbols-outlined">article</span>
                <span class="font-body-md">Publicações</span>
            </button>
            <!-- Submenu Publicações -->
            <ul
                id="submenuPublicacoes"
                class="max-h-0 overflow-hidden pl-20 transition-all duration-300"   >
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
        <!---Paginas-->
        <li class="list-none">
            <button
                onclick="toggleSubmenu('submenuPaginas')"
                class="flex items-center gap-3 px-4 py-3 text-on-primary-container   hover:text-on-primary hover:bg-primary-container/50 transition-colors font-label-md text-label-md"
            >
                <span class="material-symbols-outlined">description</span>
                <span class="font-body-md">Páginas</span>
            </button>
            <!-- Submenu Páginas -->
            <ul
                id="submenuPaginas"
                class="max-h-0 overflow-hidden pl-20 transition-all duration-300"   >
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
        <!---Comentários-->
        <li class="list-none">
            <button
                onclick="toggleSubmenu('submenuComentarios')"
                class="flex items-center gap-3 px-4 py-3 text-on-primary-container   hover:text-on-primary hover:bg-primary-container/50 transition-colors font-label-md text-label-md"
            >
                <span class="material-symbols-outlined">comment</span>
                <span class="font-body-md">Comentários</span>
            </button>
            <!-- Submenu Comentários -->
            <ul
                id="submenuComentarios"
                class="max-h-0 overflow-hidden pl-20 transition-all duration-300"   >
                <li>
                <a href="../comentarios/gerenciar-comentarios.php" class="block py-2 hover:text-green-600 transition">
                    Gerenciar Comentários
                </a>
                </li>
            </ul>
        </li>
      </nav>
      <div class="px-6 mt-auto">
        <a
          href="../php/controllers/logoutControllers.php"
          class="w-full bg-secondary-fixed text-on-secondary-fixed py-3 rounded-lg font-label-md text-label-md flex items-center justify-center gap-2 hover:brightness-110 active:scale-95 transition-all"
        >
          <span class="material-symbols-outlined">logOut</span>
          Sair
      </a>
      </div>
    </aside>
    <!-- Main Content Wrapper -->
    <div class="ml-[280px] min-h-screen flex flex-col">
      <!-- TopNavBar -->
      <header
        class="flex justify-between items-center w-full px-container-padding h-16 sticky top-0 z-40 bg-surface dark:bg-inverse-surface border-b border-outline-variant"
      >
        <div class="flex items-center flex-1">
          <div class="relative w-full max-w-md">
            
          </div>
        </div>
        <div class="flex items-center gap-4">
          <button
            class="p-2 text-on-surface-variant hover:text-primary transition-colors"
          >
            <span class="material-symbols-outlined">notifications</span>
          </button>
          <button
            class="p-2 text-on-surface-variant hover:text-primary transition-colors"
          >
            <span class="material-symbols-outlined">settings</span>
          </button>
          <div
            class="w-8 h-8 rounded-full overflow-hidden border border-outline-variant"
          >
            <img
              alt="User Profile"
              class="w-full h-full object-cover"
              data-alt="Professional headshot of a corporate administrator, clear and brightly lit profile picture with a minimalist blurred background. The subject is wearing a professional suit, reflecting authority and precision. High-end modern photography style that complements the clean dashboard aesthetic."
              src="https://lh3.googleusercontent.com/aida-public/AB6AXuCcK-QlSmczQ9cgSp5J2eHvkAWYxHBsB-bAw43pjq6Ax81Ao6-_SDl5czbHW4en0J2ImKk_Qza5kdUlMitZgZAhYkU7R_fCpqTyYIbfkmUaSroL5V5D1XjlE8A-zufzXVmfV5Ikp7Odvkkus2F_CegC9nxWUVA0KjfZVgfEXS1uU_nbWXP2YfBc5avJyta-wNjFX4pkfKMxVW6sELXpuYdwuPB_fqhtcZ_slTww5kbdui0xKImlLTy7PhyZX0ihHLxP3BPx3nJ2bC31"
            />
          </div>
        </div>
      </header>
  <!-- Mensagens -->
<?php if (!empty($msg)) { ?>
    
      <div class="alert alert-success w-[390px] bg-green-100 border border-green-400 text-green-700 px-4 py-3 m-4 rounded relative" role="alert">
          <strong>Sucesso!</strong> <?php echo htmlentities($msg); ?>
      </div>
      <?php } ?>
      
      <?php if (!empty($error)) { ?>
      <div class="alert alert-danger w-[390px] bg-red-100 border border-red-400 text-red-700 px-4 py-3 m-4 rounded relative" role="alert">
          <strong>Erro!</strong> <?php echo htmlentities($error); ?>
      
    </div>
<?php } ?>
      <!-- Page Canvas -->
      <main class="flex-1 p-container-padding">
        <!-- Breadcrumb & Header -->
        <div class="mb-stack-lg">
        
          <h2 class="font-headline-lg text-headline-lg text-on-surface">
            Cadastrar Administrador
          </h2>
        </div>
        <!-- Content Grid / Form Card -->
        <div class="grid grid-cols-12 gap-8">
          <div class="col-span-12 lg:col-span-10 xl:col-span-6">
            <div
              class="bg-surface-container-lowest border border-outline-variant rounded-xl p-stack-lg shadow-sm hover:shadow-md transition-shadow text"
            >
              <div class="mb-stack-md flex items-center gap-3">
                <div
                  class="w-10 h-10 bg-secondary-container/20 text-secondary flex items-center justify-center rounded-lg"
                >
                  <span class="material-symbols-outlined">person_add</span>
                </div>
                <div class="flex flex-col justify-center align-center">
                  <h3 class="font-headline-md text-headline-md text-on-surface">
                    Novo Administrador
                  </h3>
                  <p class="text-on-surface-variant font-body-md text-body-md">
                    Preencha os dados abaixo para criar um novo acesso ao
                    sistema.
                  </p>
                </div>
              </div>
              <form method="POST"  class="space-y-6">
                <div class="space-y-2">
                  <label
                    class="block font-label-md text-label-md text-on-surface-variant"
                    for="username"
                    >Utilizador</label
                  >
                  <div class="relative">
                    <span
                      class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline"
                      >badge</span
                    >
                    <input
                      class="w-full h-12 pl-12 pr-4 bg-white border border-outline-variant rounded-lg text-body-md form-input-focus transition-all"
                      id="username"
                      placeholder="Nome do utilizador"
                      type="text"
                       name="username"
                    />
                  </div>
                </div>
                <div class="space-y-2">
                  <label
                    class="block font-label-md text-label-md text-on-surface-variant"
                    for="email"
                    >Email</label
                  >
                  <div class="relative">
                    <span
                      class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline"
                      >mail</span
                    >
                    <input
                      class="w-full h-12 pl-12 pr-4 bg-white border border-outline-variant rounded-lg text-body-md form-input-focus transition-all"
                      id="email"
                      placeholder="Email"
                      type="email"
                      name="email"
                    />
                  </div>
                </div>
                <div class="space-y-2">
                  <label
                    class="block font-label-md text-label-md text-on-surface-variant"
                    for="password"
                    >Senha</label
                  >
                  <div class="relative">
                    <span
                      class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline"
                      >lock</span
                    >
                    <input
                      class="w-full h-12 pl-12 pr-12 bg-white border border-outline-variant rounded-lg text-body-md form-input-focus transition-all"
                      id="password"
                      placeholder="Senha"
                      type="password"
                      name="senha"
                    />
                   
                  </div>
                  <p
                    class="text-caption font-caption text-on-surface-variant/70"
                  >
              
                  </p>
                </div>
                <div class="pt-4">
                  <button
                    class="w-full h-[48px] bg-green-500 text-on-secondary-fixed font-headline-md text-label-md rounded-lg flex items-center justify-center gap-2 hover:brightness-140 active:scale-[1] transition-all shadow-sm"
                    type="submit"
                  
                  >
                    <span class="material-symbols-outlined">save</span>
                    Salvar Administrador
                  </button>
                </div>
              </form>
            </div>
          </div>
        
       
          
        </div>
      </main>
      <!-- Footer -->
      <footer
        class="mt-auto px-container-padding py-6 border-t border-outline-variant bg-surface flex justify-between items-center"
      >
        <p class="text-on-surface-variant font-label-md text-label-md">
          2026 © IPN - Todos os direitos reservados
        </p>
        <div
          class="flex gap-6 text-on-surface-variant font-label-md text-label-md"
        >
          <a class="hover:text-primary transition-colors" href="#"
            >Política de Privacidade</a
          >
          <a class="hover:text-primary transition-colors" href="#"
            >Termos de Uso</a
          >
          <a class="hover:text-primary transition-colors" href="#">Suporte</a>
        </div>
      </footer>
    </div>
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
    <!-- Micro-interactions Script -->
    <script>
      document.addEventListener("DOMContentLoaded", () => {
        // Password Visibility Toggle
        const togglePass =
          document.querySelector(
            'button .material-symbols-outlined:contains("visibility")',
          ) || document.querySelector("button .material-symbols-outlined");
        if (togglePass && togglePass.textContent === "visibility") {
          togglePass.parentElement.addEventListener("click", () => {
            const input = document.getElementById("password");
            if (input.type === "password") {
              input.type = "text";
              togglePass.textContent = "visibility_off";
            } else {
              input.type = "password";
              togglePass.textContent = "visibility";
            }
          });
        }

        // Simple form submit animation
    //const form = document.querySelector("form");
       // form.addEventListener("submit", (e) => {
         // e.preventDefault();
         // const btn = form.querySelector('button[type="submit"]');
        //  const originalContent = btn.innerHTML;
         // btn.innerHTML =
         //   '<span class="material-symbols-outlined animate-spin">refresh</span> Salvando...';
         // btn.disabled = true;
         // btn.classList.add("opacity-70", "cursor-not-allowed");

          //setTimeout(() => {
           // btn.innerHTML =
           //   '<span class="material-symbols-outlined">check_circle</span> Administrador Salvo!';
           // btn.classList.remove("bg-secondary-fixed");
           // btn.classList.add("bg-green-600", "text-white");

           // setTimeout(() => {
           //   btn.innerHTML = originalContent;
           //   btn.disabled = false;
           //   btn.classList.remove(
           //     "opacity-70",
           //     "cursor-not-allowed",
           //     "bg-green-600",
           //     "text-white",
           //   );
           //   btn.classList.add("bg-secondary-fixed");
           //   form.reset();
           // }, 2000);
         // }, 1500);});
     
});
    </script>
  </body>
</html>
