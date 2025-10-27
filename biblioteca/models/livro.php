<?php
// models/Livro.php
class Livro {
    private $conn;
    private $table = 'livros';

    public $id;
    public $titulo;
    public $autor;
    public $isbn;
    public $disponivel;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . 
                " SET titulo=:titulo, autor=:autor, isbn=:isbn, disponivel=:disponivel";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":titulo", $this->titulo);
        $stmt->bindParam(":autor", $this->autor);
        $stmt->bindParam(":isbn", $this->isbn);
        $stmt->bindParam(":disponivel", $this->disponivel);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function emprestar() {
        if($this->disponivel) {
            $query = "UPDATE " . $this->table . " SET disponivel = false WHERE isbn = :isbn";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":isbn", $this->isbn);
            
            if($stmt->execute()) {
                $this->disponivel = false;
                return true;
            }
        }
        return false;
    }

    public function devolver() {
        $query = "UPDATE " . $this->table . " SET disponivel = true WHERE isbn = :isbn";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":isbn", $this->isbn);
        
        if($stmt->execute()) {
            $this->disponivel = true;
            return true;
        }
        return false;
    }

    public function buscarPorIsbn($isbn) {
        $query = "SELECT * FROM " . $this->table . " WHERE isbn = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $isbn);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id = $row['id'];
            $this->titulo = $row['titulo'];
            $this->autor = $row['autor'];
            $this->isbn = $row['isbn'];
            $this->disponivel = $row['disponivel'];
            return true;
        }
        return false;
    }

    public function listarDisponiveis() {
        $query = "SELECT * FROM " . $this->table . " WHERE disponivel = true";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function listarTodos() {
        $query = "SELECT * FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
?>