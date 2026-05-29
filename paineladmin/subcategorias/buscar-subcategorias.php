<?php

include '../php/conection.php';

$busca = $_GET['busca'] ?? '';

$stmt = $conn->prepare("
    SELECT 
        s.id,
        s.nome_subcategoria,
        s.descricao,
        s.data_publicacao,
        s.data_atualizacao,
        s.ativo,
        c.nome_categoria AS categoria
    FROM subcategorias s
    LEFT JOIN categorias c 
        ON s.categoria_id = c.id
    WHERE s.nome_subcategoria LIKE ?
    ORDER BY s.id ASC
");

$stmt->execute(["%$busca%"]);

$subcategorias = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach($subcategorias as $row){
?>

<tr class="hover:bg-gray-50 transition-colors">

    <td class="px-6 py-4"><?= $row['id'] ?></td>

    <td class="px-6 py-4">
        <?= htmlspecialchars($row['categoria']) ?>
    </td>

    <td class="px-6 py-4">
        <?= htmlspecialchars($row['nome_subcategoria']) ?>
    </td>

    <td class="px-6 py-4">
        <?= htmlspecialchars($row['descricao']) ?>
    </td>

    <td class="px-6 py-4">
        <?= $row['data_publicacao'] ?>
    </td>

    <td class="px-6 py-4">
        <?= $row['data_atualizacao'] ?? '-' ?>
    </td>

    <td class="px-6 py-4">
        <?= $row['ativo'] ? 'Ativa' : 'Inativa' ?>
    </td>

</tr>

<?php } ?>