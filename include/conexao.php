<?php

$host = "localhost";
$user = "root";
$pass = ""; // normalmente vazio no XAMPP
$db   = "systemofup"; //nome do meu banco

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
