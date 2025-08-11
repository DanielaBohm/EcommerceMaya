<?php
require 'conexao.php';

// Adiciona item ao carrinho via GET
if (isset($_GET['add'])) {
    $id = (int)$_GET['add'];
    if (!isset($_SESSION['carrinho'][$id])) {
        $_SESSION['carrinho'][$id] = 1;
    } else {
        $_SESSION['carrinho'][$id]++;
    }
}

// Carrega carrinho da sessão
$carrinho = $_SESSION['carrinho'] ?? [];
$total = 0;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Carrinho - Maya Modas</title>
    <link rel="stylesheet" href="assets/estilo.css">
</head>
<body>

<header style="background-color:rgb(131, 14, 227); padding: 20px; text-align: center; border-bottom: 1px solid #ccc;">
    <h1 style="margin: 0; font-size: 32px; color: #fff;">Maya Modas</h1>
</header>

<main style="padding: 20px; text-align:center;">
    <h2>Seu Carrinho</h2>

    <?php if (empty($carrinho)): ?>
        <p>O carrinho está vazio.</p>
    <?php else: ?>
        <table border="1" style="margin: 0 auto;">
            <tr><th>Produto</th><th>Qtd</th><th>Subtotal</th></tr>
            <?php foreach ($carrinho as $id => $qtd):
                $sql = "SELECT * FROM produtos WHERE id = $id";
                $res = $conn->query($sql);
                $produto = $res->fetch_assoc();
                $subtotal = $produto['preco'] * $qtd;
                $total += $subtotal;
            ?>
            <tr>
                <td><?= $produto['nome'] ?></td>
                <td><?= $qtd ?></td>
                <td>R$ <?= number_format($subtotal, 2, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
            <tr><td colspan="2"><strong>Total</strong></td><td>R$ <?= number_format($total, 2, ',', '.') ?></td></tr>
        </table>
    <?php endif; ?>

    <!-- Botões de ação -->
    <div style="margin-top: 30px;">
        <a href="index.php" class="botao">← Continuar comprando</a>
        <?php if (!empty($carrinho)): ?>
            <a href="finalizar.php" class="botao">Finalizar Compra →</a>
        <?php endif; ?>
    </div>
</main>

<footer style="background-color:#eee; text-align:center; padding: 15px; margin-top: 40px;">
    <p>&copy; 2025 Maya Modas - Todos os direitos reservados</p>
</footer>

</body>
</html>
