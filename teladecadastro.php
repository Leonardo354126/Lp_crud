<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <link href = 'https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <title>SiteCelotoCad</title>
</head>
<body>
    <main class="holder">
        <form method="post" action="Banco\cadastrarUsuario.php">
             <h1>Cadastro</h1>
             <div class="input-box">
                <input placeholder="Email" name="email" type="email">
                <i class="bx bxs-user"></i>
             </div>
             <div class="input-box"> 
                <input placeholder="Nome" name="nome" type="text">
                 <i class="bx bxs-user"></i>
             </div>
             <div class="input-box">
                <input placeholder="Senha" name="senha" type="password">
                  <i class="bx bxs-lock-alt"></i>
             </div>
             <div class="lembrar_senha">
                <label>
                <input type="checkbox">
                Lembrar senha
                </label>
             </div>
             <button type="submit" class="Cadastrar">Cadastrar</button>
        </form>
    </main>
</body>
</html>