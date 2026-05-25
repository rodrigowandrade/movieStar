<?php
    require_once("globals.php");
    require_once("db.php"); 
    require_once("models/User.php");
    require_once("dao/UserDAO.php");
    require_once("models/message.php");
    
    $message = new Message($BASE_URL);
    $userDao = new UserDAO($conn, $BASE_URL);

    
$userData = $userDao->verifyToken();

$type = $_POST["type"] ?? "";

if($type == "update") {
    $name = $_POST['name'] ?? "";
    $lastname = $_POST['lastname'] ?? "";
    $bio = $_POST['bio'] ?? "";
}


    if(isset($_FILES['image']) && !empty($_FILES['image']['tmp_name'])) {
        $image = $_FILES['image'];
        $imageTypes = ["image/jpeg", "image/jpg", "image/png",];
        $jpgArray = ["image/jpeg", "image/jpg"];
    }


    $stmt = $conn->prepare("UPDATE users SET name = :name, lastname = :lastname, bio = :bio WHERE id = :id");
    $stmt ->execute([
    ":name" => $name,
    ":lastname" => $lastname,
    ":bio" => $bio,
    ":id" => $userData->id
    ]);

header("Location: <?= $BASE_URL ?>");

$message->setMessage("Dados alterados com sucesso", "success", "editprofile.php");
exit();

?>