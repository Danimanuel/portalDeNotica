
<?php
include 'paineladmin/php/conection.php';

// NOTÍCIA EM DESTAQUE (a mais recente)
$sqlDestaque = "
SELECT n.*, c.nome_categoria
FROM noticias n
LEFT JOIN categorias c ON n.categoria_id = c.id
WHERE n.ativo = 1 
AND n.deleted_at IS NULL
ORDER BY n.data_publicacao DESC
LIMIT 1
";

$stmtDestaque = $conn->prepare($sqlDestaque);
$stmtDestaque->execute();

$destaque = $stmtDestaque->fetch(PDO::FETCH_ASSOC);
?>
<?php
$sqlNoticias = "
SELECT n.*, c.nome_categoria
FROM noticias n
LEFT JOIN categorias c ON n.categoria_id = c.id
WHERE n.ativo = 1 
AND n.deleted_at IS NULL
AND n.id != ?
ORDER BY n.data_publicacao DESC
";

$stmtNoticias = $conn->prepare($sqlNoticias);
$stmtNoticias->execute([$destaque['id']]);

$noticias = $stmtNoticias->fetchAll(PDO::FETCH_ASSOC);


/***Buscar  */
/*** BUSCA ***/
$busca = $_GET['busca'] ?? '';

if(!empty($busca)){

    $sql = "
    SELECT n.*, c.nome_categoria
    FROM noticias n
    LEFT JOIN categorias c ON n.categoria_id = c.id
    WHERE n.ativo = 1
    AND n.deleted_at IS NULL
    AND n.titulo LIKE ?
    ORDER BY n.id DESC
    ";

    $stmt = $conn->prepare($sql);
    $stmt->execute(["%$busca%"]);

    $noticias = $stmt->fetchAll(PDO::FETCH_ASSOC);

}
?>
<!DOCTYPE html>
<html lang="pt"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;family=Public+Sans:wght@300;400;500;600&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "tertiary": "#202324",
                    "on-surface-variant": "#444652",
                    "on-tertiary-fixed-variant": "#454748",
                    "on-error-container": "#93000a",
                    "on-error": "#ffffff",
                    "on-surface": "#181c20",
                    "outline": "#747683",
                    "primary": "#001d59",
                    "tertiary-container": "#353839",
                    "on-tertiary-container": "#9fa1a2",
                    "inverse-on-surface": "#eef1f6",
                    "surface-container": "#ebeef3",
                    "primary-container": "#003087",
                    "tertiary-fixed-dim": "#c5c7c8",
                    "tertiary-fixed": "#e1e3e4",
                    "surface": "#f7f9ff",
                    "outline-variant": "#c4c6d4",
                    "on-primary-fixed": "#00174b",
                    "surface-container-low": "#f1f4f9",
                    "secondary": "#006e28",
                    "on-secondary-fixed-variant": "#00531c",
                    "on-secondary-fixed": "#002107",
                    "secondary-container": "#82fc90",
                    "inverse-surface": "#2d3135",
                    "surface-bright": "#f7f9ff",
                    "error-container": "#ffdad6",
                    "on-secondary-container": "#00752a",
                    "surface-container-high": "#e5e8ee",
                    "on-background": "#181c20",
                    "surface-container-highest": "#e0e3e8",
                    "surface-tint": "#3959b0",
                    "on-secondary": "#ffffff",
                    "surface-dim": "#d7dadf",
                    "on-tertiary": "#ffffff",
                    "secondary-fixed": "#82fc90",
                    "secondary-fixed-dim": "#65df77",
                    "surface-variant": "#e0e3e8",
                    "on-primary": "#ffffff",
                    "primary-fixed-dim": "#b4c5ff",
                    "on-primary-container": "#7f9df8",
                    "surface-container-lowest": "#ffffff",
                    "primary-fixed": "#dbe1ff",
                    "on-tertiary-fixed": "#191c1d",
                    "background": "#f7f9ff",
                    "on-primary-fixed-variant": "#1c4197",
                    "inverse-primary": "#b4c5ff",
                    "error": "#ba1a1a"
            },
            "borderRadius": {
                    "DEFAULT": "0.125rem",
                    "lg": "0.25rem",
                    "xl": "0.5rem",
                    "full": "0.75rem"
            },
            "spacing": {
                    "margin-page": "40px",
                    "stack-xl": "64px",
                    "gutter": "24px",
                    "container-max": "1280px",
                    "stack-lg": "32px",
                    "stack-md": "16px",
                    "stack-sm": "8px"
            },
            "fontFamily": {
                    "headline-md": ["Inter"],
                    "label-sm": ["Inter"],
                    "headline-lg": ["Inter"],
                    "body-lg": ["Public Sans"],
                    "display-lg": ["Inter"],
                    "body-md": ["Public Sans"]
            },
            "fontSize": {
                    "headline-md": ["24px", {"lineHeight": "1.4", "fontWeight": "600"}],
                    "label-sm": ["12px", {"lineHeight": "1", "letterSpacing": "0.05em", "fontWeight": "600"}],
                    "headline-lg": ["32px", {"lineHeight": "1.3", "fontWeight": "700"}],
                    "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                    "display-lg": ["48px", {"lineHeight": "1.2", "fontWeight": "700"}],
                    "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}]
            }
          },
        },
      }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            vertical-align: middle;
        }
    </style>
