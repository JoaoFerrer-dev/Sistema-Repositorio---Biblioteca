<?php
// models/Biblioteca.php
class Biblioteca {
    private $conn;
    private $emprestimo_table = 'emprestimos';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function realizarEmprestimo($id_membro, $isbn) {
        // Verificar se o membro existe
        $membro = new Membro($this->conn);
        if(!$membro->buscarPorId($id_membro)) {
            return "Membro não encontrado!";
        }

        // Verificar se o livro existe
        $livro = new Livro($this->conn);
        if(!$livro->buscarPorIsbn($isbn)) {
            return "Livro não encontrado!";
        }

        // Verificar se o livro está disponível
        if(!$livro->disponivel) {
            return "Livro não disponível para empréstimo!";
        }

        try {
            $this->conn->beginTransaction();

            // Registrar empréstimo
            $query = "INSERT INTO " . $this->emprestimo_table . 
                    " SET id_membro=:id_membro, isbn_livro=:isbn_livro";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":id_membro", $id_membro);
            $stmt->bindParam(":isbn_livro", $isbn);
            $stmt->execute();

            // Atualizar status do livro
            $livro->emprestar();

            $this->conn->commit();
            return "Empréstimo realizado com sucesso!";
            
        } catch(Exception $e) {
            $this->conn->rollBack();
            return "Erro ao realizar empréstimo: " . $e->getMessage();
        }
    }

    public function realizarDevolucao($id_membro, $isbn) {
        try {
            $this->conn->beginTransaction();

            // Registrar devolução
            $query = "UPDATE " . $this->emprestimo_table . 
                    " SET data_devolucao = NOW() 
                     WHERE id_membro = :id_membro AND isbn_livro = :isbn_livro 
                     AND data_devolucao IS NULL";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":id_membro", $id_membro);
            $stmt->bindParam(":isbn_livro", $isbn);
            $stmt->execute();

            if($stmt->rowCount() == 0) {
                throw new Exception("Empréstimo não encontrado!");
            }

            // Atualizar status do livro
            $livro = new Livro($this->conn);
            $livro->buscarPorIsbn($isbn);
            $livro->devolver();

            $this->conn->commit();
            return "Devolução realizada com sucesso!";
            
        } catch(Exception $e) {
            $this->conn->rollBack();
            return "Erro ao realizar devolução: " . $e->getMessage();
        }
    }

    public function listarEmprestimosAtivos() {
        $query = "SELECT m.nome, m.id_membro, l.titulo, l.isbn, e.data_emprestimo 
                 FROM emprestimos e
                 INNER JOIN membros m ON e.id_membro = m.id_membro
                 INNER JOIN livros l ON e.isbn_livro = l.isbn
                 WHERE e.data_devolucao IS NULL
                 ORDER BY e.data_emprestimo DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
?>