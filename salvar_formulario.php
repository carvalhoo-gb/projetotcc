<?php
session_start();
require_once('connection/conexao.php');



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome       = mysqli_real_escape_string($conexao, $_POST['nome']);
    $data_nasc  = mysqli_real_escape_string($conexao, $_POST['data_nasc']);
    $endereco   = mysqli_real_escape_string($conexao, $_POST['endereco']);
    $telefone   = mysqli_real_escape_string($conexao, $_POST['telefone']);
    $email      = mysqli_real_escape_string($conexao, $_POST['email']);

    $sql = "INSERT INTO formulario (nome, data_nasc, endereco, telefone, email)
            VALUES ('$nome', '$data_nasc', '$endereco', '$telefone', '$email')";

    if (mysqli_query($conexao, $sql)) {
        echo "Dados pessoais cadastrados com sucesso!<br><a href='index.html'>Voltar</a>";
    } else {
        echo "Erro ao salvar: " . mysqli_error($conexao);
    }
}
?>
