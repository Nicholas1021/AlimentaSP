
<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['usuario_id'])) {
    echo "Você precisa estar logado!";
    exit;
}

$doacao_id = $_GET['id'];
$usuario_id = $_SESSION['usuario_id'];

$sql = "INSERT INTO solicitacoes (doacao_id, solicitante_id, status)
        VALUES (?, ?, 'pendente')";

$stmt = $conn->prepare($sql);
$stmt->execute([$doacao_id, $usuario_id]);

echo "Solicitação enviada!";
?>