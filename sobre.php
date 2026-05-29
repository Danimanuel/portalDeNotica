<?php

include 'paineladmin/php/conection.php';

// BUSCAR TEXTO
$sql = "SELECT * FROM paginas WHERE id = 1";
$stmt = $conn->prepare($sql);
$stmt->execute();

$pagina = $stmt->fetch(PDO::FETCH_ASSOC);

// BUSCAR IMAGENS
$sql2 = "SELECT * FROM sobre_nos WHERE id = 1";
$stmt2 = $conn->prepare($sql2);
$stmt2->execute();

$imagens = $stmt2->fetch(PDO::FETCH_ASSOC);

?>
<!doctype html>
<html lang="pt">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;family=Public+Sans:wght@400;500;700&amp;display=swap"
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
    <link rel="stylesheet" href="css/output.css">
    <style>
      .material-symbols-outlined {
        font-variation-settings:
          "FILL" 0,
          "wght" 400,
          "GRAD" 0,
          "opsz" 24;
      }
      .hero-overlay {

        background-image: linear-gradient(rgba(0, 0, 0, 0.603), rgba(0, 0, 0, 0.452)),
         url("img/fun4.jpg");
        background-repeat: no-repeat;
        background-size: cover;
        background-position: 50% 50%;
        
     
        
      }
     
    </style>
  </head>
  <body class="bg-background text-on-surface font-body-md antialiased">
    <!-- TopNavBar -->
    <header
      class="  top-0 w-full  bg-surface/95  px-margin-page py-4 flex  items-center border-b border-outline-variant z-10 fixed"
    >
      <div
        class=" mx-auto w-full flex  gap-8 items-center"
      >
        <a
          class="font-headline-md text-primary font-bold tracking-tight"
          href="index.php"
          >IPN</a
        >
            <button id="menu-toggle" class="md:hidden text-on-surface-variant text-2xl">
  ☰
</button>
        <nav id="menu" class="hidden md:flex items-center space-x-8">
          <a
            class="text-on-surface-variant font-medium hover:text-primary transition-colors duration-200 font-label-sm text-label-sm"
            href="curso.html"
            >Cursos</a
          >
          <a
            class="text-primary border-b-2 border-primary pb-1 font-bold font-label-sm text-label-sm"
            href="sobre.php"
            >Sobre Nós</a
          >
          <a
            class="text-on-surface-variant font-medium hover:text-primary transition-colors duration-200 font-label-sm text-label-sm"
            href="index.php"
            >Notícias</a
          >
          <a
            class="text-on-surface-variant font-medium hover:text-primary transition-colors duration-200 font-label-sm text-label-sm"
            href="contactos.html"
            >Contacto</a
          >
        </nav>
     
      </div>
    </header>
    <main class="pt-[80px]">
      <!-- Hero Section -->
      <section
        class="relative h-[60vh] min-h-[400px] flex items-center overflow-hidden"
        
      >
      <div id="overlay">

      </div>
        <div class="absolute inset-0 z-0">
          <img
            alt=""
            class="w-full h-full object-cover"
            src=""
          />
          <div class="absolute inset-0 hero-overlay"></div>
        </div>
        <div
          class="relative z-10 max-w-container-max mx-auto px-margin-page w-full"
        >
          <div class="max-w-2xl">
            <span
              class="inline-block px-3 py-1  bg-secondary-container text-on-secondary-container font-label-sm text-label-sm rounded-full mb-stack-md uppercase tracking-widest"
              >Institucional</span
            >
          <h1
class="font-display-lg font-bold text-display-lg text-white text-on-primary mb-stack-md"
>
<?= htmlspecialchars($pagina['titulo_pagina']) ?>
</h1>
            <p class="font-body-lg font-medium text-white text-body-lg text-on-primary/90">
