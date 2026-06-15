<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../usuario/login.php");
    exit;
}

require_once __DIR__ . '/../admin/db.class.php';

// Verifica se o ID foi enviado pela URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    try {
        $conn = DB::getConexao();
        
        // Executa o DELETE seguro baseado no ID recebido
        $stmt = $conn->prepare("DELETE FROM reserva WHERE id = :id");
        $stmt->execute([':id' => $id]);
        
    } catch (PDOException $e) {
        // Se der algum erro de banco, armazena para tratar depois (opcional)
    }
}

// Redireciona imediatamente de volta para a listagem atualizada
header("Location: ReservaList.php");
exit;