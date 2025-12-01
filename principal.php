<?php
// Configurar charset UTF-8
header('Content-Type: text/html; charset=UTF-8');
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');

require_once 'config.php';
verificarLogin();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Painel Administrativo - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css?v=<?php echo time(); ?>" rel="stylesheet">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
        }
        .sidebar .nav-link {
            color: #ecf0f1;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 2px 0;
            transition: all 0.3s ease;
        }
        .sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }
        .sidebar .nav-link.active {
            background: linear-gradient(45deg, #3498db, #2980b9);
            color: white;
        }
        .sidebar .nav-link.public-link {
            background: linear-gradient(45deg, #27ae60, #2ecc71);
            color: white;
            font-weight: bold;
        }
        .sidebar .nav-link.public-link:hover {
            background: linear-gradient(45deg, #2ecc71, #27ae60);
            color: white;
            transform: translateX(5px);
        }
        .main-content {
            background: #f8f9fa;
            min-height: 100vh;
            width: 100%;
        }
        
        /* Garantir que o conteúdo ocupe toda a largura quando sidebar estiver oculto */
        .col-12 {
            width: 100% !important;
            max-width: 100% !important;
            flex: 0 0 100% !important;
        }
        
        /* Ajustar container do iframe */
        .card {
            width: 100% !important;
        }
        
        .card-body {
            width: 100% !important;
        }
        
        #iframe-principal {
            width: 100% !important;
            max-width: 100% !important;
        }
        .navbar-custom {
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background: linear-gradient(45deg, #3498db, #2980b9);
            color: white;
            border-radius: 15px 15px 0 0 !important;
        }
        .btn-admin {
            background: linear-gradient(45deg, #e74c3c, #c0392b);
            border: none;
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .btn-admin:hover {
            background: linear-gradient(45deg, #c0392b, #a93226);
            color: white;
            transform: translateY(-2px);
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .stat-card h3 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .stat-card p {
            font-size: 1.1rem;
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0">
                <div class="sidebar">
                    <div class="p-3">
                        <h4 class="text-center mb-4">
                            <i class="fas fa-cogs me-2"></i>Painel Admin
                        </h4>
                        <nav class="nav flex-column">
                            <a class="nav-link public-link" href="index.php" target="_blank">
                                <i class="fas fa-globe me-2"></i>Página Pública
                            </a>
                            <hr class="my-2" style="border-color: rgba(255,255,255,0.2);">
                            <a class="nav-link" href="javascript:void(0)" onclick="carregarPagina('listar_recebidos_iframe.php')">
                                <i class="fas fa-download me-2"></i>TED Recebidos
                            </a>
                            <a class="nav-link" href="javascript:void(0)" onclick="carregarPagina('listar_concedidos_iframe.php')">
                                <i class="fas fa-upload me-2"></i>TED Concedidos
                            </a>
                            <a class="nav-link" href="javascript:void(0)" onclick="carregarPagina('comunicacao_oficial_iframe.php')">
                                <i class="fas fa-envelope me-2"></i>Comunicação Oficial
                            </a>
                            <a class="nav-link" href="javascript:void(0)" onclick="carregarPagina('registro_gestao.php')">
                                <i class="fas fa-users-cog me-2"></i>Registro de Gestão
                            </a>
                            <a class="nav-link" href="javascript:void(0)" onclick="carregarPagina('registro_contabil.php')">
                                <i class="fas fa-calculator me-2"></i>Registro Contábil
                            </a>
                            <a class="nav-link" href="javascript:void(0)" onclick="carregarPagina('usuarios.php')" id="menu-usuarios" style="display: none;">
                                <i class="fas fa-users me-2"></i>Usuários
                            </a>
                            <a class="nav-link" href="javascript:void(0)" onclick="carregarPagina('configurar_smtp.php')" id="menu-smtp" style="display: none;">
                                <i class="fas fa-envelope me-2"></i>SMTP
                            </a>
                            <hr class="my-2" style="border-color: rgba(255,255,255,0.2);">
                            <div class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-cogs me-2"></i>Cadastros TED
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="carregarPagina('gerenciar_datatables.php?tipo=plataforma')"><i class="fas fa-server me-2"></i>Plataforma</a></li>
                                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="carregarPagina('gerenciar_datatables.php?tipo=unidade_gestora')"><i class="fas fa-building me-2"></i>Unidade Gestora</a></li>
                                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="carregarPagina('gerenciar_datatables.php?tipo=situacao')"><i class="fas fa-info-circle me-2"></i>Situação</a></li>
                                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="carregarPagina('gerenciar_datatables.php?tipo=coordenacao')"><i class="fas fa-users me-2"></i>Coordenação</a></li>
                                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="carregarPagina('gerenciar_datatables.php?tipo=executante')"><i class="fas fa-user-tie me-2"></i>Executante</a></li>
                                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="carregarPagina('gerenciar_datatables.php?tipo=tipo_aplicacao')"><i class="fas fa-tags me-2"></i>Tipo de Aplicação</a></li>
                                </ul>
                            </div>
                            <div class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-envelope-open-text me-2"></i>Cadastros Comunicação
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="carregarPagina('gerenciar_datatables.php?tipo=tipo_comunicacao')"><i class="fas fa-file-alt me-2"></i>Tipo Comunicação</a></li>
                                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="carregarPagina('gerenciar_datatables.php?tipo=emitente')"><i class="fas fa-user me-2"></i>Emitente</a></li>
                                </ul>
                            </div>
                            <div class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-clipboard-list me-2"></i>Cadastros Registro de Gestão
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="carregarPagina('gerenciar_restricao.php')"><i class="fas fa-ban me-2"></i>Restrição</a></li>
                                </ul>
                            </div>
                            <div class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-tools me-2"></i>Manutenção
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="carregarPagina('atualizar_simec.php')"><i class="fas fa-sync me-2"></i>Atualizar SIMEC</a></li>
                                </ul>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 px-0">
                <div class="main-content">
                    <!-- Top Navbar -->
                    <nav class="navbar navbar-expand-lg navbar-custom">
                        <div class="container-fluid">
                            <button class="btn btn-outline-secondary me-3" type="button" id="sidebarToggle">
                                <i class="fas fa-bars"></i>
                            </button>
                            <div class="navbar-nav ms-auto">
                                <div class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-user-circle me-2"></i>
                                        <?php echo htmlspecialchars($_SESSION['usuario_nome'], ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="perfil.php"><i class="fas fa-user me-2"></i>Perfil</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item" href="logout.php" onclick="return confirm('Tem certeza que deseja sair do sistema?')"><i class="fas fa-sign-out-alt me-2"></i>Sair</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </nav>

                    <!-- Dashboard Content -->
                    <div class="container-fluid p-4">
                        <div id="conteudo-dinamico">
                            <!-- Welcome Section -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h3 class="mb-0">
                                                <i class="fas fa-tachometer-alt me-2"></i>Bem-vindo ao Painel Administrativo
                                            </h3>
                                        </div>
                                        <div class="card-body">
                                            <p class="lead">Olá, <strong><?php echo htmlspecialchars($_SESSION['usuario_nome'], ENT_QUOTES, 'UTF-8'); ?></strong>! Gerencie seus documentos de forma transparente.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Card de Última Atualização SIMEC -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="mb-0">
                                                <i class="fas fa-sync me-2"></i>Última Atualização SIMEC
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <div id="simec-status">
                                                <div class="text-center">
                                                    <div class="spinner-border text-primary" role="status">
                                                        <span class="visually-hidden">Carregando...</span>
                                                    </div>
                                                    <p class="mt-2 mb-0">Carregando informações...</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>



                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container text-center">
            <p>SISPROAD - 2025 - Desenvolvido pela DIRCC</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js?v=<?php echo time(); ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js?v=<?php echo time(); ?>"></script>
    <script>
        console.log('=== PRINCIPAL.PHP - Script carregando ===');
        console.log('jQuery disponível:', typeof $ !== 'undefined');
        console.log('Bootstrap disponível:', typeof bootstrap !== 'undefined');
        
        $(document).ready(function() {
            console.log('Document ready executado no principal.php');
            carregarStatusSimec();
        });

        function carregarStatusSimec() {
            $.ajax({
                url: 'ajax_ultima_atualizacao_simec.php',
                type: 'GET',
                dataType: 'json',
                timeout: 10000, // 10 segundos de timeout
                success: function(response) {
                    if (response.success) {
                        mostrarStatusSimec(response.data);
                    } else {
                        mostrarErroSimec(response.message || 'Erro desconhecido');
                    }
                },
                error: function(xhr, status, error) {
                    if (status === 'timeout') {
                        mostrarErroSimec('Timeout: Servidor demorou muito para responder');
                    } else {
                        mostrarErroSimec('Erro ao carregar dados da última atualização: ' + error);
                    }
                }
            });
        }

        function mostrarStatusSimec(dados) {
            const statusContainer = document.getElementById('simec-status');
            
            if (!dados || dados === null || dados === undefined) {
                statusContainer.innerHTML = `
                    <div class="text-center">
                        <i class="fas fa-info-circle fa-3x text-muted mb-3"></i>
                        <h6 class="text-muted">Nenhuma atualização SIMEC realizada</h6>
                        <p class="text-muted mb-0">Acesse o menu Manutenção > Atualizar SIMEC para realizar a primeira atualização</p>
                        <a href="javascript:void(0)" class="btn btn-outline-primary btn-sm mt-2" onclick="carregarPagina('atualizar_simec.php')">
                            <i class="fas fa-sync me-2"></i>Realizar Primeira Atualização
                        </a>
                    </div>
                `;
                return;
            }

            statusContainer.innerHTML = `
                <div class="row">
                    <div class="col-md-3 text-center">
                        <div class="border-end">
                            <i class="fas fa-calendar-alt fa-2x text-primary mb-2"></i>
                            <h6 class="mb-1">Última Atualização</h6>
                            <p class="text-muted mb-0">${dados.data_atualizacao}</p>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="border-end">
                            <i class="fas fa-file-excel fa-2x text-success mb-2"></i>
                            <h6 class="mb-1">Arquivo Processado</h6>
                            <p class="text-muted mb-0">${dados.arquivo}</p>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="border-end">
                            <i class="fas fa-list fa-2x text-info mb-2"></i>
                            <h6 class="mb-1">Total Processados</h6>
                            <p class="text-primary mb-0 fw-bold">${dados.total_processados}</p>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                        <h6 class="mb-1">Total Atualizados</h6>
                        <p class="text-success mb-0 fw-bold">${dados.total_atualizados}</p>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12 text-center">
                        <a href="javascript:void(0)" class="btn btn-outline-primary btn-sm" onclick="carregarPagina('atualizar_simec.php')">
                            <i class="fas fa-sync me-2"></i>Nova Atualização
                        </a>
                    </div>
                </div>
            `;
        }

        function mostrarErroSimec(mensagem) {
            const statusContainer = document.getElementById('simec-status');
            statusContainer.innerHTML = `
                <div class="text-center">
                    <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                    <h6 class="text-warning">Erro ao carregar dados</h6>
                    <p class="text-muted mb-0">${mensagem}</p>
                    <button class="btn btn-outline-primary btn-sm mt-2" onclick="carregarStatusSimec()">
                        <i class="fas fa-refresh me-2"></i>Tentar Novamente
                    </button>
                </div>
            `;
        }

        function carregarPagina(pagina) {
            console.log('=== CARREGAR PÁGINA ===');
            console.log('Página solicitada:', pagina);
            console.log('Elemento conteudo-dinamico:', document.getElementById('conteudo-dinamico'));
            
            // Ocultar o dashboard
            document.getElementById('conteudo-dinamico').innerHTML = `
                <div class="card" style="height: calc(100vh - 120px);">
                    <div class="card-body p-0" style="height: 100%;">
                        <iframe src="${pagina}" width="100%" height="100%" frameborder="0" style="border-radius: 0 0 15px 15px; border: none;" id="iframe-principal"></iframe>
                    </div>
                </div>
            `;
            
            console.log('Iframe criado com src:', pagina);
            
            // Adicionar listener para o iframe
            const iframe = document.getElementById('iframe-principal');
            if (iframe) {
                iframe.onload = function() {
                    console.log('Iframe carregado com sucesso:', pagina);
                    
                    // Tentar acessar o console do iframe
                    try {
                        const iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
                        console.log('Documento do iframe acessível:', !!iframeDoc);
                        
                        if (iframeDoc) {
                            const scripts = iframeDoc.querySelectorAll('script');
                            console.log('Scripts encontrados no iframe:', scripts.length);
                            
                            // Verificar se há erros no iframe
                            iframe.contentWindow.onerror = function(msg, url, line) {
                                console.log('ERRO no iframe:', msg, 'linha:', line);
                            };
                        }
                    } catch (e) {
                        console.log('Erro ao acessar iframe:', e.message);
                    }
                };
                
                iframe.onerror = function() {
                    console.log('ERRO ao carregar iframe:', pagina);
                };
            }
        }
        
        // Função para carregar páginas de cadastro e edição dentro do iframe
        function carregarPaginaIframe(pagina) {
            const iframe = document.getElementById('iframe-principal');
            if (iframe) {
                iframe.src = pagina;
            } else {
                carregarPagina(pagina);
            }
        }
        
        function voltarDashboard() {
            location.reload();
        }
        
        // Toggle sidebar
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            const sidebar = document.querySelector('.sidebar');
            const sidebarCol = document.querySelector('.col-md-3.col-lg-2');
            const mainContent = document.querySelector('.main-content');
            const iframe = document.getElementById('iframe-principal');
            
            if (sidebar.style.display === 'none') {
                // Mostrar sidebar
                sidebar.style.display = 'block';
                sidebarCol.style.display = 'block';
                mainContent.classList.remove('col-12');
                mainContent.classList.add('col-md-9', 'col-lg-10');
                
                // Ajustar iframe para largura normal
                if (iframe) {
                    iframe.style.width = '100%';
                }
            } else {
                // Ocultar sidebar
                sidebar.style.display = 'none';
                sidebarCol.style.display = 'none';
                mainContent.classList.remove('col-md-9', 'col-lg-10');
                mainContent.classList.add('col-12');
                
                // Ajustar iframe para largura total
                if (iframe) {
                    iframe.style.width = '100%';
                    iframe.style.maxWidth = '100%';
                }
            }
        });

        // Controle de acesso baseado no nível do usuário
        function verificarPermissoes() {
            const nivelUsuario = '<?php echo $_SESSION['usuario_nivel'] ?? ''; ?>';
            
            // Mostrar/ocultar menu Usuários apenas para Administrador
            const menuUsuarios = document.getElementById('menu-usuarios');
            if (menuUsuarios) {
                if (nivelUsuario === 'Administrador') {
                    menuUsuarios.style.display = 'block';
                } else {
                    menuUsuarios.style.display = 'none';
                }
            }
            
            // Mostrar/ocultar menu SMTP apenas para Administrador
            const menuSmtp = document.getElementById('menu-smtp');
            if (menuSmtp) {
                if (nivelUsuario === 'Administrador') {
                    menuSmtp.style.display = 'block';
                } else {
                    menuSmtp.style.display = 'none';
                }
            }
            
            // Ocultar card SIMEC para não-administradores
            const cardSimec = document.querySelector('.card-header h5');
            if (cardSimec && cardSimec.textContent.includes('SIMEC')) {
                const cardContainer = cardSimec.closest('.card');
                if (nivelUsuario !== 'Administrador') {
                    cardContainer.style.display = 'none';
                }
            }
            
            // Controlar acesso aos itens do menu baseado no nível
            const menuItems = document.querySelectorAll('.nav-link');
            const dropdownMenus = document.querySelectorAll('.nav-item.dropdown');
            
            menuItems.forEach(item => {
                const texto = item.textContent.trim();
                let mostrar = true;
                
                // Sempre mostrar Página Pública
                if (item.classList.contains('public-link')) {
                    mostrar = true;
                } else {
                    switch (nivelUsuario) {
                        case 'Apoio TED':
                            // Acesso apenas a TED Recebidos, TED Concedidos e Cadastros TED
                            mostrar = texto.includes('TED') || texto.includes('Cadastros TED');
                            break;
                        case 'Apoio Comunicação':
                            // Acesso apenas a Comunicação Oficial e Cadastros Comunicação
                            mostrar = texto.includes('Comunicação') || texto.includes('Cadastros Comunicação');
                            break;
                        case 'Apoio Conformidade':
                            // Acesso apenas a Registro de Gestão (NÃO incluir Registro Contábil)
                            // Não incluir outros itens como TED, Comunicação, etc.
                            if (texto.includes('Registro Contábil')) {
                                mostrar = false;
                            } else if (texto.includes('Registro de Gestão')) {
                                mostrar = true;
                            } else {
                                mostrar = false;
                            }
                            break;
                        case 'Administrador':
                            // Administrador tem acesso a tudo
                            mostrar = true;
                            break;
                        default:
                            mostrar = false;
                    }
                }
                
                if (!mostrar) {
                    item.style.display = 'none';
                } else {
                    item.style.display = '';
                }
            });
            
            // Controlar dropdowns para Apoio Conformidade
            if (nivelUsuario === 'Apoio Conformidade') {
                dropdownMenus.forEach(dropdown => {
                    const texto = dropdown.textContent.trim();
                    // Mostrar apenas "Cadastros Registro de Gestão"
                    if (texto.includes('Cadastros Registro de Gestão')) {
                        dropdown.style.display = 'block';
                    } else {
                        dropdown.style.display = 'none';
                    }
                });
            } else {
                // Para outros níveis, manter comportamento padrão
                dropdownMenus.forEach(dropdown => {
                    dropdown.style.display = '';
                });
            }
        }
        
        
        // Executar verificação de permissões quando a página carregar
        document.addEventListener('DOMContentLoaded', verificarPermissoes);
    </script>
</body>
</html>