</head>
<body class="bg-background text-on-surface font-body-md antialiased">
<!-- TopNavBar -->
<header class="fixed top-0 w-full z-50 bg-surface/95 backdrop-blur-md px-margin-page py-4 flex justify-between items-center  mx-auto border-b border-outline-variant dark:border-on-tertiary-fixed-variant">
<div class="flex items-center justify-between gap-8">
<span class="font-headline-md text-primary dark:text-primary-fixed-dim font-bold tracking-tight">IPN</span>
<button id="menu-toggle" class="md:hidden text-on-surface-variant text-2xl">
  ☰
</button>
<nav id="menu" class="hidden md:flex gap-6">
<a class="text-on-surface-variant dark:text-on-tertiary-container font-medium hover:text-primary transition-colors duration-200 font-label-sm text-label-sm" href="curso.html">Cursos</a>
<a class="text-on-surface-variant dark:text-on-tertiary-container font-medium hover:text-primary transition-colors duration-200 font-label-sm text-label-sm" href="sobre.php">Sobre Nós</a>
<a class="text-primary dark:text-primary-fixed border-b-2 border-primary dark:border-primary-fixed pb-1 font-bold font-label-sm text-label-sm" href="index.php">Notícias</a>
<a class="text-on-surface-variant dark:text-on-tertiary-container font-medium hover:text-primary transition-colors duration-200 font-label-sm text-label-sm" href="contactos.html">Contacto</a>

</nav>

</div>
<div class="flex items-center gap-4">
<section class="  items-center gap-4">
    <a href="paineladmin/index.php" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-blue-900 transition-colors">Painel Admin</a>
</section>
</header>
<main class="pt-24 pb-stack-xl max-w-container-max mx-auto px-margin-page">
<!-- Hero Section -->
<section class="mb-stack-xl">

<div class="relative w-full h-[500px] rounded-xl overflow-hidden group">

    <!-- MEDIA DINÂMICA -->
    <?php if($destaque['media_type'] == 'image'): ?>

        <img 
            src="paineladmin/publicacoes/uploads/<?= $destaque['media'] ?>"
            class="w-full h-full object-cover"
        >

    <?php elseif($destaque['media_type'] == 'video'): ?>

        <video 
            class="w-full h-full object-cover"
            autoplay
            muted
            loop
            playsinline
        >
            <source src="paineladmin/publicacoes/uploads/<?= $destaque['media'] ?>">
        </video>

    <?php endif; ?>

    <!-- OVERLAY -->
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent flex flex-col justify-end p-stack-lg">

        <span class="inline-block bg-secondary text-white px-3 py-1 rounded-sm mb-4 w-fit">
            DESTAQUE
        </span>

        <h1 class="text-white text-4xl font-bold mb-4">
            <?= htmlspecialchars($destaque['titulo']) ?>
        </h1>

        <p class="text-white/90 mb-6">
            <?= mb_substr(strip_tags($destaque['conteudo']), 0, 150) ?>...
        </p>

        <a href="ler-mais.php?url=<?= $destaque['url_noticia'] ?>"
           class="bg-primary text-white px-8 py-3 rounded-lg w-fit hover:bg-blue-900 transition-colors font-bold">

            LER MAIS

        </a>

    </div>

