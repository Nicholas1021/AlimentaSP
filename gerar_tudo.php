<?php
include "config/db.php";

$nomes = ["João", "Maria", "Carlos", "Ana", "Pedro", "Lucas", "Fernanda"];
$cidades = ["São Paulo", "Guarulhos", "Campinas", "Osasco"];
$tipos = ["doador", "ong", "beneficiario"];

$usuarios_ids = [];

// 🔹 Criar usuários
for ($i = 0; $i < 15; $i++) {

    $nome = $nomes[array_rand($nomes)] . " " . rand(1, 100);
    $email = "user" . rand(1, 10000) . "@teste.com";
    $senha = password_hash("123", PASSWORD_DEFAULT);
    $tipo = $tipos[array_rand($tipos)];
    $cidade = $cidades[array_rand($cidades)];
    $telefone = "119" . rand(10000000, 99999999);

    $sql = "INSERT INTO usuarios (nome, email, senha, tipo, cidade, telefone)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$nome, $email, $senha, $tipo, $cidade, $telefone]);

    $usuarios_ids[] = $conn->lastInsertId();
}

// 🔹 listas de alimentos
$alimentos = [
    "Arroz", "Feijão", "Macarrão", "Leite",
    "Pão", "Carne", "Frango", "Cesta Básica"
];

$descricoes = [
    "Produto em bom estado",
    "Recém comprado",
    "Próximo da validade",
    "Doação urgente",
    "Alta qualidade"
];

// 🔹 Criar doações
for ($i = 0; $i < 30; $i++) {

    $usuario_id = $usuarios_ids[array_rand($usuarios_ids)];

    $nome = $alimentos[array_rand($alimentos)];
    $descricao = $descricoes[array_rand($descricoes)];
    $quantidade = rand(1, 10) . " unidades";

    $sql = "INSERT INTO doacoes (usuario_id, nome_alimento, observacoes, quantidade)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$usuario_id, $nome, $descricao, $quantidade]);
}

echo "Sistema populado com sucesso!";