<?php
session_start();

require "../app/functions.php";

$dataFile = "../app/users.json";
$users = loadJson($dataFile);

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $nome = htmlspecialchars(trim($_POST['nome'])) ?? '';
    $senha = htmlspecialchars(trim($_POST['senha'])) ?? '';

    if (!isset($nome) || !isset($senha) || empty($nome)  || empty($senha)) {
        $_SESSION['erro'] = "Preencha todos os campos";
        header("Location: formCadastroUser.php");
        exit;
    }

    $novo = [
        "username" => $nome,
        "password" => password_hash($senha, PASSWORD_DEFAULT)
    ];

    $users[] = $novo;
    saveJson($dataFile, $users);
    header("Location: formLogin.php");
    exit;
}