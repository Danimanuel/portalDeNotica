<?php

include '../php/conection.php';

if(!isset($_GET['categoria_id'])){
    echo json_encode([]);
    exit();
}

$categoria_id = (int) $_GET['categoria_id'];

$sql = "
    SELECT 
        id,
        nome_subcategoria
    FROM subcategorias
    WHERE categoria_id = ?
    AND ativo = 1
    ORDER BY nome_subcategoria ASC
";

$stmt = $conn->prepare($sql);

$stmt->execute([$categoria_id]);

$resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');

echo json_encode($resultado);