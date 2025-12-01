# Sistema ProAD - Administrador de TEDs

Sistema PHP para gerenciamento de TEDs (Transferência Eletrônica Disponível) com interface pública e área administrativa.

## 🚀 Características

- **Interface Pública**: Consulta de TEDs recebidos e concedidos
- **Área Administrativa**: Gerenciamento completo dos TEDs
- **Design Responsivo**: Interface moderna e profissional
- **DataTables**: Tabelas interativas com filtros e paginação
- **Autenticação**: Sistema de login seguro
- **Banco de Dados**: MariaDB com estrutura otimizada

## 📋 Pré-requisitos

- XAMPP instalado e configurado
- MariaDB na porta 3308
- PHP 7.4 ou superior
- Navegador web moderno

## 🛠️ Instalação

1. **Clone ou baixe o projeto** para a pasta `C:\xampp\htdocs\administrador_site_proad\`

2. **Configure o banco de dados**:
   - Abra o phpMyAdmin ou cliente MariaDB
   - Execute o script `database.sql` para criar o banco e tabelas
   - O banco será criado com o nome `projeto_novo`

3. **Configure a conexão**:
   - Edite o arquivo `config.php` se necessário
   - As configurações padrão são:
     - Host: localhost
     - Porta: 3308
     - Banco: projeto_novo
     - Usuário: root
     - Senha: (vazia)

4. **Inicie o XAMPP**:
   - Inicie o Apache e MariaDB
   - Acesse: `http://localhost/administrador_site_proad`

## 👤 Credenciais de Acesso

**Usuário Administrador:**
- Email: `dircc@ifms.edu.br`
- Senha: `123`

## 📁 Estrutura do Projeto

```
administrador_site_proad/
├── config.php                 # Configurações do banco e sistema
├── database.sql              # Script de criação do banco
├── index.php                 # Página pública principal
├── login.php                 # Página de login
├── principal.php             # Dashboard administrativo
├── logout.php                # Logout do sistema
├── consulta_ted_recebidos.php    # Consulta pública TEDs recebidos
├── consulta_ted_concedidos.php   # Consulta pública TEDs concedidos
├── gerenciar_ted_recebidos.php   # Gerenciamento TEDs recebidos
├── gerenciar_ted_concedidos.php  # Gerenciamento TEDs concedidos
└── README.md                 # Este arquivo
```

## 🎯 Funcionalidades

### Página Pública
- Menu com opções "TED RECEBIDOS" e "TED CONCEDIDOS"
- Botão "Administrador" para acesso ao login
- Tabelas interativas com DataTables
- Design responsivo e profissional

### Área Administrativa
- Dashboard com estatísticas
- Cadastro de TEDs recebidos e concedidos
- Gerenciamento de registros
- Sistema de autenticação
- Interface intuitiva e moderna

## 🔧 Tecnologias Utilizadas

- **Backend**: PHP 7.4+
- **Banco de Dados**: MariaDB
- **Frontend**: Bootstrap 5, jQuery, DataTables
- **Ícones**: Font Awesome
- **Servidor**: Apache (XAMPP)

## 📊 Estrutura do Banco de Dados

### Tabela `usuarios`
- `id`: Chave primária
- `email`: Email do usuário (único)
- `senha`: Senha em texto simples
- `nome`: Nome do usuário
- `ativo`: Status ativo/inativo
- `data_criacao`: Data de criação
- `data_atualizacao`: Data de atualização

### Tabela `ted_recebidos`
- `id`: Chave primária
- `numero_ted`: Número do TED
- `data_recebimento`: Data de recebimento
- `valor`: Valor do TED
- `remetente`: Quem enviou
- `descricao`: Descrição opcional
- `status`: Status (pendente/processado/rejeitado)

### Tabela `ted_concedidos`
- `id`: Chave primária
- `numero_ted`: Número do TED
- `data_concessao`: Data de concessão
- `valor`: Valor do TED
- `destinatario`: Quem recebeu
- `descricao`: Descrição opcional
- `status`: Status (pendente/processado/rejeitado)

## 🚀 Como Usar

1. **Acesse a página pública**: `http://localhost/administrador_site_proad`
2. **Para administrar**: Clique em "Administrador" e faça login
3. **Cadastre TEDs**: Use os formulários na área administrativa
4. **Consulte dados**: Use as páginas de consulta pública

## 🔒 Segurança

- Validação de entrada nos formulários
- Proteção contra SQL Injection (PDO)
- Controle de sessão
- Sanitização de dados de saída
- Senhas em texto simples (conforme solicitado)

## 📝 Próximas Funcionalidades

- Sistema de usuários completo
- Relatórios avançados
- Exportação de dados
- Edição e exclusão de TEDs
- Dashboard com gráficos
- Notificações em tempo real

## 🐛 Suporte

Para suporte ou dúvidas, entre em contato através do email: dircc@ifms.edu.br

---

**Desenvolvido para o IFMS - Instituto Federal de Mato Grosso do Sul**
