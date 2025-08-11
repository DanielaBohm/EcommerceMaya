<?php
$pedido_id = $_GET['pedido'] ?? 0;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pagamento - Maya Modas</title>
    <link rel="stylesheet" href="assets/estilo.css">
</head>
<body>

<header style="background-color:rgb(131, 14, 227); padding: 20px; text-align: center; border-bottom: 1px solid #ccc;">
    <h1 style="margin: 0; font-size: 32px; color: #fff;">Maya Modas</h1>
</header>

<main style="padding: 20px; max-width: 500px; margin: auto; text-align: center;">
    <h2>Pagamento do Pedido #<?= htmlspecialchars($pedido_id) ?></h2>

    <p>Faça o pagamento via PIX utilizando o QR Code abaixo:</p>

    <img src="assets/imagens/qrcode.jpg" width="200" alt="QR Code para pagamento PIX"><br><br>

    <strong>Chave PIX:</strong> loja@exemplo.com<br><br>

    <p>Após o pagamento, entre em contato com o nosso WhatsApp para confirmação.</p>

    <div style="margin-top: 20px;">
        <a href="index.php" class="botao">← Voltar à loja</a>
    </div>
</main>

<footer style="background-color:#eee; text-align:center; padding: 15px; margin-top: 40px;">
    <p>&copy; 2025 Maya Modas - Todos os direitos reservados</p>
</footer>

</body>
</html>

