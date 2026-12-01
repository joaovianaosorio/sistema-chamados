# Sistema Seguro de Chamados Técnicos

Aplicação Full Stack desenvolvida em PHP nativo e MySQL para gerenciamento interno de chamados de suporte técnico, com controle de acesso baseado em perfis (RBAC) e mitigação de vulnerabilidades web (OWASP Top 10).

## Como Executar
1. Importe o script `database/init.sql` no seu servidor MySQL (phpMyAdmin).
2. Configure as credenciais de acesso no arquivo `db.php`.
3. Coloque a pasta do projeto no diretório do servidor local (ex: `htdocs` no XAMPP) e acesse `http://localhost/sistema-chamados/login.php`.

## Documentação do Projeto
* [Planejamento e Arquitetura](docs/PLANEJAMENTO.md)
* [Medidas de Segurança Implementadas](docs/SEGURANCA.md)
* [Relatório de Testes de Segurança](docs/TESTES.md)
* [Registro de Prompts](docs/PROMPTS.md)
* [Respostas de Validação](docs/RESPOSTAS.md)