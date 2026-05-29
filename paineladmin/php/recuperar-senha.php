<?php

include 'conection.php';

// Receber dados do formulário
$email = $_POST['email'] ?? null;
$novaSenha = $_POST['newSenha'] ?? null;

// Validar campos
if(!$email || !$novaSenha){
    die("Preencha todos os campos.");
}

// Verificar se o email existe
$sql = "SELECT id FROM administradores WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$email]);

$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if($usuario){

    // Criptografar a nova senha
    $senhaHash = password_hash($novaSenha, PASSWORD_DEFAULT);

    // Atualizar senha
    $update = "UPDATE administradores SET palavra_passe = ? WHERE email = ?";
    $stmtUpdate = $conn->prepare($update);
    
    if($stmtUpdate->execute([$senhaHash, $email])){
        echo "Senha alterada com sucesso!";
    }else{
        echo "Erro ao atualizar a senha.";
    }

}else{
    echo "Este email não existe no sistema.";
}

?>