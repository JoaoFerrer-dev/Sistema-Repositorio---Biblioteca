<?php
// index.php
session_start();
include_once 'config/Database.php';
include_once 'models/Livro.php';
include_once 'models/Membro.php';
include_once 'models/Biblioteca.php';

$database = new Database();
$db = $database->getConnection();

$mensagem = "";

// Processar formulários
if($_POST) {
    $acao = $_POST['acao'] ?? '';
    
    switch($acao) {
        case 'adicionar_livro':
            $livro = new Livro($db);
            $livro->titulo = $_POST['titulo'];
            $livro->autor = $_POST['autor'];
            $livro->isbn = $_POST['isbn'];
            $livro->disponivel = true;
            
            if($livro->create()) {
                $mensagem = "Livro adicionado com sucesso!";
            } else {
                $mensagem = "Erro ao adicionar livro!";
            }
            break;
            
        case 'registrar_membro':
            $membro = new Membro($db);
            $membro->nome = $_POST['nome'];
            $membro->id_membro = $_POST['id_membro'];
            
            if($membro->create()) {
                $mensagem = "Membro registrado com sucesso!";
            } else {
                $mensagem = "Erro ao registrar membro!";
            }
            break;
            
        case 'realizar_emprestimo':
            $biblioteca = new Biblioteca($db);
            $mensagem = $biblioteca->realizarEmprestimo($_POST['id_membro'], $_POST['isbn']);
            break;
            
        case 'realizar_devolucao':
            $biblioteca = new Biblioteca($db);
            $mensagem = $biblioteca->realizarDevolucao($_POST['id_membro'], $_POST['isbn']);
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Biblioteca</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; background: #f4f4f4; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { background: #2c3e50; color: white; padding: 1rem; text-align: center; margin-bottom: 2rem; }
        .card { background: white; border-radius: 5px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select, button { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #3498db; color: white; border: none; cursor: pointer; padding: 10px; }
        button:hover { background: #2980b9; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .mensagem { padding: 10px; margin: 10px 0; border-radius: 4px; }
        .sucesso { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .erro { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; }
    </style>
</head>
<body>
    <div class="header">
        <h1>📚 Sistema de Biblioteca</h1>
    </div>

    <div class="container">
        <?php if($mensagem): ?>
            <div class="mensagem <?php echo strpos($mensagem, 'sucesso') !== false ? 'sucesso' : 'erro'; ?>">
                <?php echo $mensagem; ?>
            </div>
        <?php endif; ?>

        <div class="grid">
            <!-- Adicionar Livro -->
            <div class="card">
                <h2>➕ Adicionar Livro</h2>
                <form method="POST">
                    <input type="hidden" name="acao" value="adicionar_livro">
                    <div class="form-group">
                        <label>Título:</label>
                        <input type="text" name="titulo" required>
                    </div>
                    <div class="form-group">
                        <label>Autor:</label>
                        <input type="text" name="autor" required>
                    </div>
                    <div class="form-group">
                        <label>ISBN:</label>
                        <input type="text" name="isbn" required>
                    </div>
                    <button type="submit">Adicionar Livro</button>
                </form>
            </div>

            <!-- Registrar Membro -->
            <div class="card">
                <h2>👥 Registrar Membro</h2>
                <form method="POST">
                    <input type="hidden" name="acao" value="registrar_membro">
                    <div class="form-group">
                        <label>Nome:</label>
                        <input type="text" name="nome" required>
                    </div>
                    <div class="form-group">
                        <label>ID do Membro:</label>
                        <input type="text" name="id_membro" required>
                    </div>
                    <button type="submit">Registrar Membro</button>
                </form>
            </div>

            <!-- Realizar Empréstimo -->
            <div class="card">
                <h2>📖 Realizar Empréstimo</h2>
                <form method="POST">
                    <input type="hidden" name="acao" value="realizar_emprestimo">
                    <div class="form-group">
                        <label>ID do Membro:</label>
                        <input type="text" name="id_membro" required>
                    </div>
                    <div class="form-group">
                        <label>ISBN do Livro:</label>
                        <input type="text" name="isbn" required>
                    </div>
                    <button type="submit">Realizar Empréstimo</button>
                </form>
            </div>

            <!-- Realizar Devolução -->
            <div class="card">
                <h2>↩️ Realizar Devolução</h2>
                <form method="POST">
                    <input type="hidden" name="acao" value="realizar_devolucao">
                    <div class="form-group">
                        <label>ID do Membro:</label>
                        <input type="text" name="id_membro" required>
                    </div>
                    <div class="form-group">
                        <label>ISBN do Livro:</label>
                        <input type="text" name="isbn" required>
                    </div>
                    <button type="submit">Realizar Devolução</button>
                </form>
            </div>
        </div>

        <!-- Listas -->
        <div class="grid">
            <!-- Livros Disponíveis -->
            <div class="card">
                <h2>📚 Livros Disponíveis</h2>
                <?php
                $livro = new Livro($db);
                $stmt = $livro->listarDisponiveis();
                if($stmt && $stmt->rowCount() > 0): ?>
                    <table>
                        <tr><th>Título</th><th>Autor</th><th>ISBN</th></tr>
                        <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['titulo']); ?></td>
                                <td><?php echo htmlspecialchars($row['autor']); ?></td>
                                <td><?php echo htmlspecialchars($row['isbn']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </table>
                <?php else: ?>
                    <p>Nenhum livro disponível no momento.</p>
                <?php endif; ?>
            </div>

            <!-- Membros Registrados -->
            <div class="card">
                <h2>👥 Membros Registrados</h2>
                <?php
                $membro = new Membro($db);
                $stmt = $membro->listarTodos();
                if($stmt && $stmt->rowCount() > 0): ?>
                    <table>
                        <tr><th>Nome</th><th>ID</th></tr>
                        <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['nome']); ?></td>
                                <td><?php echo htmlspecialchars($row['id_membro']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </table>
                <?php else: ?>
                    <p>Nenhum membro registrado.</p>
                <?php endif; ?>
            </div>

            <!-- Empréstimos Ativos -->
            <div class="card">
                <h2>📋 Empréstimos Ativos</h2>
                <?php
                $biblioteca = new Biblioteca($db);
                $stmt = $biblioteca->listarEmprestimosAtivos();
                if($stmt && $stmt->rowCount() > 0): ?>
                    <table>
                        <tr><th>Membro</th><th>Livro</th><th>ISBN</th><th>Data</th></tr>
                        <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['nome']); ?> (<?php echo htmlspecialchars($row['id_membro']); ?>)</td>
                                <td><?php echo htmlspecialchars($row['titulo']); ?></td>
                                <td><?php echo htmlspecialchars($row['isbn']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($row['data_emprestimo'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </table>
                <?php else: ?>
                    <p>Nenhum empréstimo ativo no momento.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>