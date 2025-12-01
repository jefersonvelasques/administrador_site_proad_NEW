<?php
// Configurar charset UTF-8
header('Content-Type: text/html; charset=UTF-8');
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');

require_once 'config.php';

// Array com os vídeos
$videos = [
    [
        'titulo' => 'Cadastro de Empenho',
        'id' => '1yqvaZ-Hu4ATGFOjr8A4PNeklAjUxRiE8',
        'descricao' => 'Orientações sobre como realizar o cadastro de empenho no sistema.'
    ],
    [
        'titulo' => 'Efetuando a entrada do Empenho',
        'id' => '1ris69W2FEACg8RnIA9Gky4Z6CjL2gF-1',
        'descricao' => 'Passo a passo para efetuar a entrada do empenho.'
    ],
    [
        'titulo' => 'Encaminhamento de Processo com PA de Origem',
        'id' => '1i1MIklqf6GZhTvvw343Sd7L9RziPGTgC',
        'descricao' => 'Como encaminhar processo com PA de origem.'
    ],
    [
        'titulo' => 'Entrada de Patrimônio adquirido de Compra',
        'id' => '1fAf-AZoeB_l8qs5cS3Jmsv0_a40ioDI7',
        'descricao' => 'Procedimento para entrada de patrimônio adquirido por compra.'
    ],
    [
        'titulo' => 'Inserção PA de Origem e Destino na Requisição de Transferência #95647_Atualizar',
        'id' => '1bUpTPDf3KSDYaZz48iSDpxlW2WGjf0a4',
        'descricao' => 'Como inserir PA de origem e destino na requisição de transferência.'
    ],
    [
        'titulo' => 'Inserção PA de Origem_Atualizar',
        'id' => '1mF5DeYiwJ4Cn8jWQyJxjVSn1ViPNpZL6',
        'descricao' => 'Atualização sobre inserção de PA de origem.'
    ],
    [
        'titulo' => 'Processo encerrado sem PA de origem e PA de destino',
        'id' => '1_vODHR1tobDTtC9KuS8VTkZyzyBroKIJ',
        'descricao' => 'Orientações sobre processo encerrado sem PA de origem e destino.'
    ],
    [
        'titulo' => 'Requisição de Transferência',
        'id' => '1avnSmZLOCR64MFggh2VpVxUSU77BmeSq',
        'descricao' => 'Como realizar requisição de transferência.'
    ],
    [
        'titulo' => 'Situação de CNPJ diferentes na NF e NEmpenho',
        'id' => '1LhOcbZzDwvKovgH-1aVSc480r0P6Wk_o',
        'descricao' => 'Como tratar situação de CNPJ diferentes na nota fiscal e empenho.'
    ]
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vídeos de Treinamento - Patrimônio | <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        .hero-section {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 60px 0;
        }
        .video-card {
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 30px;
        }
        .video-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }
        .video-container {
            position: relative;
            padding-bottom: 56.25%; /* 16:9 */
            height: 0;
            overflow: hidden;
            background: #000;
            border-radius: 8px;
            margin-top: 15px;
        }
        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
        }
        .video-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }
        .video-description {
            color: #666;
            font-size: 0.9rem;
        }
        .btn-voltar {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            color: white;
            font-weight: bold;
            padding: 10px 20px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .btn-voltar:hover {
            transform: scale(1.05);
            color: white;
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
                <a class="nav-link" href="index.php">
                    <i class="fas fa-home me-1"></i>Voltar
                </a>
                <a class="nav-link btn btn-admin" href="login.php" style="margin-left: 10px;">
                    <i class="fas fa-user-shield me-1"></i>Login
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 mb-3">
                <i class="fas fa-video me-3"></i>Vídeos de Treinamento
            </h1>
            <p class="lead mb-0">Setor de Patrimônio - Orientações e Procedimentos</p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col-12">
                    <a href="index.php" class="btn btn-voltar">
                        <i class="fas fa-arrow-left me-2"></i>Voltar para Página Inicial
                    </a>
                </div>
            </div>
            
            <div class="row">
                <?php foreach ($videos as $index => $video): ?>
                <div class="col-lg-6 mb-4">
                    <div class="card video-card">
                        <div class="card-body">
                            <h5 class="video-title">
                                <i class="fas fa-play-circle text-primary me-2"></i>
                                <?php echo htmlspecialchars($video['titulo'], ENT_QUOTES, 'UTF-8'); ?>
                            </h5>
                            <p class="video-description">
                                <?php echo htmlspecialchars($video['descricao'], ENT_QUOTES, 'UTF-8'); ?>
                            </p>
                            <div class="video-container">
                                <iframe 
                                    src="https://drive.google.com/file/d/<?php echo $video['id']; ?>/preview" 
                                    allow="autoplay"
                                    allowfullscreen>
                                </iframe>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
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

