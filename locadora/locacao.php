<?php
include_once('conexao.php');

if(isset($_POST['locar'])){
    $id_usuario = $_POST['id_usuario'];
    $id_filme = $_POST['id_filme'];
    $data = date('Y-m-d');

    $sql = "INSERT INTO filmes_locados (id_usuario, id_filme, data_locacao) VALUES (?, ?, ?)";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("iis", $id_usuario, $id_filme, $data);

    if($stmt->execute()){
        $mensagem = "Filme locado com sucesso!";
    } else {
        $mensagem = "Erro ao locar filme.";
    }
    $stmt->close();
}
$conexao->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Locação de Filmes</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; }
        .container { max-width: 500px; margin: 50px auto; background: white; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.2); }
        h1 { text-align: center; color: #333; }
        form input[type="number"] { width: 100%; padding: 10px; margin: 6px 0 12px 0; border: 1px solid #ccc; border-radius: 4px; }
        form input[type="submit"] { width: 100%; padding: 10px; background: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer; }
        form input[type="submit"]:hover { background: #45a049; }
        .mensagem { text-align: center; color: green; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Locação de Filmes</h1>

        <?php if(isset($mensagem)) { ?>
            <p class="mensagem"><?php echo $mensagem; ?></p>
        <?php } ?>

        <form method="POST" action="">
            <label>ID do Usuário:</label>
            <input type="number" name="id_usuario" required>

            <label>ID do Filme:</label>
            <input type="number" name="id_filme" required>

            <input type="submit" name="locar" value="Locar Filme">
        </form>
    </div>
</body>
</html>
