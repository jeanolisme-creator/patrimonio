<?php
// Iniciar sessão
session_start();

// Definir o caminho base
define('BASE_PATH', dirname(dirname(__FILE__)));

// Incluir configuração do banco de dados
require_once BASE_PATH . '/config/database.php';

// Criar instância do banco
$database = new Database();
$db = $database->getConnection();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestão de Patrimônio de TI - Secretaria de Educação</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar d-md-block">
                <div class="sidebar-header">
                    <h4 class="mb-0">Secretaria de Educação</h4>
                    <small class="text-white-50">Gestão de Patrimônio de TI</small>
                </div>
                
                <ul class="nav flex-column mt-4">
                    <li class="nav-item">
                        <a class="nav-link active" href="#" data-section="dashboard">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-section="equipamentos">
                            <i class="bi bi-pc-display"></i> Equipamentos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-section="graficos">
                            <i class="bi bi-bar-chart"></i> Gráficos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-section="relatorios">
                            <i class="bi bi-clipboard-data"></i> Relatórios
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Conteúdo Principal -->
            <div class="col-md-9 col-lg-10 px-0">
                <!-- Navbar Superior -->
                <nav class="navbar navbar-custom sticky-top">
                    <div class="container-fluid">
                        <div>
                            <h5 class="mb-0">Sistema de Gestão de Patrimônio de TI</h5>
                            <small class="text-muted">Controle de equipamentos de informática</small>
                        </div>
                        
                        <div class="d-flex align-items-center">
                            <div class="dropdown">
                                <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                                    <img src="https://ui-avatars.com/api/?name=Administrador&background=2c5aa0&color=fff" alt="Avatar" class="user-avatar" id="userAvatar">
                                    <span>Administrador</span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="dropdownUser">
                                    <li><a class="dropdown-item" href="#">
                                        <i class="bi bi-person me-2"></i> Perfil
                                    </a></li>
                                    <li><a class="dropdown-item" href="#">
                                        <i class="bi bi-gear me-2"></i> Configurações
                                    </a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="logout.php">
                                        <i class="bi bi-box-arrow-right me-2"></i> Sair
                                    </a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </nav>