</div>

</section>
<!-- Main Content Area with Sidebar -->
<div class="grid grid-cols-12 gap-gutter">
<!-- News Grid (Left Column) -->
<div class="col-span-12 lg:col-span-8 space-y-stack-lg">
<div class="flex items-center justify-between border-b border-outline-variant pb-2">
<h2 class="font-headline-md text-headline-md text-primary">Últimas Notícias</h2>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
<!-- News Card 1 -->
<?php foreach($noticias as $noticia): ?>

<article class="bg-surface-container-lowest border border-outline-variant/30 rounded-lg overflow-hidden flex flex-col hover:shadow-md transition-shadow">

    <div class="h-48 overflow-hidden">

        <img 
            src="paineladmin/publicacoes/uploads/<?= $noticia['media'] ?>"
            class="w-full h-full object-cover"
        >

    </div>

    <div class="p-stack-md flex-grow">

        <div class="flex justify-between mb-2">

            <span class="text-secondary font-bold">
                <?= htmlspecialchars($noticia['nome_categoria']) ?>
            </span>

            <span class="opacity-70 text-sm">
                <?= date('d M, Y', strtotime($noticia['data_publicacao'])) ?>
            </span>

        </div>

        <h3 class="font-bold text-xl mb-3">

            <?= htmlspecialchars($noticia['titulo']) ?>

        </h3>

        <p class="text-sm text-gray-600 mb-4">

            <?= substr(strip_tags($noticia['conteudo']),0,120) ?>...

        </p>

        <a href="ler-mais.php?url=<?= $noticia['url_noticia'] ?>"
           class="text-blue-700 font-bold">

            Ler mais

        </a>

    </div>

</article>

<?php endforeach; ?>
<?php if(empty($noticias)): ?>

<p class="text-center text-gray-500 col-span-2">
    Nenhuma notícia encontrada.
</p>

<?php endif; ?>

</div>
<div class="flex justify-center mt-stack-lg">
<button class="border-2 border-primary text-primary px-8 py-2 font-bold font-label-sm text-label-sm rounded-lg hover:bg-primary hover:text-white transition-colors">VER TODAS AS NOTÍCIAS</button>
</div>
</div>
<!-- Sidebar (Right Column) -->
<aside class="col-span-12 lg:col-span-4 space-y-stack-lg">
<!-- Search -->
<div class="bg-surface-container-low p-stack-md rounded-lg">
<h3 class="font-headline-md text-[18px] text-primary mb-4">Pesquisa</h3>
<div class="relative">
<form method="GET" class="flex">
<input 
class="w-full bg-white border border-outline-variant px-4 py-3 pr-12 rounded-lg focus:ring-2 focus:ring-primary outline-none" 
placeholder="O que procura?" 
name="busca" 
value="<?= $_GET['busca'] ?? '' ?>" 
type="text"/>

<button type="submit" 
class="absolute right-4 top-3 text-primary">

<span class="material-symbols-outlined">search</span>
</form>
<span class="material-symbols-outlined absolute right-4 top-3.5 text-primary" data-icon="search">search</span>
</div>
</div>
<!-- Categories -->
<div class="bg-white border border-outline-variant/30 p-stack-md rounded-lg">
<h3 class="font-headline-md text-[18px] text-primary mb-4">Categorias</h3>
<ul class="space-y-2">
<li>
<a class="flex items-center justify-between p-2 hover:bg-surface-container rounded transition-colors group" href="#">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-secondary" data-icon="school">school</span>
<span class="font-medium">Acadêmico</span>
</div>
<span class="bg-surface-container-high px-2 py-0.5 rounded text-xs font-bold text-on-surface-variant">24</span>
</a>
</li>
<li>
<a class="flex items-center justify-between p-2 hover:bg-surface-container rounded transition-colors group" href="#">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-secondary" data-icon="rocket_launch">rocket_launch</span>
<span class="font-medium">Tecnologia</span>
</div>
<span class="bg-surface-container-high px-2 py-0.5 rounded text-xs font-bold text-on-surface-variant">12</span>
</a>
</li>
<li>
<a class="flex items-center justify-between p-2 hover:bg-surface-container rounded transition-colors group" href="#">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-secondary" data-icon="business">business</span>
<span class="font-medium">Institucional</span>
</div>
<span class="bg-surface-container-high px-2 py-0.5 rounded text-xs font-bold text-on-surface-variant">08</span>
</a>
</li>
<li>
<a class="flex items-center justify-between p-2 hover:bg-surface-container rounded transition-colors group" href="#">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-secondary" data-icon="event">event</span>
<span class="font-medium">Eventos</span>
</div>
<span class="bg-surface-container-high px-2 py-0.5 rounded text-xs font-bold text-on-surface-variant">15</span>
</a>
</li>
</ul>
</div>
</div>
</div>
</div>

