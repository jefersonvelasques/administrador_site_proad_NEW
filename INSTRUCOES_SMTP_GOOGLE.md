# 📧 Instruções para Configuração SMTP - Google Workspace

## 🔐 Configuração da Senha de Aplicativo

### Passo 1: Ativar Verificação em Duas Etapas
1. Acesse sua conta Google: https://myaccount.google.com/
2. Vá em **Segurança** → **Verificação em duas etapas**
3. Ative a verificação em duas etapas se ainda não estiver ativada

### Passo 2: Gerar Senha de Aplicativo
1. Na mesma página de **Segurança**
2. Procure por **Senhas de aplicativo**
3. Clique em **Gerar senha de aplicativo**
4. Selecione **Aplicativo** → **Outro (nome personalizado)**
5. Digite: **SISPROAD**
6. Clique em **Gerar**
7. **COPIE A SENHA GERADA** (16 caracteres sem espaços)

### Passo 3: Configurar no Sistema
1. Acesse o sistema como **Administrador**
2. Vá em **SMTP** no menu lateral
3. Preencha os campos:
   - **Servidor SMTP**: `smtp.gmail.com`
   - **Porta**: `587`
   - **Email de Usuário**: `jeferson.rodrigues@ifms.edu.br`
   - **Senha de Aplicativo**: Cole a senha de 16 caracteres gerada
   - **Criptografia**: `TLS`
   - **Email do Remetente**: `jeferson.rodrigues@ifms.edu.br`
   - **Nome do Remetente**: `SISPROAD - IFMS`

### Passo 4: Testar Configuração
1. Clique em **Testar Conexão**
2. Se aparecer sucesso, clique em **Salvar Configurações**

## ⚠️ Importante

- **NUNCA** use a senha normal da conta Google
- **SEMPRE** use a senha de aplicativo de 16 caracteres
- A senha de aplicativo é específica para este sistema
- Mantenha a senha de aplicativo segura

## 🔧 Configurações Técnicas

### Google Workspace SMTP:
- **Host**: smtp.gmail.com
- **Porta**: 587 (TLS) ou 465 (SSL)
- **Criptografia**: TLS (Recomendado)
- **Autenticação**: Sim
- **Usuário**: Email completo da conta
- **Senha**: Senha de aplicativo (16 caracteres)

### Exemplo de Configuração:
```
Servidor SMTP: smtp.gmail.com
Porta: 587
Usuário: jeferson.rodrigues@ifms.edu.br
Senha: abcd efgh ijkl mnop (16 caracteres)
Criptografia: TLS
Remetente: SISPROAD - IFMS <jeferson.rodrigues@ifms.edu.br>
```

## 🚨 Solução de Problemas

### Erro: "Username and Password not accepted"
- Verifique se a verificação em duas etapas está ativada
- Use a senha de aplicativo, não a senha normal
- Confirme que o email está correto

### Erro: "Connection refused"
- Verifique se a porta 587 está correta
- Confirme se o host smtp.gmail.com está correto
- Teste com porta 465 (SSL) se 587 não funcionar

### Erro: "Authentication failed"
- Gere uma nova senha de aplicativo
- Verifique se copiou a senha corretamente (sem espaços)
- Confirme se o email de usuário está completo

## 📞 Suporte

Se houver problemas, verifique:
1. ✅ Verificação em duas etapas ativada
2. ✅ Senha de aplicativo gerada corretamente
3. ✅ Configurações SMTP corretas
4. ✅ Conexão com internet funcionando

---
**Desenvolvido para SISPROAD - IFMS**
