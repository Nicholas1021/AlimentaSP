<?php
session_start();
include "config/db.php";

if ($_SESSION['tipo'] != 'beneficiario') {
    echo "Acesso negado!";
    exit;
}

if (!empty($_POST)) {

    $descricao = $_POST['descricao'];
    $usuario_id = $_SESSION['usuario_id'];

    $sql = "INSERT INTO necessidades (usuario_id, descricao)
            VALUES (?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$usuario_id, $descricao]);

    echo "Pedido enviado!";
}
?>

<h2>Solicitar Ajuda</h2>

<form method="POST">
    <textarea name="descricao" placeholder="O que você precisa?" required></textarea><br><br>
    <button type="submit">Enviar</button>
</form>