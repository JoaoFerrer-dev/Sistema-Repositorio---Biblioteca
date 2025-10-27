<?php
// models/Membro.php
class Membro {
    private $conn;
    private $table = 'membros';

    public $id;
    public $nome;
    public $id_membro;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . " SET nome=:nome, id_membro=:id_membro";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":nome", $this->nome);
        $stmt->bindParam(":id_membro", $this->id_membro);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function buscarPorId($id_membro) {
        $query = "SELECT * FROM " . $this->table . " WHERE id_membro = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id_membro);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id = $row['id'];
            $this->nome = $row['nome'];
            $this->id_membro = $row['id_membro'];
            return true;
        }
        return false;
    }

    public function listarTodos() {
        $query = "SELECT * FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getLivrosEmprestados() {
        $query = "SELECT l.* FROM livros l 
                 INNER JOIN emprestimos e ON l.isbn = e.isbn_livro 
                 WHERE e.id_membro = ? AND e.data_devolucao IS NULL";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_membro);
        $stmt->execute();
        return $stmt;
    }
}
?>