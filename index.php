<?php
include 'includes/header.php';
?>

<!-- Conteúdo -->
<div class="container-fluid mt-4">
    <!-- Dashboard -->
    <div id="dashboard" class="content-section active">
        <?php include 'includes/dashboard.php'; ?>
    </div>

    <!-- Equipamentos Section -->
    <div id="equipamentos" class="content-section">
        <?php include 'includes/equipamentos.php'; ?>
    </div>

    <!-- Gráficos Section -->
    <div id="graficos" class="content-section">
        <?php include 'includes/graficos.php'; ?>
    </div>

    <!-- Relatórios Section -->
    <div id="relatorios" class="content-section">
        <?php include 'includes/relatorios.php'; ?>
    </div>
</div>

<?php
include 'includes/footer.php';
?>