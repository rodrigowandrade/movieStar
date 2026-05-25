<?php

require_once(__DIR__ . "/../models/Review.php");

class reviewDAO implements reviewDAOInterface {  

    private $conn;
    private $url;
    private $message;

    public function __construct(PDO $conn, $url) {
        $this->conn = $conn;
        $this->url = $url;
        $this->message = new Message($url); // message → Message
    }

    public function buildReview($data) { 
        $reviewObject = new stdClass(); 

        $reviewObject->id = $data["id"];
        $reviewObject->rating = $data["rating"];
        $reviewObject->review = $data["review"];
        $reviewObject->users_id = $data["users_id"];    
        $reviewObject->movies_id = $data["movies_id"];    
        
        return $reviewObject;
    }

    public function getRatings($movies_id) { // usado no movieDAO
        $stmt = $this->conn->prepare("SELECT AVG(rating) as avg_rating FROM reviews WHERE movies_id = :movies_id");
        $stmt->execute([":movies_id" => $movies_id]);

        $data = $stmt->fetch();
        return round($data["avg_rating"], 1);
    }

    public function getMoviesReview($movies_id) {
        $reviews = [];
        $stmt = $this->conn->prepare("SELECT * FROM reviews WHERE movies_id = :movies_id ORDER BY id DESC");
        $stmt->execute([":movies_id" => $movies_id]);

        if($stmt->rowCount() > 0) {
            $reviewsArray = $stmt->fetchAll();
            foreach($reviewsArray as $review) {
                $reviews[] = $this->buildReview($review);
            }
        }

        return $reviews;
    }

    public function createReview($rating, $review, $users_id, $movies_id) {
        $stmt = $this->conn->prepare("
            INSERT INTO reviews (rating, review, users_id, movies_id) 
            VALUES (:rating, :review, :users_id, :movies_id)
        ");

        $stmt->execute([
            ":rating" => $rating,
            ":review" => $review,
            ":users_id" => $users_id,
            ":movies_id" => $movies_id
        ]);

        $this->message->setMessage("Crítica adicionada com sucesso!", "success", "index.php");
    }

    public function hasAlreadyReviewed($id, $users_Id) {
        $stmt=$this->conn->prepare("SELECT * FROM reviews WHERE movies_id = :movies_id, users_id = :users_id");
        $stmt->bindParam(":movies_id", $movies_id);
        $stmt->bindParam(":users_id", $users_id);
        $stmt->execute($movies_id, $users_id);

        if($stmt->rowCount()>0) {
            return true;
        } else {
                    return false;
        }

    }
}

