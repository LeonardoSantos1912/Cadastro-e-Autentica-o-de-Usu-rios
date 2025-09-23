<?php

require_once('User.php');
require_once('Validate.php');

class UserManager
{

    private array $usuarios = [];

    public function validateEmailExist(string $email): ?string
    {
        foreach ($this->usuarios as $usuarios) {
            if ($usuarios->getEmail() === $email) {
                return " - Erro: E-mail já esta em uso: " . $email;
            }
        }
        return null;
    }

    public function validateLogin(string $email, string $senha): string
    {
        foreach ($this->usuarios as $usuarios) {
            if ($usuarios->getEmail() === $email && password_verify($senha, $usuarios->getSenhaHash())) {
                return "Login OK - E-mail e senha corretos.";
            }
        }
        return "Login ERROR - E-mail ou senha incorretos.";
    }

    public static function validateEmail(string $email): ?string
    {
        if (empty($email)) {
            return "E-mail vazio fornecido.";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "E-mail inválido: " . $email;
        }
        if (strlen($email) > self::EMAIL_MAX_LENGTH) {
            return "E-mail muito longo:  " . $email;
        }
        return null;
    }

    public function resetPassword(int $id, string $novaSenha): string
    {
        $erroNaSenha = Validator::validatePassword($novaSenha);

        if (!isset($this->usuarios[$id])) {
            return "ID não encontrado: " . $id;
        }

        if($erroNaSenha) {
            return $erroNaSenha;
        }
        $senhaHash = password_hash($novaSenha, PASSWORD_DEFAULT);
        $this->usuarios[$id]->setSenhaHash($senhaHash);
        return "Senha alterada com sucesso.";
    }

    

    public function createUser(int $id, string $nome, string $email, string $senha): string
    {
        $erroNoEmail = Validator::validateEmail($email);
        if ($erroNoEmail) {
            return $erroNoEmail;
        }

        $erroNaSenha = Validator::validatePassword($senha);
        if ($erroNaSenha) {
            return $erroNaSenha;
        }

        $validarEmailExistente = $this->validateEmailExist($email);
        if ($validarEmailExistente) {
            return $validarEmailExistente;
        }

        $usuario = new User($id, $nome, $email, $senha);
        $this->usuarios[$id] = $usuario;
        return "Usuário cadastrado com sucesso: " . $email;
    }
}