<?php
require 'conexao.php';

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM usuarios WHERE email = '$email'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

    $usuario = $result->fetch_assoc();

    if (password_verify($senha, $usuario['senha'])) {
        
        session_start();
        $_SESSION['usuario'] = $usuario['nome'];

        header("Location: area_protegida.php");
        exit();
    } else {
        echo "Senha incorreta!";
    }

} else {
    echo "E-mail não encontrado!";
}
?>
