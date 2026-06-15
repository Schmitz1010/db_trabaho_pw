<?php
require_once 'Espaco.class.php';

if (isset($_GET['id'])) {
    $espacoObj = new Espaco();
    $espacoObj->excluir($_GET['id']);
}

// Redireciona de volta para a lista após deletar
header("Location: index.php");
exit;
?>