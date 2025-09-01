<?php
include 'configNews.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['editar_id'])) {
    $editar_id = $_POST['editar_id'];
    $titulo = mysqli_real_escape_string($conn, $_POST["titulo"]);
    $imagem = mysqli_real_escape_string($conn, $_POST["imagem"]);
    $texto = mysqli_real_escape_string($conn, $_POST["texto"]);
    $descricao = mysqli_real_escape_string($conn, $_POST["descricao"]);
    $link = mysqli_real_escape_string($conn, $_POST["link"]);

    $update_sql = "UPDATE noticias SET titulo=?, imagem=?, texto=?, descricao=?, link=? WHERE id=?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("sssssi", $titulo, $imagem, $texto, $descricao, $link, $editar_id);

    if ($stmt->execute()) {
        echo "Notícia atualizada com sucesso!";
        echo '<script>window.history.go(-2);</script>'; // Volta duas páginas no histórico
    } else {
        echo "Erro ao atualizar notícia.";
        // Em um ambiente de desenvolvimento, você pode exibir detalhes completos do erro:
        // echo "Erro ao atualizar notícia: " . $stmt->error;
    }

    $stmt->close();
}

if (isset($_GET['id'])) {
    $editar_id = $_GET['id'];
    $select_sql = "SELECT * FROM noticias WHERE id = ?";
    $stmt = $conn->prepare($select_sql);
    $stmt->bind_param("i", $editar_id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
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

        /* Estilos para o botão de volta */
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

        /* Estilos para a seção de notícias */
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
        <h2>Editar Notícia</h2>
        <input type="hidden" name="editar_id" value="<?php echo $row['id']; ?>">
        <label for="titulo">Título:</label>
        <input type="text" name="titulo" value="<?php echo htmlspecialchars($row['titulo']); ?>" required>

        <label for="imagem">URL da Imagem:</label>
        <input type="url" name="imagem" value="<?php echo htmlspecialchars($row['imagem']); ?>" required>

        <label for="descricao">Descrição:</label>
        <textarea name="descricao" required><?php echo htmlspecialchars($row['descricao']); ?></textarea>

        <label for="link">Link:</label>
<input type="url" name="link" value="<?php echo htmlspecialchars($row['link']); ?>" required>

        <input type="submit" value="Atualizar Notícia">
    </form>

    </body>
</html>
<?php
    } else {
        echo "Notícia não encontrada.";
    }
    $stmt->close();
} else {
    echo "ID da notícia não fornecido.";
}

$conn->close();
?>
