<?php
require_once "Usuario.php";

$usuario = new Usuario("teste@email.com", "123456");

if ($usuario->checkUser("teste@email.com")) {
    echo "Usuário já existe!";
} else {
    echo "Usuário não encontrado!";
}
?>
