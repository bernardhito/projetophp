<?php
require_once "Usuario.php";

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $senha = $_POST["senha"];

    $usuario = new Usuario($email, $senha);

    if ($usuario->cadastrar()) {
        $msg = "✅ Usuário cadastrado com sucesso!";
    } else {
        $msg = "⚠️ Erro: usuário já existe!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
</head>
<body>
    <h2>Cadastro de Usuário</h2>
    <form method="POST">
        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Senha:</label><br>
        <input type="password" name="senha" required><br><br>

        <button type="submit">Cadastrar</button>
    </form>
    <p><?php echo $msg; ?></p>
    <a href="login.php">Ir para Login</a>
</body>
</html>
