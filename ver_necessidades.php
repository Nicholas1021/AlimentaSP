<?php
session_start();
include "config/db.php";

if ($_SESSION['tipo'] != 'ong') {
    echo "Acesso negado!";
    exit;
}

$sql = "SELECT n.*, u.nome, u.telefone, u.email
        FROM necessidades n
        JOIN usuarios u ON n.usuario_id = u.id";

$stmt = $conn->query($sql);
$necessidades = $stmt->fetchAll();
?>

<h2>Pedidos de Ajuda</h2>

<?php foreach ($necessidades as $n): ?>

<div style="border:1px solid black; padding:10px; margin:10px;">

    <p><strong><?php echo $n['descricao']; ?></strong></p>

    <p>Nome: <?php echo $n['nome']; ?></p>
    <p>Telefone: <?php echo $n['telefone']; ?></p>
    <p>Email: <?php echo $n['email']; ?></p>

    <p>Status: 
    <?php if ($n['status'] == 'aberto'): ?>
        <span style="color:orange;">Aberto</span>
    <?php else: ?>
        <span style="color:green;">Atendido</span>
    <?php endif; ?>
    </p>

    <?php if ($n['status'] == 'aberto'): ?>
        <a href="atender.php?id=<?php echo $n['id']; ?>">Atender</a>
    <?php endif; ?>

</div>

<?php endforeach; ?>