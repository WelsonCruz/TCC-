<?php
include 'configNews.php';

// Lógica para excluir notícia
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $delete_sql = "DELETE FROM noticias WHERE id = ?";
    
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("i", $delete_id);

    if ($stmt->execute()) {
        echo "Notícia excluída com sucesso!";
    } else {
        echo "Erro ao excluir notícia: " . $stmt->error;
    }

    $stmt->close();
}

// Verifica se o formulário foi enviado
// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recebe os dados do formulário
    $titulo = mysqli_real_escape_string($conn, $_POST["titulo"]);
    $imagem = mysqli_real_escape_string($conn, $_POST["imagem"]);
    $texto = mysqli_real_escape_string($conn, $_POST["texto"]);
    $descricao = mysqli_real_escape_string($conn, $_POST["descricao"]);
    $link = mysqli_real_escape_string($conn, $_POST["link"]); // Novo campo de link

    // Insere os dados no banco de dados
    $insert_sql = "INSERT INTO noticias (titulo, imagem, texto, descricao, link) VALUES (?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($insert_sql);
    $stmt->bind_param("sssss", $titulo, $imagem, $texto, $descricao, $link);

    if ($stmt->execute()) {
        echo "Notícia adicionada com sucesso!";
    } else {
        echo "Erro ao adicionar notícia: " . $stmt->error;
    }

    $stmt->close();
}


// Consulta as notícias no banco de dados para exibição
$sql = "SELECT * FROM noticias ORDER BY data_publicacao DESC";
$result = $conn->query($sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
body {
    font-family: Arial, sans-serif;
    margin: 20px;
}

form {
    max-width: 600px;
    margin: 0 auto;
    background-color: #f5f5f5;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

label {
    display: block;
    margin-bottom: 8px;
}

input[type="text"],
input[type="url"],
textarea {
    width: 100%;
    padding: 8px;
    margin-bottom: 16px;
    box-sizing: border-box;
    border: 1px solid #ccc;
    border-radius: 4px;
}

textarea {
    resize: vertical;
    height: 100px;
}

input[type="submit"] {
    background-color: #4caf50;
    color: #fff;
    padding: 10px 15px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
}

input[type="submit"]:hover {
    background-color: #45a049;
}

a.back-button {
    display: inline-block;
    background-color: #bf00ff;
    color: #fff;
    padding: 10px 15px;
    text-decoration: none;
    border-radius: 4px;
    transition: background-color 0.3s ease;
}

a.back-button:hover {
    background-color: #2980b9;
}

section {
    max-width: 800px;
    margin: 20px auto;
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

ul {
    list-style-type: none;
    padding: 0;
}

li {
    border-bottom: 1px solid #ddd;
    padding: 10px;
    margin-bottom: 10px;
}

img {
    max-width: 100%;
    height: auto;
    border-radius: 4px;
}

p {
    font-size: 18px;
    font-weight: bold;
    margin: 10px 0;
}

a {
    text-decoration: none;
    color: #ff0000;
    margin-left: 10px;
    cursor: pointer;
}

a:hover {
    text-decoration: underline;
}

.no-news {
    text-align: center;
    color: #888;
}
    </style>
</head>
<body>
<a href="javascript:history.back()" class="back-button">Voltar</a>

    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
    <h2>Adicione uma Notícia</h2>
        <label for="titulo">Título:</label>
        <input type="text" name="titulo" required>

        <label for="imagem">URL da Imagem:</label>
        <input type="url" name="imagem" required>

        <label for="descricao">Descrição:</label>
        <textarea name="descricao" required></textarea>

        <label for="link">Link:</label>
<input type="url" name="link" required>


        <input type="submit" value="Adicionar Notícia">
    </form>

    <section>
        <h2>Notícias no Site</h2>

        <ul>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<li>';
                    echo '<img src="' . htmlspecialchars($row["imagem"]) . '" alt="News Image">';
                    echo '<p>' . htmlspecialchars($row["titulo"]) . '</p>';
                    echo '<p>' . htmlspecialchars($row["descricao"]) . '</p>';
                    echo '<p><a href="' . htmlspecialchars($row["link"]) . '" target="_blank">Leia mais</a></p>';
                    echo '<a href="' . $_SERVER['PHP_SELF'] . '?delete_id=' . $row["id"] . '">Excluir</a>';
                    echo '<a href="editar_noticia.php?id=' . $row["id"] . '">Editar</a>';
                    echo '</li>';
                }
            } else {
                echo '<p class="no-news">Sem notícias no momento.</p>';
            }
            ?>
        </ul>
    </section>

</body>
</html>
