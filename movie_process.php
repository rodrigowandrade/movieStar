<?php

require_once("globals.php");
require_once("db.php");
require_once("models/message.php");
require_once("models/User.php");
require_once("dao/UserDAO.php");
require_once("dao/movieDAO.php");

$message = new Message($BASE_URL);
$userDao = new UserDAO($conn, $BASE_URL);
$movieDAO = new movieDAO($conn, $BASE_URL); 

$userData = $userDao->verifyToken(true); // redireciona se não logado

$id = $_POST["id"] ?? null;
$title = $_POST["title"] ?? "";
$description = $_POST["description"] ?? "";
$image = $_POST["image"] ?? "";
$trailer = $_POST["trailer"] ?? "";
$category = $_POST["category"] ?? "";
$duration = $_POST["duration"] ?? "";
$users_id = $userData->id; 


$duration = !empty($_POST["duration"]) ? (float)$_POST["duration"] : null;


$type = $_POST["type"] ?? "";

if($type == 'create') {
    
if(empty($title) ||  EMPTY($description) || empty($category)) {
    $message->setMessage("Preencha os dados obrigatórios.", "error", "templates/newmovie.php");
    exit();
} 



$stmt = $conn->prepare("INSERT INTO movies 
    (title, description, image, trailer, category, duration, users_id) 
    VALUES 
    (:title, :description, :image, :trailer, :category, :duration, :users_id)");

$stmt->execute([
    ":title" => $title,
    ":description" => $description,
    ":image" => $image,
    ":trailer" => $trailer,
    ":category" => $category,
    ":duration" => $duration,
    ":users_id" => $users_id
]);
$message->setMessage("Filme adicionado com sucesso!", "success", "index.php");
exit();
}

else if ($type == 'update') {
//logica para atualizar os dados do filme
$stmt = $conn->prepare("UPDATE movies SET title = :title, description = :description, duration = :duration, image = :image, trailer = :trailer, category = :category, users_id = :users_id");
$stmt->execute([

    ":title" => $title,
    ":description" => $description,
    ":image" => $image,
    ":trailer" => $trailer,
    ":category" => $category,
    ":duration" => $duration,
    ":users_id" => $users_id,

]);
    $message->setMessage("Filme atualizado com sucesso!", "success", "index.php");
    exit();
}

else if ($type == 'delete') {
//logica para excluir o filme 
$stmt = $conn->prepare("DELETE FROM movies WHERE id = :id");
$stmt->execute([
    ":id" => $id,

]);



$message->setMessage("Filme excluído com sucesso!", "success", "dashboard.php");
exit();
}



