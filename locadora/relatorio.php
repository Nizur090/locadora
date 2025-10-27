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

    while($linha = $resultado->fetch_assoc()){
        echo $linha['nome'] . " - " . $linha['genero'] . " - " . $linha['ano_lancamento'] . " - " . $linha['data_locacao'] . "<br>";
    }

    $stmt->close();
}
$conexao->close();
?>

<form method="GET">
    ID do usuário: <input type="number" name="id_usuario" required>
    <input type="submit" value="Ver Relatório">
</form>
