<?php
include_once('conexao.php');

if(isset($_POST['enviar'])){
    $nome = $_POST['nome'];
    $nascimento = $_POST['nascimento'];
    $endereco = $_POST['endereco'];
    $telefone = $_POST['telefone'];

    $sql = "INSERT INTO usuario (nome, nascimento, endereco, telefone) VALUES (?, ?, ?, ?)";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("ssss", $nome, $nascimento, $endereco, $telefone);

    if($stmt->execute()){
        echo "Usuário cadastrado com sucesso!";
    } else {
        echo "Erro ao cadastrar usuário.";
    }
    $stmt->close();
}
$conexao->close();
?>

<form method="POST">
    Nome: <input type="text" name="nome" required><br>
    Nascimento: <input type="date" name="nascimento"><br>
    Endereço: <input type="text" name="endereco"><br>
    Telefone: <input type="text" name="telefone"><br>
    <input type="submit" name="enviar" value="Cadastrar">
</form>
