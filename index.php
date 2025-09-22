<?php
 include_once('./User.php');

$gerenciador = new UserManager();

// Primeiro caso de teste: cadastro válido de usuário.

echo "Caso 1 - Cadastro válido: ";
echo $gerenciador->cadastrarUsuario(1, "Maria Oliveira", "maria@email.com", "Senha123") . "<br><br>";

// Segundo caso de teste: cadastro com e-mail inválido.

echo "Caso 2 - Cadastro com e-mail inválido: ";
echo $gerenciador->cadastrarUsuario(2, "Pedro", "pedro@@email", "Senha123") . "<br><br>";

//Terceiro caso de teste: login com senha incorreta após cadastro de usuário.

echo"Caso 3 - Tentativa de login com senha errada: ";
$gerenciador->cadastrarUsuario(3, "João Silva", "joao@email.com", "1SenhaCorreta");
//Cadastro realizado

echo $gerenciador->validarLogin("joao@email.com", "SenhaIncorreta") . "<br><br>";
//Tentativa de logar com a senha incorreta.


// Quarto caso de teste: redefinição de senha para usuário já cadastrado.

echo "Caso 4 - Reset de senha válido: ";
echo $gerenciador->resetDeSenha(1, "NovaSenha1") . "<br><br>";

// Quinto caso de teste: cadastro de usuário com e-mail já existente.

echo "Caso 5 - Cadastro de usuário com e-mail duplicado";
echo $gerenciador->validarEmailExistente(4, "Leonardo Santos", "maria@email.com", "Santos1912") . "<br><br>";

// Sexto caso de teste: login com usuário previamente cadastrado.

echo "Caso 6 - Validar login: ";
echo $gerenciador->validarLogin("maria@email.com", "NovaSenha1") . "<br><br>";
