<?php
class Usuario {
    private $id;
    private $email;
    private $senha;
    private $pdo;

    public function __construct($email = null, $senha = null) {
        $this->email = $email;
        $this->senha = $senha;

        try {
            $this->pdo = new PDO("mysql:host=localhost;dbname=projeto;charset=utf8", "root", "");
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Erro na conexão: " . $e->getMessage());
        }
    }

    public function getId() { return $this->id; }
    public function getEmail() { return $this->email; }
    public function getSenha() { return $this->senha; }
    public function setEmail($email) { $this->email = $email; }
    public function setSenha($senha) { $this->senha = $senha; }

    // Cadastro
    public function cadastrar() {
        if ($this->checkUser($this->email)) {
            return false; // usuário já existe
        }

        $sql = "INSERT INTO usuarios (email, senha) VALUES (:email, :senha)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":senha", $this->senha); 

        return $stmt->execute();
    }

    // Verifica se usuário existe
    public function checkUser($user) {
        $sql = "SELECT * FROM usuarios WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(":email", $user);
        $stmt->execute();
        return ($stmt->rowCount() > 0);
    }

    // Verifica login
    public function checkPass($user, $pass) {
        $sql = "SELECT * FROM usuarios WHERE email = :email AND senha = :senha";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(":email", $user);
        $stmt->bindParam(":senha", $pass);
        $stmt->execute();
        return ($stmt->rowCount() > 0);
    }
}
?>
