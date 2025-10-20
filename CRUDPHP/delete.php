<?php
require 'banco.php';

$id = $_GET['id'];
$conn->query("DELETE FROM usuarios WHERE id = $id");

header("Location: index.php");
?>
