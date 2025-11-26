<?php
session_start();
if(!isset($_SESSION["username"])){
    header("Location: index.php")
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <style>
        ? {
            ?
            ?
        }
        h1, p {
            text-align: center;
            color: #de1795;
        }
    </style>
</head>
<body>
    <h1>Witaj w systemie!</h1>
    <p>Jesteś zalogowany</p>
    <a href="logout.php">Wyloguj się</a>
</body>
</html>