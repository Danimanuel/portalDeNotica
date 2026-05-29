<?php
include '../php/conection.php';

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    // marcar como "na lixeira"
    $sql = "UPDATE noticias SET deleted_at = NOW() WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);

    header("Location: gerenciar-publicacoes.php");
    exit();
}
?>