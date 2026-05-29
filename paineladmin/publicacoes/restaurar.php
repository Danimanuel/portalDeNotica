<?php

include '../php/conection.php';

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    // remover da lixeira
    $sql = "UPDATE noticias 
            SET deleted_at = NULL 
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);

    header("Location: lixeira.php");
    exit();
}
?>