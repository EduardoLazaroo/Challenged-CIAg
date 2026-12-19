<?php
require('check_session.php'); // checando sessão
require_once("conexao.php"); // conecta ao banco de dados

$titulo = $_POST['titulo'] ?? '';
$datatempo = $_POST['datatempo'] ?? '';
$descricao = $_POST['descricao'] ?? '';

$stmt = mysqli_prepare($con, "INSERT INTO task (titulo, datatempo, descricao) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sss", $titulo, $datatempo, $descricao);
mysqli_stmt_execute($stmt);

header("Location: ../home.php");
exit;
