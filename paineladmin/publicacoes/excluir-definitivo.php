<?php

include '../php/conection.php';

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    // apagar definitivamente
    $sql = "DELETE FROM noticias WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);

    header("Location: lixeira.php");
    exit();
}
?>