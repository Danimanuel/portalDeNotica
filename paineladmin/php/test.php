<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$host = "localhost";
$dbname = "portalipn";
$user = "root";
$password = "";

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $user,
        $password
    );

    echo "CONEXÃO OK";
} catch (PDOException $e) {
    die("ERRO: " . $e->getMessage());
}