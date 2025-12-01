# Sistema de Atualização SIMEC

## Descrição
Sistema desenvolvido para atualização automática de dados da tabela TEDs baseado em arquivos Excel (.xls) do SIMEC.

## Funcionalidades

### 1. Upload de Arquivo
- Interface drag-and-drop para seleção de arquivos
- Validação de extensão (.xls apenas)
- Armazenamento automático com timestamp no nome do arquivo
- Localização: `arquivo_simec_atualizar/`

### 2. Processamento
- Leitura automática de arquivos Excel (.xls)
- Mapeamento inteligente de colunas (suporta variações de nomes)
- Comparação de dados com a tabela `teds` do banco de dados
- Atualização apenas de registros existentes

### 3. Campos Atualizados
- **Situação do Documento**: Campo `situacao_documento`
- **Vigência Inicial**: Campo `vigencia_inicial`
- **Vigência Final**: Campo `vigencia_final`

### 4. Log e Monitoramento
- Log detalhado de cada operação
- Contagem de registros processados e atualizados
- Histórico de atualizações na tabela `log_atualizacao_simec`
- Card informativo na página principal

## Estrutura de Arquivos

```
├── atualizar_simec.php              # Interface de upload
├── processar_simec.php              # Processamento do arquivo
├── ajax_ultima_atualizacao_simec.php # API para status
├── simplexls/
│   └── SimpleXLS.php                # Biblioteca para ler Excel
├── arquivo_simec_atualizar/         # Diretório de arquivos
└── README_SIMEC.md                  # Esta documentação
```

## Uso

### 1. Acesso
- Menu: **Manutenção > Atualizar SIMEC**
- Ou através do card na página principal

### 2. Processo
1. Selecionar arquivo .xls do SIMEC
2. Clicar em "Processar Arquivo"
3. Aguardar processamento
4. Visualizar log de resultados

### 3. Estrutura do Arquivo Excel
O sistema procura automaticamente pelas seguintes colunas (suporta variações):

| Campo | Variações Aceitas |
|-------|------------------|
| Termo | termo, numero_termo, termo_de_execucao |
| Situação | situação documento, situacao_documento, status documento |
| Vigência Inicial | vigência inicial, vigencia_inicial, data inicial |
| Vigência Final | vigência fim, vigencia_fim, data fim, vigência final |

## Banco de Dados

### Tabela Principal: `teds`
```sql
CREATE TABLE teds (
    id INT PRIMARY KEY,
    numero_termo VARCHAR(255),
    situacao_documento VARCHAR(255),
    vigencia_inicial DATE,
    vigencia_final DATE,
    -- outros campos...
);
```

### Tabela de Log: `log_atualizacao_simec`
```sql
CREATE TABLE log_atualizacao_simec (
    id INT AUTO_INCREMENT PRIMARY KEY,
    data_atualizacao DATETIME NOT NULL,
    total_processados INT NOT NULL,
    total_atualizados INT NOT NULL,
    arquivo VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## Segurança
- Validação de extensão de arquivo
- Verificação de integridade dos dados
- Logs detalhados para auditoria
- Processamento apenas de registros existentes

## Limitações
- Apenas arquivos .xls (Excel 97-2003)
- Atualização apenas de registros existentes
- Dependência da estrutura da tabela `teds`

## Troubleshooting

### Erro: "Colunas obrigatórias não encontradas"
- Verificar se o arquivo contém as colunas necessárias
- O sistema procura variações de nomes automaticamente

### Erro: "Arquivo vazio ou sem dados válidos"
- Verificar se o arquivo Excel contém dados
- Verificar se a primeira linha contém cabeçalhos

### Erro: "Could not read file"
- Verificar permissões do diretório `arquivo_simec_atualizar/`
- Verificar se o arquivo não está corrompido

## Suporte
Para suporte técnico, entre em contato com a equipe de desenvolvimento.
