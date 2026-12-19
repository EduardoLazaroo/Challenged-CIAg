<?php
// Conexão com o banco de dados. Os valores vêm de variáveis de ambiente,
// com padrões para um MySQL local (XAMPP/WAMP).
$servidor = getenv('DB_HOST') ?: 'localhost';
$usuario = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';
$banco = getenv('DB_NAME') ?: 'taskmanager';

$con = mysqli_connect($servidor, $usuario, $password, $banco);

if (mysqli_connect_errno()) {
    die("Falha ao conectar no MySQL: " . mysqli_connect_error());
}

mysqli_set_charset($con, 'utf8mb4');
