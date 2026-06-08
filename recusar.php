<?php
include "config/db.php";

$id = $_GET['id'];

$sql = "UPDATE solicitacoes SET status='recusada' WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

header("Location: solicitacoes_recebidas.php");