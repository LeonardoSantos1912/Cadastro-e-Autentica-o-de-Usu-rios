<?php

require_once('User.php');

class Validator
{   
    private const EMAIL_MAX_LENGTH = 100;
    private const PASSWORD_MIN_LENGTH = 8;
    private const PASSWORD_MAX_LENGTH = 30;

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
    
   public static function validatePassword(string $senha): ?string
   {
    if (empty($senha)) {
        return "Senha vazia";
    }
    if (strlen($senha) < self::PASSWORD_MIN_LENGTH) {
        return "Senha muito curta. " . $senha;
    }
    if (strlen($senha) > self::PASSWORD_MAX_LENGTH) {
        return "Senha muito longa. " . $senha;
    }
    if (!preg_match('/[A-Z]/', $senha)) {
        return "A senha deve ter pelo menos uma letra maiúscula. " . $senha;
    }
    if (!preg_match('/[0-9]/', $senha)) {
        return "A senha deve ter pelo menos um número. " . $senha;
    }
    return null;
   }
}