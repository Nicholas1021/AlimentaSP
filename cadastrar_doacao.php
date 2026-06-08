<?php
session_start();
include "config/db.php";

if ($_SESSION['tipo'] != 'doador') {
    echo "Apenas doadores podem cadastrar!";
    exit;
}

if ($_SESSION['tipo'] != 'doador') {
    echo "Apenas doadores podem cadastrar!";
    exit;
}

if (!empty($_POST)) {

    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $quantidade = $_POST['quantidade'];

    $usuario_id = $_SESSION['usuario_id'];

    $sql = "INSERT INTO doacoes (usuario_id, nome_alimento, observacoes, quantidade)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$usuario_id, $nome, $descricao, $quantidade]);

    echo "Doação cadastrada!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cadastrar Doação</title>
</head>
<body>

<h2>Cadastrar Doação</h2>

<form method="POST">
    <input type="text" name="nome" placeholder="Nome do alimento" required><br><br>
    
    <textarea name="descricao" placeholder="Descrição"></textarea><br><br>
    
    <input type="text" name="quantidade" placeholder="Quantidade" required><br><br>

    <button type="submit">Cadastrar</button>
</form>

</body>
</html>