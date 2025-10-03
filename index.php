<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
include 'includes/header.php';
?>
<?php include 'includes/sidebar.php'; ?>

<header class="top-bar">
    <h1>Dashboard</h1>
</header>

<main class="content">
    <div class="card">
        <div class="card-header">
            Resumo Financeiro
        </div>
        <p>Aqui vai um resumo das finanças da fazenda.</p>
    </div>

    <div class="card">
        <div class="card-header">
            Níveis de Estoque
        </div>
        <p>Aqui vai um resumo dos níveis de estoque.</p>
    </div>

    <div class="card">
        <div class="card-header">
            Produtividade da Lavoura
        </div>
        <p>Aqui vai um resumo da produtividade da lavoura.</p>
    </div>
</main>

<?php include 'includes/footer.php'; ?>