<?php

$host = "db";
$user = "root";
$pass = "root";
$database = "cadastro";

$conn = new mysqli($host, $user, $pass, $database);

if ($conn->connect_error) {
    die("Erro: " . $conn->connect_error);
}
?>