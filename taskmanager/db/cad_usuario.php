<?php
require_once("conexao.php"); // conecta ao banco de dados

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$password = md5($_POST['password'] ?? ''); // hash MD5 (mantido por compatibilidade com a base)

$stmt = mysqli_prepare($con, "INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sss", $name, $email, $password);

if (mysqli_stmt_execute($stmt)) {
    header("Location: ../index.php");
    exit;
}

echo "Não foi possível criar a conta.";
