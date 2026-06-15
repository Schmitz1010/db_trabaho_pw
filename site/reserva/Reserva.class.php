<?php
require_once __DIR__ . '/../admin/db.class.php';

class Reserva {
    private $conn;

    public function __construct() {
        $this->conn = DB::getConexao();
    }

    public function buscarCapacidadeMesa($id_mesa) {
        $sql = "SELECT capacidade FROM espaco WHERE id = :id_mesa";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id_mesa' => $id_mesa]);
        return $stmt->fetchColumn();
    }

    public function inserir($id_show, $id_mesa, $quantidade_pessoas, $data_reserva, $nome_cliente, $telefone_cliente) {
        $capacidade_maxima = $this->buscarCapacidadeMesa($id_mesa);

        if ($quantidade_pessoas > $capacidade_maxima) {
            return [
                'status' => false, 
                'erro' => "A mesa selecionada suporta no máximo {$capacidade_maxima} pessoas. Por favor, altere a quantidade de pessoas ou escolha outra mesa!"
            ];
        }

        try {
            $sql = "INSERT INTO reserva (id_show, id_espaco, quantidade_pessoas, data_reserva, nome_cliente, telefone_cliente) 
                    VALUES (:id_show, :id_mesa, :quantidade_pessoas, :data_reserva, :nome_cliente, :telefone_cliente)";
            $stmt = $this->conn->prepare($sql);
            $resultado = $stmt->execute([
                ':id_show' => $id_show,
                ':id_mesa' => $id_mesa,
                ':quantidade_pessoas' => $quantidade_pessoas,
                ':data_reserva' => $data_reserva,
                ':nome_cliente' => $nome_cliente,
                ':telefone_cliente' => $telefone_cliente
            ]);

            if ($resultado) {
                return ['status' => true];
            }
            return ['status' => false, 'erro' => "Erro técnico ao tentar salvar a reserva no banco."];
            
        } catch (PDOException $e) {
            return ['status' => false, 'erro' => "Erro no banco de dados: " . $e->getMessage()];
        }
    }

    public function listarTodos($busca = "") {
        $sql = "SELECT r.*, 
                       s.artista AS show_titulo, 
                       e.numero_mesa AS mesa_numero
                FROM reserva r
                LEFT JOIN `show` s ON r.id_show = s.id
                LEFT JOIN espaco e ON r.id_espaco = e.id";

        if (!empty($busca)) {
            $sql .= " WHERE r.nome_cliente LIKE :busca OR s.artista LIKE :busca ORDER BY r.id DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':busca' => "%" . $busca . "%"]);
        } else {
            $sql .= " ORDER BY r.id DESC";
            $stmt = $this->conn->query($sql);
        }

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>