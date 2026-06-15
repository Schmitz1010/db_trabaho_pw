<?php
require_once '../admin/db.class.php';

class Show {
    private $conn;

    public function __construct() {
        $this->conn = DB::getConexao();
    }

    public function listar($busca = '') {
        if (!empty($busca)) {
            $sql = "SELECT * FROM `show` WHERE titulo LIKE :busca OR artista LIKE :busca ORDER BY id DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':busca' => '%' . $busca . '%']);
        } else {
            $sql = "SELECT * FROM `show` ORDER BY id DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
        }
        return $stmt->fetchAll();
    }

    public function buscarPorId($id) {
        $sql = "SELECT * FROM `show` WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function inserir($titulo, $artista, $data_show, $hora_show, $descricao) {
        $sql = "INSERT INTO `show` (titulo, artista, data_show, hora_show, descricao) VALUES (:titulo, :artista, :data_show, :hora_show, :descricao)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':titulo'    => $titulo,
            ':artista'   => $artista,
            ':data_show' => $data_show,
            ':hora_show' => $hora_show,
            ':descricao' => $descricao
        ]);
    }

    public function editar($id, $titulo, $artista, $data_show, $hora_show, $descricao) {
        $sql = "UPDATE `show` SET titulo = :titulo, artista = :artista, data_show = :data_show, hora_show = :hora_show, descricao = :descricao WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id'        => $id,
            ':titulo'    => $titulo,
            ':artista'   => $artista,
            ':data_show' => $data_show,
            ':hora_show' => $hora_show,
            ':descricao' => $descricao
        ]);
    }

    public function excluir($id) {
        $sql = "DELETE FROM `show` WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
?>