<?php
session_start();
include "config/db.php";

if (!empty($_POST)) {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE email = ? AND senha = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$email, $senha]);

    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['tipo'] = $user['tipo'];
        $_SESSION['nome'] = $user['nome'];

        header("Location: dashboard.php");
        exit;
    } else {
        echo "Email ou senha incorretos!";
    }
}
?>

<form method="POST">
<input type="email" name="email" placeholder="Email"><br>
<input type="password" name="senha" placeholder="Senha"><br>
<button>Entrar</button>
</form>