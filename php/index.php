<?php
session_start();

if (!isset($_SESSION['dados'])) {
    $_SESSION['dados'] = [];
}

// quando enviar o formulário
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $novo = [
        "nome" => $_POST["nome"],
        "sobrenome" => $_POST["sobrenome"],
        "endereco" => $_POST["endereco"]
    ];

    $_SESSION['dados'][] = $novo;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cadastro + Planilha</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
        }

        .container {
            width: 90%;
            margin: 20px auto;
        }

        form {
            background: white;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        input {
            padding: 8px;
            margin: 5px 0;
            width: 300px;
        }

        button {
            padding: 8px 15px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
        }

        th {
            background: #e0e0e0;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }
    </style>
</head>

<body>

<div class="container">

<h2>Cadastro</h2>

<form method="POST">
    <input type="text" name="nome" placeholder="Nome" required><br>
    <input type="text" name="sobrenome" placeholder="Sobrenome" required><br>
    <input type="text" name="endereco" placeholder="Endereço" required><br>
    <button type="submit">Cadastrar</button>
</form>

<h2>📊 Planilha Demonstrativa</h2>

<table>
    <tr>
        <th>Nome</th>
        <th>Sobrenome</th>
        <th>Endereço</th>
    </tr>

    <?php foreach ($_SESSION['dados'] as $dado): ?>
    <tr>
        <td><?= $dado["nome"] ?></td>
        <td><?= $dado["sobrenome"] ?></td>
        <td><?= $dado["endereco"] ?></td>
    </tr>
    <?php endforeach; ?>

</table>

</div>

</body>
</html>