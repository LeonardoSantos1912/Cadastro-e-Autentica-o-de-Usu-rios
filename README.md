Nome: Ryan dos Santos Rodrigiues RA: 2018710 Curso: Análise e Desenvolvimento de Sistemas Disciplina: Desing Patterns & Clean Code Professor: Valdir Amancio Pereira Junior.

Nome: Leonardo dos Santos da Silva RA: 2034122 Curso: Análise e Desenvolvimento de Sistemas Disciplina: Desing Patterns & Clean Code Professor: Valdir Amancio Pereira Junior.

PRD - Cadastro e Autenticação de Usuários:

Sistema desenvolvido para realizar operações de cadastro e autenticação de usuários, incluindo: criação de contas de usuários, validação de e-mail e senha, autenticação via Login e redefinição de senha. Linguagem utilizada para o desenvolvimento PHP.

Como rodar:

Para rodar o projeto é necessário ter um servidor local Apache, e para esse servidor, foi utilizado o XAMPP para o LocalHost. Caso não tenha o XAMPP instalado, siga os passos abaixo para executa-lo:

1 - Instale o app pelo Link: https://www.apachefriends.org/pt_br/index.html 2 - Após intalar, execute o app e conceda as permissões necessárias. 3 - Abra o app e clique em Star na opção de servidor Apache. 4 - Abra o navegador e digite "localhost" na busca. 5 - Selecione o repositório que salvou o projeto. 6 - Execute o arquivo "index.php".

Funcionalidades:

Classe User - responsável por representar os dados de um usuário.

Classe Validator - responsável por validar e-mail e senha.

Classe UserManager - gerencia a lógica principal do sistema: cadastro, login e redefinição de senha.

Função cadastrarUsuario utiliza a Classe Validator para validar e-mail e senha, verifica se o e-mail já esta em uso e cria um novo usuário e o armazena no array.

Função validarEmailExistente percorre os usuário já cadastrados para verificar se o e-mail já esta em uso.

Função validarLogin Verifica o e-mail, compara a senha com o hash e retorna sucesso ou erro.

Função resetDeSenha verifica se o ID existe, valida a nova senha e atualiza os dados do usuário com um novo hash.

Exemplos de uso e casos de teste:

Caso de uso 1: cadastro válido de usuário. Resultado: Usuário cadastrado com sucesso.

Caso de uso 2: cadastro com e-mail inválido. Resultado: E-mail inválido.

Caso de uso 3: cadastro login com senha incorreta após cadastro de usuário. Resultado:Login ERROR - Email e senha incorretos.

Caso de uso 4: redefinição de senha para usuário já cadastrado. Resultado: Senha alterada com sucesso.

Caso de uso 5: cadastro de usuário com e-mail já existente. Resultado: Cadastro de usuário com e-mail duplicado.

Caso de uso 6: login com usuário previamente cadastrado. Resultado: Login ok - E-mail e senha corretos.