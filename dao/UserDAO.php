<?php
require_once(__DIR__ . "/../models/User.php");

class UserDAO implements UserDAOInterface {

    private $conn;
    private $url;
    private $message;

    public function __construct(PDO $conn, string $url) {
        $this->conn = $conn;
        $this->url = $url;
        $this->message = new Message($url);
    }

    public function buildUser($data) {
        $user = new User();

        $user->id = $data["id"];
        $user->name = $data["name"];
        $user->lastname = $data["lastname"];
        $user->email = $data["email"];
        $user->password = $data["password"];
        $user->image = $data["image"];
        $user->bio = $data["bio"];
        $user->token = $data["token"];

        return $user;
    }

    public function create(User $user, $authUser = false) {
        $stmt = $this->conn->prepare("
            INSERT INTO users (name, lastname, email, password, token)
            VALUES (:name, :lastname, :email, :password, :token)
        ");

        $stmt->execute([
            ":name" => $user->name,
            ":lastname" => $user->lastname,
            ":email" => $user->email,
            ":password" => $user->password,
            ":token" => $user->token
        ]);

        if($authUser) {
            $this->setTokenToSession($user->token);
        }
    }

    public function update(User $user, $redirect = true) {
        $stmt = $this->conn->prepare("UPDATE users SET
            name = :name,
            lastname = :lastname,
            email = :email,
            image = :image,
            bio = :bio,
            token = :token
            WHERE id = :id
        "); // tinha vírgula antes do WHERE

        $stmt->execute([
            ":name" => $user->name,       
            ":lastname" => $user->lastname,
            ":email" => $user->email,
            ":image" => $user->image,     
            ":bio" => $user->bio,
            ":token" => $user->token,
            ":id" => $user->id            
        ]);

        if($redirect) {
            $this->message->setMessage("Dados atualizados com sucesso!", "success", "templates/editprofile.php");
        }
    }

    public function findByToken($token) {
        if($token != "") {
            $stmt = $this->conn->prepare("SELECT * FROM users WHERE token = :token");
            $stmt->bindParam(":token", $token);
            $stmt->execute();

            if($stmt->rowCount() > 0) {
                $data = $stmt->fetch();
                return $this->buildUser($data);
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    public function destroyToken() {
        $_SESSION["token"] = "";
        $this->message->setMessage("Você fez o logout com sucesso!", "success", "index.php");
    }

    public function verifyToken($protected = false) { 
        if(!empty($_SESSION["token"])) {
            $token = $_SESSION["token"];
            $user = $this->findByToken($token);

            if($user) {
                return $user;
            }
        }

        // se protected redireciona
        if($protected) {
            $this->message->setMessage("Faça a autenticação para acessar a página.", "error", "templates/auth.php");
            exit();
        }

        return false;
    }

    public function setTokenToSession($token, $redirect = true) {
        $_SESSION["token"] = $token;

        if($redirect) {
            $this->message->setMessage("Seja bem-vindo!", "success", "templates/editprofile.php");
        }
    }

    public function authenticateUser($email, $password) {
        $user = $this->findByEmail($email);

        if(!$user) {
            $this->message->setMessage("E-mail não encontrado.", "error", "templates/auth.php");
            exit();
        }

        if(!password_verify($password, $user->password)) {
            $this->message->setMessage("Senha incorreta.", "error", "templates/auth.php");
            exit();
        }

        $this->setTokenToSession($user->token);
    }

    public function findByEmail($email) {
        if($email != "") {
            $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = :email");
            $stmt->bindParam(":email", $email);
            $stmt->execute();

            if($stmt->rowCount() > 0) {
                $data = $stmt->fetch();
                return $this->buildUser($data);
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    public function findById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute([":id" => $id]);

        if($stmt->rowCount() > 0) {
            $data = $stmt->fetch();
            return $this->buildUser($data);
        }

        return false;
    }

    public function changePassword($data) {
        $password = password_hash($data["password"], PASSWORD_DEFAULT);

        $stmt = $this->conn->prepare("UPDATE users SET password = :password WHERE id = :id");
        $stmt->execute([
            ":password" => $password,
            ":id" => $data["id"]
        ]);

        $this->message->setMessage("Senha alterada com sucesso!", "success", "templates/editprofile.php");
    }
}