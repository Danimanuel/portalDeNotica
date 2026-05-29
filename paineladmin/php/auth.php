<?php
session_start();

// Se não existir sessão de utilizador, bloqueia acesso
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../index.php");
    exit;
}