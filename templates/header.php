<?php
ob_start();
require_once(__DIR__ . "/../globals.php");
require_once(__DIR__ . "/../db.php");
require_once(__DIR__ . "/../models/message.php");
require_once(__DIR__ . "/../models/User.php");
require_once(__DIR__ . "/../dao/UserDAO.php");
require_once(__DIR__ . "/../dao/movieDAO.php");


$message = new Message($BASE_URL);
$flashmessage = $message->getMessage();

if(!empty($flashmessage["msg"])) {
    $message ->clearMessage();
    
}

$userDao = new userDAO($conn, $BASE_URL);

$userData = $userDao->verifyToken(false);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MovieStar</title>
    <link rel="short icon" href ="<?= $BASE_URL ?>image/moviestar.ico" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/css/bootstrap.min.css" integrity="sha512-2bBQCjcnw658Lho4nlXJcc6WkV/UxpE/sAokbXPxQNGqmNdQrWqtw26Ns9kFF/yG792pKR1Sx8/Y1Lf1XN4GKA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link rel="stylesheet" href="<?= $BASE_URL ?>css/styles.css">
</head>
<body>
    <header>
        <nav id ="main-navbar" class ="navbar navbar-expand-lg">
        <a href = "<?= $BASE_URL ?>" class="navbar-brand">
        <img src="<?= $BASE_URL ?>image/logo.svg" alt ="MovieStar" id="logo">
        <span id ="moviestar-title">MovieStar</span> 
</a>
<button class="navbar-toggler" type ="button" data-bs-toggle = "collapse" data-bs-target ="#navbar" aria-controls="navbar" aria-expanded="false" aria-label="Toggle navigation">
<i class ="fas fa-bars"></i>
</button>
    <form action=""  method ="GET" id="search-form" class="form-inline my-2 my-lg-0">
    <input type="text" name ="q" id="search" class="form-control mr-sm-2" type="search"
    placeholder ="Buscar filmes" aria-label="Search">
    <button class="btn my-2 my-sm-0" type ="submit">
        <i class ="fas fa-search"></i>
</button>
    </form>
    <div class= "collapse navbar-collapse" id ="navbar">
        <ul class ="navbar-nav">
         <?php if($userData): ?> 
            <li class="nav-item">
                <a href="<?= $BASE_URL ?>templates/newmovie.php" class="nav-link">
                <i class ="far fa-plus-square"></i> Incluir filme</a>
            </li> <li class="nav-item">
                <a href="<?= $BASE_URL ?>dashboard.php" class="nav-link">Meus filmes</a>
            </li> <li class="nav-item">
                <a href="<?= $BASE_URL ?>templates/editprofile.php" class="nav-link bold"><?= $userData->name ?></a>
            </li> 
            
                <li class="nav-item">
                <a href="<?= $BASE_URL ?>logout.php" class="nav-link">Sair</a>
            </li>  
            <?php else: ?>
            <li class="nav-item">
                <a href="<?= $BASE_URL ?>auth.php" class="nav-link">Entrar/Cadastrar</a>
            </li> 

            
            <?php endif; ?>
</ul>
</div>
</nav>

    </header>


    <?php if(!empty($flashmessage ["msg"])): ?>

<div class="msg-container">
<p class="msg <?= $flashmessage["type"] ?>"><?= $flashmessage["msg"] ?></p>
</div>
        <?php endif; ?>

