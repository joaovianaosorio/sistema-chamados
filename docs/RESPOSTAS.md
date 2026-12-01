# Validação Individual da Aprendizagem

**1. Qual é a diferença entre autenticação e autorização?**
Autenticação é o processo de verificar a identidade de um usuário (garantir que ele é quem diz ser, por meio de login e senha). Autorização é o processo que define o que esse usuário autenticado tem permissão para acessar ou executar no sistema (como restringir páginas administrativas apenas ao perfil de administrador).

**2. Por que as senhas não devem ser armazenadas em texto puro?**
Porque, caso ocorra um vazamento ou acesso indevido ao banco de dados, todas as senhas ficariam expostas imediatamente, comprometendo as contas dos usuários no sistema e em outros serviços onde reutilizem a mesma credencial.

**3. Qual é a diferença entre hashing e criptografia?**
O *hashing* (usado com `password_hash()`) é uma função matemática unidirecional e irreversível: transforma a senha em uma sequência fixa de caracteres sem possibilidade de reversão ao texto original. A criptografia é bidirecional, permitindo reverter o dado cifrado ao formato original caso se possua a chave de descriptografia.

**4. Como o sistema identifica o usuário autenticado?**
Por meio das variáveis armazenadas na sessão do PHP no lado do servidor (`$_SESSION['user_id']` e `$_SESSION['perfil']`), vinculadas ao identificador único de sessão enviado pelo navegador do usuário via cookie.

**5. Em qual arquivo é realizada a verificação das permissões?**
No início de cada arquivo PHP restrito (como `funcionario_painel.php`, `admin_painel.php`, `novo_chamado.php` e `editar.php`), antes de processar qualquer lógica ou renderizar o HTML.

**6. Por que ocultar um botão não impede uma operação indevida?**
Porque o controle visual ocorre apenas no navegador (front-end). Um usuário mal-intencionado pode inspecionar o código-fonte, alterar a URL manualmente ou enviar requisições HTTP diretamente para o servidor usando ferramentas como cURL, Postman ou o próprio DevTools do navegador.

**7. O que acontece se um funcionário alterar o ID de um chamado na URL?**
Ao acessar `editar.php?id=X`, o back-end executa uma consulta SQL filtrando obrigatoriamente pelo ID do chamado, pelo `user_id` da sessão atual e pelo status `'Pendente'`. Se o chamado pertencer a outro usuário ou já estiver em atendimento, a consulta não retorna resultados e o servidor bloqueia a operação (mitigando a falha de IDOR).

**8. Como prepared statements ajudam a prevenir SQL Injection?**
Os *prepared statements* (via PDO) separam a estrutura do comando SQL dos dados fornecidos pelo usuário. Os parâmetros são tratados estritamente como valores literais pelo banco de dados, impedindo que caracteres especiais ou comandos SQL injetados nos formulários alterem a lógica da consulta.

**9. Qual é a finalidade de um token CSRF?**
Garantir que uma requisição que altera dados no servidor (como abrir, editar ou excluir um chamado) foi originada legitimamente a partir de um formulário gerado pela própria aplicação durante a sessão ativa do usuário, bloqueando requisições forjadas por sites externos.

**10. Como sua aplicação impede que um funcionário se torne administrador?**
No fluxo de cadastro público, o perfil não é aceito livremente do formulário: o servidor define o valor `'funcionario'` de forma fixa no back-end (e como valor padrão na estrutura da tabela `users`), impedindo escalonamento de privilégios via manipulação de requisição.

**11. Por que a validação de formulários no front-end não é suficiente?**
Porque valida