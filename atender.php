<?php
session_start();
include "config/db.php";

if ($_SESSION['tipo'] != 'ong') {
    echo "Acesso negado!";
    exit;
}

$id = $_GET['id'];

$sql = "UPDATE necessidades SET status='atendido' WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

header("Location: ver_necessidades.php");