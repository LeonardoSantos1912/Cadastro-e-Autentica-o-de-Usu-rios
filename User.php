<?php
class User
{
    private int $id;
    private string $nome;
    private string $email;
    private string $senhaHash;

    public function __construct(int $id, string $nome, string $email, string $senha)
    {
        $this->id = $id;
        $this->nome = $nome;
        $this->email = $email;
        $this->senhaHash = password_hash($senha, PASSWORD_DEFAULT);
    }

    public function getId(): int
    {
        return $this->id;
    }
    public function getNome(): string
    {
        return $this->nome;
    }
    public function getEmail(): string
    {
        return $this->email;
    }
    public function getSenhaHash(): string
    {
        return $this->senhaHash;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }
    public function setNome(string $nome): void
    {
        $this->nome = $nome;
    }
    public function setEmail(string $email): void
    {
        $this->email = $email;
    }
    public function setSenhaHash(string $senhaHash): void
    {
        $this->senhaHash = $senhaHash;
    }
}

class Validator
{
    private const EMAIL_MAX_LENGTH = 100;
    private const PASSWORD_MIN_LENGTH =8;
    private const PASSWORD_MAX_LENGTH = 30;

   public static function validarEmail(string $email): ?string
   {
    if (empty($email)) 
        {
            return "E-mail vazio fornecido.";
        }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))
        {
            return "E-mail inválido: " . $email;
        }
    if (strlen($email) > self::EMAIL_MAX_LENGTH)
        {
            return "E-mail muito longo:  " . $email;
        }
    return null;
   }
    
   public static function validarSenha(string $senha): ?string
   {
    if (empty($senha))
        {
            return "Senha vazia";
        }
    if (strlen($senha) < self::PASSWORD_MIN_LENGTH)
        {
            return "Senha muito curta. " . $senha;
        }
    if (strlen($senha) > self::PASSWORD_MAX_LENGTH)
        {
            return "Senha muito longa. " . $senha;
        }
    if (!preg_match('/[A-Z]/', $senha))
        {
            return "A senha deve ter pelo menos uma letra maiúscula. " . $senha;
        }
    if (!preg_match('/[0-9]/', $senha))
        {
           return "A senha deve ter pelo menos um número. " . $senha;
        }
    return null;
   }
}

class UserManager
{
    private array $usuarios = [];

    public function cadastrarUsuario(int $id, string $nome, string $email, string $senha): string
    {
        $erroNoEmail = Validator::validarEmail($email);
        if ($erroNoEmail) {
            return $erroNoEmail;
        }

        $erroNaSenha = Validator::validarSenha($senha);
        if($erroNaSenha) {
            return $erroNaSenha;
        }

        $validarEmailExistente = $this->validarEmailExistente($email);
        if($validarEmailExistente) {
            return $validarEmailExistente;
        }

        $usuario = new User($id, $nome, $email, $senha);
        $this->usuarios[$id] = $usuario;
        return "Usuário cadastrado com sucesso: " . $email;
    }

    public function validarEmailExistente(string $email): ?string
    {
        foreach ($this->usuarios as $usuarios) {
            if($usuarios->getEmail() === $email) {
                return " - Erro: E-mail já esta em uso: " . $email;
            }
        }
        return null;
    }

    public function validarLogin(string $email, string $senha): string
    {
        foreach($this->usuarios as $usuarios){
            if($usuarios->getEmail() === $email && password_verify($senha, $usuarios->getSenhaHash())) 
            {
                return "Login OK - E-mail e senha corretos.";
            }
        }
        return "Login ERROR - E-mail e senha incorretos.";
    }

    public function resetDeSenha(int $id, string $novaSenha): string
    {
        $erroNaSenha = Validator::validarSenha($novaSenha);

        if(!isset($this->usuarios[$id])){
            return "ID não encontrado: " . $id;
        }

        if($erroNaSenha){
            return $erroNaSenha;
        }
        $senhaHash = password_hash($novaSenha, PASSWORD_DEFAULT);
        $this->usuarios[$id]->setSenhaHash($senhaHash);
        return "Senha alterada com sucesso.";
    }
}