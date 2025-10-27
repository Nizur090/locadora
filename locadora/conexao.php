<?php
// Dados de conexão
$host = "localhost";      // geralmente localhost
$usuario = "root";        // seu usuário do MySQL
$senha = "";              // sua senha do MySQL (geralmente vazia no XAMPP)
$banco = "locadora";      // nome do banco que você criou

// Criando a conexão
$conexao = new mysqli($host, $usuario, $senha, $banco);

// Checando se deu certo
if($conexao->connect_error){
    die("Falha na conexão: " . $conexao->connect_error);
}
//echo "Conexão bem-sucedida!";
?>
