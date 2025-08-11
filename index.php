<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'conexao.php';

// Busca os produtos do banco de dados
$sql = "SELECT * FROM produtos";
$resultado = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Maya Modas</title>
    <link rel="stylesheet" href="assets/estilo.css">
</head>
<body>

<header style="background-color:rgb(131, 14, 227); padding: 20px; text-align: center; border-bottom: 1px solid #ccc;">
    <h1 style="margin: 0; font-size: 32px; color: #fff;">Maya Modas</h1>
</header>

<section class="hero-banner">
    <div class="banner-content">
        <h1>Nova Coleção: O Verão Chegou!</h1>
        <p>Estilo e conforto para os seus dias mais quentes. Peças exclusivas esperando por você.</p>
        <a href="#produtos-disponiveis" class="btn-shop-now">Compre Agora!</a>
    </div>
</section>
<p style="text-align:center;">Bem-vinda à Maya Modas!</p>

<h1 style="text-align:center;" id="produtos-disponiveis">Produtos disponíveis</h1>

<div class="produtos-container">
<?php while ($produto = $resultado->fetch_assoc()): ?>
    <div class="produto">
        <img src="assets/imagens/<?= $produto['imagem'] ?>" width="150"><br>
        <strong><?= $produto['nome'] ?></strong><br>
        R$ <?= number_format($produto['preco'], 2, ',', '.') ?><br>
        <a href="carrinho.php?add=<?= $produto['id'] ?>">Adicionar ao carrinho</a>
    </div>
<?php endwhile; ?>
</div>

<div style="text-align:center; margin-top: 20px;">
    <a href="carrinho.php">Ver carrinho</a>
</div>

</body>
</html>