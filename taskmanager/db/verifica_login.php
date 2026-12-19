<?php
require_once("conexao.php"); // conecta ao banco de dados
session_start();

$email = $_POST['login'] ?? '';
$password = md5($_POST['password'] ?? '');

// Procura um usuário com o e-mail e a senha (hash MD5) informados.
$stmt = mysqli_prepare($con, "SELECT id_user, name, email FROM users WHERE email = ? AND password = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "ss", $email, $password);
mysqli_stmt_execute($stmt);
$dados = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if ($dados) {
    $_SESSION['id_user'] = $dados['id_user'];
    $_SESSION['name'] = $dados['name'];
    $_SESSION['email'] = $dados['email'];
    header('Location: ../home.php');
    exit;
}

// Login inválido: avisa e volta para a tela de login.
echo "<script>alert('Login ou senha inválido(a), tente novamente.'); window.location.href = '../index.php';</script>";
