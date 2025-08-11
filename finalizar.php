<?php
require 'conexao.php';

// Calcula total dos produtos no carrinho
$total = 0;
foreach ($_SESSION['carrinho'] ?? [] as $id => $qtd) {
    $res = $conn->query("SELECT preco FROM produtos WHERE id = $id");
    $preco = $res->fetch_assoc()['preco'];
    $total += $preco * $qtd;
}

// Dados do frete simulados
$frete = 25.00;
$tipo_frete = "PAC";
$transportadora = "Correios";
$prazo_entrega = "Até 7 dias úteis";

$total_final = $total + $frete;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Finalizar Pedido - Maya Modas</title>
    <link rel="stylesheet" href="assets/estilo.css">
</head>
<body>

<header style="background-color:rgb(131, 14, 227); padding: 20px; text-align: center; border-bottom: 1px solid #ccc;">
    <h1 style="margin: 0; font-size: 32px; color: #fff;">Maya Modas</h1>
</header>

<main style="padding: 20px; max-width: 500px; margin: auto;">
    <h2 style="text-align: center;">Finalizar Pedido</h2>
    
    <form action="processa_pedido.php" method="post" style="display: flex; flex-direction: column; gap: 10px;">
        <label>Nome:
            <input type="text" name="nome" required>
        </label>

        <label>CEP:
            <input type="text" name="cep" required>
        </label>

        <label>Endereço:
            <input type="text" name="endereco" required>
        </label>

        <div style="margin-top: 20px; font-size: 15px; line-height: 1.6;">
            <strong>Resumo do Pedido:</strong><br>
            Total de produtos: R$ <?= number_format($total, 2, ',', '.') ?><br>
            Frete: R$ <?= number_format($frete, 2, ',', '.') ?>  
            (<?= $tipo_frete ?> - <?= $transportadora ?>)<br>
            Prazo de entrega: <?= $prazo_entrega ?><br><br>
            <strong>Total a pagar:</strong> R$ <?= number_format($total_final, 2, ',', '.') ?>
        </div>

        <input type="submit" value="Confirmar Pedido" class="botao">
    </form>

    <div style="margin-top: 20px; text-align: center;">
        <a href="index.php" class="botao">← Voltar à loja</a>
    </div>
</main>

<footer style="background-color:#eee; text-align:center; padding: 15px; margin-top: 40px;">
    <p>&copy; 2025 Maya Modas - Todos os direitos reservados</p>
</footer>

</body>
</html>
