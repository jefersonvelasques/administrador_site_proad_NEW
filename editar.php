<?php
require_once 'config.php';
verificarPermissao('editar', 'ted_recebidos');

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: listar_recebidos.php');
    exit;
}

// Buscar dados do TED
try {
    $pdo = conectarDB();
    $stmt = $pdo->prepare("SELECT * FROM teds WHERE id = ?");
    $stmt->execute([$id]);
    $ted = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$ted) {
        header('Location: listar_recebidos.php');
        exit;
    }
} catch (Exception $e) {
    header('Location: listar_recebidos.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar TED - Sistema TEDs</title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    
    <style>
        .edicao-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .edicao-header {
            background: linear-gradient(135deg, #ffc107, #ff8c00);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .form-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .form-section h4 {
            color: #ffc107;
            border-bottom: 2px solid #ffc107;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        .form-control {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 14px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            padding: 10px 12px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: #ffc107;
            box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25);
        }
        
        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
        }
        
        .date-field {
            text-align: center;
            font-weight: 500;
        }
        
        .currency-field {
            text-align: right;
            font-weight: 500;
            color: #2c3e50;
        }
        
        .suap-field {
            text-align: center;
            font-family: 'Courier New', monospace;
            font-weight: 500;
        }
        
        .btn-salvar {
            background: linear-gradient(135deg, #ffc107, #ff8c00);
            border: none;
            padding: 12px 30px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 25px;
            box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
            transition: all 0.3s ease;
        }
        
        .btn-salvar:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 193, 7, 0.4);
        }
        
        .btn-voltar {
            background: linear-gradient(135deg, #6c757d, #495057);
            border: none;
            padding: 10px 25px;
            font-size: 14px;
            font-weight: 500;
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        
        .btn-voltar:hover {
            transform: translateY(-1px);
        }
        
        .upload-area {
            border: 2px dashed #ced4da;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .upload-area:hover {
            border-color: #ffc107;
            background-color: #f8f9fa;
        }
        
        .file-preview {
            margin-top: 10px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        
        .required {
            color: #dc3545;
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
    <div class="edicao-container">
        <!-- Cabeçalho -->
        <div class="edicao-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-edit"></i> Editar TED - <?php echo htmlspecialchars($ted['numero_termo'], ENT_QUOTES, 'UTF-8'); ?></h1>
                    <p class="mb-0">Atualize os dados do Termo de Execução Descentralizada</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="javascript:parent.carregarPaginaIframe('listar_recebidos_iframe.php')" class="btn btn-voltar text-white">
                        <i class="fas fa-arrow-left"></i> Voltar
                    </a>
                </div>
            </div>
        </div>

        <form id="formEdicao" enctype="multipart/form-data">
            <input type="hidden" id="id" name="id" value="<?php echo $ted['id']; ?>">
            
            <!-- Seção 1: Dados Básicos -->
            <div class="form-section">
                <h4><i class="fas fa-info-circle"></i> Dados Básicos</h4>
                <div class="row">
                    <div class="col-md-3">
                        <label for="numero_termo" class="form-label">Número TED <span class="required">*</span></label>
                        <input type="text" class="form-control" id="numero_termo" name="numero_termo" 
                               value="<?php echo htmlspecialchars($ted['numero_termo'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label for="numero_siafi" class="form-label">Número SIAFI</label>
                        <input type="text" class="form-control" id="numero_siafi" name="numero_siafi" 
                               value="<?php echo htmlspecialchars($ted['numero_siafi'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="concedente" class="form-label">Unidade Gestora/Concedente <span class="required">*</span></label>
                        <div class="input-group">
                            <select class="form-control" name="concedente" id="concedente" required>
                                <option value="">Selecione...</option>
                            </select>
                            <button class="btn btn-outline-secondary" type="button" onclick="abrirCadastroRapido('unidade_gestora', '#concedente')" title="Adicionar nova unidade gestora">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label for="titulo_objeto_despesa" class="form-label">Título Objeto da Despesa <span class="required">*</span></label>
                        <input type="text" class="form-control" id="titulo_objeto_despesa" name="titulo_objeto_despesa" 
                               value="<?php echo htmlspecialchars($ted['titulo_objeto_despesa'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="situacao_documento" class="form-label">Situação Documento <span class="required">*</span></label>
                        <div class="input-group">
                            <select class="form-control" name="situacao_documento" id="situacao_documento" required>
                                <option value="">Selecione...</option>
                            <option value="Termo em Cadastramento - Concedente" <?php echo $ted['situacao_documento'] == 'Termo em Cadastramento - Concedente' ? 'selected' : ''; ?>>Termo em Cadastramento - Concedente</option>
                            <option value="Termo aguardando aprovação do Gestor Orçamentário do Proponente' ? 'selected' : ''; ?>>Termo aguardando aprovação do Gestor Orçamentário do Proponente</option>" <?php echo $ted['situacao_documento'] == 'Termo aguardando aprovação do Gestor Orçamentário do Proponente' ? 'selected' : ''; ?>>Termo aguardando aprovação do Gestor Orçamentário do Proponente</option>
                            <option value="Finalizado" <?php echo $ted['situacao_documento'] == 'Em análise pelo Departamento Jurídico do Proponente' ? 'selected' : ''; ?>>Em análise pelo Departamento Jurídico do Proponente</option>
                            <option value="Termo aguardando aprovação do Representante Legal do Proponente" <?php echo $ted['situacao_documento'] == 'Termo aguardando aprovação do Representante Legal do Proponente' ? 'selected' : ''; ?>>Termo aguardando aprovação do Representante Legal do Proponente</option>
                            <option value="Em distribuição pelo Gabinete da Secretaria/Autarquia" <?php echo $ted['situacao_documento'] == 'Em distribuição pelo Gabinete da Secretaria/Autarquia' ? 'selected' : ''; ?>>Em distribuição pelo Gabinete da Secretaria/Autarquia</option>
                            <option value="Termo em análise pela Coordenação" <?php echo $ted['situacao_documento'] == 'Termo em análise pela Coordenação' ? 'selected' : ''; ?>>Termo em análise pela Coordenação</option>
                            <option value="Aguardando aprovação pela Diretoria" <?php echo $ted['situacao_documento'] == 'Aguardando aprovação pela Diretoria' ? 'selected' : ''; ?>>Aguardando aprovação pela Diretoria</option>
                            <option value="Em análise pelo Departamento Jurídico do Concedente" <?php echo $ted['situacao_documento'] == 'Em análise pelo Departamento Jurídico do Concedente' ? 'selected' : ''; ?>>Em análise pelo Departamento Jurídico do Concedente</option>
                            <option value="Termo aguardando autorização do Representante Legal do Concedente" <?php echo $ted['situacao_documento'] == 'Termo aguardando autorização do Representante Legal do Concedente' ? 'selected' : ''; ?>>Termo aguardando autorização do Representante Legal do Concedente</option>
                            <option value="Termo em análise orçamentária no FNDE" <?php echo $ted['situacao_documento'] == 'Termo em análise orçamentária no FNDE' ? 'selected' : ''; ?>>Termo em análise orçamentária no FNDE</option>
                            <option value="Aguardando aprovação do Secretário" <?php echo $ted['situacao_documento'] == 'Aguardando aprovação do Secretário' ? 'selected' : ''; ?>>Aguardando aprovação do Secretário</option>
                            <option value="Cancelado" <?php echo $ted['situacao_documento'] == 'Termo em análise pela UG intermediária' ? 'selected' : ''; ?>>Termo em análise pela UG intermediária</option>
                            <option value="Termo em análise pela UG intermediária" <?php echo $ted['situacao_documento'] == 'Termo aguardando validação da diretoria no FNDE' ? 'selected' : ''; ?>>Termo aguardando validação da diretoria no FNDE</option>
                            <option value="Termo em Análise pelo Gestor Orçamentário do Concedente" <?php echo $ted['situacao_documento'] == 'Termo em Análise pelo Gestor Orçamentário do Concedente' ? 'selected' : ''; ?>>Termo em Análise pelo Gestor Orçamentário do Concedente</option>
                            <option value="Termo aprovado, aguardando Execução da Descentralização" <?php echo $ted['situacao_documento'] == 'Termo aprovado, aguardando Execução da Descentralização' ? 'selected' : ''; ?>>Termo aprovado, aguardando Execução da Descentralização</option>
                            <option value="Termo em Execução" <?php echo $ted['situacao_documento'] == 'Termo em Execução' ? 'selected' : ''; ?>>Termo em Execução</option>
                            <option value="Relatório de cumprimento do objeto aguardando aprovação do Gestor Orçamentário do Proponente" <?php echo $ted['situacao_documento'] == 'Relatório de cumprimento do objeto aguardando aprovação do Gestor Orçamentário do Proponente' ? 'selected' : ''; ?>>Relatório de cumprimento do objeto aguardando aprovação do Gestor Orçamentário do Proponente</option>
                            <option value="Relatório de cumprimento do objeto aguardando aprovação do Representante Legal do Proponente" <?php echo $ted['situacao_documento'] == 'Relatório de cumprimento do objeto aguardando aprovação do Representante Legal do Proponente' ? 'selected' : ''; ?>>Relatório de cumprimento do objeto aguardando aprovação do Representante Legal do Proponente</option>
                            <option value="Relatório de cumprimento do objeto em análise pela Coordenação" <?php echo $ted['situacao_documento'] == 'Relatório de cumprimento do objeto em análise pela Coordenação' ? 'selected' : ''; ?>>Relatório de cumprimento do objeto em análise pela Coordenação</option>
                            <option value="Termo Finalizado" <?php echo $ted['situacao_documento'] == 'Termo Finalizado' ? 'selected' : ''; ?>>Termo Finalizado</option>
                            <option value="Relatório de cumprimento do objeto aguardando aprovação da Diretoria" <?php echo $ted['situacao_documento'] == 'Relatório de cumprimento do objeto aguardando aprovação da Diretoria' ? 'selected' : ''; ?>>Relatório de cumprimento do objeto aguardando aprovação da Diretoria</option>
                            <option value="Relatório de cumprimento do objeto aguardando aprovação da Diretoria" <?php echo $ted['situacao_documento'] == 'Relatório de cumprimento do objeto aguardando aprovação da Diretoria' ? 'selected' : ''; ?>>Relatório de cumprimento do objeto aguardando aprovação da Diretoria</option>
                            <option value="Relatório de cumprimento do objeto aguardando aprovação do Secretário" <?php echo $ted['situacao_documento'] == 'Relatório de cumprimento do objeto aguardando aprovação do Secretário' ? 'selected' : ''; ?>>Relatório de cumprimento do objeto aguardando aprovação do Secretário</option>
                            <option value="Relatório de cumprimento do objeto aguardando aprovação do Representante Legal do Concedente" <?php echo $ted['situacao_documento'] == 'Relatório de cumprimento do objeto aguardando aprovação do Representante Legal do Concedente' ? 'selected' : ''; ?>>Relatório de cumprimento do objeto aguardando aprovação do Representante Legal do Concedente</option>
                            <option value="Relatório de cumprimento do objeto aguardando aprovação da DIGAP FNDE" <?php echo $ted['situacao_documento'] == 'Relatório de cumprimento do objeto aguardando aprovação da DIGAP FNDE' ? 'selected' : ''; ?>>Relatório de cumprimento do objeto aguardando aprovação da DIGAP FNDE</option>
                            <option value="Em Diligência" <?php echo $ted['situacao_documento'] == 'Em Diligência' ? 'selected' : ''; ?>>Em Diligência</option>
                            <option value="Termo aguardando Disponibilidade Orçamentária" <?php echo $ted['situacao_documento'] == 'Termo aguardando Disponibilidade Orçamentária' ? 'selected' : ''; ?>>Termo aguardando Disponibilidade Orçamentária</option>
                            <option value="Arquivado" <?php echo $ted['situacao_documento'] == 'Arquivado' ? 'selected' : ''; ?>>Arquivado</option>
                            <option value="Termo em diligência do Relatório de cumprimento" <?php echo $ted['situacao_documento'] == 'Termo em diligência do Relatório de cumprimento' ? 'selected' : ''; ?>>Termo em diligência do Relatório de cumprimento</option>
                            <option value="Aguardando Prestação de Contas (RCO)" <?php echo $ted['situacao_documento'] == 'Aguardando Prestação de Contas (RCO)' ? 'selected' : ''; ?>>Aguardando Prestação de Contas (RCO)</option>
                            <option value="Aguardando ajuste da Vigência" <?php echo $ted['situacao_documento'] == 'Aguardando ajuste da Vigência' ? 'selected' : ''; ?>>Aguardando ajuste da Vigência</option>
                            <option value="Comprovado no SIAFI" <?php echo $ted['situacao_documento'] == 'Comprovado no SIAFI' ? 'selected' : ''; ?>>Comprovado no SIAFI</option>
                            <option value="Termo em cadastramento - PROPONENTE" <?php echo $ted['situacao_documento'] == 'Termo em cadastramento - PROPONENTE' ? 'selected' : ''; ?>>Termo em cadastramento - PROPONENTE</option>
                            <option value="Termo em alteração - CONCEDENTE" <?php echo $ted['situacao_documento'] == 'Termo em alteração - CONCEDENTE' ? 'selected' : ''; ?>>Termo em alteração - CONCEDENTE</option>
                            <option value="Termo em alteração - PROPONENTE" <?php echo $ted['situacao_documento'] == 'Termo em alteração - PROPONENTE' ? 'selected' : ''; ?>>Termo em alteração - PROPONENTE</option>                            
                            </select>
                            <button class="btn btn-outline-secondary" type="button" onclick="abrirCadastroRapido('situacao', '#situacao_documento')" title="Adicionar nova situação">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Seção 2: Dados Operacionais -->
            <div class="form-section">
                <h4><i class="fas fa-cogs"></i> Dados Operacionais</h4>
                <div class="row">
                    <div class="col-md-6">
                        <label for="coordenacao" class="form-label">Coordenação</label>
                        <div class="input-group">
                            <select class="form-control" name="coordenacao" id="coordenacao">
                                <option value="">Selecione...</option>
                            </select>
                            <button class="btn btn-outline-secondary" type="button" onclick="abrirCadastroRapido('coordenacao', '#coordenacao')" title="Adicionar nova coordenação">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="tipo_aplicacao" class="form-label">Tipo de Aplicação</label>
                        <div class="input-group">
                            <select class="form-control" name="tipo_aplicacao" id="tipo_aplicacao">
                                <option value="">Selecione...</option>
                            </select>
                            <button class="btn btn-outline-secondary" type="button" onclick="abrirCadastroRapido('tipo_aplicacao', '#tipo_aplicacao')" title="Adicionar novo tipo de aplicação">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label for="executante_ifms" class="form-label">Executante/Proponente <span class="required">*</span></label>
                        <div class="input-group">
                            <select class="form-control" name="executante_ifms" id="executante_ifms" required>
                                <option value="">Selecione...</option>
                            </select>
                            <button class="btn btn-outline-secondary" type="button" onclick="abrirCadastroRapido('executante', '#executante_ifms')" title="Adicionar novo executante">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="plataforma" class="form-label">Plataforma</label>
                        <div class="input-group">
                            <select class="form-control" name="plataforma" id="plataforma">
                                <option value="">Selecione...</option>
                            </select>
                            <button class="btn btn-outline-secondary" type="button" onclick="abrirCadastroRapido('plataforma', '#plataforma')" title="Adicionar nova plataforma">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Seção 3: Vigência e Valores -->
            <div class="form-section">
                <h4><i class="fas fa-calendar-alt"></i> Vigência e Valores</h4>
                <div class="row">
                    <div class="col-md-3">
                        <label for="vigencia_inicial" class="form-label">Vigência Inicial <span class="required">*</span></label>
                        <input type="text" class="form-control date-field" id="vigencia_inicial" name="vigencia_inicial" 
                               value="<?php echo $ted['vigencia_inicial'] ? DateTime::createFromFormat('Y-m-d', $ted['vigencia_inicial'])->format('d/m/Y') : ''; ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label for="vigencia_final" class="form-label">Vigência Final <span class="required">*</span></label>
                        <input type="text" class="form-control date-field" id="vigencia_final" name="vigencia_final" 
                               value="<?php echo $ted['vigencia_final'] ? DateTime::createFromFormat('Y-m-d', $ted['vigencia_final'])->format('d/m/Y') : ''; ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label for="valor_firmado" class="form-label">Valor Firmado <span class="required">*</span></label>
                        <input type="text" class="form-control currency-field" id="valor_firmado" name="valor_firmado" 
                               value="<?php echo number_format($ted['valor_firmado'], 2, ',', '.'); ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label for="valor_executado" class="form-label">Valor Executado</label>
                        <input type="text" class="form-control currency-field" id="valor_executado" name="valor_executado" 
                               value="<?php echo number_format($ted['valor_executado'], 2, ',', '.'); ?>">
                    </div>
                </div>
            </div>

            <!-- Seção 4: Processo SUAP -->
            <div class="form-section">
                <h4><i class="fas fa-file-alt"></i> Processo SUAP</h4>
                <div class="row">
                    <div class="col-md-6">
                        <label for="processo_suap" class="form-label">Processo SUAP</label>
                        <input type="text" class="form-control suap-field" id="processo_suap" name="processo_suap" 
                               value="<?php echo htmlspecialchars($ted['processo_suap'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="link_processo_suap" class="form-label">Link Processo SUAP</label>
                        <input type="url" class="form-control" id="link_processo_suap" name="link_processo_suap" 
                               value="<?php echo htmlspecialchars($ted['link_processo_suap'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                </div>
            </div>

            <!-- Seção 5: Fiscais -->
            <div class="form-section">
                <h4><i class="fas fa-users"></i> Fiscais</h4>
                <div class="row">
                    <div class="col-md-4">
                        <label for="fiscal_ted" class="form-label">Fiscal TED</label>
                        <input type="text" class="form-control" id="fiscal_ted" name="fiscal_ted" 
                               value="<?php echo htmlspecialchars($ted['fiscal_ted'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="fiscal_ted_suplente" class="form-label">Fiscal TED Suplente</label>
                        <input type="text" class="form-control" id="fiscal_ted_suplente" name="fiscal_ted_suplente" 
                               value="<?php echo htmlspecialchars($ted['fiscal_ted_suplente'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="portaria_fiscal" class="form-label">Portaria Fiscal</label>
                        <input type="text" class="form-control" id="portaria_fiscal" name="portaria_fiscal" 
                               value="<?php echo htmlspecialchars($ted['portaria_fiscal'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                </div>
            </div>

            <!-- Seção 6: RCO -->
            <div class="form-section">
                <h4><i class="fas fa-clipboard-check"></i> RCO (Relatório de Cumprimento de Objeto)</h4>
                <div class="row">
                    <div class="col-md-3">
                        <label for="data_rco" class="form-label">Data RCO</label>
                        <input type="text" class="form-control date-field" id="data_rco" name="data_rco" 
                               value="<?php 
                               if ($ted['data_rco'] && $ted['data_rco'] != '0000-00-00') {
                                   $data = DateTime::createFromFormat('Y-m-d', $ted['data_rco']);
                                   echo $data ? $data->format('d/m/Y') : '';
                               } else {
                                   echo '';
                               }
                               ?>">
                    </div>
                    <div class="col-md-9">
                        <label for="link_drive_rco" class="form-label">Link Drive Anexos RCO</label>
                        <input type="text" class="form-control" id="link_drive_rco" name="link_drive_rco" 
                               value="<?php echo htmlspecialchars($ted['link_drive_rco'] ?: '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Digite o link do Drive (opcional)">
                    </div>
                </div>
            </div>

            <!-- Seção 7: Anexos -->
            <div class="form-section">
                <h4><i class="fas fa-paperclip"></i> Anexos</h4>
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Plano de Trabalho Aprovado</label>
                        <?php if ($ted['plano_trabalho_aprovado']): ?>
                            <div class="file-preview">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-file-pdf text-danger me-2"></i>
                                    <span><?php echo htmlspecialchars($ted['plano_trabalho_aprovado'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    <a href="anexos_teds_recebidos/<?php echo htmlspecialchars($ted['plano_trabalho_aprovado'], ENT_QUOTES, 'UTF-8'); ?>" 
                                       target="_blank" class="btn btn-sm btn-outline-primary ms-auto">
                                        <i class="fas fa-download"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>
                        <div class="upload-area" onclick="document.getElementById('plano_trabalho_aprovado').click()">
                            <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                            <p class="mb-0">Clique para <?php echo $ted['plano_trabalho_aprovado'] ? 'substituir' : 'selecionar'; ?> arquivo PDF</p>
                            <small class="text-muted">Apenas arquivos PDF são aceitos</small>
                        </div>
                        <input type="file" id="plano_trabalho_aprovado" name="plano_trabalho_aprovado" accept=".pdf" style="display: none;">
                        <div id="preview_plano" class="file-preview" style="display: none;"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">TED Aprovado</label>
                        <?php if ($ted['termo_aprovado']): ?>
                            <div class="file-preview">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-file-pdf text-danger me-2"></i>
                                    <span><?php echo htmlspecialchars($ted['termo_aprovado'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    <a href="anexos_teds_recebidos/<?php echo htmlspecialchars($ted['termo_aprovado'], ENT_QUOTES, 'UTF-8'); ?>" 
                                       target="_blank" class="btn btn-sm btn-outline-primary ms-auto">
                                        <i class="fas fa-download"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>
                        <div class="upload-area" onclick="document.getElementById('termo_aprovado').click()">
                            <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                            <p class="mb-0">Clique para <?php echo $ted['termo_aprovado'] ? 'substituir' : 'selecionar'; ?> arquivo PDF</p>
                            <small class="text-muted">Apenas arquivos PDF são aceitos</small>
                        </div>
                        <input type="file" id="termo_aprovado" name="termo_aprovado" accept=".pdf" style="display: none;">
                        <div id="preview_termo" class="file-preview" style="display: none;"></div>
                    </div>
                </div>
            </div>

            <!-- Botões -->
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-salvar text-white me-3">
                    <i class="fas fa-save"></i> Salvar Alterações
                </button>
                <a href="javascript:parent.carregarPaginaIframe('listar_recebidos_iframe.php')" class="btn btn-voltar text-white">
                    <i class="fas fa-times"></i> Cancelar
                </a>
            </div>
        </form>
    </div>

    <!-- Scripts -->
    <!-- Sistema de Notificações Elegantes -->
    <style>
        .notification-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease-out;
        }
        
        .notification-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 450px;
            width: 90%;
            overflow: hidden;
            animation: slideInUp 0.4s ease-out;
            transform: scale(1);
        }
        
        .notification-header {
            padding: 25px 30px 20px;
            text-align: center;
            position: relative;
        }
        
        .notification-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: white;
            animation: bounceIn 0.6s ease-out;
        }
        
        .notification-icon.success {
            background: linear-gradient(135deg, #28a745, #20c997);
        }
        
        .notification-icon.error {
            background: linear-gradient(135deg, #dc3545, #e74c3c);
        }
        
        .notification-title {
            font-size: 24px;
            font-weight: 700;
            margin: 0 0 10px;
            color: #2c3e50;
        }
        
        .notification-message {
            font-size: 16px;
            color: #6c757d;
            line-height: 1.5;
            margin: 0;
        }
        
        .notification-actions {
            padding: 20px 30px 30px;
            text-align: center;
        }
        
        .notification-btn {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
        }
        
        .notification-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
        }
        
        .notification-btn:active {
            transform: translateY(0);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(50px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.3);
            }
            50% {
                opacity: 1;
                transform: scale(1.1);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        .notification-close {
            position: absolute;
            top: 15px;
            right: 20px;
            background: none;
            border: none;
            font-size: 24px;
            color: #adb5bd;
            cursor: pointer;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        
        .notification-close:hover {
            background: #f8f9fa;
            color: #6c757d;
        }
    </style>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Aplicar máscaras
            aplicarMascaras();
            
            // Configurar upload de arquivos
            configurarUpload();
            
            // Configurar formulário
            configurarFormulario();
            
            // Carregar opções dos selects
            carregarOpcoes();
            
            // Configurar valores atuais dos selects
            configurarValoresAtuais();
        });
        
        function aplicarMascaras() {
            // Máscaras de data
            $('#vigencia_inicial, #vigencia_final, #data_rco').mask('00/00/0000');
            
            // Máscaras monetárias
            $('#valor_firmado, #valor_executado').mask('#.##0,00', { reverse: true });
            
            // Máscara de processo SUAP
            $('#processo_suap').mask('00000.000000.0000-00');
        }
        
        function configurarUpload() {
            // Upload do plano de trabalho
            $('#plano_trabalho_aprovado').on('change', function() {
                const file = this.files[0];
                if (file) {
                    if (file.type === 'application/pdf') {
                        $('#preview_plano').html(`
                            <div class="d-flex align-items-center">
                                <i class="fas fa-file-pdf text-danger me-2"></i>
                                <span>${file.name}</span>
                                <button type="button" class="btn btn-sm btn-outline-danger ms-auto" onclick="limparArquivo('plano_trabalho_aprovado', 'preview_plano')">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        `).show();
                    } else {
                        alert('Apenas arquivos PDF são permitidos!');
                        this.value = '';
                    }
                }
            });
            
            // Upload do termo aprovado
            $('#termo_aprovado').on('change', function() {
                const file = this.files[0];
                if (file) {
                    if (file.type === 'application/pdf') {
                        $('#preview_termo').html(`
                            <div class="d-flex align-items-center">
                                <i class="fas fa-file-pdf text-danger me-2"></i>
                                <span>${file.name}</span>
                                <button type="button" class="btn btn-sm btn-outline-danger ms-auto" onclick="limparArquivo('termo_aprovado', 'preview_termo')">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        `).show();
                    } else {
                        alert('Apenas arquivos PDF são permitidos!');
                        this.value = '';
                    }
                }
            });
        }
        
        function configurarFormulario() {
            $('#formEdicao').on('submit', function(e) {
                e.preventDefault();
                
                // Mostrar loading
                const btnSubmit = $(this).find('button[type="submit"]');
                const originalText = btnSubmit.html();
                btnSubmit.html('<i class="fas fa-spinner fa-spin"></i> Salvando...').prop('disabled', true);
                
                // Enviar dados
                const formData = new FormData(this);
                
                $.ajax({
                    url: 'atualizar.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.includes('sucesso')) {
                            // Mostrar notificação toast elegante
                            showSuccessNotification('TED Atualizado!', 'O TED foi atualizado com sucesso na base de dados.', () => {
                                parent.carregarPaginaIframe('listar_recebidos_iframe.php?success=' + encodeURIComponent('TED atualizado com sucesso!'));
                            });
                        } else {
                            // Mostrar notificação de erro elegante
                            showErrorNotification('Erro ao Atualizar!', 'Erro: ' + response, () => {
                                parent.carregarPaginaIframe('listar_recebidos_iframe.php?error=' + encodeURIComponent('Erro: ' + response));
                            });
                        }
                    },
                    error: function() {
                        // Redirecionar com mensagem de erro na URL
                        parent.carregarPaginaIframe('listar_recebidos_iframe.php?error=' + encodeURIComponent('Erro ao atualizar TED. Tente novamente.'));
                    },
                    complete: function() {
                        btnSubmit.html(originalText).prop('disabled', false);
                    }
                });
            });
        }
        
        function limparArquivo(inputId, previewId) {
            $('#' + inputId).val('');
            $('#' + previewId).hide();
        }
        
        // Sistema de Notificações Elegantes
        function showSuccessNotification(title, message, callback) {
            showNotification('success', '✓', title, message, 'Continuar', callback);
        }
        
        function showErrorNotification(title, message, callback) {
            showNotification('error', '✕', title, message, 'Tentar Novamente', callback);
        }
        
        function showNotification(type, icon, title, message, buttonText, callback) {
            // Remover notificações existentes
            $('.notification-overlay').remove();
            
            const overlay = $('<div class="notification-overlay"></div>');
            const card = $(`
                <div class="notification-card">
                    <div class="notification-header">
                        <button class="notification-close">&times;</button>
                        <div class="notification-icon ${type}">${icon}</div>
                        <h3 class="notification-title">${title}</h3>
                        <p class="notification-message">${message}</p>
                    </div>
                    <div class="notification-actions">
                        <button class="notification-btn">${buttonText}</button>
                    </div>
                </div>
            `);
            
            overlay.append(card);
            $('body').append(overlay);
            
            // Eventos
            card.find('.notification-btn').click(() => {
                closeNotification(overlay);
                if (callback) callback();
            });
            
            card.find('.notification-close').click(() => {
                closeNotification(overlay);
            });
            
            overlay.click((e) => {
                if (e.target === overlay[0]) {
                    closeNotification(overlay);
                }
            });
            
            // Auto-close após 5 segundos
            setTimeout(() => {
                if (overlay.length) {
                    closeNotification(overlay);
                    if (callback) callback();
                }
            }, 5000);
        }
        
        function closeNotification(overlay) {
            overlay.find('.notification-card').css({
                'animation': 'slideInUp 0.3s ease-in reverse'
            });
            overlay.css({
                'animation': 'fadeIn 0.3s ease-in reverse'
            });
            
            setTimeout(() => {
                overlay.remove();
            }, 300);
        }
        
        // Função para carregar opções dos selects
        function carregarOpcoes() {
            // Carregar Unidade Gestora
            carregarSelect('unidade_gestora', '#concedente');
            
            // Carregar Situação
            carregarSelect('situacao', '#situacao_documento');
            
            // Carregar Coordenação
            carregarSelect('coordenacao', '#coordenacao');
            
            // Carregar Tipo de Aplicação
            carregarSelect('tipo_aplicacao', '#tipo_aplicacao');
            
            // Carregar Executante
            carregarSelect('executante', '#executante_ifms');
            
            // Carregar Plataforma
            carregarSelect('plataforma', '#plataforma');
        }
        
        function carregarSelect(tipo, selector) {
            $.ajax({
                url: 'ajax_buscar_opcoes.php',
                type: 'GET',
                data: { tipo: tipo },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        const select = $(selector);
                        select.empty().append('<option value="">Selecione...</option>');
                        
                        response.data.forEach(function(item) {
                            select.append(`<option value="${item.nome}">${item.nome}</option>`);
                        });
                        
                        // Manter valor selecionado se existir
                        const valorAtual = select.data('valor-atual');
                        if (valorAtual) {
                            select.val(valorAtual);
                        }
                    }
                },
                error: function() {
                    console.log('Erro ao carregar opções para ' + tipo);
                }
            });
        }
        
        // Função para abrir cadastro rápido
        function abrirCadastroRapido(tipo, selector) {
            const modal = $(`
                <div class="modal fade" id="modalCadastroRapido" tabindex="-1" aria-labelledby="modalCadastroRapidoLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modalCadastroRapidoLabel">
                                    <i class="fas fa-plus me-2"></i>Adicionar ${tipo.replace('_', ' ').toUpperCase()}
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form id="formCadastroRapido">
                                    <div class="mb-3">
                                        <label for="nomeRapido" class="form-label">Nome <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="nomeRapido" name="nome" required>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="fas fa-times me-2"></i>Cancelar
                                </button>
                                <button type="button" class="btn btn-primary" onclick="salvarCadastroRapido('${tipo}', '${selector}')">
                                    <i class="fas fa-save me-2"></i>Salvar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `);
            
            $('body').append(modal);
            $('#modalCadastroRapido').modal('show');
            
            // Remover modal quando fechado
            $('#modalCadastroRapido').on('hidden.bs.modal', function() {
                $(this).remove();
            });
        }
        
        function salvarCadastroRapido(tipo, selector) {
            const nome = $('#nomeRapido').val().trim();
            
            if (!nome) {
                alert('Por favor, informe o nome.');
                return;
            }
            
            $.ajax({
                url: `ajax_${tipo}.php`,
                type: 'POST',
                data: { 
                    acao: 'salvar',
                    nome: nome,
                    ativo: 1
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#modalCadastroRapido').modal('hide');
                        
                        // Recarregar o select
                        carregarSelect(tipo, selector);
                        
                        // Selecionar o item recém-criado
                        setTimeout(() => {
                            $(selector).val(nome);
                        }, 500);
                        
                        mostrarAlerta('Sucesso!', 'Item adicionado com sucesso!', 'success');
                    } else {
                        alert('Erro: ' + response.message);
                    }
                },
                error: function() {
                    alert('Erro ao salvar. Tente novamente.');
                }
            });
        }
        
        function mostrarAlerta(titulo, mensagem, tipo) {
            const alerta = $(`
                <div class="alert alert-${tipo} alert-dismissible fade show" role="alert">
                    <strong>${titulo}</strong> ${mensagem}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `);
            
            $('body').prepend(alerta);
            
            setTimeout(() => {
                alerta.alert('close');
            }, 5000);
        }
        
        function configurarValoresAtuais() {
            // Configurar valores atuais dos selects após carregamento
            setTimeout(() => {
                $('#concedente').val('<?php echo htmlspecialchars($ted['concedente'], ENT_QUOTES, 'UTF-8'); ?>');
                $('#situacao_documento').val('<?php echo htmlspecialchars($ted['situacao_documento'], ENT_QUOTES, 'UTF-8'); ?>');
                $('#coordenacao').val('<?php echo htmlspecialchars($ted['coordenacao'], ENT_QUOTES, 'UTF-8'); ?>');
                $('#tipo_aplicacao').val('<?php echo htmlspecialchars($ted['tipo_aplicacao'], ENT_QUOTES, 'UTF-8'); ?>');
                $('#executante_ifms').val('<?php echo htmlspecialchars($ted['executante_ifms'], ENT_QUOTES, 'UTF-8'); ?>');
                $('#plataforma').val('<?php echo htmlspecialchars($ted['plataforma'], ENT_QUOTES, 'UTF-8'); ?>');
            }, 1000);
        }
    </script>
</body>
</html>
