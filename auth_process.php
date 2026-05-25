<?php
    require_once("globals.php");
    require_once("db.php"); 
    require_once("models/User.php");
    require_once("dao/UserDAO.php");
    require_once("models/message.php");

    $message = new Message($BASE_URL);
    $userDao = new UserDAO($conn, $BASE_URL);

    //resgata o tipo do formulario
    $type = filter_input(INPUT_POST, "type"); //filter_input serve para resgatar os inputs livres de atividade maliciosa

//verifica o tipo do formulario
if($type ==="register") {

$name = filter_input(INPUT_POST, "name");
$lastname = filter_input(INPUT_POST, "lastname");
$email = filter_input(INPUT_POST, "email");
$password = filter_input(INPUT_POST, "password");
$confirmpassword = filter_input(INPUT_POST, "confirmpassword");

if($name && $lastname && $email && $password) {
//verificação se as senhas batem

if($password === $confirmpassword) {

if($userDao->findByEmail($email) === false) {
    $user = new User();

    $user->name     = $name;
    $user->lastname = $lastname;
    $user->email    = $email;
    $user->password = $user->generatePassword($password);
    $user->token    = $user->generateToken();

    $userDao->create($user, true); // <- salva no banco e já loga



} else {
    $message->setMessage("Usuario ja cadastrado.", "error", "back");
}


} else {

    $message->setMessage("As senhas não são iguais.", "error", "back");

}


} else {
//enviar mensagem de erro
$message->setMessage("Por favor, preencha todos os campos.", "error", "back");


}


//verificação de dados minimos
} else if($type === "login") {

    $email    = filter_input(INPUT_POST, "email");
    $password = filter_input(INPUT_POST, "password");

    if($email && $password) {

        $user = $userDao->findByEmail($email);

        if($user) {

            if(password_verify($password, $user->password)) {

                $userDao->setTokenToSession($user->token);

            } else {
                $message->setMessage("Senha incorreta.", "error", "back");
            }

        } else {
            $message->setMessage("Usuário não encontrado.", "error", "back");
        }

    } else {
        $message->setMessage("Por favor, preencha todos os campos.", "error", "back");
    }

}