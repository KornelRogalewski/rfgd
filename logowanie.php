<?php
session_start();

$login = "admin";
$haslo = "admin123";

if($_POST["username"] == $login &&
$_POST["password"] == $haslo) {
    $_SESSION["username"] = $_POST["username"];
    header("Location: home.html");
} else {
    header("Location: index.html");
}