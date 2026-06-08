<?php
session_start();
include "config/db.php";

if ($_SESSION['tipo'] != 'doador') {
    echo "Acesso negado!";
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

$sql = "SELECT s.*, d.nome_alimento, u.nome as solicitante, u.telefone
        FROM solicitacoes s
        JOIN doacoes d ON s.doacao_id = d.id
        JOIN usuarios u ON s.solicitante_id = u.id
        WHERE d.usuario_id = ?";

$stmt = $conn->prepare($sql);
$stmt->execute([$usuario_id]);
$solicitacoes = $stmt->fetchAll();
?>

<h2>Pedidos Recebidos</h2>

<?php foreach ($solicitacoes as $s): ?>

<div style="border:1px solid black; padding:10px; margin:10px;">

    <h3><?php echo $s['nome_alimento']; ?></h3>
    <p>Solicitante: <?php echo $s['solicitante']; ?></p>
    <p>Telefone: <?php echo $s['telefone']; ?></p>
    <p>Status: <?php echo $s['status']; ?></p>

    <?php if ($s['status'] == 'pendente'): ?>
        <a href="aprovar.php?id=<?php echo $s['id']; ?>">Aprovar</a> |
        <a href="recusar.php?id=<?php echo $s['id']; ?>">Recusar</a>
    <?php endif; ?>

</div>

<?php endforeach; ?>