<?php
$dbHost = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbName = "why_news";

$conn = new mysqli($dbHost, $dbUsername, $dbPassword, $dbName);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $noticia_id = $_POST['id']; // Certifique-se de validar e sanitizar isso

    // Consulta SQL para excluir a notícia do banco de dados
    $consulta = $conn->prepare("DELETE FROM news WHERE id = ?");
    $consulta->bind_param("i", $noticia_id);
    $consulta->execute();

    // Redirecionar para a página de administração
    header("Location: adminNoticia.php");
    exit();
}

// Fechar a conexão
$conn->close();
?>
