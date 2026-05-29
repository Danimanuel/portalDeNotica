<?php

session_start();
include 'conection.php';

$id = $_GET['id'] ?? null;

if(!$id){
    $_SESSION['mensagem_erro'] = "Categoria inválida.";
    header("Location: ../categorias/gerenciar-categorias.php");
    exit();
}

try {

    // 🔴 1. Verificar se existem notícias associadas
    $stmt = $conn->prepare("SELECT COUNT(*) FROM noticias WHERE categoria_id = ?");
    $stmt->execute([$id]);
    $totalNoticias = $stmt->fetchColumn();

    if($totalNoticias > 0){

        $_SESSION['mensagem_erro'] =
            "Não podes eliminar esta categoria porque tem {$totalNoticias} notícia(s) associada(s).";

        header("Location: ../categorias/gerenciar-categorias.php");
        exit();
    }

    // 🟢 2. Se não tiver notícias, apagar categoria
    $stmt = $conn->prepare("DELETE FROM categorias WHERE id = ?");
    $stmt->execute([$id]);

    $_SESSION['mensagem_sucesso'] = "Categoria eliminada com sucesso!";

    header("Location: ../categorias/gerenciar-categorias.php");
    exit();

} catch(PDOException $e){

    $_SESSION['mensagem_erro'] = "Erro ao eliminar categoria.";

    header("Location: ../categorias/gerenciar-categorias.php");
    exit();
}