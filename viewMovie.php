<?php
require_once(__DIR__ . "/globals.php");
require_once(__DIR__ . "/templates/header.php");
require_once(__DIR__ . "/dao/movieDAO.php");


$userDao = new UserDAO($conn, $BASE_URL);
$movieDAO = new movieDAO($conn, $BASE_URL);
$movie = new Movie($conn, $BASE_URL);

$userData = $userDao->verifyToken(true);

// busca os filmes do usuário logado
$movies = $movieDAO->getMoviesByUserId($userData->id);

$movieName = $movie->getMovieName($movie);



?>



<div id="main-container" class="container-fluid">
    <div class="offset-md-4 col-md-4 new-movie-container">
        <h1><?= $movie->title  ?></h1>
        <img src="image/movie_cover.jpg" alt="..." class="img-thumbnail">
                <h1><?= $movie->image  ?></h1>

            <div class="form-group">
              <label for="title">Título:</label>
              <input type="text" class="form-control" id="title" name="title" placeholder="Digite o nome do filme" value="<?= $movie->title ?>">
            </div>
            <div class="form-group">
              <label for="title">Sinopse:</label>
              <textarea class="form-control" id="description" name="description" placeholder="Digite o nome do filme" value="<?= $movie->description ?>">
            </div>












<?php                require_once(__DIR__ . "/templates/footer.php");
