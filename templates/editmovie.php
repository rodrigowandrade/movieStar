<?php
require_once(__DIR__ . "/../globals.php");
require_once(__DIR__ . "/header.php");
require_once(__DIR__ . "/../models/User.php");
require_once(__DIR__ . "/../dao/UserDAO.php");
require_once(__DIR__ . "/../dao/movieDAO.php"); 

$movieDAO = new movieDAO($conn, $BASE_URL);
$userDao = new UserDAO($conn, $BASE_URL);

$userData = $userDao->verifyToken(true);

// busca o filme pelo id da URL
$id = $_GET["id"] ?? null;

if(!$id) {
    $message->setMessage("Filme não encontrado.", "error", "index.php");
    exit();
}

$movie = $movieDAO->findById($id); 

if(!$movie) {
    $message->setMessage("Filme não encontrado.", "error", "index.php");
    exit();
}
?>

  <div id="main-container" class="container-fluid">
    <div class="offset-md-4 col-md-4 new-movie-container">
        <h1>Editar Filme</h1>

        <form action="<?= $BASE_URL ?>movie_process.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="type" value="edit">

            <div class="form-group">
                <label for="title">Título</label>
                <input type="text" name="title" id="title" class="form-control" value="<?= $movie->title ?>">
            </div>
            <div class="form-group">
                <label for="description">Descrição</label>
                <input type="text" name="description" id="description" class="form-control" value="<?= $movie->description ?>">
            </div>
            <div class="form-group">
                <label for="duration">Duração</label>
                <input type="number" name="duration" id="duration" class="form-control" value="<?= $movie->duration ?>">
            </div>
            <div class="form-group">
                <label for="image">Imagem</label>
                <input type="file" name="image" id="image" class="form-control" value="<?= $movie->image ?>">
            </div>
            <div class="form-group">
                <label for="trailer">Trailer</label>
                <input type="url" name="trailer" id="trailer" class="form-control" value="<?= $movie->trailer ?>">
            </div>
            <div class="form-group">
                <label for="category">Categoria</label>
                <select name="category" id="category" class="form-control" value="<?= $movie->category ?>">
                    <option value="">Selecione...</option>
                    <option value="Terror">Terror</option>
                    <option value="Suspense">Suspense</option>
                    <option value="Comédia">Comédia</option>
                    <option value="Ação">Ação</option>
                    <option value="Drama">Drama</option>
                    <option value="Ficção">Ficção</option>
                    <option value="Romance">Romance</option>
                    <option value="Infantil">Infantil</option>
                </select>
            </div>
            <input type="hidden" name="users_id" value="<?= $userData->id ?>"> 
               <input type="submit" value="Editar filme" class="btn card-btn mt-3"> 
        </form>
    </div>
</div>

<?php
  require_once("footer.php");
?>