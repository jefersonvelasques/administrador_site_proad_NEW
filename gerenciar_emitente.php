<?php
require_once 'config.php';
verificarLogin();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Emitentes - SISPROAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background: linear-gradient(45deg, #2c3e50, #0e2032);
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
                                <i class="fas fa-user me-2"></i>Gerenciar Emitentes
                            </h4>
                            <button class="btn btn-light" onclick="adicionarEmitente()">
                                <i class="fas fa-plus me-2"></i>Novo Emitente
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="tabelaEmitentes">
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
    <div class="modal fade" id="modalEmitente" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitulo">Adicionar Emitente</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="formEmitente">
                        <input type="hidden" id="emitente_id" name="id">
                        <div class="mb-3">
                            <label for="emitente_nome" class="form-label">Nome <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="emitente_nome" name="nome" required>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="emitente_ativo" name="ativo" checked>
                                <label class="form-check-label" for="emitente_ativo">
                                    Ativo
                                </label>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-custom" onclick="salvarEmitente()">Salvar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            carregarEmitentes();
        });

        function carregarEmitentes() {
            $.ajax({
                url: 'ajax_emitente.php',
                type: 'GET',
                data: { action: 'listar' },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        const tbody = $('#tabelaEmitentes tbody');
                        tbody.empty();
                        
                        response.data.forEach(function(item) {
                            const statusBadge = item.ativo == 1 ? 
                                '<span class="badge bg-success status-badge">Ativo</span>' : 
                                '<span class="badge bg-secondary status-badge">Inativo</span>';
                            
                            const row = `
                                <tr>
                                    <td>${item.id}</td>
                                    <td>${item.nome}</td>
                                    <td>${statusBadge}</td>
                                    <td>${new Date(item.data_criacao).toLocaleDateString('pt-BR')}</td>
                                    <td>
                                        <button class="btn btn-edit btn-sm me-1" id="btn_editar_${item.id}" name="btn_editar" onclick="editarEmitente(${item.id})">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-delete btn-sm" id="btn_excluir_${item.id}" name="btn_excluir" onclick="excluirEmitente(${item.id})">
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
                    alert('Erro ao carregar emitentes');
                }
            });
        }

        function adicionarEmitente() {
            $('#modalTitulo').text('Adicionar Emitente');
            $('#formEmitente')[0].reset();
            $('#emitente_id').val('');
            $('#emitente_ativo').prop('checked', true);
            $('#modalEmitente').modal('show');
        }

        function editarEmitente(id) {
            $.ajax({
                url: 'ajax_emitente.php',
                type: 'GET',
                data: { action: 'buscar', id: id },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#modalTitulo').text('Editar Emitente');
                        $('#emitente_id').val(response.data.id);
                        $('#emitente_nome').val(response.data.nome);
                        $('#emitente_ativo').prop('checked', response.data.ativo == 1);
                        $('#modalEmitente').modal('show');
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Erro AJAX:', xhr.responseText);
                    alert('Erro ao buscar emitente: ' + error);
                }
            });
        }

        function salvarEmitente() {
            const formData = {
                action: 'salvar',
                id: $('#emitente_id').val(),
                nome: $('#emitente_nome').val(),
                ativo: $('#emitente_ativo').is(':checked') ? 1 : 0
            };

            $.ajax({
                url: 'ajax_emitente.php',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#modalEmitente').modal('hide');
                        carregarEmitentes();
                        alert(response.message);
                    } else {
                        alert('Erro: ' + response.message);
                    }
                },
                error: function() {
                    alert('Erro ao salvar emitente');
                }
            });
        }

        function excluirEmitente(id) {
            if (confirm('Tem certeza que deseja excluir este emitente?')) {
                $.ajax({
                    url: 'ajax_emitente.php',
                    type: 'POST',
                    data: { action: 'excluir', id: id },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            carregarEmitentes();
                            alert(response.message);
                        } else {
                            alert('Erro: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('Erro ao excluir emitente');
                    }
                });
            }
        }
    </script>
</body>
</html>