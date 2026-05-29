<?php
session_start();

require_once("../conection.php");

header('Content-Type: application/json');

$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

$sql = "SELECT * FROM administradores WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$email]);

$admin = $stmt->fetch(PDO::FETCH_ASSOC);


/*
EMAIL NÃO EXISTE
*/
if (!$admin) {

    echo json_encode([
        "status" => "erro",
        "mensagem" => "Email não encontrado!"
    ]);

    exit();
}


/*
SENHA ERRADA
*/
if (!password_verify($senha, $admin['palavra_passe'])) {

    echo json_encode([
        "status" => "erro",
        "mensagem" => "Senha incorreta!"
    ]);

    exit();
}


/*
LOGIN OK
*/
$_SESSION['administrador_id'] = $admin['id'];
$_SESSION['administrador_nome'] = $admin['nome_utilizador'];

echo json_encode([
    "status" => "sucesso",
    "mensagem" => "Login efetuado com sucesso!"
]);

exit();