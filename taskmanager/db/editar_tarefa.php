<?php
require('check_session.php'); // checando sessão
require_once("conexao.php"); // conecta ao banco de dados

$titulo = $_POST['titulo'] ?? '';
$datatempo = $_POST['datatempo'] ?? '';
$descricao = $_POST['descricao'] ?? '';
$idTask = (int) ($_POST["idTask"] ?? 0);

$stmt = mysqli_prepare($con, "UPDATE task SET titulo = ?, datatempo = ?, descricao = ? WHERE id_task = ?");
mysqli_stmt_bind_param($stmt, "sssi", $titulo, $datatempo, $descricao, $idTask);
mysqli_stmt_execute($stmt);

header("Location: ../home.php");
exit;
