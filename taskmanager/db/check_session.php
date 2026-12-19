<?php
// Checando sessão: sem usuário logado, volta para o login.
session_start();

if (!isset($_SESSION['id_user'])) {
    // Os scripts de db/ ficam um nível abaixo da tela de login.
    $login = basename(dirname($_SERVER['SCRIPT_NAME'])) === 'db' ? '../index.php' : 'index.php';
    header('Location: ' . $login);
    exit;
}
