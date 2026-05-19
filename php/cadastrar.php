<?php

include 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome = $_POST['nome'];
    $sobrenome = $_POST['sobrenome'];
    $endereco = $_POST['endereco'];

    $sql = "INSERT INTO pessoas (nome, sobrenome, endereco)
            VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nome, $sobrenome, $endereco);

    if ($stmt->execute()) {

        // REDIRECT FORÇADO (EVITA DUPLICAÇÃO 100%)
        header("Location: index.php?status=ok");
        exit;

    } else {
        echo "Erro: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
}