<?php
$host = 'localhost';
$user = 'root'; 
$pass = '';     
$dbname = 'crud_simples';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}
?>
