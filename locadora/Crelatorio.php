<?php
include_once('conexao.php');

if(isset($_GET['id_usuario'])){
    $id_usuario = $_GET['id_usuario'];

    $sql = "SELECT f.nome, f.genero, f.ano_lancamento, fl.data_locacao 
            FROM filmes_locados fl
            JOIN filmes f ON fl.id_filme = f.id
            WHERE fl.id_usuario = ?";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $id_usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Filmes Locados</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; }
        .container { max-width: 600px; margin: 50px auto; background: white; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.2); }
        h1 { text-align: center; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        input[type="number"], input[type="submit"] { padding: 8px; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Relatório de Filmes Locados</h1>

        <form method="GET" action="">
            <label>ID do Usuário:</label>
            <input type="number" name="id_usuario" required>
            <input type="submit" value="Ver Relatório">
        </form>

        <?php if(isset($resultado)) { ?>
            <table>
                <tr>
                    <th>Nome</th>
                    <th>Gênero</th>
                    <th>Ano</th>
                    <th>Data de Locação</th>
                </tr>
                <?php while($linha = $resultado->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $linha['nome']; ?></td>
                        <td><?php echo $linha['genero']; ?></td>
                        <td><?php echo $linha['ano_lancamento']; ?></td>
                        <td><?php echo $linha['data_locacao']; ?></td>
                    </tr>
                <?php } ?>
            </table>
        <?php } ?>
    </div>
</body>
</html>
