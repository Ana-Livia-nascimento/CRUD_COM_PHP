<?php
require 'banco.php';

$id = $_POST['id'];
$result = $conn->query("SELECT * FROM usuarios WHERE id = $id");
$user = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $conn->query("UPDATE usuarios SET nome='$nome', email='$email' WHERE id=$id");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Usuário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Editar Usuário</h1>

    <form method="POST" class="form">
        <input type="text" name="nome" value="<?= $user['nome'] ?>" required>
        <input type="email" name="email" value="<?= $user['email'] ?>" required>
        <button type="submit">Salvar</button>
    </form>
</body>
</html>
