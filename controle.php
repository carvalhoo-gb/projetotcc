<?php
session_start();
require_once('connection/conexao.php');

if (!isset($_SESSION['id'])) {
    header("Location: Login.html");
    exit;
}

$id = $_SESSION['id'];
$sql = "SELECT * FROM login WHERE id = '$id'";
$result = mysqli_query($conexao, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Controle de Dados</title>
</head>
<body>
    <h2>Bem-vindo, <?php echo $_SESSION['nome']; ?>!</h2>
    <a href="index.html">Sair</a>
    <hr>

    <a href="formulario.html?acao=novo">Cadastrar Novo</a>
    <hr>

    <h3>Meus Dados</h3>
    <?php if (mysqli_num_rows($result) > 0): ?>
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>Nome</th>
                <th>Nascimento</th>
                <th>Endereço</th>
                <th>Telefone</th>
                <th>Email</th>
                <th>Ações</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['nome']; ?></td>
                    <td><?php echo $row['data_nasc']; ?></td>
                    <td><?php echo $row['endereco']; ?></td>
                    <td><?php echo $row['telefone']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td>
                        <a href="dados_pessoais.php?acao=editar&id=<?php echo $row['id']; ?>">Editar</a> |
                        <a href="dados_pessoais.php?acao=deletar&id=<?php echo $row['id']; ?>" onclick="return confirm('Deseja realmente excluir?')">Excluir</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>Nenhum dado encontrado.</p>
    <?php endif; ?>
</body>
</html>