<?= nl2br(htmlspecialchars($pagina['conteudo'])) ?>
</p>
          </div>
        </div>
      </section>
      <!-- Nossa História Section - Asymmetric Layout -->
      <section class="py-stack-xl px-margin-page bg-surface">
        <div class="max-w-container-max mx-auto">
          <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter items-center">
            <div class="md:col-span-7 pr-stack-lg">
              <h2
                class="font-headline-lg font-bold text-headline-lg text-primary mb-stack-md"
              >
                Nossa História
              </h2>
              <div
                class="space-y-stack-md text-on-surface-variant font-body-md text-body-md"
              >
                <p>
                  Fundado com o propósito de elevar os padrões académicos
                  regionais, o IPN nasceu de uma visão compartilhada entre
                  educadores visionários e líderes comunitários. Ao longo das
                  décadas, passamos de um centro técnico local para uma
                  instituição politécnica de renome.
                </p>
                <p>
                  Nossa trajetória é marcada pelo compromisso inabalável com a
                  qualidade. Cada pavilhão construído e cada currículo
                  desenvolvido reflete nossa adaptação contínua às exigências de
                  um mercado global em constante mudança, mantendo sempre nossas
                  raízes e valores fundamentais.
                </p>
              </div>
              <div class="mt-stack-lg flex gap-stack-md">
                <div class="border-l-4 border-secondary pl-stack-md">
                  <span
                    class="block font-headline-md text-headline-md text-primary"
                    >3+</span
                  >
                  <span class="font-label-sm text-label-sm text-outline"
                    >Anos de História</span
                  >
                </div>
                <div class="border-l-4 border-secondary pl-stack-md">
                  <span
                    class="block font-headline-md text-headline-md text-primary"
                    >40+</span
                  >
                  <span class="font-label-sm text-label-sm text-outline"
                    >Alunos Formados</span
                  >
                </div>
              </div>
            </div>
            <div class="md:col-span-5 relative">
              <div
                class="aspect-square bg-surface-container-high rounded-xl overflow-hidden shadow-lg border border-outline-variant"
              >
                <img
                  class="w-full h-full object-cover"
                  data-alt="A vintage-style sepia-toned photograph of a classic university campus library with high arched windows and long wooden study tables. The lighting is soft and atmospheric, highlighting the dust motes in the air and the rows of leather-bound books. The overall aesthetic is one of scholarly tradition and deep academic history, consistent with a high-end corporate institutional brand."
                  src="img/fun16.jpg"
                />
              </div>
              <div
                class="absolute -bottom-6 -left-6 hidden md:block w-32 h-32 bg-primary-container rounded-lg p-4 flex-col justify-center items-center text-on-primary"
              >
                <span class="material-symbols-outlined text-4xl mb-1"
                  >history_edu</span
                >
                <span class="text-center font-label-sm text-[10px] uppercase"
                  >Legado</span
                >
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- Missão, Visão e Valores - Bento Grid -->
      <section class="py-stack-xl px-margin-page bg-surface-container-low">
        <div class="max-w-container-max mx-auto">
          <div class="text-center mb-stack-xl">
            <h2 class="font-headline-lg text-headline-lg text-primary">
              Fundamentos Institucionais
            </h2>
            <p class="text-on-surface-variant max-w-xl mx-auto mt-stack-sm">
              O que nos guia no dia-a-dia para alcançar a excelência acadêmica e
              profissional.
            </p>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
            <!-- Missão -->
            <div
              class="bg-surface border border-outline-variant p-stack-lg rounded-xl hover:shadow-md transition-shadow group"
            >
              <div
                class="w-12 h-12 bg-primary-container text-on-primary-container rounded-lg flex items-center justify-center mb-stack-md group-hover:scale-110 transition-transform"
              >
                <span class="material-symbols-outlined">rocket_launch</span>
              </div>
              <h3
                class="font-headline-md text-headline-md text-primary mb-stack-md"
              >
                Missão
              </h3>
              <p class="text-on-surface-variant font-body-md text-body-md">
                Promover a formação integral de profissionais competentes,
                éticos e inovadores, capazes de contribuir para o
                desenvolvimento socioeconómico e tecnológico da sociedade
                através do ensino de excelência.
              </p>
            </div>
            <!-- Visão -->
            <div
              class="bg-surface border border-outline-variant p-stack-lg rounded-xl hover:shadow-md transition-shadow group"
            >
              <div
                class="w-12 h-12 bg-secondary-container text-on-secondary-container rounded-lg flex items-center justify-center mb-stack-md group-hover:scale-110 transition-transform"
              >
                <span class="material-symbols-outlined">visibility</span>
              </div>
              <h3
                class="font-headline-md text-headline-md text-primary mb-stack-md"
              >
                Visão
              </h3>
              <p class="text-on-surface-variant font-body-md text-body-md">
                Ser reconhecido como um instituto de referência internacional
                pela qualidade do seu ensino, pela relevância da sua
                investigação e pelo impacto positivo na comunidade global.
              </p>
            </div>
            <!-- Valores -->
            <div
              class="bg-blue-900 text-on-primary p-stack-lg rounded-xl flex flex-col justify-between hover:shadow-lg transition-shadow"
            >
              <div>
                <h3 class="font-headline-md text-headline-md mb-stack-md text-green-400 font-bold">
                  Nossos Valores
                </h3>
                <ul class="space-y-3 text-white">
                  <li class="flex items-center gap-2">
                    <span
                      class="material-symbols-outlined text-secondary-fixed text-sm"
                      data-weight="fill"
                      >check_circle</span
                    >
                    <span
                      class="font-label-sm text-label-sm uppercase tracking-wider"
                      >Integridade Ética</span
                    >
                  </li>
                  <li class="flex items-center gap-2">
                    <span
                      class="material-symbols-outlined text-secondary-fixed text-sm"
                      data-weight="fill"
                      >check_circle</span
                    >
                    <span
                      class="font-label-sm text-label-sm uppercase tracking-wider"
                      >Inovação Constante</span
                    >
                  </li>
                  <li class="flex items-center gap-2">
                    <span
                      class="material-symbols-outlined text-secondary-fixed text-sm"
                      data-weight="fill"
                      >check_circle</span
                    >
                    <span
                      class="font-label-sm text-label-sm uppercase tracking-wider"
                      >Responsabilidade Social</span
                    >
                  </li>
                  <li class="flex items-center gap-2">
                    <span
                      class="material-symbols-outlined text-secondary-fixed text-sm"
                      data-weight="fill"
                      >check_circle</span
                    >
                    <span
                      class="font-label-sm text-label-sm uppercase tracking-wider"
                      >Excelência Acadêmica</span
                    >
                  </li>
                </ul>
              </div>
              <div
                class="mt-stack-lg pt-stack-md border-t border-on-primary/20"
              >
                <p class="font-label-sm text-label-sm italic opacity-80 text-center text-green-400">
                  "Comprometidos com o futuro, honrando o passado."
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- Liderança e Campus Section -->
      <section class="py-stack-xl px-margin-page bg-surface">
        <div class="max-w-container-max mx-auto">
          <div class="max-w-xl p-6 m-9">
              <h2 class="font-headline-lg text-headline-lg text-primary">
                Nossa Liderança 
              </h2>
              <p class="text-on-surface-variant mt-stack-sm">
                Conheça o corpo diretivo que guia nossa instituição e o ambiente
                onde o conhecimento floresce.
              </p>
            </div>
          <div class="flex flex-col md:flex-row justify-between items-end mb-stack-xl gap-stack-md">
            
          <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter">
            <!-- Leader 1 -->
            <div class="group">
              <div
                class="aspect-[3/4] rounded-lg overflow-hidden border border-outline-variant mb-stack-sm"
              >
                <img
