<?php
require_once "Usuario.php";

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $senha = $_POST["senha"];

    $usuario = new Usuario();

    if ($usuario->checkPass($email, $senha)) {
        $msg = "✅ Login realizado com sucesso!";
    } else {
        $msg = "❌ Email ou senha incorretos!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
    <form method="POST">
        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Senha:</label><br>
        <input type="password" name="senha" required><br><br>

        <button type="submit">Entrar</button>
    </form>
    <p><?php echo $msg; ?></p>
    <a href="cadastro.php">Ir para Cadastro</a>
</body>
</html>
