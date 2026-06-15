<?php
require_once 'Espaco.class.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $espacoObj = new Espaco();

    $id = $_POST['id'] ?? null;
    $nome = $_POST['nome'];
    $capacidade = $_POST['capacidade'];
    $endereco = $_POST['endereco'];
    $cidade = $_POST['cidade'];
    $estado = $_POST['estado'];

    if (!empty($id)) {
        // Se tem ID, é uma edição
        $espacoObj->editar($id, $nome, $capacidade, $endereco, $cidade, $estado);
    } else {
        // Se não tem ID, é um cadastro novo
        $espacoObj->inserir($nome, $capacidade, $endereco, $cidade, $estado);
    }

    // Redireciona de volta para a lista
    header("Location: index.php");
    exit;
}
?>