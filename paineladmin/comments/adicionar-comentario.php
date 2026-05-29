<?php
session_start();

if(!isset($_SESSION['administrador_id'])){
    header("Location: index.php");
    exit();
}
include '../php/conection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $noticia_id = $_POST['noticia_id'];
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $comentario = $_POST['comentario'];

    $sql = "INSERT INTO comentarios (noticia_id, nome, email, comentario, estado)
            VALUES (?, ?, ?, ?, 0)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$noticia_id, $nome, $email, $comentario]);

    $_SESSION['comentario_sucesso'] = "Comentário enviado com sucesso! Aguarde a aprovação do administrador.";

    header("Location: ../../ler-mais.php?id=$noticia_id");
    exit();
}
?>