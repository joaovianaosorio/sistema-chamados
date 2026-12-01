# Medidas de Segurança Implementadas (OWASP Top 10)

- **RS01 (Proteção de Senhas):** Utilização das funções nativas `password_hash()` com `PASSWORD_DEFAULT` e `password_verify()`.
- **RS02 & RS03 (Autenticação e Autorização):** Verificação rigorosa de variáveis de sessão (`$_SESSION['user_id']` e `$_SESSION['perfil']`) em todas as páginas protegidas no lado do servidor.
- **RS04 (SQL Injection):** Uso exclusivo de *Prepared Statements* com parâmetros vinculados via PDO em todas as interações com a base de dados.
- **RS05 (XSS):** Aplicação sistemática de `htmlspecialchars()` em todas as saídas de dados exibidas no HTML.
- **RS06 (IDOR):** Validação de propriedade e status dos registos nas consultas de edição e exclusão (`WHERE id = ? AND user_id = ?`).
- **RS07 (CSRF):** Geração de tokens criptográficos únicos por sessão (`random_bytes`) validados através de `hash_equals()` em operações de escrita (POST).
- **RS08 (Segurança da Sessão):** Utilização de `session_regenerate_id(true)` no login e destruição segura da sessão no logout.
- **RS09 & RS10 (Validação e Privilégios):** Validação de inputs no servidor e atribuição fixa do perfil 'funcionario' em registos públicos, impedindo escalonamento de privilégios.