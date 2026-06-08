<?php
include "config/db.php";

$sql = "SELECT d.*, u.nome, u.telefone, u.cnpj, u.tipo
        FROM doacoes d
        JOIN usuarios u ON d.usuario_id = u.id";
        $stmt = $conn->query($sql);
$doacoes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Doações</title>
</head>
<body>

<h2>Doações disponíveis</h2>

<?php foreach ($doacoes as $d): ?>
    <p>Doador: <?php echo $d['nome']; ?></p>
<p>Telefone: <?php echo $d['telefone']; ?></p>

    <div style="border:1px solid black; padding:10px; margin:10px;">
        <h3><?php echo $d['nome_alimento']; ?></h3>
        <p><?php echo $d['observacoes']; ?></p>
        <strong><?php echo $d['quantidade']; ?></strong>
        <br><br>

       <a href="solicitar.php?id=<?php echo $d['id']; ?>">
    Solicitar
</a>

    </div>

<?php endforeach; ?>

</body>
</html>