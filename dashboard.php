<?php


require_once(__DIR__ . "/globals.php");
require_once(__DIR__ . "/templates/header.php");
require_once(__DIR__ . "/dao/movieDAO.php");

$userDao = new UserDAO($conn, $BASE_URL);
$movieDAO = new movieDAO($conn, $BASE_URL);

$userData = $userDao->verifyToken(true);

// busca os filmes do usuário logado
$movies = $movieDAO->getMoviesByUserId($userData->id);
?>

<div id="main-container" class="container-fluid">
    <h1>Meus filmes</h1>

    <div class="row row-cols-1 row-cols-md-4 g-4">

        <?php if(!empty($movies)): ?>
            <?php foreach($movies as $movie): ?>
            <div class="col">
                <div class="card h-100">
                    <img src="<?= $BASE_URL ?>image/movie_cover.png" class="card-img-top" alt="<?= $movie->title ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?= $movie->title ?></h5>
                        <p class="card-text"><?= $movie->description ?></p>
                        <span class="badge bg-secondary"><?= $movie->category ?></span>
                    </div>
                    <div class="card-footer">
                        <a href="<?= $BASE_URL ?>templates/editmovie.php?id=<?= $movie->id ?>" class="btn card-btn btn-sm">Editar</a>
                    </div>
                    <form action="<?= $BASE_URL ?>movie_process.php" method="post">
                        <input type="hidden" name="type" value="delete">
                        <input type="hidden" name="id" value="<?= $movie->id ?>">
                        <input type="submit" value= "Excluir" class= "btn btn-danger">
                     </form>
                        <input type="hidden" name="view" value="">
                    <a href="<?= $BASE_URL ?>viewMovie.php" class="btn card-btn btn-sm">Abrir</a>

                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Você ainda não adicionou nenhum filme.</p>
        <?php endif; ?>

    </div>
</div>

<?php require_once(__DIR__ . "/templates/footer.php"); ?>