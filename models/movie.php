<?php

class Movie {
    public $id;
    public $title;
    public $description;
    public $image;
    public $trailer;
    public $category;
    public $duration;
    public $users_id;


public function getMovieName ($movie) {
    return $movie->title;
}



public function imageGenerateName() {
    return bin2hex(random_bytes(60)) . "jpg";
}

    }




interface movieDAOInterface {
public function buildMovie ($data);
public function findAll ();
public function createMovie(movie $movie);
public function getLatestMovies ();
public function getMoviesByCategory ($category);
public function getMoviesByUserId($id);


}