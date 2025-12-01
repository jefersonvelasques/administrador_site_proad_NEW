<?php
require_once 'config.php';
verificarLogin();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Plataformas - SISPROAD</title>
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
                                <i class="fas fa-server me-2"></i>Gerenciar Plataformas
                            </h4>
                            <button class="btn btn-light" onclick="adicionarPlataforma()">
                                <i class="fas fa-plus me-2"></i>Nova Plataforma
                            </button>
                            <button class="btn btn-info ms-2" onclick="testarJavaScript()">
                                <i class="fas fa-bug me-2"></i>Testar JS
                            </button>
                            <button class="btn btn-warning ms-2" onclick="testarCheckboxSimples()">
                                <i class="fas fa-check-square me-2"></i>Testar Checkbox
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="tabelaPlataformas">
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
    <div class="modal fade" id="modalPlataforma" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitulo">Adicionar Plataforma</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="formPlataforma">
                        <input type="hidden" id="plataforma_id" name="id">
                        <div class="mb-3">
                            <label for="plataforma_nome" class="form-label">Nome da Plataforma <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="plataforma_nome" name="nome" required>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="plataforma_ativo" name="ativo" checked>
                                <label class="form-check-label" for="plataforma_ativo">
                                    Ativo
                                </label>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-custom" onclick="salvarPlataforma()">Salvar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            console.log('=== PÁGINA CARREGADA ===');
            console.log('jQuery funcionando:', typeof $ !== 'undefined');
            console.log('Bootstrap funcionando:', typeof bootstrap !== 'undefined');
            
            // Testar se o usuário está logado
            $.ajax({
                url: 'ajax_plataforma.php',
                type: 'GET',
                data: { action: 'listar' },
                dataType: 'json',
                success: function(response) {
                    console.log('Teste de login - Resposta:', response);
                    if (response.success) {
                        console.log('Usuário logado e autenticado!');
                        carregarPlataformas();
                    } else {
                        console.log('Erro de autenticação:', response.message);
                        alert('Erro de autenticação: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Erro no teste de login:', xhr.responseText);
                    alert('Erro de conexão: ' + error);
                }
            });
        });

        function carregarPlataformas() {
            console.log('=== CARREGANDO PLATAFORMAS ===');
            $.ajax({
                url: 'ajax_plataforma.php',
                type: 'GET',
                data: { action: 'listar' },
                dataType: 'json',
                success: function(response) {
                    console.log('Resposta do carregamento:', response);
                    if (response.success) {
                        console.log('Dados recebidos:', response.data);
                        const tbody = $('#tabelaPlataformas tbody');
                        tbody.empty();
                        
                        response.data.forEach(function(plataforma) {
                            console.log('Processando plataforma:', plataforma);
                            console.log('ID da plataforma:', plataforma.id, 'Tipo:', typeof plataforma.id);
                            
                            const statusBadge = plataforma.ativo == 1 ? 
                                '<span class="badge bg-success status-badge">Ativo</span>' : 
                                '<span class="badge bg-secondary status-badge">Inativo</span>';
                            
                            const row = `
                                <tr>
                                    <td>${plataforma.id}</td>
                                    <td>${plataforma.nome}</td>
                                    <td>${statusBadge}</td>
                                    <td>${new Date(plataforma.data_criacao).toLocaleDateString('pt-BR')}</td>
                                    <td>
                                        <button class="btn btn-edit btn-sm me-1" id="btn_editar_${plataforma.id}" name="btn_editar" onclick="editarPlataforma(${plataforma.id})">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-delete btn-sm" id="btn_excluir_${plataforma.id}" name="btn_excluir" onclick="excluirPlataforma(${plataforma.id})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            `;
                            tbody.append(row);
                        });
                        console.log('Tabela atualizada com sucesso!');
                    } else {
                        console.log('Erro na resposta:', response.message);
                        alert('Erro ao carregar plataformas: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Erro AJAX:', xhr.responseText);
                    alert('Erro ao carregar plataformas: ' + error);
                }
            });
        }

        function testarJavaScript() {
            console.log('=== TESTE DE JAVASCRIPT ===');
            console.log('jQuery funcionando:', typeof $ !== 'undefined');
            console.log('Bootstrap funcionando:', typeof bootstrap !== 'undefined');
            console.log('Modal existe:', $('#modalPlataforma').length > 0);
            console.log('Tabela existe:', $('#tabelaPlataformas').length > 0);
            console.log('Formulário existe:', $('#formPlataforma').length > 0);
            
            alert('Teste de JavaScript executado! Verifique o console para detalhes.');
        }

        function testarCheckboxSimples() {
            console.log('=== TESTE CHECKBOX SIMPLES ===');
            
            const checkbox = $('#plataforma_ativo');
            console.log('Checkbox encontrado:', checkbox.length > 0);
            
            if (checkbox.length > 0) {
                console.log('is(:checked):', checkbox.is(':checked'));
                console.log('prop(checked):', checkbox.prop('checked'));
                console.log('val():', checkbox.val());
                console.log('checkbox[0].checked:', checkbox[0].checked);
                
                const ativo = checkbox.is(':checked') ? 1 : 0;
                console.log('Valor calculado:', ativo);
                
                alert(`Checkbox encontrado: ${checkbox.length > 0}\nMarcado: ${checkbox.is(':checked')}\nValor: ${ativo}`);
            } else {
                console.log('ERRO: Checkbox não encontrado!');
                alert('ERRO: Checkbox não encontrado!');
            }
        }

        function adicionarPlataforma() {
            $('#modalTitulo').text('Adicionar Plataforma');
            $('#formPlataforma')[0].reset();
            $('#plataforma_id').val('');
            $('#plataforma_ativo').prop('checked', true);
            $('#modalPlataforma').modal('show');
        }

        function editarPlataforma(id) {
            console.log('=== INICIANDO EDIÇÃO ===');
            console.log('ID recebido como parâmetro:', id);
            console.log('Tipo do ID:', typeof id);
            
            // Buscar dados da plataforma
            $.ajax({
                url: 'ajax_plataforma.php',
                type: 'GET',
                data: { action: 'buscar', id: id },
                dataType: 'json',
                success: function(response) {
                    console.log('Resposta recebida:', response);
                    
                    if (response.success) {
                        console.log('=== PREENCHENDO FORMULÁRIO DE EDIÇÃO ===');
                        console.log('Dados recebidos:', response.data);
                        console.log('Valor ativo do banco:', response.data.ativo);
                        console.log('Tipo do valor ativo:', typeof response.data.ativo);
                        
                        // Preencher o modal com os dados
                        $('#modalTitulo').text('Editar Plataforma');
                        $('#plataforma_id').val(response.data.id);
                        $('#plataforma_nome').val(response.data.nome);
                        
                        console.log('=== DEBUG PREENCHIMENTO ===');
                        console.log('ID recebido do banco:', response.data.id);
                        console.log('ID definido no campo:', $('#plataforma_id').val());
                        console.log('Nome recebido do banco:', response.data.nome);
                        console.log('Nome definido no campo:', $('#plataforma_nome').val());
                        
                        // Debug do checkbox antes de alterar
                        const checkbox = $('#plataforma_ativo');
                        console.log('Checkbox antes da alteração:');
                        console.log('- Encontrado:', checkbox.length > 0);
                        console.log('- Valor atual:', checkbox.prop('checked'));
                        
                        // Alterar o checkbox
                        const novoValor = response.data.ativo == 1;
                        checkbox.prop('checked', novoValor);
                        
                        console.log('Checkbox após alteração:');
                        console.log('- Novo valor definido:', novoValor);
                        console.log('- Valor atual do checkbox:', checkbox.prop('checked'));
                        console.log('- is(:checked):', checkbox.is(':checked'));
                        
                        // Teste adicional após um pequeno delay
                        setTimeout(function() {
                            console.log('=== TESTE APÓS DELAY ===');
                            console.log('- Checkbox após delay:', checkbox.prop('checked'));
                            console.log('- is(:checked) após delay:', checkbox.is(':checked'));
                            
                            // Teste de conversão após delay
                            const ativoDelay = checkbox.is(':checked') ? 1 : 0;
                            console.log('- Valor ativo após delay:', ativoDelay);
                        }, 100);
                        
                        // Abrir o modal
                        $('#modalPlataforma').modal('show');
                    } else {
                        alert('Erro: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Erro AJAX:', xhr.responseText);
                    alert('Erro ao buscar plataforma: ' + error);
                }
            });
        }

        function salvarPlataforma() {
            console.log('=== INICIANDO SALVAMENTO ===');
            
            // Verificar se o modal está aberto
            if (!$('#modalPlataforma').hasClass('show')) {
                console.log('ERRO: Modal não está aberto!');
                alert('Erro: Modal não está aberto');
                return;
            }
            
            // Verificar se o checkbox existe
            const checkbox = $('#plataforma_ativo');
            if (checkbox.length === 0) {
                console.log('ERRO: Checkbox não encontrado!');
                alert('Erro: Checkbox não encontrado');
                return;
            }
            
            // Debug detalhado do checkbox
            const isChecked = checkbox.is(':checked');
            const checkboxValue = checkbox.val();
            const checkboxProp = checkbox.prop('checked');
            
            console.log('=== DEBUG CHECKBOX ===');
            console.log('Elemento checkbox encontrado:', checkbox.length > 0);
            console.log('is(:checked):', isChecked);
            console.log('checkbox.val():', checkboxValue);
            console.log('checkbox.prop(checked):', checkboxProp);
            console.log('Tipo do elemento:', checkbox[0] ? checkbox[0].tagName : 'não encontrado');
            
            // Debug adicional do estado do checkbox
            console.log('=== DEBUG ESTADO CHECKBOX ===');
            console.log('checkbox[0].checked (DOM):', checkbox[0] ? checkbox[0].checked : 'não encontrado');
            console.log('checkbox.attr(checked):', checkbox.attr('checked'));
            console.log('checkbox.hasClass():', checkbox.hasClass('form-check-input'));
            console.log('checkbox.is(":visible"):', checkbox.is(':visible'));
            console.log('checkbox.is(":enabled"):', checkbox.is(':enabled'));
            
            // Teste adicional
            console.log('=== TESTE ADICIONAL ===');
            console.log('checkbox[0].checked:', checkbox[0] ? checkbox[0].checked : 'não encontrado');
            console.log('checkbox[0].value:', checkbox[0] ? checkbox[0].value : 'não encontrado');
            console.log('checkbox.attr(checked):', checkbox.attr('checked'));
            console.log('checkbox.is(":checked") === true:', checkbox.is(':checked') === true);
            console.log('checkbox.is(":checked") == true:', checkbox.is(':checked') == true);
            
            // Teste de diferentes conversões
            const conversao1 = isChecked ? 1 : 0;
            const conversao2 = isChecked === true ? 1 : 0;
            const conversao3 = isChecked == true ? 1 : 0;
            const conversao4 = checkbox.prop('checked') ? 1 : 0;
            const conversao5 = checkbox[0] && checkbox[0].checked ? 1 : 0;
            
            // Teste adicional - forçar verificação do estado
            const estadoDOM = checkbox[0] ? checkbox[0].checked : false;
            const conversao6 = estadoDOM ? 1 : 0;
            const conversao7 = (checkbox.prop('checked') === true) ? 1 : 0;
            const conversao8 = (checkbox.is(':checked') === true) ? 1 : 0;
            
            console.log('=== TESTE DE CONVERSÕES ===');
            console.log('isChecked ? 1 : 0 =', conversao1);
            console.log('isChecked === true ? 1 : 0 =', conversao2);
            console.log('isChecked == true ? 1 : 0 =', conversao3);
            console.log('checkbox.prop(checked) ? 1 : 0 =', conversao4);
            console.log('checkbox[0].checked ? 1 : 0 =', conversao5);
            console.log('estadoDOM ? 1 : 0 =', conversao6);
            console.log('(checkbox.prop("checked") === true) ? 1 : 0 =', conversao7);
            console.log('(checkbox.is(":checked") === true) ? 1 : 0 =', conversao8);
            
            // Teste adicional - verificar se o checkbox está realmente marcado
            console.log('=== TESTE ADICIONAL CHECKBOX ===');
            console.log('checkbox.is(":checked"):', checkbox.is(':checked'));
            console.log('checkbox.prop("checked"):', checkbox.prop('checked'));
            console.log('checkbox[0].checked:', checkbox[0] ? checkbox[0].checked : 'não encontrado');
            console.log('checkbox.attr("checked"):', checkbox.attr('checked'));
            console.log('checkbox.val():', checkbox.val());
            
            // Debug do ID
            const idElement = $('#plataforma_id');
            const idValue = idElement.val();
            
            console.log('=== DEBUG ID ===');
            console.log('Elemento ID encontrado:', idElement.length > 0);
            console.log('Valor do ID:', idValue);
            console.log('Tipo do ID:', typeof idValue);
            
            // Usar a conversão mais confiável
            const ativoFinal = estadoDOM ? 1 : 0;
            
            const formData = {
                action: 'salvar',
                id: idValue,
                nome: $('#plataforma_nome').val(),
                ativo: ativoFinal // Usar estado DOM direto
            };

            console.log('=== DADOS A SEREM ENVIADOS ===');
            console.log('formData completo:', formData);
            console.log('ID a ser enviado:', formData.id);
            console.log('ativo calculado:', formData.ativo);
            console.log('Tipo do ativo:', typeof formData.ativo);
            console.log('estadoDOM usado:', estadoDOM);
            console.log('ativoFinal:', ativoFinal);

            $.ajax({
                url: 'ajax_plataforma.php',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    console.log('=== RESPOSTA DO SALVAMENTO ===');
                    console.log('Resposta completa:', response);
                    
                    if (response.success) {
                        console.log('Salvamento bem-sucedido! Fechando modal...');
                        $('#modalPlataforma').modal('hide');
                        
                        console.log('Recarregando tabela...');
                        // Aguardar um pouco antes de recarregar para garantir que o modal fechou
                        setTimeout(function() {
                            carregarPlataformas();
                        }, 500);
                        
                        alert(response.message);
                        console.log('Plataforma salva com sucesso!');
                    } else {
                        console.log('Erro ao salvar:', response.message);
                        alert('Erro: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Erro AJAX - Status:', status);
                    console.log('Erro AJAX - Error:', error);
                    console.log('Erro AJAX - Response:', xhr.responseText);
                    alert('Erro ao salvar plataforma: ' + error);
                }
            });
        }

        function excluirPlataforma(id) {
            if (confirm('Tem certeza que deseja excluir esta plataforma?')) {
                $.ajax({
                    url: 'ajax_plataforma.php',
                    type: 'POST',
                    data: { action: 'excluir', id: id },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            carregarPlataformas();
                            alert(response.message);
                        } else {
                            alert('Erro: ' + response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log('Erro AJAX:', xhr.responseText);
                        alert('Erro ao excluir plataforma: ' + error);
                    }
                });
            }
        }
    </script>
</body>
</html>
