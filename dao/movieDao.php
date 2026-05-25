<?php
require_once(__DIR__ . "/../models/Movie.php");
require_once(__DIR__ . "/reviewDAO.php");

class movieDAO implements movieDAOInterface {
    private $conn;
    private $url;
    private $message;

    public function __construct(PDO $conn, $url) {
        $this->conn = $conn;
        $this->url = $url;
        $this->message = new Message($url);
    }

    //LÓGICA PARA EXIBIR OS VALORES DENTROS DO CARDS EM MEUS FILMES
    public function buildMovie($data) {
        $movie = new Movie();

        $movie->id = $data["id"];
        $movie->title = $data["title"];
        $movie->description = $data["description"];
        $movie->image = $data["image"];
        $movie->trailer = $data["trailer"];
        $movie->category = $data["category"];
        $movie->duration = $data["duration"];
        $movie->users_id = $data["users_id"];

        return $movie;

       $reviewDao = new reviewDAO($this->conn, $this->url);
        $movie->rating = $reviewDao->getAvgRating($data["id"]);  

       

}
    public function createMovie(Movie $movie) {
        $stmt = $this->conn->prepare("
            INSERT INTO movies (title, description, image, trailer, category, duration, users_id)
            VALUES (:title, :description, :image, :trailer, :category, :duration, :users_id)
        ");

        $stmt->execute([
            ":title" => $movie->title,
            ":description" => $movie->description,
            ":image" => $movie->image,
            ":trailer" => $movie->trailer,
            ":category" => $movie->category,
            ":duration" => $movie->duration,
            ":users_id" => $movie->users_id
        ]);

        $this->message->setMessage("Filme adicionado com sucesso!", "success", "index.php");
    }

    public function findAll() {
        $movies = [];
        $stmt = $this->conn->prepare("SELECT * FROM movies ORDER BY id DESC");
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $moviesArray = $stmt->fetchAll();
            foreach($moviesArray as $movie) { // faltava {} e era foreach errado
                $movies[] = $this->buildMovie($movie);
            }
        }

        return $movies;
    }

    public function getLatestMovies() {
        $movies = [];
        $stmt = $this->conn->prepare("SELECT * FROM movies ORDER BY id DESC"); // $conn → $this->conn
        $stmt->execute();

        if($stmt->rowCount() > 0) { // rowCount() não é row_count()
            $moviesArray = $stmt->fetchAll();
            foreach($moviesArray as $movie) { // faltava {} e era foreach errado
                $movies[] = $this->buildMovie($movie); // buildmovie → buildMovie
            }
        }

        return $movies;
    }

    public function getMoviesByCategory($category) {
        $movies = [];
        $stmt = $this->conn->prepare("SELECT * FROM movies WHERE category = :category ORDER BY id DESC");
        $stmt->bindParam(":category", $category); // faltava o $category
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $moviesArray = $stmt->fetchAll();
            foreach($moviesArray as $movie) {
                $movies[] = $this->buildMovie($movie);
            }
        }

        return $movies;
    }


    public function getMoviesByUserId($users_id) {
    $movies = [];
    $stmt = $this->conn->prepare("SELECT * FROM movies WHERE users_id = :users_id ORDER BY id DESC");
    $stmt->execute([":users_id" => $users_id]);

    if($stmt->rowCount() > 0) {
        $moviesArray = $stmt->fetchAll();
        foreach($moviesArray as $movie) {
            $movies[] = $this->buildMovie($movie);
        }
    }

    return $movies;
}


public function updateMovie(Movie $movie) {
        $stmt = $this->conn->prepare("UPDATE movies SET title = :title, description = :description, duration = :duration, image = :image, trailer = :trailer, category = :category, users_id = :users_id");

        $stmt->execute([
            ":title" => $movie->title,
            ":description" => $movie->description,
            ":image" => $movie->image,
            ":trailer" => $movie->trailer,
            ":category" => $movie->category,
            ":duration" => $movie->duration,
            ":users_id" => $movie->users_id
        ]);

        $this->message->setMessage("Filme editado com sucesso!", "success", "index.php");
    }

 public function findById(int $id) {
    $stmt = $this->conn->prepare("SELECT * FROM movies WHERE id = :id");
    $stmt->execute([":id" => $id]);

    if($stmt->rowCount() > 0) {
        $data = $stmt->fetch();
        return $this->buildMovie($data);
    }

    return false;
}

//logica para excluir o filme
public function deleteMovie($movie) {
$stmt = $this->conn->prepare("DELETE * FROM movies WHERE id = :id");
$stmt->execute([

    ":title" => $movie->title,
    ":description" => $movie->description,
    ":image" => $movie->image,
    ":trailer" => $movie->trailer,
    ":category" => $movie->category,
    ":duration" => $movie->duration,
    ":users_id" => $movie->users_id,

]);
}
}