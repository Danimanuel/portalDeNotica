<?php
include 'paineladmin/php/conection.php';

if (!isset($_GET['url'])) {
    header("Location: index.php");
    exit();
}

$url = $_GET['url'];

$sql = "
SELECT n.*, c.nome_categoria
FROM noticias n
LEFT JOIN categorias c ON n.categoria_id = c.id
WHERE n.url_noticia = ? 
AND n.ativo = 1 
AND n.deleted_at IS NULL
LIMIT 1
";

$stmt = $conn->prepare($sql);
$stmt->execute([$url]);
$noticia = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$noticia) {
    echo "Notícia não encontrada";
    exit();
}
?>
<?php
$sql = "SELECT * FROM comentarios 
        WHERE noticia_id = ? AND estado = 1
        ORDER BY data_comentario DESC";

$stmt = $conn->prepare($sql);
$stmt->execute([$noticia['id']]);

$comentarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://cdn.tailwindcss.com"></script>

<title><?= htmlspecialchars($noticia['titulo']) ?></title>
</head>

<body class="bg-gray-50 text-gray-900">


<!-- NAVBAR SIMPLES -->
<header class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
        <h1 class="text-xl font-bold text-blue-900">IPN Notícias</h1>

        <a href="index.php" class="text-sm text-blue-600 hover:underline">
            Voltar às notícias
        </a>
    </div>
</header>

<!-- CONTEÚDO -->
<main class="max-w-4xl mx-auto px-4 py-10">

    <!-- CATEGORIA -->
    <div class="mb-4">
        <span class="bg-blue-100 text-blue-700 text-xs px-3 py-1 rounded-full">
            <?= htmlspecialchars($noticia['nome_categoria']) ?>
        </span>
    </div>

    <!-- TÍTULO -->
    <h1 class="text-3xl md:text-4xl font-bold mb-4 leading-tight">
        <?= htmlspecialchars($noticia['titulo']) ?>
    </h1>

    <!-- DATA -->
    <p class="text-sm text-gray-500 mb-6">
        Publicado em: <?= date("d M Y H:i", strtotime($noticia['data_publicacao'])) ?>
    </p>

    <!-- IMAGEM e VIDEO -->
    <?php if ($noticia['media_type'] == 'video'): ?>

    <video controls class="w-full h-[400px] rounded-xl mb-8">
        <source src="paineladmin/publicacoes/uploads/<?= $noticia['media'] ?>">
    </video>

<?php else: ?>

    <img src="paineladmin/publicacoes/uploads/<?= $noticia['media'] ?>"
         class="w-full h-[400px] object-cover rounded-xl mb-8">

<?php endif; ?>

    <!-- CONTEÚDO -->
    <article class="prose max-w-none text-gray-800 leading-relaxed">
        <?= nl2br($noticia['conteudo']) ?>
    </article>
    <h3 class="text-xl font-bold mt-10 mb-4">Comentários</h3>

<?php foreach ($comentarios as $c): ?>
    <div class="border p-4 rounded-lg mb-3 bg-white">
        <div class="flex justify-between text-sm text-gray-500">
            <span class="font-bold text-black">
                <?= htmlspecialchars($c['nome']) ?>
            </span>
            <span>
                <?= date('d M Y H:i', strtotime($c['data_comentario'])) ?>
            </span>
        </div>

        <p class="mt-2 text-gray-700">
            <?= htmlspecialchars($c['comentario']) ?>
        </p>
    </div>
<?php endforeach; ?>

<!-- COMENTÁRIOS -->
<div class="mt-12 border-t pt-8 bg-slate-200 p-6 rounded-lg">
        <?php
session_start();

if (isset($_SESSION['comentario_sucesso'])) {
    echo '
    <div class="fixed top-6 right-6 bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg z-50">
        ' . $_SESSION['comentario_sucesso'] . '
    </div>
    ';

    unset($_SESSION['comentario_sucesso']);
}
?>

    <!-- FORM -->
  <h3 class="text-2xl font-bold mt-10 mb-4">Deixar um comentário</h3>

<form action="paineladmin/comments/adicionar-comentario.php" method="POST" class="space-y-4">
    <input  type="hidden" name="noticia_id" value="<?= $noticia['id'] ?>">

    <input type="text" name="nome" placeholder="O seu nome"
        class="w-full p-3 border rounded-lg" required>

    <input type="email" name="email" placeholder="O seu email"
        class="w-full p-3 border rounded-lg" required>

    <textarea name="comentario" placeholder="O seu comentário"
        class="w-full p-3 border rounded-lg" required></textarea>

    <button class="bg-blue-800 text-white hover:bg-blue-600 transition-all px-6 py-3 rounded-lg">
        Enviar comentário
    </button>
</form>
</main>

<!-- FOOTER -->
<footer class="border-t mt-16 py-6 text-center text-sm text-gray-500">
    © <?= date('Y') ?> IPN - Portal de Notícias
</footer>

</body>
</html>