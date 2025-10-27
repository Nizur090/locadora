<?php
include_once('conexao.php');

if(isset($_POST['enviar'])){
    $nome = $_POST['nome'];
    $genero = $_POST['genero'];
    $ano = $_POST['ano'];

    $sql = "INSERT INTO filmes (nome, genero, ano_lancamento) VALUES (?, ?, ?)";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("ssi", $nome, $genero, $ano);

    if($stmt->execute()){
        $mensagem = "Filme cadastrado com sucesso!";
    } else {
        $mensagem = "Erro ao cadastrar filme.";
    }
    $stmt->close();
}
$conexao->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Filmes</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; }
        .container { max-width: 500px; margin: 50px auto; background: white; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.2); }
        h1 { text-align: center; color: #333; }
        form input[type="text"], form input[type="number"] { width: 100%; padding: 10px; margin: 6px 0 12px 0; border: 1px solid #ccc; border-radius: 4px; }
        form input[type="submit"] { width: 100%; padding: 10px; background: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer; }
        form input[type="submit"]:hover { background: #45a049; }
        .mensagem { text-align: center; color: green; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Cadastro de Filmes</h1>

        <?php if(isset($mensagem)) { ?>
            <p class="mensagem"><?php echo $mensagem; ?></p>
        <?php } ?>

        <form method="POST" action="">
            <label>Nome do Filme:</label>
            <input type="text" name="nome" required>

            <label>Gênero:</label>
            <input type="text" name="genero">

            <label>Ano de Lançamento:</label>
            <input type="number" name="ano">

            <input type="submit" name="enviar" value="Cadastrar">
        </form>
    </div>
</body>
</html>
