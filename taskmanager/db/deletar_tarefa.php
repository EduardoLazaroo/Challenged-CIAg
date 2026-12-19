<?php
require('check_session.php'); // checando sessão
require_once("conexao.php"); // conecta ao banco de dados

$idTask = (int) ($_REQUEST["id_task"] ?? 0);

$stmt = mysqli_prepare($con, "DELETE FROM task WHERE id_task = ?");
mysqli_stmt_bind_param($stmt, "i", $idTask);
mysqli_stmt_execute($stmt);

header("Location: ../home.php");
exit;
