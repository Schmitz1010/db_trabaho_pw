<?php
require_once '../admin/db.class.php';

class Espaco {
    private $conn;

    public function __construct() {
        $this->conn = DB::getConexao();
    }

    public function listar($busca = '') {
        if (!empty($busca)) {
            $sql = "SELECT * FROM espaco WHERE numero_mesa LIKE :busca OR setor LIKE :busca ORDER BY id DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':busca' => '%' . $busca . '%']);
        } else {
            $sql = "SELECT * FROM espaco ORDER BY id DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
        }
        return $stmt->fetchAll();
    }

    public function buscarPorId($id) {
        $sql = "SELECT * FROM espaco WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function inserir($numero_mesa, $setor, $capacidade, $preco) {
        $sql = "INSERT INTO espaco (numero_mesa, setor, capacidade, preco) VALUES (:numero_mesa, :setor, :capacidade, :preco)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':numero_mesa' => $numero_mesa,
            ':setor'       => $setor,
            ':capacidade'  => $capacidade,
            ':preco'       => $preco
        ]);
    }

    public function editar($id, $numero_mesa, $setor, $capacidade, $preco) {
        $sql = "UPDATE espaco SET numero_mesa = :numero_mesa, setor = :setor, capacidade = :capacidade, preco = :preco WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id'          => $id,
            ':numero_mesa' => $numero_mesa,
            ':setor'       => $setor,
            ':capacidade'  => $capacidade,
            ':preco'       => $preco
        ]);
    }

    public function excluir($id) {
        $sql = "DELETE FROM espaco WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
?>