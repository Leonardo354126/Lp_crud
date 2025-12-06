   <!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link href = 'https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <title>SiteCeloto</title>
</head>
<body>
    <main class="container">
        <form method="post" action="Banco\validarLogin.php">
             <h1>Login</h1>
             <div class="input-box">
                <input placeholder="Email" name="email" type="email">
                <i class="bx bxs-user"></i>
             </div>
             <div class="input-box">
                <input placeholder="Senha" name="senha" type="password">
                  <i class="bx bxs-lock-alt"></i>
             </div>
             <div class="remember-forgot">
                <label>
                <input type="checkbox">
                Lembrar senha
                </label>
                <a href="#">esqueci a senha</a>
             </div>
             <button type="submit" class="Login">Login</button>
             <div class="register-link">
                <p>Não tem uma conta?<a href="teladecadastro.php">Cadastrar-se</a></p>
             </div>
        </form>
    </main>
</body>
</html>