<?php
require_once 'config.php';
verificarLogin();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Unidades Gestoras - SISPROAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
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
        .btn-custom {
            background: linear-gradient(45deg, #27ae60, #2ecc71);
            border: none;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            background: linear-gradient(45deg, #2ecc71, #27ae60);
            color: white;
            transform: translateY(-2px);
        }
        .btn-edit {
            background: linear-gradient(45deg, #f39c12, #e67e22);
            border: none;
            color: white;
        }
        .btn-delete {
            background: linear-gradient(45deg, #e74c3c, #c0392b);
            border: none;
            color: white;
        }
        .status-badge {
            font-size: 0.8rem;
            padding: 4px 8px;
            border-radius: 12px;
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
    <div class="container-fluid p-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">
                                <i class="fas fa-building me-2"></i>Gerenciar Unidades Gestoras
                            </h4>
                            <button class="btn btn-light" onclick="adicionarUnidadeGestora()">
                                <i class="fas fa-plus me-2"></i>Nova Unidade Gestora
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="tabelaUnidadesGestoras">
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
                                    <!-- Dados serão carregados via AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Adicionar/Editar -->
    <div class="modal fade" id="modalUnidadeGestora" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitulo">Adicionar Unidade Gestora</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="formUnidadeGestora">
                        <input type="hidden" id="unidade_gestora_id" name="id">
                        <div class="mb-3">
                            <label for="unidade_gestora_nome" class="form-label">Nome da Unidade Gestora <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="unidade_gestora_nome" name="nome" required>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="unidade_gestora_ativo" name="ativo" checked>
                                <label class="form-check-label" for="unidade_gestora_ativo">
                                    Ativo
                                </label>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-custom" onclick="salvarUnidadeGestora()">Salvar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            carregarUnidadesGestoras();
        });

        function carregarUnidadesGestoras() {
            $.ajax({
                url: 'ajax_unidade_gestora.php',
                type: 'GET',
                data: { action: 'listar' },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        const tbody = $('#tabelaUnidadesGestoras tbody');
                        tbody.empty();
                        
                        response.data.forEach(function(unidade) {
                            const statusBadge = unidade.ativo == 1 ? 
                                '<span class="badge bg-success status-badge">Ativo</span>' : 
                                '<span class="badge bg-secondary status-badge">Inativo</span>';
                            
                            const row = `
                                <tr>
                                    <td>${unidade.id}</td>
                                    <td>${unidade.nome}</td>
                                    <td>${statusBadge}</td>
                                    <td>${new Date(unidade.data_criacao).toLocaleDateString('pt-BR')}</td>
                                    <td>
                                        <button class="btn btn-edit btn-sm me-1" id="btn_editar_${unidade.id}" name="btn_editar" onclick="editarUnidadeGestora(${unidade.id})">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-delete btn-sm" id="btn_excluir_${unidade.id}" name="btn_excluir" onclick="excluirUnidadeGestora(${unidade.id})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            `;
                            tbody.append(row);
                        });
                    }
                },
                error: function() {
                    alert('Erro ao carregar unidades gestoras');
                }
            });
        }

        function adicionarUnidadeGestora() {
            $('#modalTitulo').text('Adicionar Unidade Gestora');
            $('#formUnidadeGestora')[0].reset();
            $('#unidade_gestora_id').val('');
            $('#unidade_gestora_ativo').prop('checked', true);
            $('#modalUnidadeGestora').modal('show');
        }

        function editarUnidadeGestora(id) {
            $.ajax({
                url: 'ajax_unidade_gestora.php',
                type: 'GET',
                data: { action: 'buscar', id: id },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#modalTitulo').text('Editar Unidade Gestora');
                        $('#unidade_gestora_id').val(response.data.id);
                        $('#unidade_gestora_nome').val(response.data.nome);
                        $('#unidade_gestora_ativo').prop('checked', response.data.ativo == 1);
                        $('#modalUnidadeGestora').modal('show');
                    } else {
                        alert('Erro: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Erro AJAX:', xhr.responseText);
                    alert('Erro ao buscar unidade gestora: ' + error);
                }
            });
        }

        function salvarUnidadeGestora() {
            const formData = {
                action: 'salvar',
                id: $('#unidade_gestora_id').val(),
                nome: $('#unidade_gestora_nome').val(),
                ativo: $('#unidade_gestora_ativo').is(':checked') ? 1 : 0
            };

            $.ajax({
                url: 'ajax_unidade_gestora.php',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#modalUnidadeGestora').modal('hide');
                        carregarUnidadesGestoras();
                        alert(response.message);
                    } else {
                        alert('Erro: ' + response.message);
                    }
                },
                error: function() {
                    alert('Erro ao salvar unidade gestora');
                }
            });
        }

        function excluirUnidadeGestora(id) {
            if (confirm('Tem certeza que deseja excluir esta unidade gestora?')) {
                $.ajax({
                    url: 'ajax_unidade_gestora.php',
                    type: 'POST',
                    data: { action: 'excluir', id: id },
                    dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        carregarUnidadesGestoras();
                        alert(response.message);
                    } else {
                        alert('Erro: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Erro AJAX:', xhr.responseText);
                    alert('Erro ao excluir unidade gestora: ' + error);
                }
                });
            }
        }
    </script>
</body>
</html>
