<?php
session_start();


require "../app/functions.php";

$dataFile = "../app/users.json";
$cookie = loadJson($dataFile);


if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $username = htmlspecialchars(trim($_POST['username'])) ?? '';
    $password = htmlspecialchars(trim($_POST['password'])) ?? '';
   
  
    if (!isset($username) || !isset($password) || empty($username)  || empty($password)) {
        $_SESSION['erro'] = "Preencha todos os campos";
        header("Location: formumu.php");
        exit;
    }
    
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $novo = [
        "username" => $username,
        "password" => $password_hash
    ];

    $cookie[] = $novo;
    saveJson($dataFile, $cookie);
    header("Location: formLogin.php");
    exit;
}