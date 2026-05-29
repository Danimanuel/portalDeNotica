<?php
session_start();
include '../php/conection.php';

$id = $_GET['id'];

$sql = "UPDATE comentarios SET estado = 1 WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

$_SESSION['success'] = "Comentário aprovado com sucesso! Já está visível para os utilizadores.";

header("Location: comentario.php");
exit();