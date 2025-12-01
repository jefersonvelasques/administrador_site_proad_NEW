<?php
require_once 'config.php';

$tipo = $_GET['tipo'] ?? '';

// Lista de tipos permitidos
$tipos_permitidos = [
    'plataforma' => ['titulo' => 'Plataformas', 'icon' => 'fas fa-server'],
    'unidade_gestora' => ['titulo' => 'Unidades Gestoras', 'icon' => 'fas fa-building'],
    'situacao' => ['titulo' => 'Situações', 'icon' => 'fas fa-info-circle'],
    'coordenacao' => ['titulo' => 'Coordenações', 'icon' => 'fas fa-users'],
    'executante' => ['titulo' => 'Executantes', 'icon' => 'fas fa-user-tie'],
    'tipo_aplicacao' => ['titulo' => 'Tipos de Aplicação', 'icon' => 'fas fa-tags'],
    'tipo_comunicacao' => ['titulo' => 'Tipos de Comunicação', 'icon' => 'fas fa-file-alt'],
    'emitente' => ['titulo' => 'Emitentes', 'icon' => 'fas fa-user']
];

if (!array_key_exists($tipo, $tipos_permitidos)) {
    die('Tipo inválido');
}

$info = $tipos_permitidos[$tipo];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar <?php echo $info['titulo']; ?> - SISPROAD</title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
    
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .page-header {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
        }
        
        .page-header h1 {
            margin: 0;
            font-size: 2.5rem;
            font-weight: 700;
        }
        
        .page-header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
            font-size: 1.1rem;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .card-header {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            border: none;
            padding: 20px 30px;
        }
        
        .card-header h4 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 600;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #007bff, #0056b3);
            border: none;
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.4);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #28a745, #20c997);
            border: none;
            border-radius: 20px;
            padding: 8px 20px;
            font-weight: 600;
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #ffc107, #e0a800);
            border: none;
            border-radius: 20px;
            padding: 8px 20px;
            font-weight: 600;
            color: white;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #dc3545, #c82333);
            border: none;
            border-radius: 20px;
            padding: 8px 20px;
            font-weight: 600;
        }
        
        .table {
            margin: 0;
        }
        
        .table thead th {
            background: #f8f9fa;
            border: none;
            font-weight: 600;
            color: #495057;
            padding: 15px;
        }
        
        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            border-top: 1px solid #dee2e6;
        }
        
        .table tbody tr:hover {
            background-color: #f8f9fa;
        }
        
        .dataTables_wrapper {
            padding: 20px;
        }
        
        .dataTables_filter {
            margin-bottom: 20px;
        }
        
        .dataTables_filter input {
            border: 2px solid #e9ecef;
            border-radius: 25px;
            padding: 8px 15px;
            width: 300px;
        }
        
        .dataTables_filter input:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        
        .dataTables_length select {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 5px 10px;
        }
        
        .dataTables_info {
            color: #6c757d;
            font-weight: 500;
        }
        
        .dataTables_paginate .paginate_button {
            border-radius: 20px !important;
            margin: 0 2px;
            border: none !important;
            background: #f8f9fa !important;
            color: #495057 !important;
        }
        
        .dataTables_paginate .paginate_button.current {
            background: linear-gradient(135deg, #007bff, #0056b3) !important;
            color: white !important;
        }
        
        .dataTables_paginate .paginate_button:hover {
            background: linear-gradient(135deg, #007bff, #0056b3) !important;
            color: white !important;
        }
        
        .modal-content {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
        
        .modal-header {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            border: none;
            border-radius: 15px 15px 0 0;
        }
        
        .modal-title {
            font-weight: 600;
        }
        
        .btn-close {
            filter: invert(1);
        }
        
        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 10px 15px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        
        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
        }
        
        .alert {
            border: none;
            border-radius: 10px;
            font-weight: 500;
        }
        
        .alert-success {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            color: #721c24;
        }        
        /* Fix para modal em iframe */
        .modal {
            position: fixed !important;
            z-index: 99999 !important;
        }
        
        .modal-backdrop {
            position: fixed !important;
            z-index: 99998 !important;
        }
        
        body.modal-open {
            overflow: hidden !important;
            padding-right: 0 !important;
        }

    </style>
</head>
<body>
    <div class="main-container">
        <!-- Cabeçalho -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="<?php echo $info['icon']; ?> me-3"></i><?php echo $info['titulo']; ?></h1>
                    <p>Gerencie os dados de <?php echo strtolower($info['titulo']); ?> do sistema</p>
                </div>
                <div class="col-md-4 text-end">
                    <button class="btn btn-primary" onclick="abrirModalCadastro()">
                        <i class="fas fa-plus me-2"></i>Novo <?php echo explode(' ', $info['titulo'])[0]; ?>
                    </button>
                </div>
            </div>
        </div>

        <!-- Card Principal -->
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-table me-2"></i>Lista de <?php echo $info['titulo']; ?></h4>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="tabelaDados" class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>Status</th>
                                <th>Data Criação</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Dados carregados via DataTable -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Cadastro/Edição -->
    <div class="modal fade" id="modalCadastro" tabindex="-1" aria-labelledby="modalCadastroLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalCadastroLabel">
                        <i class="fas fa-plus me-2"></i>Novo <?php echo explode(' ', $info['titulo'])[0]; ?>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formCadastro">
                        <input type="hidden" id="id" name="id">
                        <div class="mb-3">
                            <label for="nome" class="form-label">Nome <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nome" name="nome" required>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="ativo" name="ativo" checked>
                                <label class="form-check-label" for="ativo">
                                    Ativo
                                </label>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancelar
                    </button>
                    <button type="button" class="btn btn-primary" onclick="salvar()">
                        <i class="fas fa-save me-2"></i>Salvar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Alertas -->
    <div id="alertContainer" style="position: fixed; top: 20px; right: 20px; z-index: 9999;"></div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

    <script>
        const tipo = '<?php echo $tipo; ?>';
        let tabela;

        $(document).ready(function() {
            inicializarDataTable();
        });

        function inicializarDataTable() {
            tabela = $('#tabelaDados').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: `ajax_datatables_${tipo}.php`,
                    type: 'POST'
                },
                columns: [
                    { data: 'id', width: '80px' },
                    { data: 'nome' },
                    { 
                        data: 'ativo',
                        render: function(data, type, row) {
                            return data == 1 ? 
                                '<span class="badge bg-success">Ativo</span>' : 
                                '<span class="badge bg-secondary">Inativo</span>';
                        }
                    },
                    { 
                        data: 'data_criacao',
                        render: function(data, type, row) {
                            return new Date(data).toLocaleDateString('pt-BR');
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        width: '150px',
                        render: function(data, type, row) {
                            return `
                                <button class="btn btn-warning btn-sm me-1" id="btn_editar_${row.id}" name="btn_editar" onclick="editar(${row.id})" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-danger btn-sm" id="btn_excluir_${row.id}" name="btn_excluir" onclick="excluir(${row.id})" title="Excluir">
                                    <i class="fas fa-trash"></i>
                                </button>
                            `;
                        }
                    }
                ],
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json'
                },
                responsive: true,
                pageLength: 25,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                order: [[1, 'asc']]
            });
        }

        function abrirModalCadastro() {
            $('#formCadastro')[0].reset();
            $('#id').val('');
            $('#modalCadastroLabel').html('<i class="fas fa-plus me-2"></i>Novo <?php echo explode(' ', $info['titulo'])[0]; ?>');
            $('#modalCadastro').modal('show');
        }

        function editar(id) {
            $.ajax({
                url: `ajax_${tipo}.php`,
                type: 'GET',
                data: { acao: 'buscar', id: id },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#id').val(response.data.id);
                        $('#nome').val(response.data.nome);
                        $('#ativo').prop('checked', response.data.ativo == 1);
                        $('#modalCadastroLabel').html('<i class="fas fa-edit me-2"></i>Editar <?php echo explode(' ', $info['titulo'])[0]; ?>');
                        $('#modalCadastro').modal('show');
                    } else {
                        mostrarAlerta('Erro!', response.message, 'danger');
                    }
                },
                error: function() {
                    mostrarAlerta('Erro!', 'Erro ao carregar dados para edição.', 'danger');
                }
            });
        }

        function salvar() {
            // Capturar dados do formulário manualmente para garantir que o checkbox seja capturado corretamente
            const id = $('#id').val();
            const nome = $('#nome').val();
            const ativo = $('#ativo').is(':checked') ? 1 : 0;
            
            console.log('=== DEBUG SALVAMENTO DATATABLES ===');
            console.log('ID:', id);
            console.log('Nome:', nome);
            console.log('Checkbox marcado:', $('#ativo').is(':checked'));
            console.log('Ativo calculado:', ativo);
            
            const formData = {
                acao: 'salvar',
                id: id,
                nome: nome,
                ativo: ativo
            };

            $.ajax({
                url: `ajax_${tipo}.php`,
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#modalCadastro').modal('hide');
                        tabela.ajax.reload();
                        mostrarAlerta('Sucesso!', response.message, 'success');
                    } else {
                        mostrarAlerta('Erro!', response.message, 'danger');
                    }
                },
                error: function() {
                    mostrarAlerta('Erro!', 'Erro ao salvar dados.', 'danger');
                }
            });
        }

        function excluir(id) {
            if (confirm('Tem certeza que deseja excluir este registro?')) {
                $.ajax({
                    url: `ajax_${tipo}.php`,
                    type: 'POST',
                    data: { acao: 'excluir', id: id },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            tabela.ajax.reload();
                            mostrarAlerta('Sucesso!', response.message, 'success');
                        } else {
                            mostrarAlerta('Erro!', response.message, 'danger');
                        }
                    },
                    error: function() {
                        mostrarAlerta('Erro!', 'Erro ao excluir registro.', 'danger');
                    }
                });
            }
        }

        function mostrarAlerta(titulo, mensagem, tipo) {
            const alertId = 'alert-' + Date.now();
            const alertHtml = `
                <div id="${alertId}" class="alert alert-${tipo} alert-dismissible fade show" role="alert">
                    <strong>${titulo}</strong> ${mensagem}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;
            
            $('#alertContainer').append(alertHtml);
            
            setTimeout(() => {
                $(`#${alertId}`).alert('close');
            }, 5000);
        }
    </script>
</body>
</html>
