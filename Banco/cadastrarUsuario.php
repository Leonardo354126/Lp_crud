<?php
require_once 'conexao.php';
$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];
$permissao = "comum";

$sql = "INSERT INTO usuario (Nome, Email, Senha, Permissao) VALUES (?, ?, ?, ?)";

$stmt = mysqli_prepare($conn,$sql);
mysqli_stmt_bind_param($stmt, "ssss", $nome, $email, $senha, $id_usuario, $permissao);

$stmt->execute();
$stmt->close();

header("Location: ../paginaInicial.php");
exit();

?>