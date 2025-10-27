<?php
include_once('conexao.php');

if(isset($_POST['enviar'])){
    $nome = $_POST['nome'];
    $genero = $_POST['genero'];
    $ano = $_POST['ano'];

    $sql = "INSERT INTO filmes (nome, genero, ano_lancamento) VALUES (?, ?, ?)";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("ssi", $nome, $genero, $ano);
    $stmt->execute();
    $stmt->close();
}
$conexao->close();
?>

<form method="POST">
    Nome: <input type="text" name="nome" required><br>
    Gênero: <input type="text" name="genero"><br>
    Ano de lançamento: <input type="number" name="ano"><br>
    <input type="submit" name="enviar" value="Cadastrar">
</form>
