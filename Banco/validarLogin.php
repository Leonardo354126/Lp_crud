<?php
require_once 'conexao.php';
$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT Permissao FROM usuario WHERE Email = ? AND Senha = ?";

$stmt = mysqli_prepare($conn,$sql);
mysqli_stmt_bind_param($stmt, "ss", $email, $senha);

$stmt->execute();

$resultado = $stmt->get_result();
$linha = $resultado->fetch_assoc();

if ($resultado->num_rows > 0) {
    $permissao = $linha['Permissao'];
    if ($permissao == 'admin') {
        header("Location: ../paginaAdmin.php");
        exit();
    }
    else{
        header("Location: ../paginaInicial.php");
    exit();
    }

} else {
    header("Location: ../Teladelogin.php");
    exit();
}


?>