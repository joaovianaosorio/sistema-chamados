# Planejamento do Projeto - Sistema de Chamados (MVP)

## 1. Escopo do MVP
Desenvolvimento de uma aplicação web Full Stack em PHP nativo e MySQL para o suporte técnico interno de uma empresa, garantindo separação estrita de privilégios entre funcionários e administradores.

## 2. Backlog Técnico Priorizado
- **Fase 1 (Estruturação e Base de Dados):** Modelagem relacional (1:N entre `users` e `tickets`), script de inicialização SQL e configuração do PDO.
- **Fase 2 (Autenticação e Sessões):** Implementação de login seguro, hash de palavras-passe, regeneração de ID de sessão e controlo de logout.
- **Fase 3 (Painéis de Acesso):** Criação dos painéis restritos para Funcionário e Administrador com validação de papéis (RBAC).
- **Fase 4 (CRUD de Chamados):** Abertura, listagem, edição e exclusão de chamados restrita a status 'Pendente'.
- **Fase 5 (Blindagem e Auditoria):** Proteção contra SQL Injection, XSS, CSRF e IDOR.