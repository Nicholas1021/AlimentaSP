<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
?>

<h2>Bem-vindo <?php echo $_SESSION['nome']; ?></h2>

<?php if ($_SESSION['tipo'] == 'doador'): ?>

    <h3>Área do Doador</h3>
    <a href="solicitacoes_recebidas.php">Pedidos Recebidos</a><br>
    <a href="cadastrar_doacao.php">Cadastrar Doação</a><br>
   
<?php elseif ($_SESSION['tipo'] == 'ong'): ?>

    <h3>Área da ONG</h3>
    <a href="listar_doacoes.php">Ver Doações</a><br>
    <a href="minhas_solicitacoes.php">Minhas Solicitações</a><br>
    <a href="ver_necessidades.php">Pedidos de Ajuda</a><br>

<?php elseif ($_SESSION['tipo'] == 'beneficiario'): ?>

    <h3>Área do Beneficiário</h3>
    <a href="criar_necessidade.php">Pedir Ajuda</a><br>
    <a href="listar_doacoes.php">Ver Doações</a><br>
    <a href="minhas_solicitacoes.php">Minhas Solicitações</a><br>

<?php endif; ?>

<br>
<a href="logout.php">Sair</a>