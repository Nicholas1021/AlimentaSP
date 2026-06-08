<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "config/db.php";

if (!isset($_SESSION['usuario_id'])) {
    echo "Você precisa estar logado!";
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

$sql = "SELECT s.*, d.nome_alimento 
        FROM solicitacoes s
        JOIN doacoes d ON s.doacao_id = d.id
        WHERE s.solicitante_id = ?";

$stmt = $conn->prepare($sql);
$stmt->execute([$usuario_id]);
$solicitacoes = $stmt->fetchAll();
?>

<h2>Minhas Solicitações</h2>

<?php foreach ($solicitacoes as $s): ?>

    <div style="border:1px solid black; margin:10px; padding:10px;">
        <h3><?php echo $s['nome_alimento']; ?></h3>
        <p>Status: <?php echo $s['status']; ?></p>
    </div>

<?php endforeach; ?>