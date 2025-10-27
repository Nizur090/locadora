<?php
include_once('conexao.php');

if(isset($_POST['locar'])){
    $id_usuario = $_POST['id_usuario'];
    $id_filme = $_POST['id_filme'];
    $data = date('Y-m-d'); // data atual

    $sql = "INSERT INTO filmes_locados (id_usuario, id_filme, data_locacao) VALUES (?, ?, ?)";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("iis", $id_usuario, $id_filme, $data);
    $stmt->execute();
    $stmt->close();

    echo "Filme locado com sucesso!";
}
$conexao->close();
?>

<form method="POST">
    ID do usuário: <input type="number" name="id_usuario" required><br>
    ID do filme: <input type="number" name="id_filme" required><br>
    <input type="submit" name="locar" value="Locar Filme">
</form>
