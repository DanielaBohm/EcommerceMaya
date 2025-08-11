<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
// Conecta ao banco de dados MySQL (ajuste usuário e senha se necessário)
$host = 'localhost';
$user = 'root';
$senha = '20081942@MJRB';
$banco = 'loja_roupas';

$conn = new mysqli($host, $user, $senha, $banco);

// Verifica se houve erro na conexão
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

// Inicia sessão para armazenar carrinho
session_start();
?>
