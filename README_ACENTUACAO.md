# Guia de Correção de Acentuação

## Problema Identificado

O sistema apresentava problemas de **encoding duplo UTF-8** na tabela `com_oficial`, campo `assunto`, onde caracteres acentuados apareciam corrompidos:

- `áº` ao invés de `º`
- `Ná` ao invés de `Nº`
- `utilizaãção` ao invés de `utilização`
- `veãculos` ao invés de `veículos`
- `vedaãêes` ao invés de `vedações`
- `Pá"‚s` ao invés de `Pós`

## Causa do Problema

O problema era causado por **encoding duplo**:
1. Dados eram salvos em UTF-8
2. Depois convertidos novamente com `mb_convert_encoding`
3. Resultando em corrupção de caracteres especiais

## Solução Implementada

### 1. Refatoração de Arquivos (Já Concluída)

Os seguintes arquivos foram refatorados para usar `config.php` centralizado:

- ✅ `ajax_mostrar_ted_concedido.php`
- ✅ `atualizar_comunicacao.php`
- ✅ `salvar_comunicacao.php`
- ✅ `ajax_mostrar_ted.php`
- ✅ `ajax_excluir_comunicacao.php`
- ✅ `ajax_mostrar_comunicacao.php`

**Benefício:** Agora a conexão UTF-8 é configurada corretamente no `config.php` (linha 21):
```php
$dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
```

### 2. Script de Correção Master

Foi criado o script `corrigir_acentuacao_master.php` que pode ser executado sempre que necessário:

```bash
php corrigir_acentuacao_master.php
```

Este script corrige automaticamente:
- Encoding duplo UTF-8
- Caracteres especiais (º, ª, Nº)
- Padrões conhecidos de corrupção

### 3. Remoção de Conversões Problemáticas

**REMOVIDO** dos arquivos de salvamento:
```php
// ❌ NÃO USAR - causava encoding duplo
$assunto = mb_convert_encoding($assunto, 'UTF-8', 'auto');
```

**CORRETO** - deixar o PHP/PDO gerenciar:
```php
// ✅ USAR - PDO com charset=utf8mb4 gerencia automaticamente
$stmt = $pdo->prepare("INSERT INTO com_oficial (assunto) VALUES (?)");
$stmt->execute([$assunto]);
```

## Como Prevenir Futuros Problemas

### ✅ Boas Práticas

1. **Sempre use `config.php`** para conexões de banco
2. **Não use `mb_convert_encoding`** em dados que já estão em UTF-8
3. **Verifique charset** do banco de dados:
   ```sql
   SHOW CREATE TABLE com_oficial;
   ```
   Deve ser: `charset=utf8mb4 COLLATE=utf8mb4_general_ci`

4. **Headers corretos** em arquivos PHP que exibem dados:
   ```php
   header('Content-Type: text/html; charset=UTF-8');
   // ou para JSON:
   header('Content-Type: application/json; charset=utf-8');
   ```

### ❌ Evitar

1. Conversões manuais de encoding (`mb_convert_encoding`, `utf8_encode`, `utf8_decode`)
2. Conexões sem charset definido
3. Arquivos PHP salvos com encoding diferente de UTF-8

## Manutenção

### Quando Executar o Script de Correção

Execute `corrigir_acentuacao_master.php` quando:
- Importar dados de fontes externas
- Detectar caracteres corrompidos em novos registros
- Após migração de dados
- Como manutenção preventiva mensal

### Verificação Rápida

Para verificar se há problemas:
```php
<?php
require_once 'config.php';
$pdo = conectarDB();
$stmt = $pdo->query("
    SELECT COUNT(*) as total 
    FROM com_oficial 
    WHERE assunto LIKE '%ã%' 
       OR assunto LIKE '%á"%'
       OR assunto LIKE '%Ã%'
");
$result = $stmt->fetch();
echo "Registros com possíveis problemas: " . $result['total'] . "\n";
?>
```

## Histórico de Correções

- **2025-01**: Problema identificado - encoding duplo UTF-8
- **2025-01**: Refatoração de 6 arquivos para usar `config.php`
- **2025-01**: Criação do script master de correção
- **2025-01**: Correção de 147+ registros com problemas de acentuação

## Suporte

Para problemas relacionados:
1. Execute `corrigir_acentuacao_master.php`
2. Se persistir, verifique charset do banco e da tabela
3. Verifique encoding dos arquivos PHP (devem ser UTF-8)

