<?php
// Configurar charset UTF-8
header('Content-Type: text/html; charset=UTF-8');
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');

require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Consulta Pública</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0;
        }
        .card {
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        .btn-admin {
            background: linear-gradient(45deg, #ff6b6b, #ee5a24);
            border: none;
            color: white;
            font-weight: bold;
            padding: 10px 20px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .btn-admin:hover {
            transform: scale(1.05);
            color: white;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-chart-line me-2"></i><?php echo SITE_NAME; ?>
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link btn btn-admin" href="login.php">
                    <i class="fas fa-user-shield me-1"></i>Login
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 mb-4">Consulta Pública PROAD</h1>
            <p class="lead mb-5">Acesse informações da PROAD de forma transparente</p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card h-100 text-center">
                        <div class="card-body">
                            <div class="card-icon text-primary">
                                <i class="fas fa-download"></i>
                            </div>
                            <h3 class="card-title">TED RECEBIDOS</h3>
                            <p class="card-text">Consulte informações sobre TEDs recebidos pelo sistema</p>
                            <a href="listar_recebidos.php" class="btn btn-primary btn-lg">
                                <i class="fas fa-search me-2"></i>Consultar
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="card h-100 text-center">
                        <div class="card-body">
                            <div class="card-icon text-success">
                                <i class="fas fa-upload"></i>
                            </div>
                            <h3 class="card-title">TED CONCEDIDOS</h3>
                            <p class="card-text">Consulte informações sobre TEDs concedidos pelo IFMS</p>
                            <a href="consulta_ted_concedidos.php" class="btn btn-success btn-lg">
                                <i class="fas fa-search me-2"></i>Consultar
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="card h-100 text-center">
                        <div class="card-body">
                            <div class="card-icon text-danger">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <h3 class="card-title">COMUNICAÇÃO OFICIAL</h3>
                            <p class="card-text">Consulte documentos oficiais e comunicações do IFMS</p>
                            <a href="consulta_comunicacao.php" class="btn btn-danger btn-lg">
                                <i class="fas fa-search me-2"></i>Consultar
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="card h-100 text-center">
                        <div class="card-body">
                            <div class="card-icon text-success">
                                <i class="fas fa-users-cog"></i>
                            </div>
                            <h3 class="card-title">REGISTRO DE GESTÃO</h3>
                            <p class="card-text">Consulte os registros de gestão do IFMS</p>
                            <a href="consulta_registro_gestao.php" class="btn btn-success btn-lg">
                                <i class="fas fa-search me-2"></i>Consultar
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="card h-100 text-center">
                        <div class="card-body">
                            <div class="card-icon text-info">
                                <i class="fas fa-calculator"></i>
                            </div>
                            <h3 class="card-title">REGISTRO CONTÁBIL</h3>
                            <p class="card-text">Consulte os registros contábeis do IFMS</p>
                            <a href="consulta_registro_contabil.php" class="btn btn-info btn-lg">
                                <i class="fas fa-search me-2"></i>Consultar
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="card h-100 text-center">
                        <div class="card-body">
                            <div class="card-icon text-warning">
                                <i class="fas fa-video"></i>
                            </div>
                            <h3 class="card-title">VÍDEOS DE TREINAMENTO</h3>
                            <p class="card-text">Acesse vídeos de orientação do setor de Patrimônio</p>
                            <a href="videos_treinamento_patrimonio.php" class="btn btn-warning btn-lg">
                                <i class="fas fa-play-circle me-2"></i>Acessar Vídeos
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container text-center">
            <p>SISPROAD - 2025 - Desenvolvido pela DIRCC</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