</div>
</aside>
</div>
</main>
<!-- Footer -->
<footer class="bg-tertiary dark:bg-tertiary-container w-full py-stack-lg px-margin-page flex flex-col border-t border-outline-variant dark:border-on-tertiary-fixed-variant">
<div class="max-w-container-max mx-auto w-full grid grid-cols-1 md:grid-cols-4 gap-gutter mb-stack-lg text-on-tertiary">
<div class="col-span-1 md:col-span-1">
<span class="font-headline-md text-on-tertiary dark:text-on-tertiary-container font-bold block mb-4">IPN</span>
<p class="text-sm opacity-80 leading-relaxed">Instituto Politécnico Ndoviewa - Comprometidos com o futuro de Angola através de uma educação de qualidade e inovação tecnológica.</p>
</div>
<div class="col-span-1">
<h4 class="font-bold mb-4 text-on-tertiary">Links Rápidos</h4>
<ul class="space-y-2 text-sm opacity-80">
<li><a class="hover:text-secondary-container transition-colors" href="#">Estudar no IPN</a></li>
<li><a class="hover:text-secondary-container transition-colors" href="#">Portal do Estudante</a></li>
<li><a class="hover:text-secondary-container transition-colors" href="#">Biblioteca Digital</a></li>
<li><a class="hover:text-secondary-container transition-colors" href="#">Investigação</a></li>
</ul>
</div>
<div class="col-span-1">
<h4 class="font-bold mb-4 text-on-tertiary">Institucional</h4>
<ul class="space-y-2 text-sm opacity-80">
<li><a class="hover:text-secondary-container transition-colors" href="#">Privacidade</a></li>
<li><a class="hover:text-secondary-container transition-colors" href="#">Termos e Condições</a></li>
<li><a class="hover:text-secondary-container transition-colors" href="#">Mapa do Site</a></li>
<li><a class="hover:text-secondary-container transition-colors" href="#">Acessibilidade</a></li>
</ul>
</div>
<div class="col-span-1">
<h4 class="font-bold mb-4 text-on-tertiary">Siga-nos</h4>
<div class="flex gap-4">
<a class="hover:text-secondary-container transition-colors" href="#"><span class="material-symbols-outlined" data-icon="facebook">social_leaderboard</span></a>
<a class="hover:text-secondary-container transition-colors" href="#"><span class="material-symbols-outlined" data-icon="camera">camera</span></a>
<a class="hover:text-secondary-container transition-colors" href="#"><span class="material-symbols-outlined" data-icon="video_library">video_library</span></a>
<a class="hover:text-secondary-container transition-colors" href="#"><span class="material-symbols-outlined" data-icon="post_add">post_add</span></a>
</div>
<div class="mt-6">
<p class="text-xs font-bold text-secondary-fixed">Atendimento: +244 9XX XXX XXX</p>
<p class="text-xs opacity-60">info@ipn.ed.ao</p>
</div>
</div>
</div>
<div class="max-w-container-max mx-auto w-full pt-8 border-t border-white/10 flex flex-col md:flex-row justify-between items-center gap-4">
<p class="font-body-md text-on-tertiary opacity-80 text-center md:text-left">© 2024 Instituto Politécnico Ndoviewa. Excelência e Inovação.</p>
<div class="flex gap-6">
<span class="text-xs font-label-sm text-on-tertiary opacity-50">Desenvolvido com Rigor Acadêmico</span>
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