<?php

session_start();

if(!isset($_SESSION['administrador_id'])){
    header("Location: index.php");
    exit();
}

include 'conection.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $adCategorias = trim($_POST['ad-categorias'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = 1;

    if(!empty($adCategorias) && !empty($description)){

        $sql = "INSERT INTO categorias (nome_categoria, descricao, ativo) VALUES (?, ?, ?)";
        
        $stmt = $conn->prepare($sql);

        if($stmt->execute([$adCategorias, $description, $status])){
           header("Location: ../categorias/categorias.php?success=1");
            exit();
        } else {
           header("Location: ../categorias/categorias.php?error=1");
            exit();
        }

    } else {
        echo "Por favor, preencha todos os campos.";
    }
}
?>