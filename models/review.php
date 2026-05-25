<?php

class review {

public INT $id;

public string $rating;

public string $review;

public INT $moviesId;

public INT $users_id;

}



interface reviewDAOInterface {
    public function createReview($rating, $review, $users_id, $movies_id);
    public function getMoviesReview($id);
    public function getRatings($id);
    public function buildReview($data);
    public function hasAlreadyReviewed($id, $userId);

}