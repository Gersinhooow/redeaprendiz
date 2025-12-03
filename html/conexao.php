<?php
$servidor = "localhost:3307";
$usuario = "root";
$senha = "";
$banco = "rede_aprendiz";

        $conn = new mysqli($servidor, $usuario,$senha, $banco);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>