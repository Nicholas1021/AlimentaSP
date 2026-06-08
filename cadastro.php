<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "config/db.php";

if (!empty($_POST)) {

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $tipo = $_POST['tipo'];
    $telefone = $_POST['telefone'];
    $cnpj = $_POST['cnpj'];

    $sql = "INSERT INTO usuarios (nome,email,senha,tipo,telefone,cnpj)
            VALUES (?,?,?,?,?,?)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$nome,$email,$senha,$tipo,$telefone,$cnpj]);

    header("Location: login.php");
    exit;
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Cadastro</title>
</head>
<body>

<h2>Cadastro</h2>

<form method="POST">
    <input type="text" name="nome" placeholder="Nome" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="senha" placeholder="Senha" required><br><br>
    <input type="text" name="telefone" placeholder="Telefone"><br><br>
<input type="text" name="cnpj" placeholder="CNPJ (se for ONG)"><br><br>

    <select name="tipo">
        <option value="doador">Doador</option>
        <option value="ong">ONG</option>
        <option value="beneficiario">Beneficiário</option>
    </select><br><br>

    <button type="submit">Cadastrar</button>
</form>

</body>
</html>