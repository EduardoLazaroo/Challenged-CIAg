<?php

session_start();

unset($_SESSION['id_user']);
unset($_SESSION['name']);
unset($_SESSION['email']);

session_destroy();// Finaliza a session
header('Location: ../index.php');
exit;