class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
src="img/leorn.jpeg"
>
              </div>
              <h4 class="font-headline-md text-headline-md text-primary mb-0">
                Dr. Leornardo Caiobe
              </h4>
              <p class="font-label-sm text-label-sm text-outline uppercase">
                Direitor Pédagogico
              </p>
            </div>
            <!-- Leader 2 -->
            <div class="group">
              <div
                class="aspect-[3/4] rounded-lg overflow-hidden border border-outline-variant mb-stack-sm"
              >
                <img
class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
src="img/mriz.jpeg"
>
              </div>
              <h4 class="font-headline-md text-headline-md text-primary mb-0">
                Dra. Mariza Boa Muanza
              </h4>
              <p class="font-label-sm text-label-sm text-outline uppercase">
                Secrétaria Adiministrativa
              </p>
            </div>
            <!-- Campus Image 1 -->
            <div class="md:col-span-2 group">
              <div
                class="aspect-[16/9] md:aspect-auto md:h-full rounded-lg overflow-hidden border border-outline-variant relative"
              >
                <img
                  class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                  data-alt="An expansive wide-angle view of a modern university campus plaza at sunset. The architecture is a mix of glass, steel, and clean concrete with manicured green lawns and students walking between buildings. The lighting is golden and warm, casting long shadows and creating an inspiring, welcoming atmosphere for prospective students. Professional corporate photography style."
                  src="img/fun14.jpg"
                />
                <div
                  class="absolute bottom-0 left-0 right-0 p-stack-md bg-gradient-to-t from-primary/80 to-transparent"
                >
                  <p
                    class="text-on-primary font-bold font-label-sm text-label-sm uppercase tracking-widest"
                  >
                    IPN
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    
  
    </main>
    <!-- Footer -->
    <footer
      class="w-full py-stack-lg px-margin-page flex flex-col md:flex-row justify-between items-center border-t border-outline-variant bg-gray-900 text-on-tertiary-container"
    >

      <div
        class="max-w-container-max mx-auto w-full flex flex-col md:flex-row text-white justify-between items-center gap-stack-lg"
      >
        <div class="flex flex-col items-center md:items-start">
          <span class="font-headline-md text-on-tertiary font-bold mb-2"
            >IPN</span
          >
          <p
            class="font-body-md  text-white text-sm text-center md:text-left opacity-80"
          >
            © 2024 Instituto Politécnico Ndonbwa. Excelência e Inovação.
          </p>
        </div>
        <div
          class="flex flex-wrap justify-center gap-x-stack-lg gap-y-stack-sm"
        >
          <a
            class="text-on-tertiary-fixed opacity-80 hover:text-secondary-container transition-colors duration-200 font-label-sm text-label-sm"
            href="#"
            >Privacidade</a
          >
          <a
            class="text-on-tertiary-fixed opacity-80 hover:text-secondary-container transition-colors duration-200 font-label-sm text-label-sm"
            href="#"
            >Termos e Condições</a
          >
          <a
            class="text-on-tertiary-fixed opacity-80 hover:text-secondary-container transition-colors duration-200 font-label-sm text-label-sm"
            href="#"
            >Mapa do Site</a
          >
          <a
            class="text-on-tertiary-fixed opacity-80 hover:text-secondary-container transition-colors duration-200 font-label-sm text-label-sm"
            href="#"
            >Acessibilidade</a
          >
        </div>
        <div class="flex space-x-4">
          <a
            class="w-8 h-8 rounded-full border border-on-tertiary-fixed-variant flex items-center justify-center text-on-tertiary hover:bg-secondary-container hover:text-on-secondary-container transition-colors"
            href="#"
          >
            <span class="material-symbols-outlined text-lg">public</span>
          </a>
          <a
            class="w-8 h-8 rounded-full border border-on-tertiary-fixed-variant flex items-center justify-center text-on-tertiary hover:bg-secondary-container hover:text-on-secondary-container transition-colors"
            href="#"
          >
            <span class="material-symbols-outlined text-lg">share</span>
          </a>
        </div>
      </div>
    </footer>
    <script>
  const menuToggle = document.getElementById("menu-toggle");
  const menu = document.getElementById("menu");

  menuToggle.addEventListener("click", () => {
    menu.classList.toggle("hidden");
  });
</script>
  </body>
</html>
