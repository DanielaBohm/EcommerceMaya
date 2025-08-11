<?php
require 'conexao.php';

$nome = $_POST['nome'];
$cep = $_POST['cep'];
$endereco = $_POST['endereco'];

// Calcula total
$total = 0;
$carrinho = $_SESSION['carrinho'] ?? [];
foreach ($carrinho as $id => $qtd) {
    $res = $conn->query("SELECT preco FROM produtos WHERE id = $id");
    $preco = $res->fetch_assoc()['preco'];
    $total += $preco * $qtd;
}
$total += 25; // frete fixo

// Insere pedido
$conn->query("INSERT INTO pedidos (nome_cliente, cep, endereco, valor_total) VALUES ('$nome', '$cep', '$endereco', $total)");
$pedido_id = $conn->insert_id;

// Insere os itens
foreach ($carrinho as $id => $qtd) {
    $res = $conn->query("SELECT preco FROM produtos WHERE id = $id");
    $preco = $res->fetch_assoc()['preco'];
    $conn->query("INSERT INTO pedido_itens (pedido_id, produto_id, quantidade, preco_unitario) VALUES ($pedido_id, $id, $qtd, $preco)");
}

// Limpa carrinho
unset($_SESSION['carrinho']);

header("Location: pagamento.php?pedido=$pedido_id");
exit;
